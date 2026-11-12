<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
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
     * Menampilkan seluruh siswa.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $search = $request->input('search');
        $className = $request->input('class_name');

        $query = DB::table('students')
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->select(
                'students.*',
                'users.username',
                'users.email',
                'users.is_active',
                'users.last_login_at'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('students.full_name', 'like', "%{$search}%")
                    ->orWhere('students.nipd', 'like', "%{$search}%")
                    ->orWhere('users.username', 'like', "%{$search}%");
            });
        }

        if ($className) {
            $query->where('students.class_name', $className);
        }

        $students = $query
            ->orderBy('students.full_name')
            ->paginate(15)
            ->withQueryString();

        $classes = DB::table('students')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('admin.students.index', compact(
            'students',
            'classes',
            'search',
            'className'
        ));
    }

    /**
     * Form tambah siswa.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $classes = DB::table('students')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('admin.students.create', compact('classes'));
    }

    /**
     * Menyimpan siswa dan akun login.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nipd' => [
                'required',
                'string',
                'max:50',
                'unique:students,nipd',
            ],
            'full_name' => 'required|string|max:255',
            'class_name' => 'required|string|max:100',
            'gender' => 'nullable|string|max:20',
            'username' => [
                'required',
                'string',
                'max:50',
                'unique:users,username',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($validated) {

            $userId = DB::table('users')->insertGetId([
                'name' => $validated['full_name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('students')->insert([
                'user_id' => $userId,
                'nipd' => $validated['nipd'],
                'full_name' => $validated['full_name'],
                'class_name' => $validated['class_name'],
                'gender' => $validated['gender'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa dan akun login berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail siswa.
     */
    public function show($id)
    {
        $this->authorizeAdmin();

        $student = DB::table('students')
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->select(
                'students.*',
                'users.username',
                'users.email',
                'users.is_active',
                'users.last_login_at'
            )
            ->where('students.id', $id)
            ->first();

        abort_if(!$student, 404);

        return view('admin.students.show', compact('student'));
    }

    /**
     * Form edit siswa.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();

        $student = DB::table('students')
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->select(
                'students.*',
                'users.username',
                'users.email',
                'users.is_active'
            )
            ->where('students.id', $id)
            ->first();

        abort_if(!$student, 404);

        $classes = DB::table('students')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('admin.students.edit', compact(
            'student',
            'classes'
        ));
    }

    /**
     * Memperbarui data siswa dan akun.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $student = DB::table('students')
            ->where('id', $id)
            ->first();

        abort_if(!$student, 404);

        $validated = $request->validate([
            'nipd' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'nipd')->ignore($id),
            ],
            'full_name' => 'required|string|max:255',
            'class_name' => 'required|string|max:100',
            'gender' => 'nullable|string|max:20',
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($student->user_id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->user_id),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($validated, $student) {

            DB::table('students')
                ->where('id', $student->id)
                ->update([
                    'nipd' => $validated['nipd'],
                    'full_name' => $validated['full_name'],
                    'class_name' => $validated['class_name'],
                    'gender' => $validated['gender'] ?? null,
                    'updated_at' => now(),
                ]);

            $userData = [
                'name' => $validated['full_name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'updated_at' => now(),
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make(
                    $validated['password']
                );
            }

            if ($student->user_id) {
                DB::table('users')
                    ->where('id', $student->user_id)
                    ->where('role', 'siswa')
                    ->update($userData);
            } else {
                // Buat akun login untuk siswa lama yang belum memiliki akun.
                $userData['password'] = Hash::make(
                    $validated['password'] ?? bin2hex(random_bytes(8))
                );

                $userData['role'] = 'siswa';
                $userData['is_active'] = true;
                $userData['created_at'] = now();

                $userId = DB::table('users')->insertGetId($userData);

                DB::table('students')
                    ->where('id', $student->id)
                    ->update([
                        'user_id' => $userId,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun siswa.
     */
    public function toggleStatus($id)
    {
        $this->authorizeAdmin();

        $student = DB::table('students')
            ->where('id', $id)
            ->first();

        abort_if(!$student || !$student->user_id, 404);

        $user = DB::table('users')
            ->where('id', $student->user_id)
            ->where('role', 'siswa')
            ->first();

        abort_if(!$user, 404);

        $newStatus = !$user->is_active;

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'is_active' => $newStatus,
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with(
                'success',
                $newStatus
                    ? 'Akun siswa berhasil diaktifkan.'
                    : 'Akun siswa berhasil dinonaktifkan.'
            );
    }

    /**
     * Menghapus data siswa.
     *
     * Siswa yang memiliki riwayat ujian tidak dapat dihapus.
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();

        $student = DB::table('students')
            ->where('id', $id)
            ->first();

        abort_if(!$student, 404);

        // Periksa apakah siswa memiliki riwayat ujian.
        $hasExamHistory = DB::table('exam_sessions')
            ->where('student_id', $id)
            ->exists();

        if ($hasExamHistory) {
            return redirect()
                ->route('admin.students.index')
                ->with(
                    'error',
                    'Siswa tidak dapat dihapus karena sudah memiliki riwayat ujian. Nonaktifkan akunnya jika diperlukan.'
                );
        }

        DB::transaction(function () use ($student) {

            // Hapus data siswa.
            DB::table('students')
                ->where('id', $student->id)
                ->delete();

            // Hapus akun login jika memang merupakan akun siswa.
            if ($student->user_id) {
                DB::table('users')
                    ->where('id', $student->user_id)
                    ->where('role', 'siswa')
                    ->delete();
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
