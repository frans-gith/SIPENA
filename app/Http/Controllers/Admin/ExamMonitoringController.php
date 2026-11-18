<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ExamMonitoringService;
use Illuminate\Support\Facades\Auth;

class ExamMonitoringController extends Controller
{
    protected ExamMonitoringService $monitoring;

    public function __construct(ExamMonitoringService $monitoring)
    {
        $this->monitoring = $monitoring;
    }

    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Akses hanya untuk administrator.'
        );
    }

    /**
     * Halaman utama monitoring seluruh jadwal ujian.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $schedules = $this->monitoring->getSchedules();
        $summary = $this->monitoring->getSummary();

        return view(
            'admin.monitoring.index',
            compact('schedules', 'summary')
        );
    }

    /**
     * Detail monitoring satu jadwal ujian.
     */
    public function show($id)
    {
        $this->authorizeAdmin();

        $data = $this->monitoring->getScheduleDetail($id);

        abort_if(
            !$data,
            404,
            'Jadwal ujian tidak ditemukan.'
        );

        return view('admin.monitoring.detail', $data);
    }
}