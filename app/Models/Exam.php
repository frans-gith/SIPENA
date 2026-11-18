<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'academic_year_id',
        'subject_id',
        'question_bank_id',
        'teacher_id',
        'title',
        'package_type',
        'description',
        'duration_minutes',
        'total_questions',
        'passing_grade',
        'question_type',
        'random_questions',
        'random_options',
        'show_result',
        'show_answer',
        'status',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'total_questions' => 'integer',
        'passing_grade' => 'decimal:2',
        'random_questions' => 'boolean',
        'random_options' => 'boolean',
        'show_result' => 'boolean',
        'show_answer' => 'boolean',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class)
            ->orderBy('order_number');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ExamSchedule::class);
    }
}

