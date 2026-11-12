<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas seluruh pengguna.
     */
    public function index(Request $request)
    {
        // Query utama riwayat aktivitas.
        $query = DB::table('exam_logs')
            ->leftJoin('users', 'users.id', '=', 'exam_logs.user_id')
            ->select(
                'exam_logs.id',
                'exam_logs.exam_session_id',
                'exam_logs.user_id',
                'exam_logs.event_type',
                'exam_logs.description',
                'exam_logs.metadata',
                'exam_logs.ip_address',
                'exam_logs.logged_at',
                'users.name as user_name',
                'users.username',
                'users.role'
            );

        // Filter berdasarkan role pengguna.
        if ($request->filled('role')) {
            $query->where('users.role', $request->role);
        }

        // Filter berdasarkan jenis aktivitas.
        if ($request->filled('event_type')) {
            $query->where(
                'exam_logs.event_type',
                $request->event_type
            );
        }

        // Filter tanggal mulai.
        if ($request->filled('date_from')) {
            $query->whereDate(
                'exam_logs.logged_at',
                '>=',
                $request->date_from
            );
        }

        // Filter tanggal akhir.
        if ($request->filled('date_to')) {
            $query->whereDate(
                'exam_logs.logged_at',
                '<=',
                $request->date_to
            );
        }

        // Pencarian nama, username, deskripsi, dan IP.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.username', 'like', "%{$search}%")
                    ->orWhere(
                        'exam_logs.description',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'exam_logs.event_type',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'exam_logs.ip_address',
                        'like',
                        "%{$search}%"
                    );
            });
        }

        // Ringkasan aktivitas berdasarkan filter yang digunakan.
        $summaryQuery = clone $query;

        $totalActivities = $summaryQuery->count();

        $todayActivities = (clone $query)
            ->whereDate('exam_logs.logged_at', today())
            ->count();

        $adminActivities = (clone $query)
            ->where('users.role', 'admin')
            ->count();

        $teacherActivities = (clone $query)
            ->where('users.role', 'guru')
            ->count();

        $studentActivities = (clone $query)
            ->where('users.role', 'siswa')
            ->count();

        // Daftar jenis aktivitas yang tersedia.
        $eventTypes = DB::table('exam_logs')
            ->select('event_type')
            ->whereNotNull('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');

        // Ambil data aktivitas dengan pagination.
        $activities = $query
            ->orderByDesc('exam_logs.logged_at')
            ->orderByDesc('exam_logs.id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.activities.index', compact(
            'activities',
            'eventTypes',
            'totalActivities',
            'todayActivities',
            'adminActivities',
            'teacherActivities',
            'studentActivities'
        ));
    }
}