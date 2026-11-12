<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Exports\GuruResultsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class ResultController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher()
    {
        return Teacher::where('user_id', Auth::id())->first();
    }

    /**
     * Filter kelas dengan mengabaikan spasi dan perbedaan huruf besar/kecil.
     *
     * Contoh:
     * XA = X A
     * XIA = XI A
     * XIIA = XII A
     */
    private function applyClassFilter($query, $column, $className)
    {
        if ($className !== null && $className !== '') {
            $query->whereRaw(
                "REPLACE(UPPER(TRIM({$column})), ' ', '') = REPLACE(UPPER(TRIM(?)), ' ', '')",
                [$className]
            );
        }

        return $query;
    }

    /**
     * Menampilkan daftar hasil ujian dan analisis otomatis.
     */
    public function index(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | DAFTAR PAKET UJIAN MILIK GURU
        |--------------------------------------------------------------------------
        */

        $exams = DB::table('exams')
            ->where('teacher_id', $teacher->id)
            ->orderBy('title')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | QUERY HASIL UJIAN
        |--------------------------------------------------------------------------
        */

        $query = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id')
            ->where('e.teacher_id', $teacher->id);

        if ($request->filled('exam_id')) {
            $query->where('er.exam_id', $request->exam_id);
        }

        if ($request->filled('class_name')) {
            $this->applyClassFilter(
                $query,
                's.class_name',
                $request->class_name
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN NILAI
        |--------------------------------------------------------------------------
        */

        $summary = (clone $query)
            ->selectRaw("
                COUNT(er.id) as total_results,
                COALESCE(AVG(er.final_score), 0) as average_score,
                COALESCE(MAX(er.final_score), 0) as highest_score,
                COALESCE(MIN(er.final_score), 0) as lowest_score,

                SUM(CASE WHEN er.grade_status = 'passed' THEN 1 ELSE 0 END) as passed_count,
                SUM(CASE WHEN er.grade_status = 'failed' THEN 1 ELSE 0 END) as failed_count,
                SUM(CASE WHEN er.grade_status = 'pending' THEN 1 ELSE 0 END) as pending_count,

                SUM(CASE WHEN er.final_score >= 80 THEN 1 ELSE 0 END) as high_count,

                SUM(
                    CASE
                        WHEN er.final_score >= 60 AND er.final_score < 80
                        THEN 1 ELSE 0
                    END
                ) as medium_count,

                SUM(CASE WHEN er.final_score < 60 THEN 1 ELSE 0 END) as low_count
            ")
            ->first();

        /*
        |--------------------------------------------------------------------------
        | DAFTAR HASIL UJIAN
        |--------------------------------------------------------------------------
        */

        $results = (clone $query)
            ->select(
                'er.*',
                'e.title as exam_title',
                'e.duration_minutes as duration',
                'sub.name as subject_name',
                's.full_name as student_name',
                's.nipd',
                's.class_name'
            )
            ->orderByDesc('er.created_at')
            ->paginate(15);

        $results->appends($request->query());

        $results->getCollection()->transform(function ($result) {
            $score = (float) ($result->final_score ?? 0);

            if ($score >= 80) {
                $result->score_category = 'Tinggi';
            } elseif ($score >= 60) {
                $result->score_category = 'Sedang';
            } else {
                $result->score_category = 'Rendah';
            }

            return $result;
        });

        /*
        |--------------------------------------------------------------------------
        | DAFTAR SEMUA KELAS UNTUK FILTER
        |--------------------------------------------------------------------------
        |
        | Mengambil kelas dari tabel master class_rooms.
        | Tidak bergantung pada apakah kelas sudah memiliki hasil ujian.
        |
        */

        $classes = DB::table('class_rooms')
            ->whereNotNull('name')
            ->where('name', '<>', '')
            ->distinct()
            ->orderBy('name')
            ->pluck('name');

        /*
        |--------------------------------------------------------------------------
        | ANALISIS TINGKAT KESULITAN SOAL
        |--------------------------------------------------------------------------
        */

        $questionAnalysis = collect();

        if (
            Schema::hasTable('exam_questions') &&
            Schema::hasTable('questions') &&
            Schema::hasTable('student_answers')
        ) {
            $questionColumns = Schema::getColumnListing('questions');

            $possibleTextColumns = [
                'question_text',
                'question',
                'content',
                'text',
                'body',
            ];

            $textColumn = null;

            foreach ($possibleTextColumns as $column) {
                if (in_array($column, $questionColumns, true)) {
                    $textColumn = $column;
                    break;
                }
            }

            $answerSubquery = DB::table('student_answers')
                ->select('exam_session_id', 'question_id')
                ->selectRaw("
                    MAX(
                        CASE WHEN is_correct = 1
                        THEN 1 ELSE 0 END
                    ) as correct_flag
                ")
                ->groupBy('exam_session_id', 'question_id');

            $questionQuery = DB::table('exam_questions as eq')
                ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                ->join('questions as q', 'q.id', '=', 'eq.question_id')
                ->leftJoin('exam_results as er', 'er.exam_id', '=', 'eq.exam_id')
                ->leftJoin('students as s', 's.id', '=', 'er.student_id')
                ->leftJoinSub(
                    $answerSubquery,
                    'sa',
                    function ($join) {
                        $join->on(
                            'sa.exam_session_id',
                            '=',
                            'er.exam_session_id'
                        )->on(
                            'sa.question_id',
                            '=',
                            'eq.question_id'
                        );
                    }
                )
                ->where('e.teacher_id', $teacher->id);

            if ($request->filled('exam_id')) {
                $questionQuery->where('eq.exam_id', $request->exam_id);
            }

            if ($request->filled('class_name')) {
                $this->applyClassFilter(
                    $questionQuery,
                    's.class_name',
                    $request->class_name
                );
            }

            $questionQuery->select([
                'eq.exam_id',
                'eq.question_id',
                'e.title as exam_title',
            ]);

            if ($textColumn) {
                $questionQuery->addSelect(
                    "q.{$textColumn} as question_text"
                );
            } else {
                $questionQuery->addSelect(
                    DB::raw(
                        "CAST(eq.question_id AS CHAR) as question_text"
                    )
                );
            }

            $questionRows = $questionQuery
                ->selectRaw("
                    COUNT(DISTINCT er.id) as participant_count,
                    SUM(
                        CASE WHEN sa.correct_flag = 1
                        THEN 1 ELSE 0 END
                    ) as correct_count
                ")
                ->groupBy(
                    'eq.exam_id',
                    'eq.question_id',
                    'e.title'
                )
                ->when(
                    $textColumn,
                    function ($builder) use ($textColumn) {
                        $builder->groupBy("q.{$textColumn}");
                    }
                )
                ->get();

            $questionAnalysis = $questionRows->map(function ($question) {
                $participants = (int) $question->participant_count;
                $correct = (int) $question->correct_count;

                $percentage = $participants > 0
                    ? round(($correct / $participants) * 100, 2)
                    : null;

                if ($percentage === null) {
                    $difficulty = 'Belum ada data';
                } elseif ($percentage >= 70) {
                    $difficulty = 'Mudah';
                } elseif ($percentage >= 30) {
                    $difficulty = 'Sedang';
                } else {
                    $difficulty = 'Sulit';
                }

                $question->participant_count = $participants;
                $question->correct_count = $correct;
                $question->correct_percentage = $percentage;
                $question->difficulty = $difficulty;

                return $question;
            });
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN ANALISIS SOAL
        |--------------------------------------------------------------------------
        */

        $easyQuestions = $questionAnalysis
            ->where('difficulty', 'Mudah')
            ->count();

        $mediumQuestions = $questionAnalysis
            ->where('difficulty', 'Sedang')
            ->count();

        $hardQuestions = $questionAnalysis
            ->where('difficulty', 'Sulit')
            ->count();

        $noDataQuestions = $questionAnalysis
            ->where('difficulty', 'Belum ada data')
            ->count();

        $easiestQuestion = $questionAnalysis
            ->whereNotNull('correct_percentage')
            ->sortByDesc('correct_percentage')
            ->first();

        $hardestQuestion = $questionAnalysis
            ->whereNotNull('correct_percentage')
            ->sortBy('correct_percentage')
            ->first();

        return view('guru.results.index', compact(
            'results',
            'exams',
            'classes',
            'summary',
            'questionAnalysis',
            'easyQuestions',
            'mediumQuestions',
            'hardQuestions',
            'noDataQuestions',
            'easiestQuestion',
            'hardestQuestion'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL HASIL UJIAN SISWA
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $result = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id')
            ->where('e.teacher_id', $teacher->id)
            ->where('er.id', $id)
            ->select([
                'er.*',
                'e.title as exam_title',
                'e.duration_minutes as duration',
                'sub.name as subject_name',
                's.full_name as student_name',
                's.nipd',
                's.class_name',
            ])
            ->first();

        if (!$result) {
            abort(404, 'Hasil ujian tidak ditemukan.');
        }

        if (
            !Schema::hasTable('exam_questions') ||
            !Schema::hasTable('questions') ||
            !Schema::hasTable('question_options') ||
            !Schema::hasTable('student_answers')
        ) {
            return redirect()
                ->route('guru.results.index')
                ->with('error', 'Tabel detail jawaban ujian belum tersedia.');
        }

        /*
         * Ambil semua soal sesuai urutan dalam paket ujian.
         */
        $questions = DB::table('exam_questions as eq')
            ->join('questions as q', 'q.id', '=', 'eq.question_id')
            ->where('eq.exam_id', $result->exam_id)
            ->select([
                'eq.id as exam_question_id',
                'eq.question_id',
                'eq.order_number',
                'eq.score as question_score',
                'q.question_text',
                'q.question_type',
                'q.question_image',
                'q.question_media_type',
                'q.explanation',
                'q.points',
            ])
            ->orderBy('eq.order_number')
            ->get();

        /*
         * Ambil seluruh jawaban siswa untuk sesi ujian ini.
         * PGK dapat memiliki lebih dari satu baris untuk satu soal.
         */
        $answers = DB::table('student_answers')
            ->where('exam_session_id', $result->exam_session_id)
            ->get()
            ->groupBy('question_id');

        /*
         * Ambil pilihan jawaban dan kunci jawaban setiap soal.
         */
        $questionIds = $questions->pluck('question_id')->all();

        $options = DB::table('question_options')
            ->whereIn('question_id', $questionIds)
            ->orderBy('order_number')
            ->get()
            ->groupBy('question_id');

        /*
         * Gabungkan soal, opsi, jawaban siswa, dan kunci jawaban.
         */
        $questionDetails = $questions->map(function ($question, $index) use ($answers, $options) {
            $questionAnswers = $answers->get(
                $question->question_id,
                collect()
            );

            $questionOptions = $options->get(
                $question->question_id,
                collect()
            );

            $selectedOptionIds = $questionAnswers
                ->pluck('question_option_id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $correctOptionIds = $questionOptions
                ->where('is_correct', 1)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            $selectedSorted = collect($selectedOptionIds)
                ->sort()
                ->values()
                ->all();

            $hasTextAnswer = $questionAnswers->contains(function ($answer) {
                return !empty($answer->answer_text);
            });

            $isAnswered = !empty($selectedOptionIds) || $hasTextAnswer;

            if ($isAnswered && $correctOptionIds) {
                $isCorrect = $selectedSorted === $correctOptionIds;
            } elseif ($isAnswered) {
                $storedCorrect = $questionAnswers
                    ->pluck('is_correct')
                    ->filter(fn ($value) => $value !== null)
                    ->map(fn ($value) => (int) $value);

                $isCorrect = $storedCorrect->isNotEmpty()
                    ? $storedCorrect->every(fn ($value) => $value === 1)
                    : null;
            } else {
                $isCorrect = false;
            }

            $earnedScore = (float) $questionAnswers->sum('score');

            $question->number = $index + 1;
            $question->options = $questionOptions;
            $question->answers = $questionAnswers;
            $question->selected_option_ids = $selectedOptionIds;
            $question->correct_option_ids = $correctOptionIds;
            $question->is_answered = $isAnswered;
            $question->is_correct = $isCorrect;
            $question->earned_score = $earnedScore;

            $question->student_text_answer = $questionAnswers
                ->pluck('answer_text')
                ->filter()
                ->implode("\n");

            return $question;
        });

        $detailSummary = [
            'total' => $questionDetails->count(),
            'answered' => $questionDetails
                ->where('is_answered', true)
                ->count(),
            'unanswered' => $questionDetails
                ->where('is_answered', false)
                ->count(),
            'correct' => $questionDetails
                ->where('is_correct', true)
                ->count(),
            'wrong' => $questionDetails
                ->where('is_correct', false)
                ->where('is_answered', true)
                ->count(),
            'earned_score' => $questionDetails->sum('earned_score'),
        ];

        $examSession = DB::table('exam_sessions')
            ->where('id', $result->exam_session_id)
            ->first();

        return view('guru.results.show', compact(
            'result',
            'questionDetails',
            'detailSummary',
            'examSession'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ALIAS DETAIL HASIL UJIAN
    |--------------------------------------------------------------------------
    */

    public function detail($id)
    {
        return $this->show($id);
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK LAPORAN HASIL UJIAN PDF
    |--------------------------------------------------------------------------
    */

    public function pdf(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $query = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id')
            ->where('e.teacher_id', $teacher->id);

        if ($request->filled('exam_id')) {
            $query->where('er.exam_id', $request->exam_id);
        }

        if ($request->filled('class_name')) {
            $this->applyClassFilter(
                $query,
                's.class_name',
                $request->class_name
            );
        }

        $results = $query
            ->select([
                'er.id',
                'er.exam_session_id',
                'er.exam_id',
                'er.student_id',
                'er.total_questions',
                'er.correct_answers',
                'er.wrong_answers',
                'er.unanswered',
                'er.total_score',
                'er.final_score',
                'er.grade_status',
                'er.graded_at',
                'er.created_at',
                'e.title as exam_title',
                'sub.name as subject_name',
                's.full_name as student_name',
                's.nipd',
                's.class_name',
            ])
            ->orderByDesc('er.final_score')
            ->orderBy('s.full_name')
            ->get();

        $rank = 0;

        $results = $results->map(function ($result) use (&$rank) {
            $rank++;

            $score = (float) ($result->final_score ?? 0);

            if ($score >= 80) {
                $result->score_category = 'Tinggi';
            } elseif ($score >= 60) {
                $result->score_category = 'Sedang';
            } else {
                $result->score_category = 'Rendah';
            }

            $result->rank = $rank;

            return $result;
        });

        $totalResults = $results->count();

        $summary = (object) [
            'total_results' => $totalResults,

            'average_score' => $totalResults > 0
                ? round($results->avg('final_score'), 2)
                : 0,

            'highest_score' => $totalResults > 0
                ? $results->max('final_score')
                : 0,

            'lowest_score' => $totalResults > 0
                ? $results->min('final_score')
                : 0,

            'passed_count' => $results
                ->where('grade_status', 'passed')
                ->count(),

            'failed_count' => $results
                ->where('grade_status', 'failed')
                ->count(),

            'pending_count' => $results
                ->where('grade_status', 'pending')
                ->count(),

            'high_count' => $results
                ->where('score_category', 'Tinggi')
                ->count(),

            'medium_count' => $results
                ->where('score_category', 'Sedang')
                ->count(),

            'low_count' => $results
                ->where('score_category', 'Rendah')
                ->count(),
        ];

        $examFilter = 'Semua Ujian';

        if ($request->filled('exam_id')) {
            $exam = DB::table('exams')
                ->where('teacher_id', $teacher->id)
                ->where('id', $request->exam_id)
                ->first();

            $examFilter = $exam
                ? $exam->title
                : 'Ujian tidak ditemukan';
        }

        $classFilter = $request->filled('class_name')
            ? $request->class_name
            : 'Semua Kelas';

        $pdf = Pdf::loadView('guru.results.pdf', [
            'results' => $results,
            'summary' => $summary,
            'examFilter' => $examFilter,
            'classFilter' => $classFilter,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-hasil-ujian.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT LAPORAN HASIL UJIAN EXCEL
    |--------------------------------------------------------------------------
    */

    public function excel(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | QUERY HASIL UJIAN
        |--------------------------------------------------------------------------
        */

        $query = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id')
            ->where('e.teacher_id', $teacher->id);

        /*
        |--------------------------------------------------------------------------
        | FILTER PAKET UJIAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('exam_id')) {
            $query->where('er.exam_id', $request->exam_id);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KELAS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('class_name')) {
            $this->applyClassFilter(
                $query,
                's.class_name',
                $request->class_name
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA HASIL UJIAN TANPA PAGINATION
        |--------------------------------------------------------------------------
        */

        $results = $query
            ->select([
                'er.id',
                'er.exam_session_id',
                'er.exam_id',
                'er.student_id',
                'er.total_questions',
                'er.correct_answers',
                'er.wrong_answers',
                'er.unanswered',
                'er.total_score',
                'er.final_score',
                'er.grade_status',
                'er.graded_at',
                'er.created_at',
                'e.title as exam_title',
                'e.duration_minutes as duration',
                'sub.name as subject_name',
                's.full_name as student_name',
                's.nipd',
                's.class_name',
            ])
            ->orderByDesc('er.final_score')
            ->orderBy('s.full_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KATEGORI NILAI DAN PERINGKAT
        |--------------------------------------------------------------------------
        */

        $results = $results->values()->map(function ($result, $index) {

            $score = (float) ($result->final_score ?? 0);

            if ($score >= 80) {
                $result->score_category = 'Tinggi';
            } elseif ($score >= 60) {
                $result->score_category = 'Sedang';
            } else {
                $result->score_category = 'Rendah';
            }

            $result->rank = $index + 1;

            return $result;
        });

        /*
        |--------------------------------------------------------------------------
        | NAMA FILE EXCEL
        |--------------------------------------------------------------------------
        */

        $filename = 'laporan-hasil-ujian-'
            . now()->format('Ymd-His')
            . '.xlsx';

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD EXCEL
        |--------------------------------------------------------------------------
        */

        return Excel::download(
            new GuruResultsExport($results),
            $filename
        );
    }
}
