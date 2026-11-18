<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'nipd',
        'full_name',
        'class_name',
        'gender',
    ];

    /**
     * Relasi ke akun pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke sesi ujian siswa.
     */
    public function examSessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    /**
     * Relasi ke hasil ujian siswa.
     */
    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    /**
     * Relasi ke penempatan siswa pada ruang ujian.
     * Siswa dapat mengikuti banyak jadwal ujian,
     * tetapi hanya boleh memiliki satu penempatan
     * ruang untuk setiap jadwal yang sama.
     */
    public function examRoomAssignments(): HasMany
    {
        return $this->hasMany(
            ExamRoomStudent::class,
            'student_id',
            'id'
        );
    }
}
