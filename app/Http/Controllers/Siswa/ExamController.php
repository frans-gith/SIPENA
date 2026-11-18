<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ExamSession;
use App\Models\Student;
use App\Models\StudentAnswer;
use App\Models\ExamResult;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExamController extends Controller
{
    /**
     * Memulai atau melanjutkan ujian siswa.
     */
    public function start(Request $request, $scheduleId)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'siswa') {
            abort(403, 'Anda tidak memiliki akses untuk mengikuti ujian.');
        }

        $student = Student::where('user_id', $user->id)->first();

        if (!$student) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        $schedule = ExamSchedule::with([
            'exam',
            'classRoom',
            'examRoom',
        ])->findOrFail($scheduleId);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KELAS SISWA
        |--------------------------------------------------------------------------
        | Semua siswa dalam kelas jadwal boleh mengikuti ujian.
        | Tidak diwajibkan terdaftar di exam_room_students.
        */

        $studentClass = strtoupper(
            str_replace(' ', '', trim($student->class_name ?? ''))
        );

        $scheduleClass = strtoupper(
            str_replace(' ', '', trim($schedule->classRoom->name ?? ''))
        );

        if ($studentClass !== $scheduleClass) {
            abort(403, 'Jadwal ujian ini bukan untuk kelas Anda.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PAKET UJIAN
        |--------------------------------------------------------------------------
        */

        if (
            !$schedule->exam ||
            !in_array($schedule->exam->status, ['published', 'ongoing'])
        ) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Ujian belum diterbitkan oleh guru.');
        }

        /*
        |--------------------------------------------------------------------------
        | CEK STATUS JADWAL
        |--------------------------------------------------------------------------
        */

        if (in_array($schedule->status, ['finished', 'cancelled'])) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Jadwal ujian sudah selesai atau dibatalkan.');
        }

        /*
        |--------------------------------------------------------------------------
        | CEK SESI LAMA TERLEBIH DAHULU
        |--------------------------------------------------------------------------
        */

        $session = ExamSession::where('exam_schedule_id', $schedule->id)
            ->where('student_id', $student->id)
            ->first();

        if ($session && $session->status === 'finished') {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Anda sudah menyelesaikan ujian ini.');
        }

        if ($session && $session->status === 'in_progress') {

            if ($session->is_locked) {
                return redirect()
                    ->route('siswa.exam-room')
                    ->with('error', 'Sesi ujian Anda sedang dikunci. Hubungi pengawas.');
            }

            // Lanjutkan sesi lama, jangan membuat sesi baru.
            return $this->showExam($session);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JADWAL UNTUK SISWA YANG BELUM MEMILIKI SESI
        |--------------------------------------------------------------------------
        */

        $timezone = config('app.timezone', 'Asia/Jakarta');
        $now = Carbon::now($timezone);

        $examDate = Carbon::parse($schedule->exam_date, $timezone);

        $startTime = Carbon::parse(
            $examDate->format('Y-m-d') . ' ' . $schedule->start_time,
            $timezone
        );

        $endTime = Carbon::parse(
            $examDate->format('Y-m-d') . ' ' . $schedule->end_time,
            $timezone
        );

        if ($now->lt($startTime)) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Ujian belum dimulai. Silakan kembali pada waktu yang telah ditentukan.');
        }

        if ($now->gte($endTime)) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Waktu pelaksanaan ujian sudah berakhir.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TOKEN UNTUK SESI BARU
        |--------------------------------------------------------------------------
        */

        if ($schedule->token_required) {
            if (!$request->filled('token')) {
                return view('siswa.exam-token', compact('schedule'));
            }

            $submittedToken = strtoupper(trim($request->input('token')));
            $storedToken = strtoupper(trim((string) $schedule->token));

            if (
                $storedToken === '' ||
                !hash_equals($storedToken, $submittedToken)
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'Token ujian yang Anda masukkan salah.');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT SESI BARU
        |--------------------------------------------------------------------------
        */

        $session = DB::transaction(function () use (
            $schedule,
            $student,
            $request,
            $now
        ) {
            $existing = ExamSession::where('exam_schedule_id', $schedule->id)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            $duration = max(1, (int) $schedule->exam->duration_minutes);

            return ExamSession::create([
                'exam_id' => $schedule->exam_id,
                'exam_schedule_id' => $schedule->id,
                'student_id' => $student->id,
                'started_at' => $now,
                'last_activity_at' => $now,
                'remaining_seconds' => $duration * 60,
                'status' => 'in_progress',
                'is_locked' => false,
                'ip_address' => $request->ip(),
                'user_agent' => substr(
                    (string) $request->userAgent(),
                    0,
                    1000
                ),
            ]);
        });

        if ($session->status === 'finished') {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Anda sudah menyelesaikan ujian ini.');
        }

        if ($session->is_locked) {
            return redirect()
                ->route('siswa.exam-room')
                ->with('error', 'Sesi ujian Anda sedang dikunci. Hubungi pengawas.');
        }

        return $this->showExam($session);
    }

    /**
     * Menampilkan halaman pengerjaan ujian.
     */
    private function showExam(ExamSession $session)
    {
        $session->load([
            'exam.questions.question.options',
            'answers',
        ]);

        if (!$session->exam) {
            abort(404, 'Data ujian tidak ditemukan.');
        }

        $duration = max(1, (int) $session->exam->duration_minutes);

        $startedAt = $session->started_at
            ? Carbon::parse($session->started_at)
            : Carbon::now();

        $deadline = $startedAt->copy()->addMinutes($duration);

        $remainingSeconds = max(
            0,
            Carbon::now()->diffInSeconds($deadline, false)
        );

        if ($remainingSeconds <= 0) {
            $this->finishSession($session);

            return redirect()
                ->route('siswa.exam-room')
                ->with('success', 'Waktu ujian habis. Jawaban Anda telah dikumpulkan.');
        }

        $session->update([
            'remaining_seconds' => $remainingSeconds,
            'last_activity_at' => Carbon::now(),
        ]);

        $doubtfulQuestionIds = DB::table('student_answer_flags')
            ->where('exam_session_id', $session->id)
            ->where('is_doubtful', true)
            ->pluck('question_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        return view('siswa.exam', [
            'session' => $session,
            'exam' => $session->exam,
            'questions' => $session->exam->questions,
            'answers' => $session->answers,
            'remainingSeconds' => $remainingSeconds,
            'doubtfulQuestionIds' => $doubtfulQuestionIds,
        ]);
    }

    /**
     * Memastikan sesi benar-benar milik siswa yang sedang login.
     */
    private function getStudentSession($sessionId)
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $session = ExamSession::with('exam')
            ->where('id', $sessionId)
            ->where('student_id', $student->id)
            ->firstOrFail();

        if ($session->status !== 'in_progress') {
            abort(403, 'Sesi ujian ini sudah tidak aktif.');
        }

        if ($session->is_locked) {
            abort(403, 'Sesi ujian sedang dikunci.');
        }

        return $session;
    }

    /**
     * Menyimpan jawaban pilihan ganda dan pilihan ganda kompleks.
     */
    public function saveAnswer(Request $request, $sessionId)
    {
        $request->validate([
            'question_id' => ['required', 'integer'],
        ]);

        $session = $this->getStudentSession($sessionId);

        $duration = max(1, (int) $session->exam->duration_minutes);

        $deadline = Carbon::parse($session->started_at)
            ->addMinutes($duration);

        if (Carbon::now()->gte($deadline)) {
            $this->finishSession($session);

            return response()->json([
                'success' => false,
                'message' => 'Waktu ujian sudah habis.',
                'expired' => true,
            ], 422);
        }

        $examQuestion = $session->exam->questions()
            ->where('question_id', $request->question_id)
            ->first();

        if (!$examQuestion || !$examQuestion->question) {
            abort(403, 'Soal tidak termasuk dalam ujian ini.');
        }

        $question = $examQuestion->question;

        if ($question->question_type === 'multiple_select') {
            $rawIds = $request->input('question_option_ids', '[]');

            if (!is_string($rawIds)) {
                abort(422, 'Format jawaban PGK tidak valid.');
            }

            $selectedIds = json_decode($rawIds, true);

            if (!is_array($selectedIds)) {
                abort(422, 'Format jawaban PGK tidak valid.');
            }

            $selectedIds = array_values(array_unique(
                array_map('intval', $selectedIds)
            ));

            if (count($selectedIds) > 0) {
                $validCount = DB::table('question_options')
                    ->where('question_id', $question->id)
                    ->whereIn('id', $selectedIds)
                    ->count();

                if ($validCount !== count($selectedIds)) {
                    abort(422, 'Terdapat pilihan jawaban yang tidak valid.');
                }
            }

            StudentAnswer::updateOrCreate(
                [
                    'exam_session_id' => $session->id,
                    'question_id' => $question->id,
                ],
                [
                    'question_option_id' => null,
                    'answer_text' => json_encode($selectedIds),
                    'is_correct' => null,
                    'score' => 0,
                    'answered_at' => Carbon::now(),
                ]
            );
        } else {
            $request->validate([
                'question_option_id' => ['required', 'integer'],
            ]);

            $option = DB::table('question_options')
                ->where('id', $request->question_option_id)
                ->where('question_id', $question->id)
                ->first();

            if (!$option) {
                abort(422, 'Pilihan jawaban tidak valid.');
            }

            StudentAnswer::updateOrCreate(
                [
                    'exam_session_id' => $session->id,
                    'question_id' => $question->id,
                ],
                [
                    'question_option_id' => $request->question_option_id,
                    'answer_text' => null,
                    'is_correct' => null,
                    'score' => 0,
                    'answered_at' => Carbon::now(),
                ]
            );
        }

        $session->update([
            'last_activity_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jawaban berhasil disimpan.',
        ]);
    }

    /**
     * Menyimpan atau menghapus tanda ragu-ragu pada soal.
     */
    public function toggleDoubtful(Request $request, $sessionId)
    {
        $request->validate([
            'question_id' => ['required', 'integer'],
            'is_doubtful' => ['required', 'boolean'],
        ]);

        $session = $this->getStudentSession($sessionId);

        $duration = max(1, (int) $session->exam->duration_minutes);

        $deadline = Carbon::parse($session->started_at)
            ->addMinutes($duration);

        if (Carbon::now()->gte($deadline)) {
            $this->finishSession($session);

            return response()->json([
                'success' => false,
                'message' => 'Waktu ujian sudah habis.',
                'expired' => true,
            ], 422);
        }

        $questionId = (int) $request->question_id;

        $examQuestion = $session->exam->questions()
            ->where('question_id', $questionId)
            ->first();

        if (!$examQuestion) {
            abort(403, 'Soal tidak termasuk dalam ujian ini.');
        }

        $isDoubtful = $request->boolean('is_doubtful');

        if ($isDoubtful) {
            DB::table('student_answer_flags')->updateOrInsert(
                [
                    'exam_session_id' => $session->id,
                    'question_id' => $questionId,
                ],
                [
                    'is_doubtful' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        } else {
            DB::table('student_answer_flags')
                ->where('exam_session_id', $session->id)
                ->where('question_id', $questionId)
                ->delete();
        }

        $session->update([
            'last_activity_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'is_doubtful' => $isDoubtful,
            'message' => $isDoubtful
                ? 'Soal ditandai ragu-ragu.'
                : 'Tanda ragu-ragu berhasil dihapus.',
        ]);
    }

    /**
     * Melaporkan pelanggaran ketika siswa meninggalkan halaman ujian.
     * Sesi otomatis dikunci setelah mencapai batas pelanggaran.
     */
    public function reportViolation(Request $request, $sessionId)
    {
        if (!Auth::check() || Auth::user()->role !== 'siswa') {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak diizinkan.',
            ], 403);
        }

        $validated = $request->validate([
            'event_type' => [
                'required',
                'string',
                'in:tab_switch,page_exit',
            ],
        ]);

        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.',
            ], 403);
        }

        $violationLimit = max(
            1,
            (int) Setting::getValue('violation_limit', 3)
        );

        $result = DB::transaction(function () use (
            $sessionId,
            $student,
            $validated,
            $violationLimit
        ) {
            $session = ExamSession::where('id', $sessionId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($session->status !== 'in_progress') {
                return [
                    'success' => false,
                    'locked' => false,
                    'message' => 'Sesi ujian sudah tidak aktif.',
                ];
            }

            if ($session->is_locked) {
                return [
                    'success' => true,
                    'locked' => true,
                    'already_locked' => true,
                    'violation_count' => (int) $session->violation_count,
                    'violation_limit' => $violationLimit,
                    'message' => 'Sesi ujian sudah dikunci. Hubungi pengawas.',
                ];
            }

            $session->violation_count =
                (int) $session->violation_count + 1;

            $shouldLock = $session->violation_count >= $violationLimit;

            if ($shouldLock) {
                $session->is_locked = true;
                $session->locked_at = Carbon::now();

                $session->lock_count =
                    (int) $session->lock_count + 1;
            }

            $session->last_activity_at = Carbon::now();
            $session->save();

            return [
                'success' => true,
                'locked' => $shouldLock,
                'event_type' => $validated['event_type'],
                'violation_count' => (int) $session->violation_count,
                'violation_limit' => $violationLimit,
                'remaining_violations' => max(
                    0,
                    $violationLimit - (int) $session->violation_count
                ),
                'message' => $shouldLock
                    ? 'Batas pelanggaran tercapai. Sesi ujian Anda dikunci. Hubungi pengawas.'
                    : 'Pelanggaran tercatat. Silakan kembali ke halaman ujian.',
            ];
        });

        return response()->json($result);
    }

    /**
     * Mengecek status sesi ujian siswa.
     */
    public function examStatus($sessionId)
    {
        if (!Auth::check() || Auth::user()->role !== 'siswa') {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak diizinkan.',
            ], 403);
        }

        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.',
            ], 403);
        }

        $session = ExamSession::where('id', $sessionId)
            ->where('student_id', $student->id)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'status' => $session->status,
            'is_locked' => (bool) $session->is_locked,
            'remaining_seconds' => (int) $session->remaining_seconds,
            'message' => $session->is_locked
                ? 'Ujian sedang dikunci oleh pengawas.'
                : 'Sesi ujian aktif.',
        ]);
    }

    /**
     * Mengumpulkan ujian secara manual atau otomatis.
     */
    public function submit(Request $request, $sessionId)
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $session = ExamSession::where('id', $sessionId)
            ->where('student_id', $student->id)
            ->firstOrFail();

        if ($session->status === 'finished') {
            return response()->json([
                'success' => true,
                'message' => 'Ujian sudah pernah dikumpulkan.',
                'redirect' => route('siswa.exam-room'),
            ]);
        }

        if ($session->status !== 'in_progress' || $session->is_locked) {
            abort(403, 'Sesi ujian tidak dapat dikumpulkan.');
        }

        $this->finishSession($session);

        return response()->json([
            'success' => true,
            'message' => 'Ujian berhasil dikumpulkan.',
            'redirect' => route('siswa.exam-room'),
        ]);
    }

    /**
     * Menghitung nilai dan menyimpan hasil ujian.
     */
    private function finishSession(ExamSession $session)
    {
        return DB::transaction(function () use ($session) {
            $lockedSession = ExamSession::where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->status === 'finished') {
                return ExamResult::where(
                    'exam_session_id',
                    $lockedSession->id
                )->first();
            }

            $lockedSession->load('exam.questions.question.options');

            $examQuestions = $lockedSession->exam->questions;

            $totalQuestions = 0;
            $correctAnswers = 0;
            $wrongAnswers = 0;
            $unanswered = 0;

            $totalPossiblePoints = 0;
            $totalEarnedPoints = 0;

            foreach ($examQuestions as $examQuestion) {
                $question = $examQuestion->question;

                if (!$question) {
                    continue;
                }

                $totalQuestions++;

                $questionPoints = max(0, (float) $question->points);

                $totalPossiblePoints += $questionPoints;

                $answer = StudentAnswer::where('exam_session_id', $lockedSession->id)
                    ->where('question_id', $question->id)
                    ->first();

                if (!$answer) {
                    $unanswered++;
                    continue;
                }

                $isCorrect = false;
                $hasAnswer = false;

                if ($question->question_type === 'multiple_select') {
                    $selectedIds = json_decode(
                        $answer->answer_text ?? '[]',
                        true
                    );

                    if (!is_array($selectedIds)) {
                        $selectedIds = [];
                    }

                    $selectedIds = array_map('intval', $selectedIds);

                    $correctIds = $question->options
                        ->filter(function ($option) {
                            return (bool) $option->is_correct;
                        })
                        ->pluck('id')
                        ->map(function ($id) {
                            return (int) $id;
                        })
                        ->sort()
                        ->values()
                        ->all();

                    $selectedIds = array_values(array_unique($selectedIds));
                    sort($selectedIds);

                    $hasAnswer = count($selectedIds) > 0;

                    $isCorrect = $hasAnswer
                        && count($correctIds) > 0
                        && $selectedIds === $correctIds;
                } else {
                    $hasAnswer = !empty($answer->question_option_id);

                    $selectedOption = $question->options
                        ->firstWhere('id', $answer->question_option_id);

                    $correctOption = $question->options
                        ->first(function ($option) {
                            return (bool) $option->is_correct;
                        });

                    $isCorrect = $hasAnswer
                        && $selectedOption
                        && $correctOption
                        && (int) $selectedOption->id === (int) $correctOption->id;
                }

                if (!$hasAnswer) {
                    $unanswered++;

                    $answer->update([
                        'is_correct' => null,
                        'score' => 0,
                    ]);

                    continue;
                }

                $earnedPoints = $isCorrect ? $questionPoints : 0;

                $answer->update([
                    'is_correct' => $isCorrect,
                    'score' => $earnedPoints,
                ]);

                if ($isCorrect) {
                    $correctAnswers++;
                    $totalEarnedPoints += $earnedPoints;
                } else {
                    $wrongAnswers++;
                }
            }

            $finalScore = $totalPossiblePoints > 0
                ? round(
                    ($totalEarnedPoints / $totalPossiblePoints) * 100,
                    2
                )
                : 0;

            $passingGrade = (float) (
                $lockedSession->exam->passing_grade ?? 0
            );

            $gradeStatus = $finalScore >= $passingGrade
                ? 'passed'
                : 'failed';

            ExamResult::updateOrCreate(
                [
                    'exam_session_id' => $lockedSession->id,
                ],
                [
                    'exam_id' => $lockedSession->exam_id,
                    'student_id' => $lockedSession->student_id,
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctAnswers,
                    'wrong_answers' => $wrongAnswers,
                    'unanswered' => $unanswered,
                    'total_score' => $totalEarnedPoints,
                    'final_score' => $finalScore,
                    'grade_status' => $gradeStatus,
                    'graded_at' => Carbon::now(),
                ]
            );

            $lockedSession->update([
                'status' => 'finished',
                'finished_at' => Carbon::now(),
                'remaining_seconds' => 0,
                'last_activity_at' => Carbon::now(),
            ]);

            return ExamResult::where(
                'exam_session_id',
                $lockedSession->id
            )->first();
        });
    }
}
