<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Memproses login semua role.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Username atau password salah.',
                ]);
        }

        if (!$user->is_active) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Akun kamu sedang tidak aktif. Hubungi administrator.',
                ]);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Username atau password salah.',
                ]);
        }

        // Role yang diizinkan masuk ke SIPENA.
        $allowedRoles = [
            'admin',
            'siswa',
            'guru',
            'pengawas',
            'proktor',
        ];

        if (!in_array($user->role, $allowedRoles, true)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Role akun tidak dikenali.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        $user->last_login_at = now();
        $user->save();

        return $this->redirectByRole($user->role);
    }

    /**
     * Redirect berdasarkan role.
     */
    private function redirectByRole(string $role)
    {
        $routes = [
            'admin' => 'admin.dashboard',
            'siswa' => 'siswa.exam-room',
            'guru' => 'guru.dashboard',
            'pengawas' => 'pengawas.dashboard',
            'proktor' => 'proktor.dashboard',
        ];

        if (!isset($routes[$role])) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Role akun tidak dikenali.'
                ]);
        }

        return redirect()->route($routes[$role]);
    }

    /**
     * Halaman ruang ujian siswa.
     *
     * Menampilkan jadwal ujian dan status sesi milik siswa.
     * Sesi yang masih berlangsung tetap ditampilkan meskipun
     * jadwal sudah completed.
     */
    public function siswaExamRoom()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'siswa',
            403
        );

        $student = DB::table('students')
            ->where('user_id', Auth::id())
            ->first();

        $schedules = collect();

        $className = $student ? $student->class_name : null;

        if ($student && $className) {

            $normalizedClassName = preg_replace(
                '/\s+/',
                '',
                strtoupper(trim($className))
            );

            // Ambil jadwal ujian untuk kelas siswa.
            // Status completed ikut diambil agar sesi siswa
            // yang masih berlangsung tetap bisa dilanjutkan.
            $allSchedules = ExamSchedule::with([
                    'exam.subject',
                    'classRoom',
                    'examRoom',
                ])
                ->whereIn('status', [
                    'scheduled',
                    'ongoing',
                    'completed',
                ])
                ->whereHas('classRoom', function ($query) use ($normalizedClassName) {

                    $query->whereRaw(
                        "REPLACE(UPPER(name), ' ', '') = ?",
                        [$normalizedClassName]
                    );

                    $query->whereHas('academicYear', function ($yearQuery) {
                        $yearQuery->where('is_active', 1);
                    });
                })
                ->whereHas('exam')
                ->orderBy('exam_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->get();

            // Ambil seluruh sesi ujian milik siswa
            // berdasarkan jadwal yang ditemukan.
            $sessions = DB::table('exam_sessions')
                ->where('student_id', $student->id)
                ->whereIn(
                    'exam_schedule_id',
                    $allSchedules->pluck('id')
                )
                ->get()
                ->keyBy('exam_schedule_id');

            // Filter jadwal.
            // Jadwal completed hanya ditampilkan jika
            // siswa masih memiliki sesi in_progress.
            $schedules = $allSchedules
                ->filter(function ($schedule) use ($sessions) {

                    $session = $sessions->get($schedule->id);

                    if ($schedule->status === 'completed') {
                        return $session &&
                            $session->status === 'in_progress';
                    }

                    return true;
                })
                ->values();

            // Hubungkan sesi siswa dengan masing-masing jadwal.
            foreach ($schedules as $schedule) {

                $schedule->studentSession = $sessions->get(
                    $schedule->id
                );
            }
        }

        return view('siswa.exam-room', [
            'user' => Auth::user(),
            'student' => $student,
            'className' => $className,
            'schedules' => $schedules,
        ]);
    }

    /**
     * Dashboard guru.
     */
    public function guruDashboard()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'guru',
            403
        );

        return view('guru.dashboard', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Dashboard pengawas.
     */
    public function pengawasDashboard()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403
        );

        return view('pengawas.dashboard', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Dashboard proktor.
     */
    public function proktorDashboard()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'proktor',
            403
        );

        return view('proktor.dashboard', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Logout.
     *
     * Jika siswa logout ketika masih mengerjakan ujian:
     * 1. violation_count bertambah.
     * 2. Aktivitas logout dicatat.
     * 3. Sesi ujian tetap in_progress.
     * 4. Jawaban siswa tetap tersimpan.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user && $user->role === 'siswa') {

            $student = DB::table('students')
                ->where('user_id', $user->id)
                ->first();

            if ($student) {

                DB::transaction(function () use (
                    $student,
                    $user,
                    $request
                ) {

                    $activeSession = DB::table('exam_sessions')
                        ->where('student_id', $student->id)
                        ->where('status', 'in_progress')
                        ->whereNull('finished_at')
                        ->orderByDesc('started_at')
                        ->lockForUpdate()
                        ->first();

                    if (!$activeSession) {
                        return;
                    }

                    $now = now();

                    // Tambahkan jumlah pelanggaran.
                    DB::table('exam_sessions')
                        ->where('id', $activeSession->id)
                        ->increment('violation_count');

                    // Perbarui aktivitas terakhir.
                    DB::table('exam_sessions')
                        ->where('id', $activeSession->id)
                        ->update([
                            'last_activity_at' => $now,
                            'updated_at' => $now,
                        ]);

                    // Catat aktivitas logout ke exam_logs.
                    DB::table('exam_logs')->insert([
                        'exam_session_id' => $activeSession->id,
                        'user_id' => $user->id,
                        'event_type' => 'student_logout',
                        'description' => 'Siswa keluar dari sistem saat sesi ujian masih berlangsung.',
                        'metadata' => json_encode([
                            'action' => 'logout',
                            'session_status' => 'in_progress',
                            'violation' => true,
                        ]),
                        'ip_address' => $request->ip(),
                        'logged_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                });
            }
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil keluar dari SIPENA.');
    }
}
