<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil data guru yang sedang login
        $teacher = DB::table('teachers')
            ->where('user_id', $user->id)
            ->first();

        // Statistik awal
        $totalBankSoal = 0;
        $totalSoal = 0;
        $totalUjian = 0;
        $totalPenilaian = 0;

        if ($teacher) {

            // ==========================================
            // TOTAL BANK SOAL
            // ==========================================

            if (
                Schema::hasTable('question_banks') &&
                Schema::hasColumn('question_banks', 'teacher_id')
            ) {
                $totalBankSoal = DB::table('question_banks')
                    ->where('teacher_id', $teacher->id)
                    ->count();
            }

            // ==========================================
            // TOTAL PERTANYAAN
            // ==========================================

            if (
                Schema::hasTable('questions') &&
                Schema::hasTable('question_banks') &&
                Schema::hasColumn('questions', 'question_bank_id') &&
                Schema::hasColumn('question_banks', 'teacher_id')
            ) {
                $totalSoal = DB::table('questions')
                    ->join(
                        'question_banks',
                        'questions.question_bank_id',
                        '=',
                        'question_banks.id'
                    )
                    ->where('question_banks.teacher_id', $teacher->id)
                    ->count('questions.id');
            }

            // ==========================================
            // TOTAL PAKET UJIAN
            // ==========================================

            if (
                Schema::hasTable('exams') &&
                Schema::hasColumn('exams', 'teacher_id')
            ) {
                $totalUjian = DB::table('exams')
                    ->where('teacher_id', $teacher->id)
                    ->count();
            }
        }

        // ==========================================
        // TOTAL PENILAIAN
        // ==========================================
        // Akan dihubungkan setelah struktur tabel
        // hasil ujian dipastikan.

        return view('guru.dashboard', compact(
            'totalBankSoal',
            'totalSoal',
            'totalUjian',
            'totalPenilaian'
        ));
    }
}
