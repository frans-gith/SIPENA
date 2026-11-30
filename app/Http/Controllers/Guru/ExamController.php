<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\Teacher;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher()
    {
        return Teacher::where('user_id', Auth::id())->first();
    }

    /**
     * Mengambil durasi ujian default dari Pengaturan Admin.
     */
    private function getDefaultExamDuration()
    {
        return max(
            1,
            min(600, (int) Setting::getValue('default_exam_duration', 60))
        );
    }

    /**
     * Memastikan mata pelajaran diampu oleh guru.
     */
    private function teacherOwnsSubject($teacher, $subjectId)
    {
        return DB::table('teacher_subject')
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->exists();
    }

    /**
     * Mengambil daftar mata pelajaran guru.
     */
    private function getTeacherSubjects($teacher)
    {
        return DB::table('subjects')
            ->join(
                'teacher_subject',
                'subjects.id',
                '=',
                'teacher_subject.subject_id'
            )
            ->where('teacher_subject.teacher_id', $teacher->id)
            ->select('subjects.*')
            ->orderBy('subjects.name')
            ->get();
    }

    /**
     * Mengambil bobot dasar soal.
     *
     * PG  = 2
     * PGK = 4
     * Esai/tipe lain = menggunakan score dari bank soal.
     */
    private function getQuestionBaseScore($question)
    {
        $type = strtolower(trim((string) $question->type));

        if ($type === 'pilihan_ganda') {
            return 2;
        }

        if ($type === 'pilihan_ganda_kompleks') {
            return 4;
        }

        $score = (float) ($question->score ?? 0);

        return $score > 0 ? $score : 2;
    }

    /**
     * Menghitung bobot soal agar total nilai ujian tepat 100.
     *
     * Contoh:
     * 30 PG  x 2 = 60
     * 10 PGK x 4 = 40
     * Total bobot dasar = 100
     *
     * Jika jumlah soal berbeda, bobot disesuaikan otomatis.
     *
     * Pembulatan menggunakan 6 angka desimal.
     * Soal terakhir menerima sisa pembulatan agar total tepat 100.
     */
    private function calculateNormalizedScores($questions)
    {
        if ($questions->isEmpty()) {
            return [];
        }

        $baseScores = [];
        $totalBaseScore = 0;

        foreach ($questions as $question) {
            $baseScore = $this->getQuestionBaseScore($question);

            $baseScores[] = $baseScore;
            $totalBaseScore += $baseScore;
        }

        if ($totalBaseScore <= 0) {
            throw new \RuntimeException(
                'Total bobot dasar soal tidak valid.'
            );
        }

        $normalizedScores = [];
        $normalizedTotal = 0;
        $lastIndex = count($baseScores) - 1;

        foreach ($baseScores as $index => $baseScore) {
            if ($index === $lastIndex) {
                // Mengambil sisa nilai agar total tepat 100.
                $normalizedScore = round(
                    100 - $normalizedTotal,
                    6
                );
            } else {
                $normalizedScore = round(
                    ($baseScore / $totalBaseScore) * 100,
                    6
                );

                $normalizedTotal += $normalizedScore;
            }

            $normalizedScores[] = $normalizedScore;
        }

        return $normalizedScores;
    }

    /**
     * Menyimpan soal ke paket ujian dengan bobot normalisasi.
     */
    private function saveExamQuestions($exam, $questions)
    {
        $normalizedScores = $this->calculateNormalizedScores($questions);

        foreach ($questions as $index => $question) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $question->id,
                'order_number' => $index + 1,
                'score' => $normalizedScores[$index],
            ]);
        }
    }

    /**
     * Daftar paket ujian.
     */
    public function index()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $exams = Exam::with([
                'subject',
                'questionBank',
            ])
            ->withCount([
                'questions',
                'schedules',
            ])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->get();

        return view('guru.exams.index', compact('exams'));
    }

    /**
     * Form membuat paket ujian.
     */
    public function create()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $subjects = $this->getTeacherSubjects($teacher);

        $questionBanks = QuestionBank::with('subject')
            ->withCount([
                'questions' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $academicYear = DB::table('academic_years')
            ->where('is_active', true)
            ->first();

        $defaultExamDuration = $this->getDefaultExamDuration();

        return view('guru.exams.create', compact(
            'subjects',
            'questionBanks',
            'academicYear',
            'defaultExamDuration'
        ));
    }

    /**
     * Menyimpan paket ujian.
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        if (!$request->filled('duration_minutes')) {
            $request->merge([
                'duration_minutes' => $this->getDefaultExamDuration(),
            ]);
        }

        $validated = $request->validate([
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],
            'question_bank_id' => [
                'required',
                'integer',
                'exists:question_banks,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:600',
            ],
            'passing_grade' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'question_type' => [
                'required',
                Rule::in([
                    'pilihan_ganda',
                    'esai',
                    'campuran',
                ]),
            ],
            'random_questions' => [
                'nullable',
                'boolean',
            ],
            'random_options' => [
                'nullable',
                'boolean',
            ],
            'show_result' => [
                'nullable',
                'boolean',
            ],
            'show_answer' => [
                'nullable',
                'boolean',
            ],
        ]);

        if (!$this->teacherOwnsSubject(
            $teacher,
            $validated['subject_id']
        )) {
            return back()
                ->withInput()
                ->with('error', 'Mata pelajaran bukan penugasan Anda.');
        }

        $bank = QuestionBank::where('id', $validated['question_bank_id'])
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $validated['subject_id'])
            ->where('is_active', true)
            ->first();

        if (!$bank) {
            return back()
                ->withInput()
                ->with('error', 'Bank soal tidak valid atau bukan milik Anda.');
        }

        $academicYear = DB::table('academic_years')
            ->where('is_active', true)
            ->first();

        if (!$academicYear) {
            return back()
                ->withInput()
                ->with('error', 'Belum ada tahun ajaran aktif.');
        }

        $questions = Question::where('question_bank_id', $bank->id)
            ->where('is_active', true)
            ->orderBy('order_number')
            ->get();

        if ($questions->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Bank soal belum memiliki soal aktif.');
        }

        DB::transaction(function () use (
            $validated,
            $teacher,
            $academicYear,
            $bank,
            $questions
        ) {
            $exam = Exam::create([
                'academic_year_id' => $academicYear->id,
                'subject_id' => $validated['subject_id'],
                'question_bank_id' => $bank->id,
                'teacher_id' => $teacher->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'total_questions' => $questions->count(),
                'passing_grade' => $validated['passing_grade'],
                'question_type' => $validated['question_type'],
                'random_questions' => $validated['random_questions'] ?? false,
                'random_options' => $validated['random_options'] ?? false,
                'show_result' => $validated['show_result'] ?? false,
                'show_answer' => $validated['show_answer'] ?? false,
                'status' => 'draft',
            ]);

            $this->saveExamQuestions($exam, $questions);
        });

        return redirect()
            ->route('guru.exams.index')
            ->with(
                'success',
                'Paket ujian berhasil dibuat. Bobot soal telah dihitung otomatis dengan total nilai maksimal 100.'
            );
    }

    /**
     * Form edit paket ujian.
     */
    public function edit($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $exam = Exam::with('questionBank')
            ->where('teacher_id', $teacher->id)
            ->findOrFail($id);

        if (in_array($exam->status, ['ongoing', 'finished'])) {
            return redirect()
                ->route('guru.exams.index')
                ->with(
                    'error',
                    'Paket ujian yang sedang atau sudah selesai tidak dapat diedit.'
                );
        }

        $subjects = $this->getTeacherSubjects($teacher);

        $questionBanks = QuestionBank::with('subject')
            ->withCount([
                'questions' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->where('teacher_id', $teacher->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('guru.exams.edit', compact(
            'exam',
            'subjects',
            'questionBanks'
        ));
    }

    /**
     * Memperbarui paket ujian.
     */
    public function update(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        $exam = Exam::where('teacher_id', $teacher->id)
            ->findOrFail($id);

        if (in_array($exam->status, ['ongoing', 'finished'])) {
            return back()->with(
                'error',
                'Paket ujian tidak dapat diedit.'
            );
        }

        $validated = $request->validate([
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],
            'question_bank_id' => [
                'required',
                'integer',
                'exists:question_banks,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:600',
            ],
            'passing_grade' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'question_type' => [
                'required',
                Rule::in([
                    'pilihan_ganda',
                    'esai',
                    'campuran',
                ]),
            ],
            'random_questions' => ['nullable', 'boolean'],
            'random_options' => ['nullable', 'boolean'],
            'show_result' => ['nullable', 'boolean'],
            'show_answer' => ['nullable', 'boolean'],
        ]);

        if (!$this->teacherOwnsSubject(
            $teacher,
            $validated['subject_id']
        )) {
            return back()
                ->withInput()
                ->with('error', 'Mata pelajaran bukan penugasan Anda.');
        }

        $bank = QuestionBank::where('id', $validated['question_bank_id'])
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $validated['subject_id'])
            ->where('is_active', true)
            ->first();

        if (!$bank) {
            return back()
                ->withInput()
                ->with('error', 'Bank soal tidak valid atau bukan milik Anda.');
        }

        $questions = Question::where('question_bank_id', $bank->id)
            ->where('is_active', true)
            ->orderBy('order_number')
            ->get();

        if ($questions->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Bank soal belum memiliki soal aktif.');
        }

        DB::transaction(function () use (
            $exam,
            $validated,
            $bank,
            $questions
        ) {
            $exam->update([
                'subject_id' => $validated['subject_id'],
                'question_bank_id' => $bank->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'total_questions' => $questions->count(),
                'passing_grade' => $validated['passing_grade'],
                'question_type' => $validated['question_type'],
                'random_questions' => $validated['random_questions'] ?? false,
                'random_options' => $validated['random_options'] ?? false,
                'show_result' => $validated['show_result'] ?? false,
                'show_answer' => $validated['show_answer'] ?? false,
            ]);

            // Memperbarui daftar soal dan bobot paket ujian.
            $exam->questions()->delete();

            $this->saveExamQuestions($exam, $questions);
        });

        return redirect()
            ->route('guru.exams.index')
            ->with(
                'success',
                'Paket ujian berhasil diperbarui. Total nilai maksimal adalah 100.'
            );
    }

    /**
     * Menerbitkan paket ujian.
     */
    public function publish($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $exam = Exam::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        if ($exam->status !== 'draft') {
            return back()
                ->with('error', 'Paket ujian tidak berstatus draft.');
        }

        $totalQuestions = ExamQuestion::where('exam_id', $exam->id)->count();

        if ($totalQuestions === 0) {
            return back()
                ->with('error', 'Paket ujian belum memiliki soal.');
        }

        $exam->update([
            'status' => 'published',
        ]);

        return redirect()
            ->route('guru.exams.index')
            ->with('success', 'Paket ujian berhasil dipublikasikan.');
    }

    /**
     * Menghapus paket ujian.
     */
    public function destroy($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        $exam = Exam::where('teacher_id', $teacher->id)
            ->findOrFail($id);

        if (in_array($exam->status, ['ongoing', 'finished'])) {
            return back()->with(
                'error',
                'Paket ujian yang sedang atau sudah selesai tidak dapat dihapus.'
            );
        }

        $exam->delete();

        return redirect()
            ->route('guru.exams.index')
            ->with('success', 'Paket ujian berhasil dihapus.');
    }
}
