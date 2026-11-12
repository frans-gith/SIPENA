<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    /**
     * Memastikan hanya administrator yang dapat mengakses monitoring.
     */
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    /**
     * Menampilkan monitoring seluruh sesi ujian.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        // Statistik sesi ujian.
        $totalSessions = DB::table('exam_sessions')->count();

        $ongoingSessions = DB::table('exam_sessions')
            ->whereNotNull('started_at')
            ->whereNull('finished_at')
            ->count();

        $completedSessions = DB::table('exam_sessions')
            ->whereNotNull('finished_at')
            ->count();

        $notStartedSessions = DB::table('exam_sessions')
            ->whereNull('started_at')
            ->whereNull('finished_at')
            ->count();

        // Total seluruh pelanggaran yang tercatat.
        $totalViolations = DB::table('exam_sessions')
            ->sum('violation_count');

        // Data utama monitoring.
        $query = DB::table('exam_sessions')
            ->leftJoin(
                'students',
                'students.id',
                '=',
                'exam_sessions.student_id'
            )
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'students.user_id'
            )
            ->leftJoin(
                'exams',
                'exams.id',
                '=',
                'exam_sessions.exam_id'
            )
            ->select(
                'exam_sessions.*',
                'students.full_name',
                'students.nipd',
                'students.class_name',
                'users.username',
                'exams.title as exam_title',
                'exams.duration_minutes',
                'exams.total_questions'
            )

            // Jumlah jawaban yang sudah disimpan.
            ->selectSub(function ($sub) {
                $sub->from('student_answers')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'student_answers.exam_session_id',
                        'exam_sessions.id'
                    );
            }, 'answered_count')

            // Jumlah seluruh aktivitas siswa.
            ->selectSub(function ($sub) {
                $sub->from('exam_logs')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'exam_logs.exam_session_id',
                        'exam_sessions.id'
                    );
            }, 'activity_count')

            // Jenis aktivitas terakhir.
            ->selectSub(function ($sub) {
                $sub->from('exam_logs')
                    ->select('event_type')
                    ->whereColumn(
                        'exam_logs.exam_session_id',
                        'exam_sessions.id'
                    )
                    ->orderByDesc('logged_at')
                    ->orderByDesc('id')
                    ->limit(1);
            }, 'latest_event')

            // Waktu aktivitas terakhir.
            ->selectSub(function ($sub) {
                $sub->from('exam_logs')
                    ->select('logged_at')
                    ->whereColumn(
                        'exam_logs.exam_session_id',
                        'exam_sessions.id'
                    )
                    ->orderByDesc('logged_at')
                    ->orderByDesc('id')
                    ->limit(1);
            }, 'latest_event_at');

        // Pencarian siswa, NIPD, kelas, dan ujian.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('students.full_name', 'like', "%{$search}%")
                    ->orWhere('students.nipd', 'like', "%{$search}%")
                    ->orWhere('students.class_name', 'like', "%{$search}%")
                    ->orWhere('exams.title', 'like', "%{$search}%");
            });
        }

        // Filter status sesi.
        if ($request->status === 'ongoing') {
            $query->whereNotNull('exam_sessions.started_at')
                ->whereNull('exam_sessions.finished_at');
        } elseif ($request->status === 'completed') {
            $query->whereNotNull('exam_sessions.finished_at');
        } elseif ($request->status === 'not_started') {
            $query->whereNull('exam_sessions.started_at')
                ->whereNull('exam_sessions.finished_at');
        }

        // Urutkan sesi terbaru.
        $sessions = $query
            ->orderByDesc('exam_sessions.updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.monitoring.index', compact(
            'totalSessions',
            'ongoingSessions',
            'completedSessions',
            'notStartedSessions',
            'totalViolations',
            'sessions'
        ));
    }
}