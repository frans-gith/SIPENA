<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassRoomController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses.
     */
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    /**
     * Normalisasi nama kelas.
     * Contoh: "X A" menjadi "xa".
     */
    private function normalizeClassName($name)
    {
        return strtolower(
            preg_replace('/\s+/', '', trim($name))
        );
    }

    /**
     * DAFTAR KELAS
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = DB::table('class_rooms')
            ->leftJoin(
                'academic_years',
                'class_rooms.academic_year_id',
                '=',
                'academic_years.id'
            )
            ->select(
                'class_rooms.*',
                'academic_years.name as academic_year_name',
                'academic_years.is_active as academic_year_active'
            )
            ->selectSub(function ($subquery) {
                $subquery->from('students')
                    ->selectRaw('COUNT(*)')
                    ->whereRaw("
                        LOWER(REPLACE(TRIM(students.class_name), ' ', ''))
                        =
                        LOWER(REPLACE(TRIM(class_rooms.name), ' ', ''))
                    ");
            }, 'students_count');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('class_rooms.name', 'like', "%{$search}%")
                    ->orWhere('class_rooms.level', 'like', "%{$search}%")
                    ->orWhere('academic_years.name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('academic_year_id')) {
            $query->where(
                'class_rooms.academic_year_id',
                $request->academic_year_id
            );
        }

        if ($request->filled('level')) {
            $query->where('class_rooms.level', $request->level);
        }

        $classes = $query
            ->orderBy('class_rooms.academic_year_id', 'desc')
            ->orderBy('class_rooms.level')
            ->orderBy('class_rooms.name')
            ->paginate(15)
            ->withQueryString();
         
         

        $academicYears = DB::table('academic_years')
            ->orderBy('start_date', 'desc')
            ->get();

        $totalClasses = DB::table('class_rooms')->count();

        $activeAcademicYear = DB::table('academic_years')
            ->where('is_active', 1)
            ->first();

        $totalStudents = DB::table('students')->count();

        return view('admin.classes.index', compact(
            'classes',
            'academicYears',
            'totalClasses',
            'activeAcademicYear',
            'totalStudents'
        ));
    }

    /**
     * FORM TAMBAH KELAS
     */
    public function create()
    {
        $this->authorizeAdmin();

        $academicYears = DB::table('academic_years')
            ->orderBy('start_date', 'desc')
            ->get();

        $activeAcademicYear = DB::table('academic_years')
            ->where('is_active', 1)
            ->first();

        return view('admin.classes.create', compact(
            'academicYears',
            'activeAcademicYear'
        ));
    }

    /**
     * SIMPAN KELAS BARU
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('class_rooms', 'name')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'academic_year_id',
                            $request->academic_year_id
                        );
                    }),
            ],
            'level' => [
                'required',
                'string',
                'max:20',
                Rule::in(['X', 'XI', 'XII']),
            ],
        ], [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah tersedia pada tahun ajaran tersebut.',
            'level.required' => 'Tingkat kelas wajib dipilih.',
            'level.in' => 'Tingkat kelas harus X, XI, atau XII.',
        ]);

        DB::table('class_rooms')->insert([
            'academic_year_id' => $validated['academic_year_id'],
            'name' => $validated['name'],
            'level' => $validated['level'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    /**
     * DETAIL KELAS
     */
    public function show($id)
    {
        $this->authorizeAdmin();

        $class = DB::table('class_rooms')
            ->leftJoin(
                'academic_years',
                'class_rooms.academic_year_id',
                '=',
                'academic_years.id'
            )
            ->select(
                'class_rooms.*',
                'academic_years.name as academic_year_name',
                'academic_years.is_active as academic_year_active'
            )
            ->where('class_rooms.id', $id)
            ->first();

        abort_if(!$class, 404);

        $classKey = $this->normalizeClassName($class->name);

        $students = DB::table('students')
            ->whereRaw(
                "LOWER(REPLACE(TRIM(class_name), ' ', '')) = ?",
                [$classKey]
            )
            ->orderBy('full_name')
            ->get();

        $totalStudents = $students->count();

        $totalSchedules = DB::table('exam_schedules')
            ->where('class_room_id', $id)
            ->count();

        return view('admin.classes.show', compact(
            'class',
            'students',
            'totalStudents',
            'totalSchedules'
        ));
    }

    /**
     * FORM EDIT KELAS
     */
    public function edit($id)
    {
        $this->authorizeAdmin();

        $class = DB::table('class_rooms')
            ->where('id', $id)
            ->first();

        abort_if(!$class, 404);

        $academicYears = DB::table('academic_years')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('admin.classes.edit', compact(
            'class',
            'academicYears'
        ));
    }

    /**
     * UPDATE KELAS
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $class = DB::table('class_rooms')
            ->where('id', $id)
            ->first();

        abort_if(!$class, 404);

        $validated = $request->validate([
            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('class_rooms', 'name')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'academic_year_id',
                            $request->academic_year_id
                        );
                    })
                    ->ignore($id),
            ],
            'level' => [
                'required',
                'string',
                'max:20',
                Rule::in(['X', 'XI', 'XII']),
            ],
        ], [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun ajaran tidak ditemukan.',
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah digunakan pada tahun ajaran tersebut.',
            'level.required' => 'Tingkat kelas wajib dipilih.',
            'level.in' => 'Tingkat kelas harus X, XI, atau XII.',
        ]);

        DB::table('class_rooms')
            ->where('id', $id)
            ->update([
                'academic_year_id' => $validated['academic_year_id'],
                'name' => $validated['name'],
                'level' => $validated['level'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * HAPUS KELAS
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();

        $class = DB::table('class_rooms')
            ->where('id', $id)
            ->first();

        abort_if(!$class, 404);

        // Cek apakah kelas masih digunakan oleh jadwal ujian.
        $hasSchedules = DB::table('exam_schedules')
            ->where('class_room_id', $id)
            ->exists();

        if ($hasSchedules) {
            return back()->with(
                'error',
                'Kelas tidak dapat dihapus karena masih digunakan dalam jadwal ujian.'
            );
        }

        // Cek siswa dengan nama kelas yang sudah dinormalisasi.
        $classKey = $this->normalizeClassName($class->name);

        $hasStudents = DB::table('students')
            ->whereRaw(
                "LOWER(REPLACE(TRIM(class_name), ' ', '')) = ?",
                [$classKey]
            )
            ->exists();

        if ($hasStudents) {
            return back()->with(
                'error',
                'Kelas tidak dapat dihapus karena masih memiliki data siswa.'
            );
        }

        DB::table('class_rooms')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
