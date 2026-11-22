<?php

namespace App\Services;

use App\Models\ExamSchedule;
use App\Models\ExamTimetable;
use App\Models\ExamSession;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExamMonitoringService
{
    /**
     * Normalisasi nama kelas.
     * XA, X A, dan x a dianggap sama.
     */
    private function normalizeClassName($className): string
    {
        return strtoupper(
            preg_replace('/\s+/', '', trim((string) $className))
        );
    }

    /**
     * Menghitung status jadwal berdasarkan tanggal dan waktu.
     */
    private function getScheduleStatus($schedule): string
    {
        if ($schedule->status === 'cancelled') {
            return 'cancelled';
        }

        if ($schedule->status === 'finished') {
            return 'finished';
        }

        $timezone = config('app.timezone', 'Asia/Jakarta');

        $start = Carbon::parse(
            $schedule->exam_date->format('Y-m-d') . ' ' . $schedule->start_time,
            $timezone
        );

        $end = Carbon::parse(
            $schedule->exam_date->format('Y-m-d') . ' ' . $schedule->end_time,
            $timezone
        );

        $now = Carbon::now($timezone);

        if ($now->lt($start)) {
            return 'published';
        }

        if ($now->between($start, $end)) {
            return 'ongoing';
        }

        return 'finished';
    }

    /**
     * Mengambil seluruh jadwal ujian beserta statistik peserta.
     */
    public function getSchedules()
    {
        return ExamSchedule::query()
            ->with(['exam', 'classRoom', 'examRoom'])
            ->withCount([
                'sessions as total_students',
                'sessions as locked_count' => function ($query) {
                    $query->where('is_locked', true);
                },
            ])
            ->orderByDesc('exam_date')
            ->orderBy('start_time')
            ->get()
            ->map(function ($schedule) {
                $schedule->monitoring_status =
                    $this->getScheduleStatus($schedule);

                $schedule->exam_name =
                    $schedule->exam->name ?? 'Ujian';

                $schedule->class_name =
                    $schedule->classRoom->name ?? '-';

                return $schedule;
            });
    }

    /**
     * Mengambil ringkasan monitoring.
     */
    public function getSummary()
    {
        $schedules = $this->getSchedules();

        return [
            'total_schedules' => $schedules->count(),
            'total_students' => $schedules->sum('total_students'),
            'ongoing' => $schedules->where('monitoring_status', 'ongoing')->count(),
            'finished' => $schedules->where('monitoring_status', 'finished')->count(),
            'locked' => $schedules->sum('locked_count'),
        ];
    }

    /**
     * Mengambil seluruh siswa dalam kelas jadwal,
     * termasuk siswa yang belum mempunyai sesi ujian.
     *
     * exam_room_students tidak dijadikan syarat peserta
     * untuk monitoring jadwal umum.
     */
    private function getClassParticipants(ExamSchedule $schedule)
    {
        $className = $this->normalizeClassName(
            $schedule->classRoom->name ?? ''
        );

        if ($className === '') {
            return collect();
        }

        $students = Student::query()
            ->with('user')
            ->whereNotNull('class_name')
            ->get()
            ->filter(function ($student) use ($className) {
                return $this->normalizeClassName(
                    $student->class_name
                ) === $className;
            })
            ->values();

        $sessions = $schedule->sessions
            ->keyBy('student_id');

        $questionTotal = (int) (
            $schedule->exam->total_questions ?? 0
        );

        return $students->map(function ($student) use (
            $sessions,
            $schedule,
            $questionTotal
        ) {
            $session = $sessions->get($student->id);

            /*
             * Buat objek sesi sementara untuk siswa
             * yang belum memulai ujian.
             *
             * Objek ini tidak disimpan ke database.
             */
            if (!$session) {
                $session = new ExamSession([
                    'exam_id' => $schedule->exam_id,
                    'exam_schedule_id' => $schedule->id,
                    'student_id' => $student->id,
                    'status' => 'not_started',
                    'is_locked' => false,
                    'remaining_seconds' => null,
                    'started_at' => null,
                    'finished_at' => null,
                ]);

                $session->id = null;
                $session->answers_count = 0;
                $session->setRelation('answers', collect());
            }

            $session->setRelation('student', $student);

            $user = $student->user;

            $answered = (int) (
                $session->answers_count
                ?? $session->answers->count()
                ?? 0
            );

            $session->student_name =
                $student->full_name
                ?? $user->name
                ?? 'Peserta tanpa nama';

            $session->student_username =
                $user->username ?? '-';

            $session->student_nipd =
                $student->nipd ?? '-';

            $session->student_class =
                $student->class_name ?? '-';

            $session->answered_count = $answered;
            $session->question_total = $questionTotal;

            $session->progress = $questionTotal > 0
                ? min(100, round(
                    ($answered / $questionTotal) * 100
                ))
                : 0;

            if ($session->is_locked) {
                $session->monitoring_status = 'locked';
            } elseif (
                $session->finished_at ||
                in_array($session->status, [
                    'finished',
                    'completed',
                    'submitted',
                ])
            ) {
                $session->monitoring_status = 'finished';
            } elseif (
                $session->started_at ||
                in_array($session->status, [
                    'in_progress',
                    'ongoing',
                ])
            ) {
                $session->monitoring_status = 'in_progress';
            } else {
                $session->monitoring_status = 'not_started';
            }

            return $session;
        });
    }

    /**
     * Mengambil aktivitas berdasarkan sesi ujian.
     */
    private function getActivities($students)
    {
        $sessionIds = $students
            ->pluck('id')
            ->filter()
            ->unique()
            ->values();

        if ($sessionIds->isEmpty()) {
            return collect();
        }

        return DB::table('exam_logs')
            ->leftJoin(
                'users',
                'exam_logs.user_id',
                '=',
                'users.id'
            )
            ->whereIn('exam_logs.exam_session_id', $sessionIds)
            ->select(
                'exam_logs.*',
                'users.name as actor_name'
            )
            ->orderByDesc('exam_logs.logged_at')
            ->limit(200)
            ->get();
    }

    /**
     * Membuat statistik peserta.
     */
    private function makeSummary($students): array
    {
        return [
            'total' => $students->count(),

            'not_started' => $students
                ->where('monitoring_status', 'not_started')
                ->count(),

            'in_progress' => $students
                ->where('monitoring_status', 'in_progress')
                ->count(),

            'finished' => $students
                ->where('monitoring_status', 'finished')
                ->count(),

            'locked' => $students
                ->where('monitoring_status', 'locked')
                ->count(),
        ];
    }

    /**
     * Detail satu jadwal ujian.
     *
     * Tetap dipertahankan untuk kompatibilitas
     * dengan halaman monitoring jadwal lama.
     */
    public function getScheduleDetail($scheduleId)
    {
        $schedule = ExamSchedule::query()
            ->with([
                'exam',
                'classRoom',
                'examRoom',
                'sessions' => function ($query) {
                    $query->with([
                        'student.user',
                        'answers',
                    ])->withCount('answers');
                },
            ])
            ->find($scheduleId);

        if (!$schedule) {
            return null;
        }

        $students = $this->getClassParticipants($schedule);

        $activities = $this->getActivities($students);

        $summary = $this->makeSummary($students);

        return [
            'schedule' => $schedule,
            'students' => $students,
            'participants' => $students->count(),
            'summary' => $summary,
            'activities' => $activities,
            'logs' => $activities,
        ];
    }

    /**
     * MONITORING BERDASARKAN RUANG FISIK DAN TANGGAL.
     *
     * Sumber penempatan ruangan:
     * - exam_room_students
     * - exam_room_id pada exam_timetables (data lama)
     * - exam_room_id pada exam_schedules (data lama)
     *
     * Mendukung jadwal impor dan jadwal manual guru.
     */
    public function getRoomDetail($roomId, $date = null)
    {
        $timezone = config('app.timezone', 'Asia/Jakarta');

        $date = $date
            ? Carbon::parse($date, $timezone)->toDateString()
            : Carbon::now($timezone)->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 1. AMBIL JADWAL IMPOR
        |--------------------------------------------------------------------------
        */

        $timetables = ExamTimetable::query()
            ->with([
                'subject',
                'classRoom',
                'examRoom',
                'examSchedule.exam.subject',
                'examSchedule.classRoom',
                'examSchedule.examRoom',
                'examSchedule.sessions.student.user',
                'examSchedule.sessions.answers',
            ])
            ->whereDate('exam_date', $date)
            ->where(function ($query) use ($roomId) {
                $query->where('exam_room_id', $roomId)

                    // Kompatibilitas jadwal lama.
                    ->orWhereHas('examSchedule', function ($scheduleQuery) use ($roomId) {
                        $scheduleQuery->where('exam_room_id', $roomId);
                    })

                    // Penempatan aktual melalui exam_room_students.
                    ->orWhereHas('examSchedule.roomAssignments', function ($assignmentQuery) use ($roomId) {
                        $assignmentQuery->where('exam_room_id', $roomId);
                    });
            })
            ->orderBy('start_time')
            ->orderBy('class_room_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. HELPER PEMBENTUK GROUP JADWAL
        |--------------------------------------------------------------------------
        */

        $makeLinkedGroup = function ($schedule, $timetable = null) use ($roomId) {
            $schedule->loadMissing([
                'exam',
                'exam.subject',
                'classRoom',
                'sessions.student.user',
                'sessions.answers',
            ]);

            $schedule->sessions->each(function ($session) {
                $session->answers_count =
                    $session->answers->count();
            });

            /*
             * Ambil siswa yang benar-benar ditempatkan
             * pada ruangan ini untuk jadwal tersebut.
             */
            $assignedStudentIds = DB::table('exam_room_students')
                ->where('exam_room_id', $roomId)
                ->where('exam_schedule_id', $schedule->id)
                ->pluck('student_id');

            /*
             * Batasi peserta berdasarkan penempatan ruangan.
             */
            $students = $this->getClassParticipants($schedule)
                ->whereIn('student_id', $assignedStudentIds)
                ->values();

            $activities = $this->getActivities($students);

            return [
                'timetable' => $timetable,
                'schedule' => $schedule,

                'subject' => $timetable
                    ? $timetable->subject
                    : ($schedule->exam->subject ?? null),

                'class_room' => $timetable
                    ? $timetable->classRoom
                    : $schedule->classRoom,

                'exam_name' => $schedule->exam->name
                    ?? ($timetable->subject->name ?? 'Ujian'),

                'class_name' => $timetable
                    ? ($timetable->classRoom->name ?? '-')
                    : ($schedule->classRoom->name ?? '-'),

                'start_time' => $timetable
                    ? $timetable->start_time
                    : $schedule->start_time,

                'end_time' => $timetable
                    ? $timetable->end_time
                    : $schedule->end_time,

                'students' => $students,
                'activities' => $activities,
                'summary' => $this->makeSummary($students),

                'is_linked' => true,

                'monitoring_status' => $this->getScheduleStatus($schedule),
            ];
        };

        /*
        |--------------------------------------------------------------------------
        | 3. BENTUK GROUP JADWAL IMPOR
        |--------------------------------------------------------------------------
        */

        $groups = $timetables->map(function ($timetable) use ($makeLinkedGroup) {
            $schedule = $timetable->examSchedule;

            /*
             * Jadwal impor yang belum terhubung dengan paket ujian
             * tetap ditampilkan sebagai informasi jadwal.
             */
            if (!$schedule) {
                return [
                    'timetable' => $timetable,
                    'schedule' => null,
                    'subject' => $timetable->subject,
                    'class_room' => $timetable->classRoom,

                    'exam_name' => $timetable->subject->name
                        ?? 'Ujian',

                    'class_name' => $timetable->classRoom->name
                        ?? '-',

                    'start_time' => $timetable->start_time,
                    'end_time' => $timetable->end_time,

                    'students' => collect(),
                    'activities' => collect(),

                    'summary' => [
                        'total' => 0,
                        'not_started' => 0,
                        'in_progress' => 0,
                        'finished' => 0,
                        'locked' => 0,
                    ],

                    'is_linked' => false,
                    'monitoring_status' => 'not_linked',
                ];
            }

            return $makeLinkedGroup($schedule, $timetable);
        });

        /*
        |--------------------------------------------------------------------------
        | 4. AMBIL JADWAL MANUAL GURU
        |--------------------------------------------------------------------------
        |
        | Jadwal manual tidak mempunyai record exam_timetables.
        | Ambil langsung dari exam_schedules berdasarkan
        | penempatan aktual di exam_room_students.
        |
        */

        $linkedScheduleIds = $timetables
            ->pluck('exam_schedule_id')
            ->filter()
            ->unique()
            ->values();

        $manualSchedules = ExamSchedule::query()
            ->with([
                'exam.subject',
                'classRoom',
                'sessions.student.user',
                'sessions.answers',
            ])
            ->whereDate('exam_date', $date)
            ->whereHas('roomAssignments', function ($query) use ($roomId) {
                $query->where('exam_room_id', $roomId);
            })
            ->when(
                $linkedScheduleIds->isNotEmpty(),
                function ($query) use ($linkedScheduleIds) {
                    $query->whereNotIn('id', $linkedScheduleIds);
                }
            )
            ->orderBy('start_time')
            ->orderBy('class_room_id')
            ->get();

        foreach ($manualSchedules as $schedule) {
            $groups->push(
                $makeLinkedGroup($schedule, null)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 5. URUTKAN GROUP BERDASARKAN WAKTU
        |--------------------------------------------------------------------------
        */

        $groups = $groups
            ->sortBy(function ($group) {
                return $group['start_time'] ?? '00:00:00';
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 6. GABUNGKAN PESERTA DAN AKTIVITAS
        |--------------------------------------------------------------------------
        */

        $allStudents = $groups
            ->flatMap(function ($group) {
                return $group['students'];
            })
            ->values();

        $allActivities = $groups
            ->flatMap(function ($group) {
                return $group['activities'];
            })
            ->sortByDesc('logged_at')
            ->take(200)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 7. RINGKASAN MONITORING RUANGAN
        |--------------------------------------------------------------------------
        */

        $summary = [
            'total_groups' => $groups->count(),

            'linked_groups' => $groups
                ->where('is_linked', true)
                ->count(),

            'unlinked_groups' => $groups
                ->where('is_linked', false)
                ->count(),

            'total_students' => $allStudents->count(),

            'not_started' => $allStudents
                ->where('monitoring_status', 'not_started')
                ->count(),

            'in_progress' => $allStudents
                ->where('monitoring_status', 'in_progress')
                ->count(),

            'finished' => $allStudents
                ->where('monitoring_status', 'finished')
                ->count(),

            'locked' => $allStudents
                ->where('monitoring_status', 'locked')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | 8. KEMBALIKAN DATA
        |--------------------------------------------------------------------------
        */

        return [
            'room_id' => (int) $roomId,
            'date' => $date,
            'groups' => $groups,
            'students' => $allStudents,
            'activities' => $allActivities,
            'summary' => $summary,
        ];
    }
}