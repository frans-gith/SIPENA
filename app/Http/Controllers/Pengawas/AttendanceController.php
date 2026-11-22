<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Memastikan hanya Pengawas yang dapat mengakses fitur absensi.
     */
    private function authorizePengawas(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk Pengawas.'
        );
    }

    /**
     * Mengambil siswa yang sudah disinkronkan ke jadwal ujian.
     */
    private function getAssignedStudents(ExamSchedule $schedule)
    {
        $schedule->loadMissing([
            'roomAssignments.student.user',
        ]);

        return $schedule->roomAssignments
            ->pluck('student')
            ->filter()
            ->unique('id')
            ->sortBy('full_name')
            ->values();
    }

    /**
     * Daftar jadwal yang dapat dipilih untuk absensi.
     */
    public function index()
    {
        $this->authorizePengawas();

        $schedules = ExamSchedule::query()
            ->with([
                'exam',
                'classRoom',
                'examRoom',
            ])
            ->whereHas('roomAssignments')
            ->withCount('roomAssignments')
            ->orderByDesc('exam_date')
            ->orderBy('start_time')
            ->get();

        return view(
            'pengawas.attendance.index',
            compact('schedules')
        );
    }

    /**
     * Menampilkan daftar siswa untuk absensi.
     */
    public function show($scheduleId)
    {
        $this->authorizePengawas();

        $schedule = ExamSchedule::with([
            'exam',
            'classRoom',
            'examRoom',
            'roomAssignments.student.user',
        ])->findOrFail($scheduleId);

        $students = $this->getAssignedStudents($schedule);

        abort_if(
            $students->isEmpty(),
            422,
            'Belum ada peserta yang disinkronkan ke jadwal ujian ini.'
        );

        $records = DB::table('attendance_records')
            ->where('exam_schedule_id', $schedule->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        /*
         * Memasangkan data absensi ke objek siswa
         * agar dapat dibaca oleh Blade.
         */
        foreach ($students as $student) {
            $record = $records->get($student->id);

            $student->attendance_status = match ($record?->status) {
                'hadir' => 'hadir',
                'sakit' => 'sakit',
                'izin' => 'izin',
                'tidak_hadir' => 'alpha',
                default => null,
            };

            $student->attendance_notes = null;
        }

        $summary = [
            'total' => $students->count(),
            'hadir' => $records->where('status', 'hadir')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
            'izin' => $records->where('status', 'izin')->count(),
            'alpha' => $records->where('status', 'tidak_hadir')->count(),
        ];

        return view('pengawas.attendance.show', compact(
            'schedule',
            'students',
            'records',
            'summary'
        ));
    }

    /**
     * Menyimpan absensi siswa.
     *
     * Format input mengikuti Blade:
     * attendance[student_id] = hadir/sakit/izin/alpha
     */
    public function store(Request $request, $scheduleId)
    {
        $this->authorizePengawas();

        $schedule = ExamSchedule::with([
            'roomAssignments.student',
        ])->findOrFail($scheduleId);

        $students = $this->getAssignedStudents($schedule);

        abort_if(
            $students->isEmpty(),
            422,
            'Belum ada peserta yang disinkronkan ke jadwal ujian ini.'
        );

        /*
         * Validasi sesuai nama input pada Blade.
         */
        $validated = $request->validate([
            'attendance' => [
                'required',
                'array',
                'min:1',
            ],

            'attendance.*' => [
                'required',
                Rule::in([
                    'hadir',
                    'sakit',
                    'izin',
                    'alpha',
                ]),
            ],
        ], [
            'attendance.required' => 'Silakan pilih status kehadiran siswa.',
            'attendance.*.required' => 'Semua siswa wajib memiliki status kehadiran.',
            'attendance.*.in' => 'Status kehadiran tidak valid.',
        ]);

        $attendanceData = $validated['attendance'];

        /*
         * ID siswa yang benar-benar ditugaskan ke jadwal ini.
         */
        $allowedStudentIds = $students
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $submittedStudentIds = array_map(
            'strval',
            array_keys($attendanceData)
        );

        /*
         * Tolak jika terdapat ID siswa di luar peserta jadwal.
         */
        abort_if(
            count(array_diff(
                $submittedStudentIds,
                $allowedStudentIds
            )) > 0,
            422,
            'Terdapat siswa yang tidak termasuk peserta jadwal ujian ini.'
        );

        /*
         * Konversi status Blade ke status database.
         *
         * alpha -> tidak_hadir
         */
        $statusMapping = [
            'hadir' => 'hadir',
            'sakit' => 'sakit',
            'izin' => 'izin',
            'alpha' => 'tidak_hadir',
        ];

        DB::transaction(function () use (
            $attendanceData,
            $schedule,
            $students,
            $statusMapping
        ) {
            foreach ($students as $student) {
                $studentId = (string) $student->id;

                if (!array_key_exists(
                    $studentId,
                    $attendanceData
                )) {
                    continue;
                }

                $selectedStatus = $attendanceData[$studentId];

                DB::table('attendance_records')->updateOrInsert(
                    [
                        'exam_schedule_id' => $schedule->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'pengawas_id' => Auth::id(),
                        'status' => $statusMapping[$selectedStatus],
                        'checked_at' => now(),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return redirect()
            ->route('pengawas.attendance.show', $schedule->id)
            ->with('success', 'Absensi siswa berhasil disimpan.');
    }
}