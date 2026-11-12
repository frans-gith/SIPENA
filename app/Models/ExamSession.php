<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamSession extends Model
{
    protected $fillable = [
        'exam_id',
        'exam_schedule_id',
        'student_id',
        'started_at',
        'finished_at',
        'last_activity_at',
        'remaining_seconds',
        'status',
        'is_locked',
        'locked_at',
        'lock_count',
        'violation_count',
        'reopen_token',
        'reopen_token_expires_at',
        'reopened_at',
        'reopened_by',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'remaining_seconds' => 'integer',
            'is_locked' => 'boolean',
            'locked_at' => 'datetime',
            'lock_count' => 'integer',
            'violation_count' => 'integer',
            'reopen_token_expires_at' => 'datetime',
            'reopened_at' => 'datetime',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function examSchedule(): BelongsTo
    {
        return $this->belongsTo(ExamSchedule::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(ExamResult::class);
    }

    public function reopenedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }
}