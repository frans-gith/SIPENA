<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ExamMonitoringService;
use Illuminate\Support\Facades\Auth;

class ExamMonitoringController extends Controller
{
    protected $monitoring;

    public function __construct(ExamMonitoringService $monitoring)
    {
        $this->monitoring = $monitoring;
    }

    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Akses hanya untuk administrator.'
        );
    }

    public function index()
    {
        $this->authorizeAdmin();

        $schedules = $this->monitoring->getSchedules();
        $summary = $this->monitoring->getSummary();

        return view('admin.monitoring.index', compact(
            'schedules',
            'summary'
        ));
    }

    public function show($id)
    {
        $this->authorizeAdmin();

        $schedule = $this->monitoring->getScheduleDetail($id);

        abort_if(!$schedule, 404, 'Jadwal ujian tidak ditemukan.');

        return view('admin.monitoring.detail', compact('schedule'));
    }
}