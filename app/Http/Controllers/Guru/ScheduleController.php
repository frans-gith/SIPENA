<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA GURU
    |--------------------------------------------------------------------------
    */

    private function getTeacher()
    {
        return Teacher::where('user_id', Auth::id())->first();
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER PAKET UJIAN MILIK / MATA PELAJARAN GURU
    |--------------------------------------------------------------------------
    */

    private function applyTeacherExamFilter($query, $teacher)
    {
        return $query->where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)
                ->orWhereExists(function ($mapping) use ($teacher) {
                    $mapping->selectRaw('1')
                        ->from('teacher_subject')
                        ->whereColumn(
                            'teacher_subject.subject_id',
                            'exams.subject_id'
                        )
                        ->where('teacher_subject.teacher_id', $teacher->id);
                });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CARI JADWAL MANUAL MILIK GURU
    |--------------------------------------------------------------------------
    */

    private function findTeacherSchedule($id, $teacher)
    {
        return ExamSchedule::with([
                'exam.subject',
                'classRoom',
                'examRoom'
            ])
            ->where('id', $id)
            ->whereHas('exam', function ($query) use ($teacher) {
                $this->applyTeacherExamFilter($query, $teacher);
            })
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | CARI JADWAL IMPOR MILIK GURU
    |--------------------------------------------------------------------------
    */

    private function findTeacherImportedSchedule($id, $teacher)
    {
        return DB::table('exam_timetables')
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'exam_timetables.subject_id'
            )
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'exam_timetables.class_room_id'
            )
            ->leftJoin(
                'exam_schedules',
                'exam_schedules.id',
                '=',
                'exam_timetables.exam_schedule_id'
            )
            ->where('exam_timetables.id', $id)
            ->whereExists(function ($query) use ($teacher) {
                $query->selectRaw('1')
                    ->from('teacher_subject')
                    ->whereColumn(
                        'teacher_subject.subject_id',
                        'exam_timetables.subject_id'
                    )
                    ->where('teacher_subject.teacher_id', $teacher->id);
            })
            ->select(
                'exam_timetables.*',
                'subjects.name as subject_name',
                'class_rooms.name as class_name',
                'class_rooms.academic_year_id',
                'exam_schedules.status as schedule_status',
                'exam_schedules.exam_id as linked_exam_id'
            )
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | NAMA HARI DALAM BAHASA INDONESIA
    |--------------------------------------------------------------------------
    */

    private function dayName($date)
    {
        $days = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        return $days[Carbon::parse($date)->format('l')];
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR JADWAL GURU
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | JADWAL IMPOR
        |--------------------------------------------------------------------------
        */

        $importedSchedules = DB::table('exam_timetables')
            ->join(
                'subjects',
                'subjects.id',
                '=',
                'exam_timetables.subject_id'
            )
            ->join(
                'class_rooms',
                'class_rooms.id',
                '=',
                'exam_timetables.class_room_id'
            )
            ->leftJoin(
                'exam_schedules',
                'exam_schedules.id',
                '=',
                'exam_timetables.exam_schedule_id'
            )
            ->whereExists(function ($query) use ($teacher) {
                $query->selectRaw('1')
                    ->from('teacher_subject')
                    ->whereColumn(
                        'teacher_subject.subject_id',
                        'exam_timetables.subject_id'
                    )
                    ->where('teacher_subject.teacher_id', $teacher->id);
            })
            ->select(
                'exam_timetables.*',
                'subjects.name as subject_name',
                'class_rooms.name as class_name',
                'exam_schedules.status as schedule_status',
                'exam_schedules.exam_id as linked_exam_id'
            )
            ->orderBy('exam_timetables.exam_date')
            ->orderBy('exam_timetables.start_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | JADWAL MANUAL
        |--------------------------------------------------------------------------
        |
        | Mengambil seluruh jadwal manual berdasarkan:
        | 1. Paket ujian yang dimiliki Guru.
        | 2. Mata pelajaran yang diampu Guru.
        |
        | Jadwal yang sudah terhubung dengan exam_timetables
        | tidak dimasukkan ke daftar jadwal manual.
        |
        | Tidak menggunakan filter tanggal sehingga jadwal lama,
        | hari ini, maupun jadwal mendatang tetap ditampilkan.
        */

        $manualSchedules = ExamSchedule::with([
                'exam.subject',
                'classRoom',
                'examRoom',
            ])
            ->whereHas('exam', function ($query) use ($teacher) {
                $query->where(function ($examQuery) use ($teacher) {

                    // Paket ujian yang dimiliki Guru.
                    $examQuery->where(
                        'exams.teacher_id',
                        $teacher->id
                    )

                    // Paket ujian dari mata pelajaran yang diampu Guru.
                    ->orWhereIn(
                        'exams.subject_id',
                        function ($subjectQuery) use ($teacher) {
                            $subjectQuery
                                ->select('subject_id')
                                ->from('teacher_subject')
                                ->where(
                                    'teacher_id',
                                    $teacher->id
                                );
                        }
                    );
                });
            })

            // Pisahkan jadwal manual dari jadwal impor yang sudah terhubung.
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('exam_timetables')
                    ->whereColumn(
                        'exam_timetables.exam_schedule_id',
                        'exam_schedules.id'
                    );
            })

            ->orderByDesc('exam_date')
            ->orderByDesc('start_time')
            ->get();

        return view(
            'guru.schedules.index',
            compact(
                'importedSchedules',
                'manualSchedules'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR: DETAIL
    |--------------------------------------------------------------------------
    */

    public function importedShow($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherImportedSchedule(
            $id,
            $teacher
        );

        $linkedSchedule = null;

        if ($schedule->exam_schedule_id) {
            $linkedSchedule = ExamSchedule::with([
                    'exam.subject',
                    'classRoom',
                    'examRoom'
                ])
                ->find($schedule->exam_schedule_id);
        }

        $exams = $this->applyTeacherExamFilter(
            Exam::with('subject')
                ->where('subject_id', $schedule->subject_id),
            $teacher
        )
            ->whereIn('status', ['published', 'ongoing'])
            ->where('academic_year_id', $schedule->academic_year_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'guru.schedules.imported-show',
            compact('schedule', 'linkedSchedule', 'exams')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR: HALAMAN KELOLA TOKEN
    |--------------------------------------------------------------------------
    */

    public function importedToken($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherImportedSchedule(
            $id,
            $teacher
        );

        $linkedSchedule = null;

        if ($schedule->exam_schedule_id) {
            $linkedSchedule = ExamSchedule::with([
                    'exam.subject',
                    'classRoom',
                    'examRoom'
                ])
                ->find($schedule->exam_schedule_id);
        }

        $exams = $this->applyTeacherExamFilter(
            Exam::with('subject')
                ->where('subject_id', $schedule->subject_id),
            $teacher
        )
            ->whereIn('status', ['published', 'ongoing'])
            ->where('academic_year_id', $schedule->academic_year_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'guru.schedules.imported-token',
            compact('schedule', 'linkedSchedule', 'exams')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR: FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function importedEdit($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherImportedSchedule(
            $id,
            $teacher
        );

        $classes = ClassRoom::where(
                'academic_year_id',
                $schedule->academic_year_id
            )
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $examRooms = DB::table('exam_rooms')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view(
            'guru.schedules.imported-edit',
            compact('schedule', 'classes', 'examRooms')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR: SIMPAN EDIT
    |--------------------------------------------------------------------------
    */

    public function importedUpdate(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherImportedSchedule(
            $id,
            $teacher
        );

        $validated = $request->validate([
            'class_room_id' => 'required|integer|exists:class_rooms,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'exam_room_id' => 'nullable|integer|exists:exam_rooms,id',
            'notes' => 'nullable|string|max:2000',
        ], [
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $classRoom = ClassRoom::findOrFail(
            $validated['class_room_id']
        );

        if (
            (int) $classRoom->academic_year_id !==
            (int) $schedule->academic_year_id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_room_id' =>
                        'Kelas harus berasal dari tahun ajaran yang sama.',
                ]);
        }

        if (!empty($validated['exam_room_id'])) {
            $activeRoom = DB::table('exam_rooms')
                ->where('id', $validated['exam_room_id'])
                ->where('is_active', 1)
                ->exists();

            if (!$activeRoom) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'exam_room_id' => 'Ruang ujian tidak aktif.',
                    ]);
            }
        }

        DB::transaction(function () use ($schedule, $validated) {

            $data = [
                'class_room_id' => $validated['class_room_id'],
                'exam_date' => $validated['exam_date'],
                'day_name' => $this->dayName(
                    $validated['exam_date']
                ),
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'exam_room_id' => $validated['exam_room_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'updated_at' => now(),
            ];

            DB::table('exam_timetables')
                ->where('id', $schedule->id)
                ->update($data);

            if ($schedule->exam_schedule_id) {
                ExamSchedule::where(
                    'id',
                    $schedule->exam_schedule_id
                )->update([
                    'class_room_id' => $validated['class_room_id'],
                    'exam_date' => $validated['exam_date'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                    'exam_room_id' => $validated['exam_room_id'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('guru.schedules.imported.show', $id)
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR: GENERATE / GANTI TOKEN
    |--------------------------------------------------------------------------
    */

    public function generateImportedToken(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherImportedSchedule(
            $id,
            $teacher
        );

        $validated = $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
            'token' => 'nullable|alpha_num|min:4|max:20',
            'token_required' => 'required|boolean',
        ], [
            'exam_id.required' => 'Paket ujian wajib dipilih.',
            'token.alpha_num' =>
                'Token hanya boleh berisi huruf dan angka.',
        ]);

        $exam = Exam::where('id', $validated['exam_id'])
            ->where('subject_id', $schedule->subject_id)
            ->whereIn('status', ['published', 'ongoing'])
            ->where(
                'academic_year_id',
                $schedule->academic_year_id
            )
            ->firstOrFail();

        $this->applyTeacherExamFilter(
            Exam::where('id', $exam->id),
            $teacher
        )->firstOrFail();

        $classRoom = ClassRoom::findOrFail(
            $schedule->class_room_id
        );

        if (
            (int) $classRoom->academic_year_id !==
            (int) $exam->academic_year_id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'exam_id' =>
                        'Tahun ajaran paket ujian tidak sesuai dengan kelas pada jadwal.',
                ]);
        }

        $tokenRequired = (bool) $validated['token_required'];

        $token = $validated['token'] ?? null;

        if ($tokenRequired && !$token) {
            $token = Str::upper(Str::random(6));
        }

        if (!$tokenRequired) {
            $token = null;
        }

        DB::transaction(function () use (
            $schedule,
            $exam,
            $tokenRequired,
            $token
        ) {

            $timetable = DB::table('exam_timetables')
                ->where('id', $schedule->id)
                ->lockForUpdate()
                ->first();

            if (!$timetable) {
                abort(404);
            }

            $scheduleData = [
                'exam_id' => $exam->id,
                'class_room_id' => $schedule->class_room_id,
                'exam_room_id' => $schedule->exam_room_id,
                'exam_date' => $schedule->exam_date,
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
                'token' => $token,
                'token_required' => $tokenRequired,
                'status' => 'scheduled',
                'notes' => $schedule->notes,
                'updated_at' => now(),
            ];

            $examScheduleId = $timetable->exam_schedule_id;

            if ($examScheduleId) {
                $existingSchedule = ExamSchedule::find(
                    $examScheduleId
                );

                if ($existingSchedule) {
                    $existingSchedule->update($scheduleData);
                } else {
                    $examScheduleId = DB::table('exam_schedules')
                        ->insertGetId(array_merge(
                            $scheduleData,
                            ['created_at' => now()]
                        ));
                }
            } else {
                $examScheduleId = DB::table('exam_schedules')
                    ->insertGetId(array_merge(
                        $scheduleData,
                        ['created_at' => now()]
                    ));
            }

            DB::table('exam_timetables')
                ->where('id', $schedule->id)
                ->update([
                    'exam_schedule_id' => $examScheduleId,
                    'token' => $token,
                    'token_required' => $tokenRequired,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('guru.schedules.imported.token-page', $id)
            ->with(
                'success',
                'Paket ujian dan token berhasil disimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL MANUAL: BUAT
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $exams = $this->applyTeacherExamFilter(
            Exam::with('subject'),
            $teacher
        )
            ->orderBy('created_at', 'desc')
            ->get();

        $classes = ClassRoom::with('academicYear')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $examRooms = DB::table('exam_rooms')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view(
            'guru.schedules.create',
            compact('exams', 'classes', 'examRooms')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL MANUAL: SIMPAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $validated = $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
            'class_room_id' => 'required|integer|exists:class_rooms,id',
            'exam_room_id' => 'nullable|integer|exists:exam_rooms,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'token' => 'nullable|alpha_num|max:20',
            'token_required' => 'required|boolean',
            'status' => 'required|in:scheduled,ongoing,finished,cancelled',
            'notes' => 'nullable|string|max:2000',
        ]);

        $exam = Exam::findOrFail($validated['exam_id']);

        $this->applyTeacherExamFilter(
            Exam::where('id', $exam->id),
            $teacher
        )->firstOrFail();

        $classRoom = ClassRoom::findOrFail(
            $validated['class_room_id']
        );

        if (
            (int) $classRoom->academic_year_id !==
            (int) $exam->academic_year_id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_room_id' =>
                        'Kelas harus berasal dari tahun ajaran yang sama dengan paket ujian.',
                ]);
        }

        $tokenRequired = (bool) $validated['token_required'];

        $token = $tokenRequired
            ? (
                ($validated['token'] ?? null)
                ?: Str::upper(Str::random(6))
            )
            : null;

        ExamSchedule::create([
            'exam_id' => $exam->id,
            'class_room_id' => $classRoom->id,
            'exam_room_id' => $validated['exam_room_id'] ?? null,
            'exam_date' => $validated['exam_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'token' => $token,
            'token_required' => $tokenRequired,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL MANUAL: EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule(
            $id,
            $teacher
        );

        $exams = $this->applyTeacherExamFilter(
            Exam::with('subject'),
            $teacher
        )
            ->orderBy('created_at', 'desc')
            ->get();

        $classes = ClassRoom::with('academicYear')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $examRooms = DB::table('exam_rooms')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view(
            'guru.schedules.edit',
            compact('schedule', 'exams', 'classes', 'examRooms')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL MANUAL: UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule(
            $id,
            $teacher
        );

        $validated = $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
            'class_room_id' => 'required|integer|exists:class_rooms,id',
            'exam_room_id' => 'nullable|integer|exists:exam_rooms,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'token' => 'nullable|alpha_num|max:20',
            'token_required' => 'required|boolean',
            'status' => 'required|in:scheduled,ongoing,finished,cancelled',
            'notes' => 'nullable|string|max:2000',
        ]);

        $exam = Exam::findOrFail($validated['exam_id']);

        $this->applyTeacherExamFilter(
            Exam::where('id', $exam->id),
            $teacher
        )->firstOrFail();

        $classRoom = ClassRoom::findOrFail(
            $validated['class_room_id']
        );

        if (
            (int) $classRoom->academic_year_id !==
            (int) $exam->academic_year_id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_room_id' =>
                        'Kelas harus berasal dari tahun ajaran yang sama dengan paket ujian.',
                ]);
        }

        $tokenRequired = (bool) $validated['token_required'];

        $token = $tokenRequired
            ? (
                ($validated['token'] ?? null)
                ?: ($schedule->token ?: Str::upper(Str::random(6)))
            )
            : null;

        $schedule->update([
            'exam_id' => $exam->id,
            'class_room_id' => $classRoom->id,
            'exam_room_id' => $validated['exam_room_id'] ?? null,
            'exam_date' => $validated['exam_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'token' => $token,
            'token_required' => $tokenRequired,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL MANUAL: HAPUS
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule(
            $id,
            $teacher
        );

        $schedule->delete();

        return redirect()
            ->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil dihapus.');
    }
}