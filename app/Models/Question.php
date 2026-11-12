<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'question_bank_id',
        'question_text',
        'question_image',
        'question_media_type',
        'question_type',
        'points',
        'type',
        'score',
        'difficulty',
        'explanation',
        'order_number',
        'is_active',
    ];

    protected $casts = [
        'points' => 'integer',
        'order_number' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Alias type untuk kolom question_type.
     */
    public function getTypeAttribute()
    {
        $type = $this->attributes['question_type'] ?? 'multiple_choice';

        if ($type === 'multiple_choice') {
            return 'pilihan_ganda';
        }

        if (in_array($type, ['multiple_select', 'multiple_choice_complex'], true)) {
            return 'pilihan_ganda_kompleks';
        }

        return $type;
    }

    public function setTypeAttribute($value): void
    {
        if ($value === 'pilihan_ganda') {
            $value = 'multiple_choice';
        } elseif ($value === 'pilihan_ganda_kompleks') {
            $value = 'multiple_select';
        }

        $this->attributes['question_type'] = $value;
    }

    /**
     * Alias score untuk kolom points.
     */
    public function getScoreAttribute()
    {
        return $this->attributes['points'] ?? 1;
    }

    public function setScoreAttribute($value): void
    {
        $this->attributes['points'] = $value;
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)
            ->orderBy('order_number');
    }

    public function correctOptions(): HasMany
    {
        return $this->hasMany(QuestionOption::class)
            ->where('is_correct', true);
    }
}