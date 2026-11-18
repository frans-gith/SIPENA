<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamRoom extends Model
{
    protected $fillable = [
        'name',
        'location',
        'capacity',
        'description',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Jadwal ujian yang menggunakan ruangan.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(
            ExamSchedule::class,
            'exam_room_id'
        );
    }

    /**
     * Penempatan siswa berdasarkan jadwal ujian.
     */
    public function studentAssignments(): HasMany
    {
        return $this->hasMany(
            ExamRoomStudent::class,
            'exam_room_id'
        );
    }

    /**
     * Anggota siswa yang memiliki ruangan permanen ini.
     */
    public function members(): HasMany
    {
        return $this->hasMany(
            ExamRoomMember::class,
            'exam_room_id'
        );
    }
}
