<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamRoomStudent extends Model
{
    protected $table = 'exam_room_students';

    protected $fillable = [
        'exam_schedule_id',
        'exam_room_id',
        'student_id',
        'assigned_by',
    ];

    /**
     * Jadwal ujian untuk penempatan ini.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            ExamSchedule::class,
            'exam_schedule_id'
        );
    }

    /**
     * Ruangan ujian untuk penempatan ini.
     */
    public function examRoom(): BelongsTo
    {
        return $this->belongsTo(
            ExamRoom::class,
            'exam_room_id'
        );
    }

    /**
     * Siswa yang ditempatkan.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id'
        );
    }

    /**
     * Pengguna yang melakukan penempatan.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assigned_by'
        );
    }
}
