<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamRoom;
use App\Models\ExamRoomMember;
use App\Models\ExamRoomStudent;
use App\Models\ExamSchedule;
use App\Models\ExamSession;
use App\Models\ExamTimetable;
use App\Models\Student;
use App\Services\ExamMonitoringService;
use App\Services\ExamRoomAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    protected ExamMonitoringService $monitoring;

    public function __construct(ExamMonitoringService $monitoring)
    {
        $this->monitoring = $monitoring;
    }

    /*
    |--------------------------------------------------------------------------
    | OTORISASI
    |--------------------------------------------------------------------------
    */

    private function authorizePengawas(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk Pengawas.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER KELAS DAN SISWA
    |--------------------------------------------------------------------------
    */

    private function normalizeClassName(?string $className): string
    {
        return strtoupper(
            preg_replace('/\s+/', '', trim($className ?? ''))
        );
    }

    private function getClassStudentIds(?string $className)
    {
        $normalized = $this->normalizeClassName($className);

        if ($normalized === '') {
            return collect();
        }

        return Student::query()
            ->whereRaw(
                "UPPER(REPLACE(class_name, ' ', '')) = ?",
                [$normalized]
            )
            ->pluck('id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER JADWAL DAN KAPASITAS
    |--------------------------------------------------------------------------
    */

    private function getOverlappingSchedules(ExamSchedule $schedule)
    {
        return ExamSchedule::query()
            ->whereDate('exam_date', $schedule->exam_date)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->where('start_time', '<', $schedule->end_time)
            ->where('end_time', '>', $schedule->start_time)
            ->orderBy('start_time')
            ->get();
    }

    private function getOccupiedStudentCount(
        int $roomId,
        ExamSchedule $schedule
    ): int {
        $scheduleIds = $this->getOverlappingSchedules($schedule)
            ->pluck('id');

        if ($scheduleIds->isEmpty()) {
            return 0;
        }

        return ExamRoomStudent::query()
            ->where('exam_room_id', $roomId)
            ->whereIn('exam_schedule_id', $scheduleIds)
            ->distinct()
            ->count('student_id');
    }

    /**
     * Menghitung kapasitas maksimum berdasarkan penempatan aktual.
     */
    private function getMaximumConcurrentOccupancy(int $roomId): int
    {
        $schedules = ExamSchedule::query()
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->whereHas('roomAssignments', function ($query) use ($roomId) {
                $query->where('exam_room_id', $roomId);
            })
            ->get();

        $maximum = 0;

        foreach ($schedules as $schedule) {
            $maximum = max(
                $maximum,
                $this->getOccupiedStudentCount($roomId, $schedule)
            );
        }

        return $maximum;
    }

    /**
     * Mengambil jadwal yang benar-benar memiliki peserta di ruangan ini.
     */
    private function getRoomSchedules(int $roomId)
    {
        return ExamSchedule::with([
            'exam',
            'classRoom',
            'examRoom',
            'roomAssignments.student.user',
        ])
            ->whereHas('roomAssignments', function ($query) use ($roomId) {
                $query->where('exam_room_id', $roomId);
            })
            ->orderByDesc('exam_date')
            ->orderBy('start_time')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR RUANG DAN JADWAL IMPOR + MANUAL GURU
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizePengawas();

        $timezone = config('app.timezone', 'Asia/Jakarta');
        $today = Carbon::now($timezone)->toDateString();

        /*
        |--------------------------------------------------------------------------
        | JADWAL IMPOR
        |--------------------------------------------------------------------------
        */

        $schedules = ExamTimetable::with([
            'subject',
            'classRoom',
            'examRoom',
            'examSchedule.exam.subject',
            'examSchedule.classRoom',
            'examSchedule.examRoom',
            'examSchedule.roomAssignments.student.user',
        ])
            ->orderBy('exam_date')
            ->orderBy('start_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | IDENTIFIKASI JADWAL IMPOR YANG SUDAH TERHUBUNG
        |--------------------------------------------------------------------------
        */

        $linkedScheduleIds = $schedules
            ->pluck('exam_schedule_id')
            ->filter()
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | JADWAL MANUAL GURU
        |--------------------------------------------------------------------------
        | Jadwal yang dibuat Guru melalui form manual tersimpan langsung
        | di tabel exam_schedules.
        |
        | Jadwal yang sudah terhubung dengan exam_timetables tidak
        | ditampilkan kembali di bagian jadwal manual agar tidak duplikat.
        */

        $manualSchedules = ExamSchedule::with([
            'exam.subject',
            'classRoom',
            'examRoom',
            'roomAssignments.student.user',
        ])
            ->when(
                $linkedScheduleIds->isNotEmpty(),
                function ($query) use ($linkedScheduleIds) {
                    $query->whereNotIn('id', $linkedScheduleIds);
                }
            )
            ->orderBy('exam_date')
            ->orderBy('start_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TANGGAL YANG DIPILIH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date')) {
            $request->validate([
                'date' => ['required', 'date_format:Y-m-d'],
            ]);

            $selectedDate = $request->input('date');
        } else {
            $allScheduleDates = $schedules
                ->pluck('exam_date')
                ->concat($manualSchedules->pluck('exam_date'))
                ->filter()
                ->map(function ($date) {
                    return Carbon::parse($date)->toDateString();
                })
                ->unique()
                ->sort()
                ->values();

            $nearestDate = $allScheduleDates->first(function ($date) use ($today) {
                return $date >= $today;
            });

            $selectedDate = $nearestDate ?: $today;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA RUANG UJIAN
        |--------------------------------------------------------------------------
        */

        $rooms = ExamRoom::withCount([
            'members as student_assignments_count',
        ])
            ->with('members')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | PAKET UJIAN YANG TERSEDIA
        |--------------------------------------------------------------------------
        */

        $availableExams = Exam::with('subject')
            ->whereIn('status', ['published', 'active'])
            ->orderBy('title')
            ->get();

        $additionalExamIds = $schedules
            ->pluck('examSchedule.exam_id')
            ->merge($manualSchedules->pluck('exam_id'))
            ->filter()
            ->unique()
            ->values();

        if ($additionalExamIds->isNotEmpty()) {
            $existingIds = $availableExams->pluck('id');

            $additionalExams = Exam::with('subject')
                ->whereIn('id', $additionalExamIds)
                ->whereNotIn('id', $existingIds)
                ->orderBy('title')
                ->get();

            $availableExams = $availableExams
                ->concat($additionalExams)
                ->unique('id')
                ->values();
        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE BLADE
        |--------------------------------------------------------------------------
        */

        return view('pengawas.rooms.index', compact(
            'schedules',
            'manualSchedules',
            'rooms',
            'availableExams',
            'selectedDate'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHUBUNGKAN JADWAL IMPOR DENGAN PAKET UJIAN
    |--------------------------------------------------------------------------
    */

    public function addGroup(
        Request $request,
        $roomId,
        ExamRoomAssignmentService $assignmentService
    ) {
        $this->authorizePengawas();

        $validated = $request->validate([
            'timetable_id' => [
                'required',
                'integer',
                'exists:exam_timetables,id',
            ],
            'exam_id' => [
                'required',
                'integer',
                'exists:exams,id',
            ],
        ], [
            'timetable_id.required' => 'Pilih jadwal impor terlebih dahulu.',
            'timetable_id.exists' => 'Jadwal impor tidak ditemukan.',
            'exam_id.required' => 'Pilih paket ujian terlebih dahulu.',
            'exam_id.exists' => 'Paket ujian tidak ditemukan.',
        ]);

        /*
         * ID ruangan dari URL hanya menjadi konteks halaman.
         * Tidak digunakan untuk membatasi penempatan siswa.
         *
         * Penempatan siswa ditentukan oleh exam_room_members.
         */
        ExamRoom::findOrFail($roomId);

        $createdAssignments = 0;

        DB::transaction(function () use (
            $validated,
            $assignmentService,
            &$createdAssignments
        ) {
            $timetable = ExamTimetable::with([
                'subject',
                'classRoom',
                'examSchedule',
            ])
                ->whereKey($validated['timetable_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $exam = Exam::whereKey($validated['exam_id'])
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Validasi mata pelajaran.
             */
            if ((int) $exam->subject_id !== (int) $timetable->subject_id) {
                throw ValidationException::withMessages([
                    'exam_id' => 'Paket ujian tidak sesuai dengan mata pelajaran pada jadwal impor.',
                ]);
            }

            /*
             * Validasi status paket ujian.
             */
            if (!in_array($exam->status, ['published', 'active'], true)) {
                throw ValidationException::withMessages([
                    'exam_id' => 'Paket ujian belum dipublikasikan atau tidak aktif.',
                ]);
            }

            /*
             * Validasi kelas dan tanggal.
             */
            if (
                !$timetable->class_room_id ||
                !$timetable->classRoom ||
                !$timetable->exam_date
            ) {
                throw ValidationException::withMessages([
                    'timetable_id' => 'Jadwal impor belum memiliki kelas atau tanggal yang valid.',
                ]);
            }

            /*
             * Validasi waktu.
             */
            if (
                !$timetable->start_time ||
                !$timetable->end_time ||
                $timetable->start_time >= $timetable->end_time
            ) {
                throw ValidationException::withMessages([
                    'timetable_id' => 'Waktu mulai dan selesai pada jadwal impor tidak valid.',
                ]);
            }

            $schedule = $timetable->examSchedule;

            /*
             * Jika jadwal ujian sudah pernah dibuat,
             * gunakan jadwal tersebut.
             */
            if ($schedule) {
                if ((int) $schedule->exam_id !== (int) $exam->id) {
                    throw ValidationException::withMessages([
                        'exam_id' => 'Jadwal ini sudah terhubung dengan paket ujian lain.',
                    ]);
                }

                if (
                    (int) $schedule->class_room_id !==
                    (int) $timetable->class_room_id
                ) {
                    throw ValidationException::withMessages([
                        'timetable_id' => 'Kelas pada jadwal yang sudah terhubung berbeda dengan jadwal impor.',
                    ]);
                }

                if (in_array($schedule->status, ['finished', 'cancelled'], true)) {
                    throw ValidationException::withMessages([
                        'timetable_id' => 'Jadwal yang sudah selesai atau dibatalkan tidak dapat disinkronkan.',
                    ]);
                }

                $hasSessions = ExamSession::where(
                    'exam_schedule_id',
                    $schedule->id
                )->exists();

                /*
                 * Jika sudah ada sesi ujian, jangan mengubah waktu.
                 */
                if ($hasSessions) {
                    $sameDate = Carbon::parse($schedule->exam_date)->toDateString()
                        === Carbon::parse($timetable->exam_date)->toDateString();

                    $sameStart = substr((string) $schedule->start_time, 0, 8)
                        === substr((string) $timetable->start_time, 0, 8);

                    $sameEnd = substr((string) $schedule->end_time, 0, 8)
                        === substr((string) $timetable->end_time, 0, 8);

                    if (!$sameDate || !$sameStart || !$sameEnd) {
                        throw ValidationException::withMessages([
                            'timetable_id' => 'Jadwal sudah memiliki sesi ujian. Tanggal atau waktunya tidak dapat diubah melalui sinkronisasi.',
                        ]);
                    }
                } else {
                    $schedule->update([
                        'exam_date' => $timetable->exam_date,
                        'start_time' => $timetable->start_time,
                        'end_time' => $timetable->end_time,
                        'token' => $timetable->token,
                        'token_required' => (bool) $timetable->token_required,
                        'notes' => $timetable->notes,
                        'exam_room_id' => null,
                    ]);
                }
            } else {
                /*
                 * Buat jadwal ujian baru.
                 */
                $schedule = ExamSchedule::create([
                    'exam_id' => $exam->id,
                    'class_room_id' => $timetable->class_room_id,
                    'exam_room_id' => null,
                    'exam_date' => $timetable->exam_date,
                    'start_time' => $timetable->start_time,
                    'end_time' => $timetable->end_time,
                    'token' => $timetable->token,
                    'token_required' => (bool) $timetable->token_required,
                    'status' => 'scheduled',
                    'notes' => $timetable->notes,
                ]);
            }

            /*
             * Hubungkan jadwal impor dengan jadwal ujian.
             */
            $timetable->update([
                'exam_schedule_id' => $schedule->id,
                'exam_room_id' => null,
            ]);

            /*
             * Sinkronisasi otomatis berdasarkan ruangan permanen.
             */
            $createdAssignments = $assignmentService->synchronize($schedule);
        });

        $timetable = ExamTimetable::findOrFail(
            $validated['timetable_id']
        );

        return redirect()
            ->route('pengawas.rooms.index', [
                'date' => Carbon::parse($timetable->exam_date)->format('Y-m-d'),
            ])
            ->with(
                'success',
                "Jadwal berhasil dihubungkan. {$createdAssignments} penempatan siswa berhasil dibuat otomatis berdasarkan ruangan permanen."
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI PESERTA JADWAL MANUAL GURU
    |--------------------------------------------------------------------------
    */

    public function synchronizeSchedule(
        $id,
        ExamRoomAssignmentService $assignmentService
    ) {
        $this->authorizePengawas();

        $createdAssignments = DB::transaction(function () use (
            $id,
            $assignmentService
        ) {
            $schedule = ExamSchedule::with('classRoom')
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Pastikan jadwal bukan jadwal impor.
             * Jadwal impor menggunakan proses addGroup().
             */
            $isImported = ExamTimetable::where(
                'exam_schedule_id',
                $schedule->id
            )->exists();

            if ($isImported) {
                throw ValidationException::withMessages([
                    'schedule' => 'Jadwal ini berasal dari jadwal impor. Gunakan proses sinkronisasi jadwal impor.',
                ]);
            }

            /*
             * Gunakan service sinkronisasi yang sama.
             */
            return $assignmentService->synchronize($schedule);
        });

        $schedule = ExamSchedule::findOrFail($id);

        return redirect()
            ->route('pengawas.rooms.index', [
                'date' => Carbon::parse($schedule->exam_date)
                    ->toDateString(),
            ])
            ->with(
                'success',
                "Sinkronisasi berhasil. {$createdAssignments} penempatan siswa baru berhasil dibuat berdasarkan ruangan permanen."
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD RUANG
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->authorizePengawas();

        return view('pengawas.rooms.create');
    }

    public function store(Request $request)
    {
        $this->authorizePengawas();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama ruang wajib diisi.',
            'capacity.required' => 'Kapasitas ruang wajib diisi.',
            'capacity.min' => 'Kapasitas minimal 1 siswa.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        ExamRoom::create($validated);

        return redirect()
            ->route('pengawas.rooms.index')
            ->with('success', 'Ruang ujian berhasil dibuat.');
    }

    public function edit($id)
    {
        $this->authorizePengawas();

        $room = ExamRoom::findOrFail($id);

        return view('pengawas.rooms.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizePengawas();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request, $id) {
            $room = ExamRoom::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $maximumOccupancy = $this->getMaximumConcurrentOccupancy(
                (int) $room->id
            );

            $permanentMemberCount = ExamRoomMember::where(
                'exam_room_id',
                $room->id
            )->count();

            $minimumCapacity = max(
                $maximumOccupancy,
                $permanentMemberCount
            );

            if ((int) $validated['capacity'] < $minimumCapacity) {
                throw ValidationException::withMessages([
                    'capacity' => "Kapasitas tidak boleh lebih kecil dari {$minimumCapacity} siswa. Periksa penempatan ujian dan jumlah anggota permanen ruangan.",
                ]);
            }

            $validated['is_active'] = $request->boolean('is_active');

            $room->update($validated);
        });

        return redirect()
            ->route('pengawas.rooms.index')
            ->with('success', 'Data ruang ujian berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN RUANG
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->authorizePengawas();

        DB::transaction(function () use ($id) {
            $room = ExamRoom::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $scheduleIds = ExamSchedule::where(
                'exam_room_id',
                $room->id
            )->pluck('id');

            $assignmentScheduleIds = ExamRoomStudent::where(
                'exam_room_id',
                $room->id
            )->pluck('exam_schedule_id');

            $scheduleIds = $scheduleIds
                ->merge($assignmentScheduleIds)
                ->unique()
                ->values();

            if ($scheduleIds->isNotEmpty()) {
                $activeSession = ExamSession::whereIn(
                    'exam_schedule_id',
                    $scheduleIds
                )
                    ->where('status', 'in_progress')
                    ->exists();

                if ($activeSession) {
                    throw ValidationException::withMessages([
                        'room' => 'Ruang tidak dapat dinonaktifkan karena masih ada siswa yang sedang mengerjakan ujian.',
                    ]);
                }
            }

            $room->update([
                'is_active' => false,
            ]);
        });

        return redirect()
            ->route('pengawas.rooms.index')
            ->with(
                'success',
                'Ruang berhasil dinonaktifkan. Data ruang, jadwal, dan riwayat ujian tetap tersimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | KELOLA PENEMPATAN SISWA PER RUANGAN
    |--------------------------------------------------------------------------
    */

    public function manage(Request $request, $id)
    {
        $this->authorizePengawas();

        $room = ExamRoom::findOrFail($id);
        $schedules = $this->getRoomSchedules((int) $room->id);

        $request->validate([
            'schedule_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $scheduleId = $request->input('schedule_id');
        $selectedDate = $request->input('date');

        $selectedSchedule = null;

        if ($scheduleId) {
            $selectedSchedule = $schedules->firstWhere('id', (int) $scheduleId);

            abort_if(
                !$selectedSchedule,
                404,
                'Jadwal tidak ditemukan pada ruangan ini.'
            );

            $selectedDate = Carbon::parse(
                $selectedSchedule->exam_date
            )->toDateString();
        }

        if (!$selectedSchedule && $selectedDate) {
            $selectedSchedule = $schedules->first(function ($schedule) use ($selectedDate) {
                return Carbon::parse($schedule->exam_date)->toDateString() === $selectedDate
                    && in_array($schedule->status, ['scheduled', 'ongoing'], true);
            });

            if (!$selectedSchedule) {
                $selectedSchedule = $schedules->first(function ($schedule) use ($selectedDate) {
                    return Carbon::parse($schedule->exam_date)->toDateString() === $selectedDate;
                });
            }
        }

        if (!$selectedDate && $selectedSchedule) {
            $selectedDate = Carbon::parse(
                $selectedSchedule->exam_date
            )->toDateString();
        }

        $assignments = collect();
        $students = collect();

        $roomStudentCount = 0;
        $remainingCapacity = (int) $room->capacity;
        $occupied = 0;

        if ($selectedDate) {
            $assignments = ExamRoomStudent::with([
                'student.user',
                'assignedBy',
                'schedule.exam',
                'schedule.classRoom',
            ])
                ->where('exam_room_id', $room->id)
                ->whereHas('schedule', function ($query) use ($selectedDate) {
                    $query->whereDate('exam_date', $selectedDate);
                })
                ->orderBy('exam_schedule_id')
                ->orderBy('id')
                ->get();

            $roomStudentCount = $assignments->count();
        }

        if ($selectedSchedule) {
            $occupied = $this->getOccupiedStudentCount(
                (int) $room->id,
                $selectedSchedule
            );

            $remainingCapacity = max(
                0,
                (int) $room->capacity - $occupied
            );

            $overlappingScheduleIds = $this
                ->getOverlappingSchedules($selectedSchedule)
                ->pluck('id');

            $assignedStudentIds = ExamRoomStudent::query()
                ->where('exam_room_id', $room->id)
                ->whereIn('exam_schedule_id', $overlappingScheduleIds)
                ->select('student_id');

            $className = $this->normalizeClassName(
                $selectedSchedule->classRoom->name ?? ''
            );

            $search = trim((string) $request->input('search'));

            $permanentStudentIds = ExamRoomMember::query()
                ->where('exam_room_id', $room->id)
                ->whereHas('student', function ($query) use ($className) {
                    $query->whereRaw(
                        "UPPER(REPLACE(class_name, ' ', '')) = ?",
                        [$className]
                    );
                })
                ->select('student_id');

            $students = Student::with('user')
                ->whereIn('id', $permanentStudentIds)
                ->whereNotIn('id', $assignedStudentIds)
                ->whereRaw(
                    "UPPER(REPLACE(class_name, ' ', '')) = ?",
                    [$className]
                )
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery
                            ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('nipd', 'like', "%{$search}%")
                            ->orWhere('class_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhere('username', 'like', "%{$search}%");
                            });
                    });
                })
                ->orderBy('full_name')
                ->paginate(20)
                ->withQueryString();
        }

        $permanentMemberCount = ExamRoomMember::where(
            'exam_room_id',
            $room->id
        )->count();

        return view('pengawas.rooms.manage', compact(
            'room',
            'schedules',
            'selectedSchedule',
            'selectedDate',
            'students',
            'assignments',
            'roomStudentCount',
            'remainingCapacity',
            'occupied',
            'permanentMemberCount'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | MENEMPATKAN SISWA KE RUANGAN
    |--------------------------------------------------------------------------
    */

    public function assignStudent(Request $request, $roomId)
    {
        $this->authorizePengawas();

        $validated = $request->validate([
            'exam_schedule_id' => [
                'required',
                'integer',
                'exists:exam_schedules,id',
            ],
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],
        ], [
            'exam_schedule_id.required' => 'Pilih jadwal ujian terlebih dahulu.',
            'exam_schedule_id.exists' => 'Jadwal ujian tidak ditemukan.',
            'student_id.required' => 'Pilih siswa yang akan ditempatkan.',
            'student_id.exists' => 'Data siswa tidak ditemukan.',
        ]);

        DB::transaction(function () use ($validated, $roomId) {
            $room = ExamRoom::whereKey($roomId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$room->is_active) {
                throw ValidationException::withMessages([
                    'student_id' => 'Ruang ini sedang tidak aktif.',
                ]);
            }

            $schedule = ExamSchedule::with('classRoom')
                ->whereKey($validated['exam_schedule_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($schedule->status, ['scheduled', 'ongoing'], true)) {
                throw ValidationException::withMessages([
                    'exam_schedule_id' => 'Penempatan siswa hanya dapat dilakukan pada jadwal aktif atau yang akan berlangsung.',
                ]);
            }

            if (!$schedule->classRoom) {
                throw ValidationException::withMessages([
                    'exam_schedule_id' => 'Kelas pada jadwal ujian tidak ditemukan.',
                ]);
            }

            $student = Student::findOrFail($validated['student_id']);

            $studentClass = $this->normalizeClassName(
                $student->class_name
            );

            $scheduleClass = $this->normalizeClassName(
                $schedule->classRoom->name ?? ''
            );

            if ($studentClass === '' || $studentClass !== $scheduleClass) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa tidak berasal dari kelas yang sesuai dengan jadwal ujian ini.',
                ]);
            }

            $permanentMembership = ExamRoomMember::where(
                'student_id',
                $student->id
            )->first();

            if (
                !$permanentMembership ||
                (int) $permanentMembership->exam_room_id !== (int) $room->id
            ) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa hanya dapat ditempatkan di ruangan permanennya.',
                ]);
            }

            $alreadyAssigned = ExamRoomStudent::where(
                'exam_schedule_id',
                $schedule->id
            )
                ->where('student_id', $student->id)
                ->exists();

            if ($alreadyAssigned) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa sudah ditempatkan pada jadwal ini.',
                ]);
            }

            $overlappingScheduleIds = $this
                ->getOverlappingSchedules($schedule)
                ->pluck('id');

            $assignedInOverlappingSchedule = ExamRoomStudent::query()
                ->whereIn('exam_schedule_id', $overlappingScheduleIds)
                ->where('student_id', $student->id)
                ->exists();

            if ($assignedInOverlappingSchedule) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa ini sudah ditempatkan pada jadwal lain yang waktunya bersamaan.',
                ]);
            }

            $occupied = $this->getOccupiedStudentCount(
                (int) $room->id,
                $schedule
            );

            if ($occupied >= (int) $room->capacity) {
                throw ValidationException::withMessages([
                    'student_id' => "Kapasitas ruang sudah penuh. Maksimal {$room->capacity} siswa dapat ditempatkan pada waktu yang bersamaan.",
                ]);
            }

            ExamRoomStudent::create([
                'exam_schedule_id' => $schedule->id,
                'exam_room_id' => $room->id,
                'student_id' => $student->id,
                'assigned_by' => Auth::id(),
            ]);
        });

        $savedSchedule = ExamSchedule::findOrFail(
            $validated['exam_schedule_id']
        );

        return redirect()
            ->route('pengawas.rooms.manage', [
                'id' => $roomId,
                'schedule_id' => $savedSchedule->id,
                'date' => Carbon::parse($savedSchedule->exam_date)->toDateString(),
            ])
            ->with('success', 'Siswa berhasil ditempatkan ke ruang ujian.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENGELUARKAN SISWA DARI PENEMPATAN
    |--------------------------------------------------------------------------
    */

    public function removeStudent($roomId, $assignmentId)
    {
        $this->authorizePengawas();

        $scheduleId = null;
        $selectedDate = request('date');

        DB::transaction(function () use (
            $roomId,
            $assignmentId,
            &$scheduleId,
            &$selectedDate
        ) {
            $room = ExamRoom::whereKey($roomId)
                ->lockForUpdate()
                ->firstOrFail();

            $assignment = ExamRoomStudent::with('schedule')
                ->where('exam_room_id', $room->id)
                ->lockForUpdate()
                ->findOrFail($assignmentId);

            $scheduleId = $assignment->exam_schedule_id;

            if ($assignment->schedule) {
                $selectedDate = Carbon::parse(
                    $assignment->schedule->exam_date
                )->toDateString();
            }

            $activeSession = ExamSession::where(
                'exam_schedule_id',
                $assignment->exam_schedule_id
            )
                ->where('student_id', $assignment->student_id)
                ->where('status', 'in_progress')
                ->exists();

            if ($activeSession) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa tidak dapat dikeluarkan karena masih sedang mengerjakan ujian.',
                ]);
            }

            $assignment->delete();
        });

        return redirect()
            ->route('pengawas.rooms.manage', [
                'id' => $roomId,
                'schedule_id' => $scheduleId,
                'date' => $selectedDate,
            ])
            ->with('success', 'Penempatan siswa berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | MONITORING RUANG FISIK
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, $id)
    {
        $this->authorizePengawas();

        $room = ExamRoom::findOrFail($id);

        $timezone = config('app.timezone', 'Asia/Jakarta');

        if ($request->filled('date')) {
            $request->validate([
                'date' => ['required', 'date_format:Y-m-d'],
            ]);

            $date = $request->input('date');
        } else {
            $date = Carbon::now($timezone)->toDateString();
        }

        /*
         * Anggota permanen ruangan.
         * Data ini menjadi sumber utama daftar siswa dan denah kursi.
         */
        $permanentMembers = ExamRoomMember::with([
            'student.user',
        ])
            ->where('exam_room_id', $room->id)
            ->whereHas('student')
            ->get()
            ->sortBy(function ($member) {
                return data_get($member, 'student.full_name', '');
            })
            ->values();

        /*
         * Monitoring berdasarkan jadwal tetap dipertahankan.
         */
        $monitoring = $this->monitoring->getRoomDetail(
            (int) $room->id,
            $date
        );

        return view('pengawas.rooms.show', [
            'room' => $room,
            'monitoring' => $monitoring,
            'selectedDate' => $date,
            'permanentMembers' => $permanentMembers,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MONITORING SATU JADWAL
    |--------------------------------------------------------------------------
    */

    public function showSchedule($id)
    {
        $this->authorizePengawas();

        $schedule = $this->monitoring->getScheduleDetail($id);

        abort_if(
            !$schedule,
            404,
            'Jadwal ujian tidak ditemukan.'
        );

        return view('pengawas.rooms.show-schedule', [
            'schedule' => $schedule,
        ]);
    }
}