<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    private function authorizePengawas(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk Pengawas.'
        );
    }

    /**
     * Daftar jadwal yang dapat dipilih untuk absensi.
     */
    public function index()
    {
        $this->authorizePengawas();

        $schedules = ExamSchedule::with([
            'exam',
            'classRoom',
            'examRoom',
        ])
        ->orderByDesc('exam_date')
        ->orderBy('start_time')
        ->get();

        return view('pengawas.attendance.index', compact('schedules'));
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
        ])->findOrFail($scheduleId);

        $className = $schedule->classRoom->name ?? null;

        abort_if(
            !$className,
            422,
            'Jadwal ujian belum memiliki kelas.'
        );

        // Normalisasi nama kelas:
        // "X A" akan dianggap sama dengan "XA".
        $normalizeClass = function ($value) {
            return strtoupper(
                preg_replace('/\s+/', '', trim((string) $value))
            );
        };

        $normalizedClass = $normalizeClass($className);

        $students = Student::with('user')
            ->orderBy('full_name')
            ->get()
            ->filter(function ($student) use (
                $normalizeClass,
                $normalizedClass
            ) {
                return $normalizeClass($student->class_name)
                    === $normalizedClass;
            })
            ->values();

        $records = DB::table('attendance_records')
            ->where('exam_schedule_id', $schedule->id)
            ->get()
            ->keyBy('student_id');

        $summary = [
            'total' => $students->count(),
            'hadir' => $records->where('status', 'hadir')->count(),
            'tidak_hadir' => $records->where('status', 'tidak_hadir')->count(),
            'izin' => $records->where('status', 'izin')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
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
     */
    public function store(Request $request, $scheduleId)
    {
        $this->authorizePengawas();

        $schedule = ExamSchedule::with('classRoom')
            ->findOrFail($scheduleId);

        $className = $schedule->classRoom->name ?? null;

        abort_if(!$className, 422, 'Kelas ujian belum ditentukan.');

        $normalizeClass = function ($value) {
            return strtoupper(
                preg_replace('/\s+/', '', trim((string) $value))
            );
        };

        $normalizedClass = $normalizeClass($className);

        $students = Student::query()
            ->get()
            ->filter(function ($student) use (
                $normalizeClass,
                $normalizedClass
            ) {
                return $normalizeClass($student->class_name)
                    === $normalizedClass;
            });

        $request->validate([
            'attendances' => ['required', 'array'],
            'attendances.*' => [
                'required',
                Rule::in([
                    'hadir',
                    'tidak_hadir',
                    'izin',
                    'sakit',
                ]),
            ],
        ]);

        $attendanceData = $request->input('attendances');

        // Pastikan ID siswa yang dikirim memang berasal dari kelas jadwal ini.
        $allowedStudentIds = $students->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $submittedStudentIds = array_map(
            'strval',
            array_keys($attendanceData)
        );

        abort_if(
            count(array_diff(
                $submittedStudentIds,
                $allowedStudentIds
            )) > 0,
            422,
            'Terdapat siswa yang tidak termasuk dalam kelas ujian ini.'
        );

        DB::transaction(function () use (
            $attendanceData,
            $schedule,
            $students
        ) {
            foreach ($students as $student) {

                if (!array_key_exists($student->id, $attendanceData)) {
                    continue;
                }

                DB::table('attendance_records')->updateOrInsert(
                    [
                        'exam_schedule_id' => $schedule->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'pengawas_id' => Auth::id(),
                        'status' => $attendanceData[$student->id],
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
