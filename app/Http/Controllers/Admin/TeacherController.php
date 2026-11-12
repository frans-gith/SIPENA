<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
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
     * Daftar seluruh guru.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = DB::table('teachers')
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->select(
                'teachers.*',
                'users.username',
                'users.email',
                'users.is_active',
                'users.last_login_at'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('teachers.full_name', 'like', "%{$search}%")
                    ->orWhere('teachers.nuptk', 'like', "%{$search}%")
                    ->orWhere('teachers.phone', 'like', "%{$search}%")
                    ->orWhere('users.username', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('teachers.gender', $request->gender);
        }

        $teachers = $query
            ->orderBy('teachers.full_name')
            ->paginate(15)
            ->withQueryString();

        $totalTeachers = DB::table('teachers')->count();

        $activeAccounts = DB::table('teachers')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->where('users.role', 'guru')
            ->where('users.is_active', 1)
            ->count();

        $inactiveAccounts = DB::table('teachers')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->where('users.role', 'guru')
            ->where('users.is_active', 0)
            ->count();

        $unlinkedAccounts = DB::table('teachers')
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->whereNull('users.id')
            ->count();

        return view('admin.teachers.index', compact(
            'teachers',
            'totalTeachers',
            'activeAccounts',
            'inactiveAccounts',
            'unlinkedAccounts'
        ));
    }

    /**
     * Form tambah guru.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.teachers.create');
    }

    /**
     * Simpan data guru dan akun login.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nuptk' => 'required|string|max:50|unique:teachers,nuptk',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',

            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($validated) {
            $userId = DB::table('users')->insertGetId([
                'name' => $validated['full_name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'guru',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('teachers')->insert([
                'user_id' => $userId,
                'nuptk' => $validated['nuptk'],
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru dan akun login berhasil ditambahkan.');
    }

    /**
     * Detail guru.
     */
    public function show($id)
    {
        $this->authorizeAdmin();

        $teacher = DB::table('teachers')
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->select(
                'teachers.*',
                'users.username',
                'users.email',
                'users.role',
                'users.is_active',
                'users.last_login_at'
            )
            ->where('teachers.id', $id)
            ->first();

        abort_unless($teacher, 404);

        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Form edit guru.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();

        $teacher = DB::table('teachers')
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->select(
                'teachers.*',
                'users.username',
                'users.email'
            )
            ->where('teachers.id', $id)
            ->first();

        abort_unless($teacher, 404);

        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Perbarui data guru dan akun login.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $teacher = DB::table('teachers')->where('id', $id)->first();

        abort_unless($teacher, 404);

        $user = $teacher->user_id
            ? DB::table('users')
                ->where('id', $teacher->user_id)
                ->where('role', 'guru')
                ->first()
            : null;

        $usernameRule = Rule::unique('users', 'username');
        $emailRule = Rule::unique('users', 'email');

        if ($user) {
            $usernameRule->ignore($user->id);
            $emailRule->ignore($user->id);
        }

        $validated = $request->validate([
            'nuptk' => [
                'required',
                'string',
                'max:50',
                Rule::unique('teachers', 'nuptk')->ignore($teacher->id),
            ],
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',

            'username' => ['required', 'string', 'max:100', $usernameRule],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'password' => $user
                ? 'nullable|string|min:8'
                : 'required|string|min:8',
        ]);

        DB::transaction(function () use ($validated, $teacher, $user) {
            DB::table('teachers')
                ->where('id', $teacher->id)
                ->update([
                    'nuptk' => $validated['nuptk'],
                    'full_name' => $validated['full_name'],
                    'gender' => $validated['gender'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'updated_at' => now(),
                ]);

            $userData = [
                'name' => $validated['full_name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => 'guru',
                'updated_at' => now(),
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            if ($user) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update($userData);
            } else {
                $userData['password'] = Hash::make($validated['password']);
                $userData['is_active'] = 1;
                $userData['created_at'] = now();

                $userId = DB::table('users')->insertGetId($userData);

                DB::table('teachers')
                    ->where('id', $teacher->id)
                    ->update([
                        'user_id' => $userId,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Aktifkan atau nonaktifkan akun guru.
     */
    public function toggleStatus($id)
    {
        $this->authorizeAdmin();

        $teacher = DB::table('teachers')->where('id', $id)->first();

        abort_unless($teacher, 404);

        if (!$teacher->user_id) {
            return back()->with(
                'error',
                'Guru ini belum memiliki akun login. Hubungkan atau buat akunnya terlebih dahulu.'
            );
        }

        $user = DB::table('users')
            ->where('id', $teacher->user_id)
            ->where('role', 'guru')
            ->first();

        if (!$user) {
            return back()->with(
                'error',
                'Akun login guru tidak ditemukan.'
            );
        }

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'is_active' => !$user->is_active,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Status akun guru berhasil diperbarui.'
        );
    }
}