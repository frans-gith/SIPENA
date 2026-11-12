<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ExamAttendance;
use App\Models\ExamSession;
use App\Models\Student;
use App\Services\ExamMonitoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExamMonitoringController extends Controller
{
    protected $monitoring;

    public function __construct(ExamMonitoringService $monitoring)
    {
        $this->monitoring = $monitoring;
    }

    private function authorizePengawas()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk pengawas.'
        );
    }

    /**
     * MONITORING UJIAN
     */
    public function index()
    {
        $this->authorizePengawas();

        $schedules = $this->monitoring->getSchedules();
        $summary = $this->monitoring->getSummary();

        return view('pengawas.monitoring.index', compact(
            'schedules',
            'summary'
        ));
    }

    /**
     * DETAIL MONITORING UJIAN
     */
    public function show($id)
    {
        $this->authorizePengawas();

        $schedule = $this->monitoring->getScheduleDetail($id);

        abort_if(!$schedule, 404, 'Jadwal ujian tidak ditemukan.');

        return view('pengawas.monitoring.detail', compact('schedule'));
    }

    /**
     * DAFTAR JADWAL UNTUK ABSENSI
     */
    public function attendance()
    {
        $this->authorizePengawas();

        $schedules = ExamSchedule::with([
            'exam',
            'classRoom',
        ])
            ->orderByDesc('start_time')
            ->get();

        $summary = [
            'total' => $schedules->count(),
        ];

        return view('pengawas.attendance.index', compact(
            'schedules',
            'summary'
        ));
    }

    /**
     * DETAIL ABSENSI MANUAL
     */
    public function attendanceShow($id)
    {
        $this->authorizePengawas();

        $schedule = ExamSchedule::with([
            'exam',
            'classRoom',
        ])->findOrFail($id);

        $normalizeClass = function ($value) {
            return strtoupper(
                preg_replace('/\s+/', '', trim($value ?? ''))
            );
        };

        $className = $schedule->classRoom->name ?? '';

        $students = Student::with('user')
            ->get()
            ->filter(function ($student) use (
                $normalizeClass,
                $className
            ) {
                return $normalizeClass($student->class_name)
                    === $normalizeClass($className);
            })
            ->values();

        $attendanceRecords = ExamAttendance::where(
            'exam_schedule_id',
            $schedule->id
        )->get()->keyBy('student_id');

        $students->each(function ($student) use ($attendanceRecords) {
            $record = $attendanceRecords->get($student->id);

            $student->attendance_status = $record->status ?? null;
            $student->attendance_notes = $record->notes ?? '';
        });

        $summary = [
            'total' => $students->count(),
            'hadir' => $students->where('attendance_status', 'hadir')->count(),
            'sakit' => $students->where('attendance_status', 'sakit')->count(),
            'izin' => $students->where('attendance_status', 'izin')->count(),
            'alpha' => $students->where('attendance_status', 'alpha')->count(),
            'belum_diisi' => $students->whereNull('attendance_status')->count(),
        ];

        return view('pengawas.attendance.show', compact(
            'schedule',
            'students',
            'summary'
        ));
    }

    /**
     * SIMPAN ABSENSI MANUAL
     */
    public function saveAttendance(Request $request, $id)
    {
        $this->authorizePengawas();

        $schedule = ExamSchedule::with('classRoom')->findOrFail($id);

        $validated = $request->validate([
            'attendance' => ['required', 'array'],
            'attendance.*' => [
                'required',
                Rule::in(['hadir', 'sakit', 'izin', 'alpha']),
            ],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:1000'],
        ], [
            'attendance.required' => 'Pilih status absensi setiap siswa.',
            'attendance.*.required' => 'Status absensi siswa wajib dipilih.',
            'attendance.*.in' => 'Status absensi tidak valid.',
        ]);

        $normalizeClass = function ($value) {
            return strtoupper(
                preg_replace('/\s+/', '', trim($value ?? ''))
            );
        };

        $className = $schedule->classRoom->name ?? '';

        $allowedStudentIds = Student::get()
            ->filter(function ($student) use (
                $normalizeClass,
                $className
            ) {
                return $normalizeClass($student->class_name)
                    === $normalizeClass($className);
            })
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $submittedIds = array_map(
            'strval',
            array_keys($validated['attendance'])
        );

        // Mencegah pengawas mengirim absensi siswa dari kelas lain.
        abort_if(
            count(array_diff($submittedIds, $allowedStudentIds)) > 0,
            422,
            'Terdapat siswa yang tidak termasuk dalam kelas jadwal ujian ini.'
        );

        DB::transaction(function () use (
            $validated,
            $schedule,
            $request
        ) {
            foreach ($validated['attendance'] as $studentId => $status) {
                ExamAttendance::updateOrCreate(
                    [
                        'exam_schedule_id' => $schedule->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'status' => $status,
                        'notes' => $validated['notes'][$studentId] ?? null,
                        'marked_by' => Auth::id(),
                    ]
                );
            }
        });

        return redirect()
            ->route('pengawas.attendance.show', $schedule->id)
            ->with('success', 'Absensi siswa berhasil disimpan.');
    }

    /**
     * KUNCI SESI UJIAN SISWA
     */
    public function lockSession($session)
    {
        $this->authorizePengawas();

        DB::transaction(function () use ($session) {

            $examSession = ExamSession::whereKey($session)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $examSession->status === 'in_progress',
                422,
                'Sesi ujian tidak sedang berlangsung.'
            );

            if (!$examSession->is_locked) {
                $examSession->is_locked = true;
                $examSession->locked_at = now();
                $examSession->lock_count = (int) $examSession->lock_count + 1;

                $examSession->save();
            }
        });

        return back()->with(
            'success',
            'Sesi ujian siswa berhasil dikunci.'
        );
    }

    /**
     * BUKA KUNCI SESI UJIAN SISWA
     */
    public function unlockSession($session)
    {
        $this->authorizePengawas();

        DB::transaction(function () use ($session) {

            $examSession = ExamSession::whereKey($session)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $examSession->status === 'in_progress',
                422,
                'Sesi ujian tidak sedang berlangsung.'
            );

            abort_unless(
                $examSession->is_locked,
                422,
                'Sesi ujian siswa tidak dalam keadaan terkunci.'
            );

            $examSession->is_locked = false;
            $examSession->locked_at = null;
            $examSession->reopened_at = now();
            $examSession->reopened_by = Auth::id();
            $examSession->reopen_token = null;
            $examSession->reopen_token_expires_at = null;

            $examSession->save();
        });

        return back()->with(
            'success',
            'Kunci ujian siswa berhasil dibuka. Siswa dapat melanjutkan ujian.'
        );
    }
}
