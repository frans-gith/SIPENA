<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// AUTH
// ==========================================
use App\Http\Controllers\Auth\LoginController;

// ==========================================
// GURU
// ==========================================
use App\Http\Controllers\Guru\QuestionBankController;
use App\Http\Controllers\Guru\DashboardController;
use App\Http\Controllers\Guru\ExamController;
use App\Http\Controllers\Guru\ScheduleController;
use App\Http\Controllers\Guru\ResultController;

// ==========================================
// SISWA
// ==========================================
use App\Http\Controllers\Siswa\ExamController as SiswaExamController;

// ==========================================
// ADMIN
// ==========================================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\ClassRoomController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ExamMonitoringController;
use App\Http\Controllers\Admin\ResultController as AdminResultController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\SettingController;

// ==========================================
// PENGAWAS
// ==========================================
use App\Http\Controllers\Pengawas\DashboardController as PengawasDashboardController;
use App\Http\Controllers\Pengawas\ExamMonitoringController as PengawasExamMonitoringController;
use App\Http\Controllers\Pengawas\RoomController as PengawasRoomController;
use App\Http\Controllers\Pengawas\HistoryController as PengawasHistoryController;


// ==========================================
// HALAMAN LOGIN
// ==========================================
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login'
    ])->name('login.process');

});


