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
    private function authorizePengawas(): void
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

        // Validasi filter
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        // Waktu lokal SIPENA
        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        /*
         * Kondisi jadwal yang masuk riwayat:
         * 1. Status completed.
         * 2. Status cancelled.
         * 3. Tanggal ujian sudah berlalu.
         * 4. Jika hari ini, waktu ujian sudah melewati end_time.
         *
         * exam_date menyimpan tanggal ujian.
         * start_time dan end_time menyimpan waktu ujian.
         */
        $applyHistoryScope = function ($query) use ($today, $currentTime) {
            $query->where(function ($history) use ($today, $currentTime) {

                $history->whereIn('status', [
                    'completed',
                    'cancelled',
                ])

                ->orWhere(function ($elapsed) use ($today, $currentTime) {

                    $elapsed->whereNotNull('exam_date')
                        ->where(function ($dateQuery) use ($today, $currentTime) {

                            // Jadwal sebelum hari ini
                            $dateQuery->whereDate('exam_date', '<', $today)

                                // Jadwal hari ini yang waktunya sudah berakhir
                                ->orWhere(function ($todayQuery) use ($today, $currentTime) {
                                    $todayQuery->whereDate('exam_date', '=', $today)
                                        ->whereNotNull('end_time')
                                        ->whereTime('end_time', '<', $currentTime);
                                });
                        });
                });
            });
        };

        /*
         * Subquery untuk menghitung aktivitas dari exam_logs
         * berdasarkan sesi milik masing-masing jadwal.
         */
        $sessionIds = ExamSession::query()
            ->select('id')
            ->whereColumn(
                'exam_sessions.exam_schedule_id',
                'exam_schedules.id'
            );

        /*
         * QUERY UTAMA
         */
        $schedulesQuery = ExamSchedule::query()
            ->with([
                'exam',
                'classRoom',
                'examRoom',
            ])

            // Total peserta berdasarkan sesi ujian
            ->withCount([
                'sessions as total_students_count',
            ])

            // Peserta yang sudah menyelesaikan ujian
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

            // Total aktivitas dari exam_logs
            ->addSelect([
                'activities_count' => DB::table('exam_logs')
                    ->selectRaw('COUNT(*)')
                    ->whereIn('exam_session_id', $sessionIds),
            ]);

        // Hanya jadwal yang memang masuk riwayat
        $applyHistoryScope($schedulesQuery);

        /*
         * FILTER PENCARIAN
         */
        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $schedulesQuery->where(function ($query) use ($search) {

                $query->whereHas('exam', function ($examQuery) use ($search) {
                    $examQuery->where('name', 'like', "%{$search}%");
                })

                ->orWhereHas('classRoom', function ($classQuery) use ($search) {
                    $classQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        /*
         * FILTER TANGGAL AWAL
         *
         * WAJIB menggunakan exam_date,
         * bukan start_time.
         */
        if (!empty($validated['date_from'])) {
            $schedulesQuery->whereDate(
                'exam_date',
                '>=',
                $validated['date_from']
            );
        }

        /*
         * FILTER TANGGAL AKHIR
         *
         * WAJIB menggunakan exam_date,
         * bukan start_time.
         */
        if (!empty($validated['date_to'])) {
            $schedulesQuery->whereDate(
                'exam_date',
                '<=',
                $validated['date_to']
            );
        }

        /*
         * URUTKAN BERDASARKAN TANGGAL UJIAN
         */
        $schedules = $schedulesQuery
            ->orderByDesc('exam_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        /*
         * RINGKASAN HISTORY
         *
         * Ringkasan menggunakan kondisi riwayat yang sama
         * dengan daftar jadwal, tetapi tidak terpengaruh filter.
         */
        $summaryQuery = ExamSchedule::query();

        $applyHistoryScope($summaryQuery);

        // Total seluruh riwayat
        $totalHistory = (clone $summaryQuery)->count();

        // Total jadwal dibatalkan
        $totalCancelled = (clone $summaryQuery)
            ->where('status', 'cancelled')
            ->count();

        // Total jadwal selesai
        $finishedQuery = ExamSchedule::query()
            ->where(function ($query) use ($today, $currentTime) {

                // Status selesai secara eksplisit
                $query->where('status', 'completed')

                    // Atau jadwal yang waktu pelaksanaannya sudah berlalu
                    ->orWhere(function ($elapsed) use ($today, $currentTime) {

                        $elapsed->whereNotNull('exam_date')
                            ->where(function ($dateQuery) use ($today, $currentTime) {

                                $dateQuery->whereDate('exam_date', '<', $today)

                                    ->orWhere(function ($todayQuery) use ($today, $currentTime) {
                                        $todayQuery->whereDate('exam_date', '=', $today)
                                            ->whereNotNull('end_time')
                                            ->whereTime('end_time', '<', $currentTime);
                                    });
                            })

                            // Jadwal dibatalkan tidak dihitung sebagai selesai
                            ->where(function ($statusQuery) {
                                $statusQuery->whereNull('status')
                                    ->orWhere('status', '!=', 'cancelled');
                            });
                    });
            });

        $summary = [
            'total' => $totalHistory,
            'finished' => (clone $finishedQuery)->count(),
            'cancelled' => $totalCancelled,
        ];

        return view('pengawas.history.index', compact(
            'schedules',
            'summary'
        ));
    }
}
