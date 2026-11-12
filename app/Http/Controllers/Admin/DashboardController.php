<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );

        $totalStudents = DB::table('students')->count();

        $totalTeachers = DB::table('teachers')->count();

        $totalExams = DB::table('exams')->count();

        // Sesi yang sudah dimulai tetapi belum selesai.
        $ongoingExams = DB::table('exam_sessions')
            ->whereNotNull('started_at')
            ->whereNull('finished_at')
            ->count();

        return view('admin.dashboard.index', [
            'user' => Auth::user(),
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalExams' => $totalExams,
            'ongoingExams' => $ongoingExams,
        ]);
    }
}
