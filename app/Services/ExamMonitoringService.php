<?php

namespace App\Services;

use App\Models\ExamSchedule;
use Illuminate\Support\Facades\DB;

class ExamMonitoringService
{
    /**
     * Mengambil seluruh jadwal ujian beserta statistik peserta.
     */
    public function getSchedules()
    {
        return ExamSchedule::query()
            ->with(['exam', 'classRoom'])
            ->withCount([
                'sessions as total_students',
                'sessions as locked_count' => function ($query) {
                    $query->where('is_locked', true);
                },
            ])
            ->orderByDesc('start_time')
            ->get()
            ->map(function ($schedule) {
                $now = now();

                $start = $schedule->start_time;
                $end = $schedule->end_time;

                if ($schedule->status === 'cancelled') {
                    $monitoringStatus = 'cancelled';
                } elseif ($schedule->status === 'completed') {
                    $monitoringStatus = 'finished';
                } elseif ($start && $end && $now->between($start, $end)) {
                    $monitoringStatus = 'ongoing';
                } elseif ($start && $now->lt($start)) {
                    $monitoringStatus = 'published';
                } else {
                    $monitoringStatus = 'finished';
                }

                $schedule->monitoring_status = $monitoringStatus;
                $schedule->exam_name = $schedule->exam->name ?? 'Ujian';
                $schedule->class_name = $schedule->classRoom->name ?? '-';
                $schedule->exam_date = $schedule->start_time;

                return $schedule;
            });
    }

    /**
     * Mengambil ringkasan monitoring.
     */
    public function getSummary()
    {
        $schedules = $this->getSchedules();

        return [
            'total_schedules' => $schedules->count(),
            'total_students' => $schedules->sum('total_students'),
            'ongoing' => $schedules->where('monitoring_status', 'ongoing')->count(),
            'finished' => $schedules->where('monitoring_status', 'finished')->count(),
            'locked' => $schedules->sum('locked_count'),
        ];
    }

    /**
     * Mengambil detail satu jadwal ujian beserta peserta dan aktivitas.
     */
    public function getScheduleDetail($scheduleId)
    {
        $schedule = ExamSchedule::query()
            ->with([
                'exam',
                'classRoom',
                'sessions' => function ($query) {
                    $query->with([
                        'student.user',
                        'answers',
                    ])->withCount('answers');
                },
            ])
            ->withCount([
                'sessions as total_students',
                'sessions as locked_count' => function ($query) {
                    $query->where('is_locked', true);
                },
            ])
            ->find($scheduleId);

        if (!$schedule) {
            return null;
        }

        $students = $schedule->sessions ?? collect();

        $questionTotal = (int) ($schedule->exam->total_questions ?? 0);

        $students = $students->map(function ($session) use ($questionTotal) {
            $student = $session->student;
            $user = $student ? $student->user : null;

            $answered = (int) ($session->answers_count ?? 0);

            $session->student_name =
                $student->full_name
                ?? $user->name
                ?? 'Peserta tanpa nama';

            $session->student_username = $user->username ?? '-';
            $session->student_nipd = $student->nipd ?? '-';
            $session->student_class = $student->class_name ?? '-';

            $session->answered_count = $answered;
            $session->question_total = $questionTotal;

            $session->progress = $questionTotal > 0
                ? min(100, round(($answered / $questionTotal) * 100))
                : 0;

            if ($session->is_locked) {
                $session->monitoring_status = 'locked';
            } elseif (
                $session->finished_at ||
                in_array($session->status, ['completed', 'finished', 'submitted'])
            ) {
                $session->monitoring_status = 'finished';
            } elseif (
                $session->started_at ||
                in_array($session->status, ['in_progress', 'ongoing'])
            ) {
                $session->monitoring_status = 'in_progress';
            } else {
                $session->monitoring_status = 'not_started';
            }

            return $session;
        });

        /*
         * exam_logs tidak mempunyai exam_schedule_id.
         * Aktivitas dicari menggunakan daftar exam_session_id.
         */
        $sessionIds = $students->pluck('id')->filter()->values();

        $activities = collect();

        if ($sessionIds->isNotEmpty()) {
            $activities = DB::table('exam_logs')
                ->leftJoin('users', 'exam_logs.user_id', '=', 'users.id')
                ->whereIn('exam_logs.exam_session_id', $sessionIds)
                ->select(
                    'exam_logs.*',
                    'users.name as actor_name'
                )
                ->orderByDesc('exam_logs.logged_at')
                ->limit(200)
                ->get();
        }

        $summary = [
            'total' => $students->count(),
            'not_started' => $students->where('monitoring_status', 'not_started')->count(),
            'in_progress' => $students->where('monitoring_status', 'in_progress')->count(),
            'finished' => $students->where('monitoring_status', 'finished')->count(),
            'locked' => $students->where('monitoring_status', 'locked')->count(),
        ];

        return [
            'schedule' => $schedule,
            'students' => $students,
            'participants' => $students->count(),
            'summary' => $summary,
            'activities' => $activities,
            'logs' => $activities,
        ];
    }
}
