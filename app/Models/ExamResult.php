<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    protected $fillable = [
        'exam_session_id',
        'exam_id',
        'student_id',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'unanswered',
        'total_score',
        'final_score',
        'grade_status',
        'graded_at',
        'graded_by',
        'teacher_notes',
    ];

    protected function casts(): array
    {
        return [
            'total_questions' => 'integer',
            'correct_answers' => 'integer',
            'wrong_answers' => 'integer',
            'unanswered' => 'integer',
            'total_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'graded_at' => 'datetime',
        ];
    }

    public function examSession(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function gradedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}