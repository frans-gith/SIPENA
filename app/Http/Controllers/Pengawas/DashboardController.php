<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Services\ExamMonitoringService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Service untuk mengambil data monitoring ujian.
     */
    protected ExamMonitoringService $monitoringService;

    /**
     * Inisialisasi service monitoring.
     */
    public function __construct(ExamMonitoringService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    /**
     * Memastikan hanya Pengawas yang dapat mengakses halaman.
     */
    private function authorizePengawas(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'pengawas') {
            abort(403, 'Anda tidak memiliki akses ke halaman Pengawas.');
        }
    }

    /**
     * Menampilkan Dashboard Pengawas.
     */
    public function index()
    {
        $this->authorizePengawas();

        // Ambil seluruh jadwal ujian.
        $schedules = collect(
            $this->monitoringService->getSchedules()
        );

        // Statistik jadwal ujian.
        $totalSchedules = $schedules->count();

        // Total peserta berdasarkan kelas dan jadwal.
        $totalParticipants = $schedules->sum('total_students');

        // Jumlah ujian yang sedang berlangsung.
        $totalOngoing = $schedules
            ->where('status', 'ongoing')
            ->count();

        // Jumlah ujian yang telah selesai.
        $totalFinished = $schedules
            ->where('status', 'finished')
            ->count();

        // Jumlah sesi peserta yang terkunci.
        $totalLocked = $schedules->sum('locked_count');

        // Jadwal terbaru untuk ditampilkan di dashboard.
        $recentSchedules = $schedules
            ->sortByDesc(function ($schedule) {
                return $schedule->exam_date ?? null;
            })
            ->take(8)
            ->values();

        return view('pengawas.dashboard.index', [
            'schedules' => $schedules,
            'totalSchedules' => $totalSchedules,
            'totalParticipants' => $totalParticipants,
            'totalOngoing' => $totalOngoing,
            'totalFinished' => $totalFinished,
            'totalLocked' => $totalLocked,
            'recentSchedules' => $recentSchedules,
        ]);
    }
}
