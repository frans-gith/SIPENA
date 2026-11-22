<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAttendance extends Model
{
    protected $table = 'exam_attendances';

    protected $fillable = [
        'exam_schedule_id',
        'student_id',
        'pengawas_id',
        'status',
        'checked_at',
        'notes',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            ExamSchedule::class,
            'exam_schedule_id'
        );
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id'
        );
    }

    public function pengawas(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'pengawas_id'
        );
    }
}
