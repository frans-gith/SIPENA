@extends('admin.layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="activity-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">SISTEM & KEAMANAN</span>
            <h1>Riwayat Aktivitas</h1>
            <p>Pantau aktivitas pengguna yang tercatat di dalam sistem SIPENA.</p>
        </div>

        <div class="heading-icon">
            <i class="fas fa-history"></i>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="activity-stats">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-list"></i>
            </div>
            <div>
                <span>Total Aktivitas</span>
                <h3>{{ number_format($totalActivities) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div>
                <span>Aktivitas Hari Ini</span>
                <h3>{{ number_format($todayActivities) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <span>Aktivitas Guru</span>
                <h3>{{ number_format($teacherActivities) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <span>Aktivitas Siswa</span>
                <h3>{{ number_format($studentActivities) }}</h3>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="filter-card">
        <div class="filter-heading">
            <div>
                <h3><i class="fas fa-filter"></i> Filter Aktivitas</h3>
                <p>Temukan riwayat aktivitas berdasarkan kriteria tertentu.</p>
            </div>
        </div>

        <form action="{{ route('admin.activities.index') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-field search-field">
                    <label for="search">Pencarian</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Nama, username, deskripsi, atau IP..."
                    >
                </div>

                <div class="filter-field">
                    <label for="role">Role Pengguna</label>
                    <select name="role" id="role">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>
                        <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                        <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>
                        <option value="pengawas" {{ request('role') === 'pengawas' ? 'selected' : '' }}>
                            Pengawas
                        </option>
                        <option value="proktor" {{ request('role') === 'proktor' ? 'selected' : '' }}>
                            Proktor
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="event_type">Jenis Aktivitas</label>
                    <select name="event_type" id="event_type">
                        <option value="">Semua Aktivitas</option>

                        @foreach($eventTypes as $eventType)
                            <option
                                value="{{ $eventType }}"
                                {{ request('event_type') === $eventType ? 'selected' : '' }}
                            >
                                {{ ucwords(str_replace('_', ' ', $eventType)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="date_from">Dari Tanggal</label>
                    <input
                        type="date"
                        name="date_from"
                        id="date_from"
                        value="{{ request('date_from') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="date_to">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="date_to"
                        id="date_to"
                        value="{{ request('date_to') }}"
                    >
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.activities.index') }}" class="btn-reset">
                    <i class="fas fa-undo"></i>
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL AKTIVITAS --}}
    <div class="activity-table-card">

        <div class="table-heading">
            <div>
                <h3>Daftar Aktivitas</h3>
                <p>Catatan aktivitas seluruh pengguna SIPENA.</p>
            </div>

            <span class="result-count">
                {{ $activities->total() }} catatan
            </span>
        </div>

        <div class="table-responsive">
            <table class="activity-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Deskripsi</th>
                        <th>Alamat IP</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($activities as $index => $activity)

                        @php
                            $role = $activity->role ?? 'unknown';

                            $roleLabels = [
                                'admin' => 'Administrator',
                                'guru' => 'Guru',
                                'siswa' => 'Siswa',
                                'pengawas' => 'Pengawas',
                                'proktor' => 'Proktor',
                            ];

                            $eventLabel = ucwords(
                                str_replace('_', ' ', $activity->event_type)
                            );

                            $eventClass = match($activity->event_type) {
                                'student_login', 'login' => 'event-login',
                                'student_logout', 'logout' => 'event-logout',
                                'tab_switch', 'page_exit' => 'event-warning',
                                default => 'event-default',
                            };
                        @endphp

                        <tr>
                            <td class="number-cell">
                                {{ $activities->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($activity->user_name ?? 'U', 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $activity->user_name ?? 'Pengguna tidak ditemukan' }}
                                        </strong>

                                        <span>
                                            {{ $roleLabels[$role] ?? ucfirst($role) }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="event-badge {{ $eventClass }}">
                                    {{ $eventLabel }}
                                </span>
                            </td>

                            <td class="description-cell">
                                {{ $activity->description ?: 'Tidak ada deskripsi aktivitas.' }}
                            </td>

                            <td>
                                <span class="ip-address">
                                    {{ $activity->ip_address ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="time-info">
                                    <strong>
                                        {{ $activity->logged_at
                                            ? \Carbon\Carbon::parse($activity->logged_at)->format('d/m/Y')
                                            : '-' }}
                                    </strong>

                                    <span>
                                        {{ $activity->logged_at
                                            ? \Carbon\Carbon::parse($activity->logged_at)->format('H:i:s')
                                            : '-' }}
                                    </span>
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-history"></i>
                                    <h3>Belum Ada Aktivitas</h3>
                                    <p>Belum ditemukan catatan aktivitas sesuai filter yang dipilih.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        @if($activities->hasPages())
            <div class="pagination-wrapper">
                {{ $activities->links() }}
            </div>
        @endif

    </div>

</div>

<style>
.activity-page {
    color: #253247;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 26px;
}

.eyebrow {
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-heading h1 {
    margin: 7px 0;
    font-size: 27px;
    font-weight: 800;
    color: #17243a;
}

.page-heading p,
.filter-heading p,
.table-heading p {
    margin: 0;
    color: #8490a2;
    font-size: 13px;
}

.heading-icon {
    width: 54px;
    height: 54px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: #eaf1ff;
    color: #4269d5;
    font-size: 23px;
}

.activity-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(30, 45, 70, .035);
}

.stat-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 17px;
}

.stat-icon.blue {
    color: #3975df;
    background: #edf4ff;
}

.stat-icon.green {
    color: #199b70;
    background: #e8f8f1;
}

.stat-icon.purple {
    color: #8661d5;
    background: #f1edff;
}

.stat-icon.orange {
    color: #d98a2c;
    background: #fff4e6;
}

.stat-card span {
    color: #8792a3;
    font-size: 12px;
}

.stat-card h3 {
    margin: 5px 0 0;
    color: #243248;
    font-size: 23px;
    font-weight: 800;
}

.filter-card,
.activity-table-card {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(30, 45, 70, .035);
    margin-bottom: 22px;
}

.filter-card {
    padding: 22px;
}

.filter-heading,
.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.filter-heading h3,
.table-heading h3 {
    margin: 0 0 6px;
    color: #253247;
    font-size: 16px;
    font-weight: 800;
}

.filter-heading h3 i {
    margin-right: 7px;
    color: #5275d8;
}

.filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1.3fr 1fr 1fr;
    gap: 13px;
}

.filter-field label {
    display: block;
    margin-bottom: 8px;
    color: #536176;
    font-size: 12px;
    font-weight: 700;
}

.filter-field input,
.filter-field select {
    width: 100%;
    height: 42px;
    padding: 0 11px;
    border: 1px solid #e2e7ef;
    border-radius: 8px;
    outline: none;
    color: #344258;
    background: #fff;
    font-size: 12px;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: #6687e5;
    box-shadow: 0 0 0 3px rgba(102, 135, 229, .10);
}

.filter-actions {
    display: flex;
    gap: 9px;
    margin-top: 17px;
}

.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 0 16px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.btn-filter {
    color: #fff;
    background: #426bd5;
}

.btn-filter:hover {
    background: #3159bd;
}

.btn-reset {
    color: #64748b;
    background: #f0f3f7;
}

.btn-reset:hover {
    background: #e4e9f0;
}

.activity-table-card {
    overflow: hidden;
}

.table-heading {
    padding: 21px 22px 0;
}

.result-count {
    padding: 7px 11px;
    border-radius: 7px;
    background: #f0f4fb;
    color: #58709d;
    font-size: 11px;
    font-weight: 700;
}

.table-responsive {
    overflow-x: auto;
}

.activity-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

.activity-table thead th {
    padding: 14px 16px;
    background: #f8f9fc;
    color: #78859a;
    text-align: left;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.activity-table tbody td {
    padding: 15px 16px;
    border-top: 1px solid #f0f2f6;
    color: #526076;
    font-size: 12px;
    vertical-align: middle;
}

.activity-table tbody tr:hover {
    background: #fbfcff;
}

.number-cell {
    color: #98a2b2 !important;
    width: 55px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 170px;
}

.user-avatar {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 10px;
    color: #426bd5;
    background: #edf2ff;
    font-weight: 800;
}

.user-info strong,
.time-info strong {
    display: block;
    color: #334155;
    font-size: 12px;
}

.user-info span,
.time-info span {
    display: block;
    margin-top: 4px;
    color: #98a2b2;
    font-size: 10px;
}

.event-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.event-login {
    color: #16835f;
    background: #e8f8f1;
}

.event-logout {
    color: #64748b;
    background: #edf0f4;
}

.event-warning {
    color: #c27a1e;
    background: #fff4e5;
}

.event-default {
    color: #426bd5;
    background: #edf2ff;
}

.description-cell {
    max-width: 280px;
    line-height: 1.6;
}

.ip-address {
    color: #718096;
    font-family: monospace;
    font-size: 11px;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-state i {
    color: #c5cedb;
    font-size: 35px;
}

.empty-state h3 {
    margin: 13px 0 6px;
    color: #344258;
    font-size: 15px;
}

.empty-state p {
    margin: 0;
    color: #98a2b2;
    font-size: 12px;
}

.pagination-wrapper {
    padding: 18px 22px;
    border-top: 1px solid #f0f2f6;
}

@media (max-width: 1100px) {
    .activity-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .search-field {
        grid-column: span 2;
    }
}

@media (max-width: 600px) {
    .page-heading h1 {
        font-size: 22px;
    }

    .activity-stats {
        grid-template-columns: 1fr;
    }

    .filter-grid {
        grid-template-columns: 1fr;
    }

    .search-field {
        grid-column: auto;
    }

    .filter-card {
        padding: 16px;
    }

    .filter-actions {
        flex-wrap: wrap;
    }
}
</style>
@endsection