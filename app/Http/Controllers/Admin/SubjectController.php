<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    /**
     * Memastikan hanya admin yang dapat mengakses controller.
     */
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    /**
     * Menampilkan daftar mata pelajaran.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        // Pilihan jumlah data per halaman.
        $allowedPerPage = [15, 30, 50, 100];

        $perPage = (int) $request->input('per_page', 50);

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 50;
        }

        $query = DB::table('subjects')
            ->select('subjects.*')
            ->selectSub(function ($q) {
                $q->from('teacher_subject')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'teacher_subject.subject_id',
                        'subjects.id'
                    );
            }, 'teachers_count');

        // Pencarian berdasarkan nama atau kode.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where(
                    'subjects.name',
                    'like',
                    "%{$search}%"
                )->orWhere(
                    'subjects.code',
                    'like',
                    "%{$search}%"
                );
            });
        }

        // Mengambil data dengan pagination.
        $subjects = $query
            ->orderBy('subjects.name')
            ->paginate($perPage)
            ->withQueryString();

        // Statistik keseluruhan.
        $totalSubjects = DB::table('subjects')->count();

        $totalAssignments = DB::table('teacher_subject')->count();

        return view('admin.subjects.index', compact(
            'subjects',
            'totalSubjects',
            'totalAssignments',
            'perPage'
        ));
    }

    /**
     * Menampilkan form tambah mata pelajaran.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $teachers = DB::table('teachers')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'teachers.user_id'
            )
            ->select(
                'teachers.id',
                'teachers.full_name',
                'teachers.nuptk',
                'users.username'
            )
            ->orderBy('teachers.full_name')
            ->get();

        return view('admin.subjects.create', compact('teachers'));
    }

    /**
     * Menyimpan mata pelajaran baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:subjects,code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'teacher_ids' => [
                'nullable',
                'array',
            ],

            'teacher_ids.*' => [
                'integer',
                'distinct',
                'exists:teachers,id',
            ],
        ], [
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {

            $subjectId = DB::table('subjects')->insertGetId([
                'code' => strtoupper($validated['code']),
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->syncTeachers(
                $subjectId,
                $validated['teacher_ids'] ?? []
            );
        });

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail mata pelajaran.
     */
    public function show($id)
    {
        $this->authorizeAdmin();

        $subject = DB::table('subjects')
            ->where('id', $id)
            ->first();

        abort_unless($subject, 404);

        // Mengambil semua Guru pengampu.
        $teachers = DB::table('teacher_subject')
            ->join(
                'teachers',
                'teachers.id',
                '=',
                'teacher_subject.teacher_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'teachers.user_id'
            )
            ->where('teacher_subject.subject_id', $id)
            ->select(
                'teachers.id',
                'teachers.full_name',
                'teachers.nuptk',
                'teachers.phone',
                'users.username'
            )
            ->orderBy('teachers.full_name')
            ->get();

        // Menghitung bank soal.
        $totalQuestionBanks = DB::table('question_banks')
            ->where('subject_id', $id)
            ->count();

        return view('admin.subjects.show', compact(
            'subject',
            'teachers',
            'totalQuestionBanks'
        ));
    }

    /**
     * Menampilkan form edit mata pelajaran.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();

        $subject = DB::table('subjects')
            ->where('id', $id)
            ->first();

        abort_unless($subject, 404);

        $teachers = DB::table('teachers')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'teachers.user_id'
            )
            ->select(
                'teachers.id',
                'teachers.full_name',
                'teachers.nuptk',
                'users.username'
            )
            ->orderBy('teachers.full_name')
            ->get();

        // Guru yang sudah ditugaskan.
        $selectedTeachers = DB::table('teacher_subject')
            ->where('subject_id', $id)
            ->pluck('teacher_id')
            ->toArray();

        return view('admin.subjects.edit', compact(
            'subject',
            'teachers',
            'selectedTeachers'
        ));
    }

    /**
     * Memperbarui data mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $subject = DB::table('subjects')
            ->where('id', $id)
            ->first();

        abort_unless($subject, 404);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')->ignore($id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'teacher_ids' => [
                'nullable',
                'array',
            ],

            'teacher_ids.*' => [
                'integer',
                'distinct',
                'exists:teachers,id',
            ],
        ], [
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $id) {

            DB::table('subjects')
                ->where('id', $id)
                ->update([
                    'code' => strtoupper($validated['code']),
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'updated_at' => now(),
                ]);

            $this->syncTeachers(
                $id,
                $validated['teacher_ids'] ?? []
            );
        });

        return redirect()
            ->route('admin.subjects.show', $id)
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus mata pelajaran.
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();

        $subject = DB::table('subjects')
            ->where('id', $id)
            ->first();

        abort_unless($subject, 404);

        // Mencegah penghapusan jika sudah digunakan bank soal.
        $usedByQuestionBanks = DB::table('question_banks')
            ->where('subject_id', $id)
            ->exists();

        if ($usedByQuestionBanks) {
            return back()->with(
                'error',
                'Mata pelajaran tidak dapat dihapus karena sudah digunakan pada bank soal.'
            );
        }

        DB::transaction(function () use ($id) {

            DB::table('teacher_subject')
                ->where('subject_id', $id)
                ->delete();

            DB::table('subjects')
                ->where('id', $id)
                ->delete();
        });

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    /**
     * Sinkronisasi Guru pengampu.
     *
     * Mendukung satu mata pelajaran dengan beberapa Guru.
     */
    private function syncTeachers($subjectId, array $teacherIds)
    {
        DB::table('teacher_subject')
            ->where('subject_id', $subjectId)
            ->delete();

        foreach (array_unique($teacherIds) as $teacherId) {

            DB::table('teacher_subject')->insert([
                'teacher_id' => $teacherId,
                'subject_id' => $subjectId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}