<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ExamSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{
    /**
     * Pastikan hanya pengawas yang dapat mengakses halaman.
     */
    private function authorizePengawas()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengawas',
            403,
            'Akses hanya untuk pengawas.'
        );
    }

    /**
     * DAFTAR HISTORY PENGAWASAN
     */
    public function index(Request $request)
    {
        $this->authorizePengawas();

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $sessionIds = ExamSession::query()
            ->select('id')
            ->whereColumn(
                'exam_sessions.exam_schedule_id',
                'exam_schedules.id'
            );

        $schedules = ExamSchedule::query()
            ->with([
                'exam',
                'classRoom',
                'examRoom',
            ])

            // Total peserta
            ->withCount([
                'sessions as total_students_count',
            ])

            // Peserta yang telah menyelesaikan ujian
            ->withCount([
                'sessions as finished_students_count' => function ($query) {
                    $query->where(function ($q) {
                        $q->whereNotNull('finished_at')
                            ->orWhereIn('status', [
                                'completed',
                                'finished',
                                'submitted',
                            ]);
                    });
                },
            ])

            // Jumlah aktivitas yang tercatat pada exam_logs
            ->addSelect([
                'activities_count' => DB::table('exam_logs')
                    ->selectRaw('COUNT(*)')
                    ->whereIn('exam_session_id', $sessionIds),
            ])

            // Hanya menampilkan jadwal yang sudah berlalu,
            // selesai, atau dibatalkan.
            ->where(function ($query) {
                $query->where('end_time', '<', now())
                    ->orWhereIn('status', [
                        'completed',
                        'cancelled',
                    ]);
            })

            // Pencarian
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->whereHas('exam', function ($examQuery) use ($search) {
                        $examQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('classRoom', function ($classQuery) use ($search) {
                        $classQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })

            // Filter tanggal awal
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('start_time', '>=', $request->date_from);
            })

            // Filter tanggal akhir
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('start_time', '<=', $request->date_to);
            })

            ->orderByDesc('start_time')
            ->paginate(15)
            ->withQueryString();

        // Ringkasan history berdasarkan seluruh jadwal yang sudah berlalu.
        $summaryQuery = ExamSchedule::query()
            ->where(function ($query) {
                $query->where('end_time', '<', now())
                    ->orWhereIn('status', [
                        'completed',
                        'cancelled',
                    ]);
            });

        $summary = [
            'total' => (clone $summaryQuery)->count(),

            'finished' => (clone $summaryQuery)
                ->where(function ($query) {
                    $query->where('status', 'completed')
                        ->orWhere(function ($q) {
                            $q->where('end_time', '<', now())
                                ->whereNotIn('status', ['cancelled']);
                        });
                })
                ->count(),

            'cancelled' => (clone $summaryQuery)
                ->where('status', 'cancelled')
                ->count(),
        ];

        return view('pengawas.history.index', compact(
            'schedules',
            'summary'
        ));
    }
}