// ==========================================
// ROUTE SETELAH LOGIN
// ==========================================
Route::middleware('auth')->group(function () {

    // ======================================
    // SISWA
    // ======================================

    Route::get('/siswa/ruang-ujian', [
        LoginController::class,
        'siswaExamRoom'
    ])->name('siswa.exam-room');

    Route::post('/siswa/ujian/{schedule}/mulai', [
        SiswaExamController::class,
        'start'
    ])->name('siswa.exam.start');

    Route::get('/siswa/ujian/{schedule}/mulai', [
        SiswaExamController::class,
        'start'
    ])->name('siswa.exam.start.get');

    Route::post('/siswa/ujian/{session}/jawaban', [
        SiswaExamController::class,
        'saveAnswer'
    ])->name('siswa.exam.answer');

    Route::post('/siswa/ujian/{sessionId}/ragu-ragu', [
        SiswaExamController::class,
        'toggleDoubtful'
    ])->name('siswa.exam.doubtful');

    Route::post('/siswa/ujian/{session}/kumpulkan', [
        SiswaExamController::class,
        'submit'
    ])->name('siswa.exam.submit');

    // LAPORAN PELANGGARAN SISWA
    Route::post('/siswa/ujian/{session}/violation', [
        SiswaExamController::class,
        'reportViolation'
    ])->whereNumber('session')->name('siswa.exam.violation');

    // CEK STATUS PENGUNCIAN UJIAN SISWA
    Route::get('/siswa/ujian/{session}/status', [
        SiswaExamController::class,
        'examStatus'
    ])->whereNumber('session')->name('siswa.exam.status');


    // ======================================
    // GURU
    // ======================================
    Route::prefix('guru')->name('guru.')->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        // MANAJEMEN SOAL
        Route::get('/questions', function () {
            return view('guru.questions.index');
        })->name('questions.index');


        // ======================================
        // PAKET UJIAN
        // ======================================

        Route::get('/exams', [
            ExamController::class,
            'index'
        ])->name('exams.index');

        Route::get('/exams/create', [
            ExamController::class,
            'create'
        ])->name('exams.create');

        Route::post('/exams', [
            ExamController::class,
            'store'
        ])->name('exams.store');

        Route::get('/exams/{id}/edit', [
            ExamController::class,
            'edit'
        ])->name('exams.edit');

        Route::put('/exams/{id}', [
            ExamController::class,
            'update'
        ])->name('exams.update');

        Route::delete('/exams/{id}', [
            ExamController::class,
            'destroy'
        ])->name('exams.destroy');

        Route::post('/exams/{id}/publish', [
            ExamController::class,
            'publish'
        ])->name('exams.publish');


        // ======================================
        // JADWAL UJIAN GURU
        // ======================================

        Route::get('/schedules', [
            ScheduleController::class,
            'index'
        ])->name('schedules.index');


        // --------------------------------------
        // JADWAL IMPOR
        // --------------------------------------

        Route::get('/schedules/imported/{id}', [
            ScheduleController::class,
            'importedShow'
        ])->whereNumber('id')->name('schedules.imported.show');

        Route::get('/schedules/imported/{id}/edit', [
            ScheduleController::class,
            'importedEdit'
        ])->whereNumber('id')->name('schedules.imported.edit');

        Route::put('/schedules/imported/{id}', [
            ScheduleController::class,
            'importedUpdate'
        ])->whereNumber('id')->name('schedules.imported.update');

        Route::get('/schedules/imported/{id}/token', [
            ScheduleController::class,
            'importedToken'
        ])->whereNumber('id')->name('schedules.imported.token-page');

        Route::post('/schedules/imported/{id}/token', [
            ScheduleController::class,
            'generateImportedToken'
        ])->whereNumber('id')->name('schedules.imported.token');


        // --------------------------------------
        // JADWAL MANUAL LAMA
        // DIPERTAHANKAN AGAR TIDAK MERUSAK FITUR LAMA
        // --------------------------------------

        Route::get('/schedules/create', [
            ScheduleController::class,
            'create'
        ])->name('schedules.create');

        Route::post('/schedules', [
            ScheduleController::class,
            'store'
        ])->name('schedules.store');

        Route::get('/schedules/{id}/edit', [
            ScheduleController::class,
            'edit'
        ])->name('schedules.edit');

        Route::put('/schedules/{id}', [
            ScheduleController::class,
            'update'
        ])->name('schedules.update');

        Route::delete('/schedules/{id}', [
            ScheduleController::class,
            'destroy'
        ])->name('schedules.destroy');


        // ======================================
        // HASIL UJIAN GURU
        // ======================================

        Route::get('/results', [
            ResultController::class,
            'index'
        ])->name('results.index');

        Route::get('/results/pdf', [
            ResultController::class,
            'pdf'
        ])->name('results.pdf');

        Route::get('/results/excel', [
            ResultController::class,
            'excel'
        ])->name('results.excel');

        Route::get('/results/{id}/detail', [
            ResultController::class,
            'detail'
        ])->whereNumber('id')->name('results.detail');


        // ======================================
        // BANK SOAL
        // ======================================

        Route::get('/question-banks', [
            QuestionBankController::class,
            'index'
        ])->name('question-banks.index');

        Route::get('/question-banks/create', [
            QuestionBankController::class,
            'create'
        ])->name('question-banks.create');

        Route::post('/question-banks', [
            QuestionBankController::class,
            'store'
        ])->name('question-banks.store');

        Route::get('/question-banks/{questionBank}', [
            QuestionBankController::class,
            'show'
        ])->name('question-banks.show');

        Route::delete(
            '/question-banks/{questionBank}/questions/{question}',
            [QuestionBankController::class, 'destroyQuestion']
        )->name('question-banks.questions.destroy');

        Route::get('/question-banks/{questionBank}/edit', [
            QuestionBankController::class,
            'edit'
        ])->name('question-banks.edit');

        Route::put('/question-banks/{questionBank}', [
            QuestionBankController::class,
            'update'
        ])->name('question-banks.update');

        Route::delete('/question-banks/{questionBank}', [
            QuestionBankController::class,
            'destroy'
        ])->name('question-banks.destroy');

    });


    // ======================================
    // ADMIN
    // ======================================
    Route::prefix('admin')->name('admin.')->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');


        // PENGATURAN SISTEM SIPENA
        Route::prefix('settings')->name('settings.')->group(function () {

            Route::get('/', [
                SettingController::class,
                'index'
            ])->name('index');

            Route::put('/', [
                SettingController::class,
                'update'
            ])->name('update');

        });


        // MANAJEMEN SISWA
        Route::prefix('students')->name('students.')->group(function () {

            Route::get('/', [StudentController::class, 'index'])->name('index');
            Route::get('/create', [StudentController::class, 'create'])->name('create');
            Route::post('/', [StudentController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [StudentController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [StudentController::class, 'update'])->whereNumber('id')->name('update');

            Route::patch('/{id}/toggle-status', [
                StudentController::class,
                'toggleStatus'
            ])->whereNumber('id')->name('toggle-status');

            Route::get('/{id}', [StudentController::class, 'show'])->whereNumber('id')->name('show');

            Route::delete('/{id}', [
                StudentController::class,
                'destroy'
            ])->whereNumber('id')->name('destroy');

        });


        // MANAJEMEN GURU
        Route::prefix('teachers')->name('teachers.')->group(function () {

            Route::get('/', [TeacherController::class, 'index'])->name('index');
            Route::get('/create', [TeacherController::class, 'create'])->name('create');
            Route::post('/', [TeacherController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [TeacherController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [TeacherController::class, 'update'])->whereNumber('id')->name('update');

            Route::patch('/{id}/toggle-status', [
                TeacherController::class,
                'toggleStatus'
            ])->whereNumber('id')->name('toggle-status');

            Route::get('/{id}', [TeacherController::class, 'show'])->whereNumber('id')->name('show');

        });


        // MANAJEMEN KELAS
        Route::prefix('classes')->name('classes.')->group(function () {

            Route::get('/', [ClassRoomController::class, 'index'])->name('index');
            Route::get('/create', [ClassRoomController::class, 'create'])->name('create');
            Route::post('/', [ClassRoomController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ClassRoomController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [ClassRoomController::class, 'update'])->name('update');
            Route::delete('/{id}', [ClassRoomController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{id}', [ClassRoomController::class, 'show'])->whereNumber('id')->name('show');

        });


        // MATA PELAJARAN
        Route::prefix('subjects')->name('subjects.')->group(function () {

            Route::get('/', [SubjectController::class, 'index'])->name('index');
            Route::get('/create', [SubjectController::class, 'create'])->name('create');
            Route::post('/', [SubjectController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [SubjectController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [SubjectController::class, 'update'])->name('update');
            Route::delete('/{id}', [SubjectController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{id}', [SubjectController::class, 'show'])->whereNumber('id')->name('show');

        });


        // MONITORING UJIAN ADMIN
        Route::prefix('monitoring')->name('monitoring.')->group(function () {

            Route::get('/', [
                ExamMonitoringController::class,
                'index'
            ])->name('index');

            Route::get('/{id}', [
                ExamMonitoringController::class,
                'show'
            ])->whereNumber('id')->name('show');

        });


        // RIWAYAT AKTIVITAS ADMIN
        Route::get('/activities', [
            ActivityLogController::class,
            'index'
        ])->name('activities.index');


        // HASIL UJIAN ADMIN
        Route::prefix('results')->name('results.')->group(function () {

            Route::get('/', [
                AdminResultController::class,
                'index'
            ])->name('index');

            Route::get('/pdf', [
                AdminResultController::class,
                'pdf'
            ])->name('pdf');

            Route::get('/{id}', [
                AdminResultController::class,
                'show'
            ])->whereNumber('id')->name('show');

            Route::patch('/{id}/answers', [
                AdminResultController::class,
                'updateAnswer'
            ])->whereNumber('id')->name('answers.update');

        });

    });


    // ======================================
    // PENGAWAS
    // ======================================
    Route::prefix('pengawas')->name('pengawas.')->group(function () {

        // DASHBOARD PENGAWAS
        Route::get('/dashboard', [
            PengawasDashboardController::class,
            'index'
        ])->name('dashboard');


        // ======================================
        // RUANG UJIAN
        // ======================================

        Route::get('/rooms', [
            PengawasRoomController::class,
            'index'
        ])->name('rooms.index');

        Route::get('/rooms/create', [
            PengawasRoomController::class,
            'create'
        ])->name('rooms.create');

        Route::post('/rooms', [
            PengawasRoomController::class,
            'store'
        ])->name('rooms.store');

        Route::get('/rooms/{id}/edit', [
            PengawasRoomController::class,
            'edit'
        ])->whereNumber('id')->name('rooms.edit');

        Route::put('/rooms/{id}', [
            PengawasRoomController::class,
            'update'
        ])->whereNumber('id')->name('rooms.update');

        Route::delete('/rooms/{id}', [
            PengawasRoomController::class,
            'destroy'
        ])->whereNumber('id')->name('rooms.destroy');


        // ======================================
        // PENGATURAN SISWA DALAM RUANG
        // ======================================

        Route::get('/rooms/{id}/manage', [
            PengawasRoomController::class,
            'manage'
        ])->whereNumber('id')->name('rooms.manage');

        // TAMBAH KELOMPOK JADWAL KE RUANG
        Route::post('/rooms/{id}/groups', [
            PengawasRoomController::class,
            'addGroup'
        ])->whereNumber('id')->name('rooms.groups.store');

        // SINKRONISASI PESERTA JADWAL MANUAL GURU
        Route::post('/rooms/schedules/{id}/synchronize', [
            PengawasRoomController::class,
            'synchronizeSchedule'
        ])->whereNumber('id')->name('rooms.schedules.synchronize');

        Route::post('/rooms/{roomId}/students', [
            PengawasRoomController::class,
            'assignStudent'
        ])->whereNumber('roomId')->name('rooms.students.assign');

        Route::delete('/rooms/{roomId}/students/{assignmentId}', [
            PengawasRoomController::class,
            'removeStudent'
        ])->whereNumber('roomId')
          ->whereNumber('assignmentId')
          ->name('rooms.students.remove');


        // ======================================
        // DETAIL MONITORING JADWAL LAMA
        // DIPERTAHANKAN
        // ======================================

        Route::get('/rooms/schedule/{id}', [
            PengawasRoomController::class,
            'showSchedule'
        ])->whereNumber('id')->name('rooms.schedule.show');


        // ======================================
        // MONITORING RUANG FISIK
        // ======================================

        Route::get('/rooms/{id}', [
            PengawasRoomController::class,
            'show'
        ])->whereNumber('id')->name('rooms.show');


        // ======================================
        // ABSENSI SISWA
        // ======================================

        Route::get('/attendance', [
            PengawasExamMonitoringController::class,
            'attendance'
        ])->name('attendance.index');

        Route::get('/attendance/{id}', [
            PengawasExamMonitoringController::class,
            'attendanceShow'
        ])->whereNumber('id')->name('attendance.show');

        Route::post('/attendance/{id}', [
            PengawasExamMonitoringController::class,
            'saveAttendance'
        ])->whereNumber('id')->name('attendance.save');


        // ======================================
        // MONITORING UJIAN PENGAWAS
        // ======================================

        Route::prefix('monitoring')->name('monitoring.')->group(function () {

            Route::get('/', [
                PengawasExamMonitoringController::class,
                'index'
            ])->name('index');

            Route::post('/sessions/{session}/lock', [
                PengawasExamMonitoringController::class,
                'lockSession'
            ])->whereNumber('session')->name('sessions.lock');

            Route::post('/sessions/{session}/unlock', [
                PengawasExamMonitoringController::class,
                'unlockSession'
            ])->whereNumber('session')->name('sessions.unlock');

            Route::get('/{id}', [
                PengawasExamMonitoringController::class,
                'show'
            ])->whereNumber('id')->name('show');

        });


        // ======================================
        // RIWAYAT PENGAWASAN
        // ======================================

        Route::get('/history', [
            PengawasHistoryController::class,
            'index'
        ])->name('history.index');

    });


    // ======================================
    // PROKTOR
    // ======================================

    Route::get('/proktor/dashboard', [
        LoginController::class,
        'proktorDashboard'
    ])->name('proktor.dashboard');


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('logout');

});


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {

    // PENGGUNA BELUM LOGIN:
    // TAMPILKAN SPLASH SCREEN TERLEBIH DAHULU
    if (!auth()->check()) {
        return view('splash');
    }

    // PENGGUNA SUDAH LOGIN:
    // LANGSUNG ARAHKAN SESUAI ROLE
    $routes = [
        'admin' => 'admin.dashboard',
        'siswa' => 'siswa.exam-room',
        'guru' => 'guru.dashboard',
        'pengawas' => 'pengawas.dashboard',
        'proktor' => 'proktor.dashboard',
    ];

    $role = auth()->user()->role;

    if (!isset($routes[$role])) {
        auth()->logout();

        return redirect()->route('login');
    }

    return redirect()->route($routes[$role]);

});