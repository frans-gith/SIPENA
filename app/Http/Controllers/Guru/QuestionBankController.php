<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class QuestionBankController extends Controller
{
    private function getTeacher(): ?Teacher
    {
        return Teacher::where('user_id', Auth::id())->first();
    }

    private function getTeacherSubjects(Teacher $teacher)
    {
        return Subject::whereIn('id', function ($query) use ($teacher) {
            $query->select('subject_id')
                ->from('teacher_subject')
                ->where('teacher_id', $teacher->id);
        })->orderBy('name')->get();
    }

    private function teacherOwnsSubject(Teacher $teacher, int $subjectId): bool
    {
        return DB::table('teacher_subject')
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->exists();
    }

    private function findTeacherBank(Teacher $teacher, int $id): QuestionBank
    {
        return QuestionBank::where('teacher_id', $teacher->id)
            ->where('id', $id)
            ->firstOrFail();
    }

    private function questionUsedInExam(int $questionId): bool
    {
        return DB::table('exam_questions')
            ->where('question_id', $questionId)
            ->exists();
    }

    private function questionHasAnswers(int $questionId): bool
    {
        return DB::table('student_answers')
            ->where('question_id', $questionId)
            ->exists();
    }

    private function questionIsProtected(int $questionId): bool
    {
        return $this->questionUsedInExam($questionId)
            || $this->questionHasAnswers($questionId);
    }

    private function getBankQuestions(QuestionBank $bank)
    {
        $questions = Question::where('question_bank_id', $bank->id)
            ->orderBy('order_number')
            ->get();

        foreach ($questions as $question) {
            $options = QuestionOption::where('question_id', $question->id)
                ->orderBy('order_number')
                ->get();

            $question->setRelation('options', $options);
        }

        return $questions;
    }

    /**
     * Mengambil daftar kunci jawaban.
     * Mendukung format baru "answers" dan format lama "answer".
     */
    private function getCorrectAnswers(array $item): array
    {
        if (isset($item['answers']) && is_array($item['answers'])) {
            $answers = $item['answers'];
        } elseif (isset($item['answer']) && is_string($item['answer'])) {
            // Kompatibilitas dengan bank soal lama.
            $answers = [$item['answer']];
        } else {
            $answers = [];
        }

        $answers = array_map(
            fn ($answer) => strtoupper(trim((string) $answer)),
            $answers
        );

        return array_values(array_unique($answers));
    }

    /**
     * Validasi data soal dari JSON.
     */
    private function validateQuestionData($questions): void
    {
        if (!is_array($questions) || count($questions) === 0) {
            throw ValidationException::withMessages([
                'questions_json' => 'Tidak ada soal yang bisa disimpan.',
            ]);
        }

        if (count($questions) > 200) {
            throw ValidationException::withMessages([
                'questions_json' => 'Maksimal 200 soal dalam satu bank.',
            ]);
        }

        foreach ($questions as $index => $item) {
            $number = $index + 1;

            if (
                !is_array($item) ||
                !isset($item['question_text']) ||
                !is_string($item['question_text']) ||
                trim($item['question_text']) === '' ||
                !isset($item['options']) ||
                !is_array($item['options'])
            ) {
                throw ValidationException::withMessages([
                    'questions_json' => "Format soal nomor {$number} tidak valid.",
                ]);
            }

            $type = $item['type'] ?? 'pilihan_ganda';

            if (!in_array($type, [
                'pilihan_ganda',
                'pilihan_ganda_kompleks',
            ], true)) {
                throw ValidationException::withMessages([
                    'questions_json' => "Jenis soal nomor {$number} tidak valid.",
                ]);
            }

            if (count($item['options']) < 2) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Soal nomor {$number} minimal memiliki dua pilihan.",
                ]);
            }

            $labels = [];

            foreach ($item['options'] as $option) {
                if (
                    !is_array($option) ||
                    !isset($option['label']) ||
                    !is_string($option['label']) ||
                    !isset($option['text']) ||
                    !is_string($option['text']) ||
                    trim($option['text']) === ''
                ) {
                    throw ValidationException::withMessages([
                        'questions_json' =>
                            "Pilihan jawaban soal nomor {$number} tidak lengkap.",
                    ]);
                }

                $label = strtoupper(trim($option['label']));

                if (!preg_match('/^[A-E]$/', $label)) {
                    throw ValidationException::withMessages([
                        'questions_json' =>
                            "Label pilihan soal nomor {$number} harus A sampai E.",
                    ]);
                }

                if (in_array($label, $labels, true)) {
                    throw ValidationException::withMessages([
                        'questions_json' =>
                            "Pilihan jawaban soal nomor {$number} memiliki label duplikat.",
                    ]);
                }

                $labels[] = $label;
            }

            $answers = $this->getCorrectAnswers($item);

            if (count($answers) === 0) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Kunci jawaban soal nomor {$number} belum diisi.",
                ]);
            }

            if ($type === 'pilihan_ganda' && count($answers) !== 1) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Soal pilihan ganda biasa nomor {$number} hanya boleh memiliki satu kunci.",
                ]);
            }

            if ($type === 'pilihan_ganda_kompleks' && count($answers) < 2) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Soal pilihan ganda kompleks nomor {$number} harus memiliki minimal dua kunci.",
                ]);
            }

            foreach ($answers as $answer) {
                if (!in_array($answer, $labels, true)) {
                    throw ValidationException::withMessages([
                        'questions_json' =>
                            "Kunci jawaban {$answer} pada soal nomor {$number} tidak ditemukan.",
                    ]);
                }
            }

            if (
                isset($item['score']) &&
                (!is_numeric($item['score']) || $item['score'] <= 0)
            ) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Nilai soal nomor {$number} harus lebih dari 0.",
                ]);
            }

            if (
                isset($item['difficulty']) &&
                !in_array($item['difficulty'], [
                    'mudah',
                    'sedang',
                    'sulit',
                ], true)
            ) {
                throw ValidationException::withMessages([
                    'questions_json' =>
                        "Tingkat kesulitan soal nomor {$number} tidak valid.",
                ]);
            }
        }
    }

    /**
     * Menyimpan pertanyaan beserta pilihan jawaban.
     */
    private function saveQuestions(
        QuestionBank $bank,
        array $questions,
        array $uploadedFiles,
        array &$storedFiles
    ): void {
        foreach ($questions as $index => $item) {
            $mediaPath = null;
            $mediaType = 'none';

            if (isset($uploadedFiles[$index]) && $uploadedFiles[$index]) {
                $file = $uploadedFiles[$index];

                if (!$file->isValid()) {
                    throw ValidationException::withMessages([
                        'question_media' =>
                            'File media soal nomor ' . ($index + 1) .
                            ' gagal diunggah.',
                    ]);
                }

                $extension = strtolower($file->getClientOriginalExtension());

                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $mediaType = 'image';
                } elseif (in_array($extension, ['mp4', 'webm', 'ogg'], true)) {
                    $mediaType = 'video';
                } else {
                    throw ValidationException::withMessages([
                        'question_media' =>
                            'Format media soal nomor ' . ($index + 1) .
                            ' tidak didukung.',
                    ]);
                }

                $mediaPath = $file->store('questions', 'public');

                if (!$mediaPath) {
                    throw new \RuntimeException('Gagal menyimpan file media.');
                }

                $storedFiles[] = $mediaPath;
            }

            $type = $item['type'] ?? 'pilihan_ganda';
            $answers = $this->getCorrectAnswers($item);

            $question = Question::create([
                'question_bank_id' => $bank->id,
                'question_text' => $item['question_text'],
                'question_image' => $mediaPath,
                'question_media_type' => $mediaType,
                'type' => $type,
                'score' => $item['score'] ?? (
                    $type === 'pilihan_ganda_kompleks' ? 4 : 2
                ),
                'difficulty' => $item['difficulty'] ?? 'sedang',
                'explanation' => $item['explanation'] ?? null,
                'order_number' => $index + 1,
                'is_active' => true,
            ]);

            foreach ($item['options'] as $optionIndex => $option) {
                $label = strtoupper($option['label']);

                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_label' => $label,
                    'option_text' => $option['text'],
                    'is_correct' => in_array($label, $answers, true),
                    'order_number' => $optionIndex + 1,
                ]);
            }
        }
    }

    private function deleteBankQuestions(QuestionBank $bank): array
    {
        $mediaFiles = [];

        $questions = Question::where('question_bank_id', $bank->id)->get();

        foreach ($questions as $question) {
            if ($this->questionIsProtected((int) $question->id)) {
                $question->is_active = false;
                $question->save();
                continue;
            }

            if ($question->question_image) {
                $mediaFiles[] = $question->question_image;
            }

            QuestionOption::where('question_id', $question->id)->delete();
            $question->delete();
        }

        return $mediaFiles;
    }

    public function index()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return view('guru.question-banks.index', [
                'questionBanks' => QuestionBank::whereRaw('1 = 0')->paginate(10),
                'teacherMissing' => true,
            ]);
        }

        $questionBanks = QuestionBank::with(['subject', 'questions'])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->paginate(10);

        return view('guru.question-banks.index', [
            'questionBanks' => $questionBanks,
            'teacherMissing' => false,
        ]);
    }

    public function create()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Akun guru belum terhubung dengan data guru.');
        }

        $subjects = $this->getTeacherSubjects($teacher);

        if ($subjects->isEmpty()) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with(
                    'error',
                    'Belum ada mata pelajaran yang ditugaskan kepada akun guru ini.'
                );
        }

        $selectedSubjectId = old('subject_id');

        if ($subjects->count() === 1) {
            $selectedSubjectId = $subjects->first()->id;
        }

        if (!$subjects->contains('id', (int) $selectedSubjectId)) {
            $selectedSubjectId = $subjects->count() === 1
                ? $subjects->first()->id
                : '';
        }

        return view('guru.question-banks.create', compact(
            'subjects',
            'selectedSubjectId'
        ));
    }

    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Akun guru belum terhubung dengan data guru.');
        }

        if ($this->getTeacherSubjects($teacher)->isEmpty()) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with(
                    'error',
                    'Belum ada mata pelajaran yang ditugaskan kepada akun guru ini.'
                );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit,campuran'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            'questions_json' => ['required', 'string'],
            'question_media' => ['nullable', 'array'],
            'question_media.*' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm,ogg',
                'max:51200',
            ],
        ]);

        if (!$this->teacherOwnsSubject($teacher, (int) $validated['subject_id'])) {
            throw ValidationException::withMessages([
                'subject_id' => 'Mata pelajaran tersebut bukan bagian dari penugasan Anda.',
            ]);
        }

        $questions = json_decode($validated['questions_json'], true);
        $this->validateQuestionData($questions);

        $uploadedFiles = $request->file('question_media', []);

        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [];
        }

        if (count($uploadedFiles) > count($questions)) {
            throw ValidationException::withMessages([
                'question_media' => 'Jumlah file media tidak valid.',
            ]);
        }

        $storedFiles = [];

        try {
            $bank = DB::transaction(function () use (
                $validated,
                $teacher,
                $questions,
                $uploadedFiles,
                &$storedFiles
            ) {
                $bank = QuestionBank::create([
                    'teacher_id' => $teacher->id,
                    'subject_id' => $validated['subject_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'difficulty' => $validated['difficulty'],
                    'is_active' => true,
                    'shuffle_questions' => $validated['shuffle_questions'] ?? false,
                    'shuffle_options' => $validated['shuffle_options'] ?? false,
                ]);

                $this->saveQuestions(
                    $bank,
                    $questions,
                    $uploadedFiles,
                    $storedFiles
                );

                return $bank;
            });
        } catch (\Throwable $exception) {
            foreach ($storedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('guru.question-banks.show', $bank->id)
            ->with(
                'success',
                'Bank soal "' . $bank->name . '" berhasil dibuat dengan ' .
                count($questions) . ' soal.'
            );
    }

    public function show($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $bank = $this->findTeacherBank($teacher, (int) $id);
        $bank->load('subject');

        return view('guru.question-banks.show', [
            'bank' => $bank,
            'questions' => $this->getBankQuestions($bank),
        ]);
    }

    public function edit($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $bank = $this->findTeacherBank($teacher, (int) $id);
        $bank->load('subject');

        $subjects = $this->getTeacherSubjects($teacher);
        $questions = $this->getBankQuestions($bank);

        return view('guru.question-banks.edit', compact(
            'bank',
            'subjects',
            'questions'
        ));
    }

    public function update(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $bank = $this->findTeacherBank($teacher, (int) $id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit,campuran'],
            'is_active' => ['required', 'boolean'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            'questions_json' => ['required', 'string'],
            'question_media' => ['nullable', 'array'],
            'question_media.*' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm,ogg',
                'max:51200',
            ],
            'remove_media' => ['nullable', 'array'],
        ]);

        if (!$this->teacherOwnsSubject($teacher, (int) $validated['subject_id'])) {
            throw ValidationException::withMessages([
                'subject_id' => 'Mata pelajaran tersebut bukan bagian dari penugasan Anda.',
            ]);
        }

        $questions = json_decode($validated['questions_json'], true);
        $this->validateQuestionData($questions);

        $uploadedFiles = $request->file('question_media', []);
        $removeMedia = $request->input('remove_media', []);

        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [];
        }

        if (!is_array($removeMedia)) {
            $removeMedia = [];
        }

        if (count($uploadedFiles) > count($questions)) {
            throw ValidationException::withMessages([
                'question_media' => 'Jumlah file media tidak valid.',
            ]);
        }

        $existingQuestions = Question::where('question_bank_id', $bank->id)
            ->get()
            ->keyBy('id');

        $submittedIds = [];

        foreach ($questions as $index => $item) {
            $questionId = $item['question_id'] ?? null;

            if ($questionId === null || $questionId === '') {
                continue;
            }

            if (!is_numeric($questionId) || !$existingQuestions->has((int) $questionId)) {
                throw ValidationException::withMessages([
                    'questions_json' => 'ID pertanyaan nomor ' . ($index + 1) . ' tidak valid.',
                ]);
            }

            $questionId = (int) $questionId;

            if (in_array($questionId, $submittedIds, true)) {
                throw ValidationException::withMessages([
                    'questions_json' => 'Terdapat ID pertanyaan yang digunakan lebih dari satu kali.',
                ]);
            }

            $submittedIds[] = $questionId;
        }

        $storedFiles = [];
        $oldMediaFiles = [];
        $protectedQuestionsSkipped = 0;

        try {
            DB::transaction(function () use (
                $bank,
                $validated,
                $questions,
                $uploadedFiles,
                $removeMedia,
                $existingQuestions,
                $submittedIds,
                &$storedFiles,
                &$oldMediaFiles,
                &$protectedQuestionsSkipped
            ) {
                $bank->update([
                    'subject_id' => $validated['subject_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'difficulty' => $validated['difficulty'],
                    'is_active' => (bool) $validated['is_active'],
                    'shuffle_questions' => !empty($validated['shuffle_questions']),
                    'shuffle_options' => !empty($validated['shuffle_options']),
                ]);

                foreach ($questions as $index => $item) {
                    $questionId = $item['question_id'] ?? null;

                    if ($questionId) {
                        $question = $existingQuestions->get((int) $questionId);

                        if ($this->questionIsProtected((int) $question->id)) {
                            $protectedQuestionsSkipped++;
                            continue;
                        }
                    } else {
                        $question = new Question();
                        $question->question_bank_id = $bank->id;
                    }

                    $mediaPath = $question->question_image ?? null;
                    $mediaType = $question->question_media_type ?? 'none';

                    if (!empty($removeMedia[$index])) {
                        if ($mediaPath) {
                            $oldMediaFiles[] = $mediaPath;
                        }

                        $mediaPath = null;
                        $mediaType = 'none';
                    }

                    if (isset($uploadedFiles[$index]) && $uploadedFiles[$index]) {
                        $file = $uploadedFiles[$index];

                        if (!$file->isValid()) {
                            throw ValidationException::withMessages([
                                'question_media' => 'Media soal nomor ' . ($index + 1) . ' gagal diunggah.',
                            ]);
                        }

                        $extension = strtolower($file->getClientOriginalExtension());

                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                            $newMediaType = 'image';
                        } elseif (in_array($extension, ['mp4', 'webm', 'ogg'], true)) {
                            $newMediaType = 'video';
                        } else {
                            throw ValidationException::withMessages([
                                'question_media' => 'Format media soal nomor ' . ($index + 1) . ' tidak didukung.',
                            ]);
                        }

                        $newMediaPath = $file->store('questions', 'public');

                        if (!$newMediaPath) {
                            throw new \RuntimeException('Gagal menyimpan media soal.');
                        }

                        $storedFiles[] = $newMediaPath;

                        if ($mediaPath) {
                            $oldMediaFiles[] = $mediaPath;
                        }

                        $mediaPath = $newMediaPath;
                        $mediaType = $newMediaType;
                    }

                    $type = $item['type'] ?? 'pilihan_ganda';
                    $answers = $this->getCorrectAnswers($item);

                    $question->question_text = $item['question_text'];
                    $question->question_image = $mediaPath;
                    $question->question_media_type = $mediaType;
                    $question->type = $type;
                    $question->score = $item['score'] ?? (
                        $type === 'pilihan_ganda_kompleks' ? 4 : 2
                    );
                    $question->difficulty = $item['difficulty'] ?? 'sedang';
                    $question->explanation = $item['explanation'] ?? null;
                    $question->order_number = $index + 1;
                    $question->is_active = true;
                    $question->save();

                    QuestionOption::where('question_id', $question->id)->delete();

                    foreach ($item['options'] as $optionIndex => $option) {
                        $label = strtoupper($option['label']);

                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_label' => $label,
                            'option_text' => $option['text'],
                            'is_correct' => in_array($label, $answers, true),
                            'order_number' => $optionIndex + 1,
                        ]);
                    }
                }

                foreach ($existingQuestions as $oldQuestion) {
                    if (in_array((int) $oldQuestion->id, $submittedIds, true)) {
                        continue;
                    }

                    if ($this->questionIsProtected((int) $oldQuestion->id)) {
                        $oldQuestion->is_active = false;
                        $oldQuestion->save();

                        $protectedQuestionsSkipped++;
                        continue;
                    }

                    if ($oldQuestion->question_image) {
                        $oldMediaFiles[] = $oldQuestion->question_image;
                    }

                    QuestionOption::where('question_id', $oldQuestion->id)->delete();
                    $oldQuestion->delete();
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        foreach (array_unique($oldMediaFiles) as $path) {
            $mediaStillUsed = Question::where('question_image', $path)->exists();

            if (!$mediaStillUsed) {
                Storage::disk('public')->delete($path);
            }
        }

        $message = 'Bank soal berhasil diperbarui dengan ' . count($questions) . ' pertanyaan.';

        if ($protectedQuestionsSkipped > 0) {
            $message .= ' Sebanyak ' . $protectedQuestionsSkipped .
                ' soal yang sudah digunakan dalam ujian atau memiliki jawaban siswa tidak diubah/dihapus demi menjaga riwayat ujian.';
        }

        return redirect()
            ->route('guru.question-banks.show', $bank->id)
            ->with('success', $message);
    }

    public function destroyQuestion($bankId, $questionId)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $bank = $this->findTeacherBank($teacher, (int) $bankId);

        $question = Question::where('question_bank_id', $bank->id)
            ->where('id', $questionId)
            ->firstOrFail();

        if ($this->questionIsProtected((int) $question->id)) {
            $question->is_active = false;
            $question->save();

            return redirect()
                ->route('guru.question-banks.show', $bank->id)
                ->with(
                    'warning',
                    'Soal sudah digunakan dalam ujian atau memiliki jawaban siswa. Soal dinonaktifkan agar riwayat ujian tetap aman.'
                );
        }

        $mediaPath = $question->question_image;

        DB::transaction(function () use ($question, $bank) {
            QuestionOption::where('question_id', $question->id)->delete();
            $question->delete();

            $remainingQuestions = Question::where('question_bank_id', $bank->id)
                ->orderBy('order_number')
                ->orderBy('id')
                ->get();

            foreach ($remainingQuestions as $index => $remainingQuestion) {
                $remainingQuestion->order_number = $index + 1;
                $remainingQuestion->save();
            }
        });

        if ($mediaPath) {
            $mediaStillUsed = Question::where('question_image', $mediaPath)->exists();

            if (!$mediaStillUsed) {
                Storage::disk('public')->delete($mediaPath);
            }
        }

        return redirect()
            ->route('guru.question-banks.show', $bank->id)
            ->with('success', 'Pertanyaan berhasil dihapus. Nomor urut pertanyaan telah diperbarui.');
    }

    public function destroy($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $bank = $this->findTeacherBank($teacher, (int) $id);
        $bankName = $bank->name;

        $result = DB::transaction(function () use ($bank) {
            $mediaFiles = $this->deleteBankQuestions($bank);

            $remainingQuestions = Question::where('question_bank_id', $bank->id)->count();

            if ($remainingQuestions > 0) {
                return [
                    'deleted' => false,
                    'media' => $mediaFiles,
                    'remaining' => $remainingQuestions,
                ];
            }

            $bank->delete();

            return [
                'deleted' => true,
                'media' => $mediaFiles,
                'remaining' => 0,
            ];
        });

        foreach (array_unique($result['media']) as $path) {
            $mediaStillUsed = Question::where('question_image', $path)->exists();

            if (!$mediaStillUsed) {
                Storage::disk('public')->delete($path);
            }
        }

        if (!$result['deleted']) {
            return redirect()
                ->route('guru.question-banks.index')
                ->with(
                    'warning',
                    'Bank soal "' . $bankName . '" tidak dihapus permanen karena masih memiliki ' .
                    $result['remaining'] .
                    ' soal yang sudah digunakan dalam ujian atau memiliki jawaban siswa. Soal yang memiliki riwayat telah dinonaktifkan.'
                );
        }

        return redirect()
            ->route('guru.question-banks.index')
            ->with('success', 'Bank soal "' . $bankName . '" berhasil dihapus.');
    }
}
