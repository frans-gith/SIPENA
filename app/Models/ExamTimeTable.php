<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamTimetable extends Model
{
    protected $fillable = [
        'subject_id',
        'class_room_id',
        'exam_date',
        'day_name',
        'start_time',
        'end_time',
        'exam_room_id',
        'token',
        'token_required',
        'notes',
        'source',
        'exam_schedule_id',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'token_required' => 'boolean',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_room_id');
    }

    public function examRoom(): BelongsTo
    {
        return $this->belongsTo(ExamRoom::class, 'exam_room_id');
    }

    public function examSchedule(): BelongsTo
    {
        return $this->belongsTo(
            ExamSchedule::class,
            'exam_schedule_id',
            'id'
        );
    }
}
