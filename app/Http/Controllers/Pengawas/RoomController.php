<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    private function authorizePengawas(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk Pengawas.'
        );
    }

    /**
     * Daftar ruang dan jadwal ujian yang dapat diawasi.
     */
    public function index()
    {
        $this->authorizePengawas();

        $schedules = ExamSchedule::with([
            'exam',
            'classRoom',
            'examRoom',
        ])
        ->orderByDesc('exam_date')
        ->orderBy('start_time')
        ->get();

        return view('pengawas.rooms.index', compact('schedules'));
    }
}
