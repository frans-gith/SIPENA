<?php

namespace App\Services;

use App\Models\ExamRoomMember;
use App\Models\ExamRoomStudent;
use App\Models\ExamSchedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamRoomAssignmentService
{
    private function normalizeClassName(?string $value): string
    {
        return strtoupper(
            preg_replace('/\s+/', '', trim((string) $value))
        );
    }

    /**
     * Menempatkan seluruh siswa suatu kelas ke ruangan permanen
     * masing-masing berdasarkan exam_room_members.
     *
     * Satu kelas dapat tersebar di beberapa ruangan.
     */
    public function synchronize(ExamSchedule $schedule): int
    {
        return DB::transaction(function () use ($schedule) {
            $schedule->loadMissing('classRoom');

            if (
                !$schedule->class_room_id ||
                !$schedule->classRoom
            ) {
                throw ValidationException::withMessages([
                    'class_room_id' => 'Kelas pada jadwal ujian belum tersedia.',
                ]);
            }

            if (in_array($schedule->status, ['finished', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'schedule' => 'Jadwal selesai atau dibatalkan tidak dapat disinkronkan.',
                ]);
            }

            $className = $this->normalizeClassName(
                $schedule->classRoom->name
            );

            if ($className === '') {
                throw ValidationException::withMessages([
                    'schedule' => 'Nama kelas pada jadwal ujian tidak valid.',
                ]);
            }

            /*
             * Ambil SELURUH siswa kelas tersebut dari seluruh ruangan.
             * Jangan membatasi pencarian berdasarkan ID ruangan halaman.
             */
            $members = ExamRoomMember::query()
                ->with(['room', 'student'])
                ->whereHas('student', function ($query) use ($className) {
                    $query->whereRaw(
                        "UPPER(REPLACE(class_name, ' ', '')) = ?",
                        [$className]
                    );
                })
                ->get();

            if ($members->isEmpty()) {
                throw ValidationException::withMessages([
                    'schedule' => "Belum ada siswa kelas {$schedule->classRoom->name} yang memiliki ruangan permanen.",
                ]);
            }

            /*
             * Pastikan data ruangan dan siswa lengkap serta aktif.
             */
            foreach ($members as $member) {
                if (!$member->room || !$member->student) {
                    throw ValidationException::withMessages([
                        'schedule' => 'Ada data anggota ruangan permanen yang tidak lengkap.',
                    ]);
                }

                if (!$member->room->is_active) {
                    throw ValidationException::withMessages([
                        'schedule' => "Ruangan permanen {$member->room->name} sedang tidak aktif.",
                    ]);
                }
            }

            /*
             * Ambil ID siswa unik.
             */
            $studentIds = $members
                ->pluck('student_id')
                ->unique()
                ->values();

            /*
             * Ambil jadwal lain yang bertabrakan waktunya.
             */
            $overlappingSchedules = ExamSchedule::query()
                ->whereDate('exam_date', $schedule->exam_date)
                ->whereIn('status', ['scheduled', 'ongoing'])
                ->where('start_time', '<', $schedule->end_time)
                ->where('end_time', '>', $schedule->start_time)
                ->get();

            $overlappingIds = $overlappingSchedules->pluck('id');

            /*
             * Cegah siswa mengikuti dua ujian pada waktu bersamaan.
             */
            $conflictingAssignment = ExamRoomStudent::query()
                ->with(['student'])
                ->whereIn('exam_schedule_id', $overlappingIds)
                ->where('exam_schedule_id', '!=', $schedule->id)
                ->whereIn('student_id', $studentIds)
                ->first();

            if ($conflictingAssignment) {
                $studentName = $conflictingAssignment->student->full_name
                    ?? 'Siswa ID ' . $conflictingAssignment->student_id;

                throw ValidationException::withMessages([
                    'schedule' => "{$studentName} sudah memiliki penempatan pada jadwal lain yang waktunya bertabrakan.",
                ]);
            }

            /*
             * Penempatan yang sudah ada pada jadwal ini.
             */
            $existingAssignments = ExamRoomStudent::query()
                ->where('exam_schedule_id', $schedule->id)
                ->get()
                ->keyBy('student_id');

            /*
             * Pastikan penempatan lama sesuai dengan ruangan permanen.
             * Tidak mengubah atau memindahkan data secara diam-diam.
             */
            foreach ($members as $member) {
                $existing = $existingAssignments->get($member->student_id);

                if (
                    $existing &&
                    (int) $existing->exam_room_id !== (int) $member->exam_room_id
                ) {
                    $studentName = $member->student->full_name
                        ?? 'Siswa ID ' . $member->student_id;

                    throw ValidationException::withMessages([
                        'schedule' => "Penempatan {$studentName} berbeda dari ruangan permanennya. Data lama perlu diperiksa terlebih dahulu.",
                    ]);
                }
            }

            /*
             * Hitung siswa baru per ruangan.
             */
            $createdByRoom = $members
                ->filter(function ($member) use ($existingAssignments) {
                    return !$existingAssignments->has($member->student_id);
                })
                ->groupBy('exam_room_id');

            /*
             * Periksa kapasitas setiap ruangan.
             */
            foreach ($members->groupBy('exam_room_id') as $roomId => $roomMembers) {
                $room = $roomMembers->first()->room;

                $occupied = ExamRoomStudent::query()
                    ->where('exam_room_id', $roomId)
                    ->whereIn('exam_schedule_id', $overlappingIds)
                    ->distinct()
                    ->count('student_id');

                $additional = $createdByRoom
                    ->get($roomId, collect())
                    ->count();

                if ($occupied + $additional > (int) $room->capacity) {
                    throw ValidationException::withMessages([
                        'schedule' => "Kapasitas {$room->name} tidak mencukupi. Dibutuhkan "
                            . ($occupied + $additional)
                            . " tempat, sedangkan kapasitasnya {$room->capacity} siswa.",
                    ]);
                }
            }

            /*
             * Buat penempatan secara otomatis.
             * firstOrCreate mencegah duplikasi saat sinkronisasi ulang.
             */
            $created = 0;

            foreach ($members as $member) {
                $assignment = ExamRoomStudent::firstOrCreate(
                    [
                        'exam_schedule_id' => $schedule->id,
                        'student_id' => $member->student_id,
                    ],
                    [
                        'exam_room_id' => $member->exam_room_id,
                        'assigned_by' => $member->assigned_by ?: Auth::id(),
                    ]
                );

                if ($assignment->wasRecentlyCreated) {
                    $created++;
                }
            }

            return $created;
        });
    }
}
