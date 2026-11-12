<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Models\StudentAnswer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    /**
     * Menampilkan seluruh hasil ujian untuk Administrator.
     */
    public function index(Request $request)
    {
        $exams = DB::table('exams')
            ->leftJoin('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->select(
                'exams.id',
                'exams.title',
                'subjects.name as subject_name'
            )
            ->orderBy('exams.title')
            ->get();

        $query = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id');

        if ($request->filled('exam_id')) {
            $query->where('er.exam_id', $request->exam_id);
        }

        if ($request->filled('class_name')) {
            $query->where('s.class_name', $request->class_name);
        }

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
                SUM(CASE WHEN er.final_score >= 60 AND er.final_score < 80 THEN 1 ELSE 0 END) as medium_count,
                SUM(CASE WHEN er.final_score < 60 THEN 1 ELSE 0 END) as low_count
            ")
            ->first();

        $results = (clone $query)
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

        $classes = DB::table('students')
            ->join(
                'exam_results',
                'exam_results.student_id',
                '=',
                'students.id'
            )
            ->whereNotNull('students.class_name')
            ->where('students.class_name', '!=', '')
            ->distinct()
            ->orderBy('students.class_name')
            ->pluck('students.class_name');

        return view('admin.results.index', compact(
            'results',
            'exams',
            'classes',
            'summary'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL HASIL UJIAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $result = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id')
            ->where('er.id', $id)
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
                'er.graded_by',
                'er.teacher_notes',
                'er.created_at',

                'e.title as exam_title',
                'e.description as exam_description',
                'e.duration_minutes',
                'e.passing_grade',
                'e.question_bank_id',

                'sub.name as subject_name',

                's.full_name as student_name',
                's.nipd',
                's.class_name',
                's.gender',
            ])
            ->firstOrFail();

        $questions = collect();

        if (!empty($result->question_bank_id)) {
            $questionQuery = DB::table('questions as q')
                ->where('q.question_bank_id', $result->question_bank_id);

            if (!empty($result->exam_session_id)) {
                $questionQuery
                    ->leftJoin('student_answers as sa', function ($join) use ($result) {
                        $join->on('sa.question_id', '=', 'q.id')
                            ->where(
                                'sa.exam_session_id',
                                '=',
                                $result->exam_session_id
                            );
                    })
                    ->leftJoin(
                        'question_options as selected',
                        'selected.id',
                        '=',
                        'sa.question_option_id'
                    );
            }

            $selectFields = [
                'q.id',
                'q.question_text',
                'q.question_image',
                'q.question_media_type',
                'q.type',
                'q.score as question_score',
                'q.difficulty',
                'q.explanation',
                'q.order_number',
            ];

            if (!empty($result->exam_session_id)) {
                $selectFields = array_merge($selectFields, [
                    'sa.id as answer_id',
                    'sa.question_option_id',
                    'sa.answer_text',
                    'sa.is_correct as answer_is_correct',
                    'sa.score as earned_score',
                    'sa.answered_at',

                    'selected.option_label as selected_option_label',
                    'selected.option_text as selected_option_text',
                    'selected.option_image as selected_option_image',
                    'selected.is_correct as selected_option_is_correct',
                ]);
            }

            $questions = $questionQuery
                ->select($selectFields)
                ->orderBy('q.order_number')
                ->get();

            $questionIds = $questions->pluck('id')->all();

            $options = DB::table('question_options')
                ->whereIn('question_id', $questionIds)
                ->orderBy('order_number')
                ->get()
                ->groupBy('question_id');

            $questions->transform(function ($question) use ($options, $result) {
                $question->options = $options->get($question->id, collect());

                $question->correct_options = $question->options
                    ->where('is_correct', 1)
                    ->values();

                $hasSession = !empty($result->exam_session_id);

                $hasAnswer = $hasSession && (
                    !empty($question->question_option_id) ||
                    trim((string) ($question->answer_text ?? '')) !== ''
                );

                $question->is_unanswered = !$hasAnswer;

                if (!$hasAnswer) {
                    $question->answer_status = 'unanswered';
                } else {
                    $isCorrect = $question->answer_is_correct;

                    if ($isCorrect === null) {
                        $question->answer_status = 'pending';
                    } elseif ((int) $isCorrect === 1) {
                        $question->answer_status = 'correct';
                    } else {
                        $question->answer_status = 'wrong';
                    }
                }

                return $question;
            });
        }

        $summary = (object) [
            'total_questions' => (int) $result->total_questions,
            'correct_answers' => (int) $result->correct_answers,
            'wrong_answers' => (int) $result->wrong_answers,
            'unanswered' => (int) $result->unanswered,
            'final_score' => (float) $result->final_score,
            'total_score' => (float) $result->total_score,
        ];

        return view('admin.results.show', compact(
            'result',
            'questions',
            'summary'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | KOREKSI JAWABAN MANUAL OLEH ADMIN
    |--------------------------------------------------------------------------
    */

    public function updateAnswer(Request $request, $id)
    {
        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'is_correct' => ['required', 'boolean'],
            'teacher_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'question_id.required' => 'Soal tidak ditemukan.',
            'is_correct.required' => 'Pilih status benar atau salah.',
            'is_correct.boolean' => 'Status jawaban tidak valid.',
            'teacher_notes.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($id, $validated) {

            // Kunci hasil ujian agar tidak dikoreksi bersamaan.
            $result = DB::table('exam_results')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$result) {
                abort(404, 'Hasil ujian tidak ditemukan.');
            }

            if (empty($result->exam_session_id)) {
                abort(422, 'Hasil ujian ini tidak memiliki sesi ujian.');
            }

            // Ambil sesi dan soal sesuai relasi ujian yang sebenarnya.
            $session = ExamSession::with([
                'exam.questions.question.options',
            ])
                ->where('id', $result->exam_session_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($session->status !== 'finished') {
                abort(422, 'Koreksi hanya dapat dilakukan setelah ujian selesai.');
            }

            // Pastikan soal termasuk dalam paket ujian tersebut.
            $examQuestions = $session->exam->questions;

            $questionIds = $examQuestions
                ->map(function ($examQuestion) {
                    return $examQuestion->question
                        ? (int) $examQuestion->question->id
                        : null;
                })
                ->filter()
                ->values();

            $questionId = (int) $validated['question_id'];

            if (!$questionIds->contains($questionId)) {
                abort(422, 'Soal tidak termasuk dalam ujian ini.');
            }

            // Ambil jawaban siswa untuk soal yang dikoreksi.
            $answer = StudentAnswer::where('exam_session_id', $session->id)
                ->where('question_id', $questionId)
                ->lockForUpdate()
                ->first();

            if (!$answer) {
                abort(422, 'Jawaban siswa untuk soal ini tidak ditemukan.');
            }

            $hasAnswer = !empty($answer->question_option_id)
                || trim((string) $answer->answer_text) !== '';

            if (!$hasAnswer) {
                abort(422, 'Soal belum dijawab siswa dan tidak dapat dikoreksi.');
            }

            // Simpan hasil koreksi admin.
            $isCorrect = (bool) $validated['is_correct'];

            $answer->update([
                'is_correct' => $isCorrect,
                'score' => $isCorrect ? 1 : 0,
            ]);

            /*
             * Hitung ulang seluruh hasil berdasarkan soal ujian.
             * Rumus dipertahankan sama seperti finishSession() siswa.
             */

            $answers = StudentAnswer::where('exam_session_id', $session->id)
                ->get()
                ->keyBy('question_id');

            $totalQuestions = 0;
            $correctAnswers = 0;
            $wrongAnswers = 0;
            $unanswered = 0;

            foreach ($examQuestions as $examQuestion) {
                $question = $examQuestion->question;

                if (!$question) {
                    continue;
                }

                $totalQuestions++;

                $studentAnswer = $answers->get($question->id);

                $hasStudentAnswer = $studentAnswer && (
                    !empty($studentAnswer->question_option_id) ||
                    trim((string) $studentAnswer->answer_text) !== ''
                );

                if (!$hasStudentAnswer) {
                    $unanswered++;
                    continue;
                }

                $correct = (bool) $studentAnswer->is_correct;

                if ($correct) {
                    $correctAnswers++;
                } else {
                    $wrongAnswers++;
                }

                // Samakan skor jawaban dengan status benar/salah.
                if ((float) $studentAnswer->score !== ($correct ? 1.0 : 0.0)) {
                    $studentAnswer->update([
                        'score' => $correct ? 1 : 0,
                    ]);
                }
            }

            $finalScore = $totalQuestions > 0
                ? round(($correctAnswers / $totalQuestions) * 100, 2)
                : 0;

            $passingGrade = (float) (
                $session->exam->passing_grade ?? 0
            );

            $gradeStatus = $finalScore >= $passingGrade
                ? 'passed'
                : 'failed';

            // Perbarui rekap hasil ujian.
            DB::table('exam_results')
                ->where('id', $id)
                ->update([
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctAnswers,
                    'wrong_answers' => $wrongAnswers,
                    'unanswered' => $unanswered,
                    'total_score' => $correctAnswers,
                    'final_score' => $finalScore,
                    'grade_status' => $gradeStatus,
                    'graded_by' => Auth::id(),
                    'graded_at' => now(),
                    'teacher_notes' => $validated['teacher_notes'] ?? null,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.results.show', $id)
            ->with('success', 'Koreksi jawaban berhasil disimpan dan nilai ujian telah diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK LAPORAN HASIL UJIAN PDF
    |--------------------------------------------------------------------------
    */

    public function pdf(Request $request)
    {
        $query = DB::table('exam_results as er')
            ->join('exams as e', 'e.id', '=', 'er.exam_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'e.subject_id');

        if ($request->filled('exam_id')) {
            $query->where('er.exam_id', $request->exam_id);
        }

        if ($request->filled('class_name')) {
            $query->where('s.class_name', $request->class_name);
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
            'passed_count' => $results->where('grade_status', 'passed')->count(),
            'failed_count' => $results->where('grade_status', 'failed')->count(),
            'pending_count' => $results->where('grade_status', 'pending')->count(),
            'high_count' => $results->where('score_category', 'Tinggi')->count(),
            'medium_count' => $results->where('score_category', 'Sedang')->count(),
            'low_count' => $results->where('score_category', 'Rendah')->count(),
        ];

        $examFilter = 'Semua Ujian';

        if ($request->filled('exam_id')) {
            $exam = DB::table('exams')
                ->where('id', $request->exam_id)
                ->first();

            $examFilter = $exam
                ? $exam->title
                : 'Ujian tidak ditemukan';
        }

        $classFilter = $request->filled('class_name')
            ? $request->class_name
            : 'Semua Kelas';

        $pdf = Pdf::loadView('admin.results.pdf', [
            'results' => $results,
            'summary' => $summary,
            'examFilter' => $examFilter,
            'classFilter' => $classFilter,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-hasil-ujian-admin.pdf');
    }
}