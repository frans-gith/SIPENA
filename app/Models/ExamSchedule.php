<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSchedule extends Model
{
    protected $fillable = [
        'exam_id',
        'class_room_id',
        'exam_room_id',
        'exam_date',
        'start_time',
        'end_time',
        'token',
        'token_required',
        'status',
        'notes',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'token_required' => 'boolean',
    ];

    /**
     * Relasi ke data ujian.
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Relasi ke kelas jadwal ujian.
     */
    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class);
    }

    /**
     * Relasi ke ruang ujian lama.
     * Dipertahankan agar fitur sebelumnya tetap berjalan.
     */
    public function examRoom(): BelongsTo
    {
        return $this->belongsTo(ExamRoom::class);
    }

    /**
     * Relasi ke sesi ujian siswa.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(
            ExamSession::class,
            'exam_schedule_id',
            'id'
        );
    }

    /**
     * Relasi ke penempatan siswa di ruang ujian.
     * Satu jadwal dapat memiliki beberapa ruang.
     */
    public function roomAssignments(): HasMany
    {
        return $this->hasMany(
            ExamRoomStudent::class,
            'exam_schedule_id',
            'id'
        );
    }
}
