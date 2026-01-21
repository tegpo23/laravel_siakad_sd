<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController; 

// ====================================================
// 1. HALAMAN DEPAN & LOGIN (Bisa Diakses Siapa Saja)
// ====================================================
Route::get('/', function () { 
    return redirect()->route('login'); 
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ====================================================
// 2. AKSES UMUM (Semua User yang Login)
// ====================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil Saya
    Route::get('/my-profile', [UserController::class, 'editProfil'])->name('profile.edit');
    Route::put('/my-profile', [UserController::class, 'updateProfil'])->name('profile.update');
});

// ====================================================
// 3. AKSES MANAJEMEN AKADEMIK (Admin, Guru, Kepsek)
// ====================================================
Route::middleware(['auth', 'role:admin,guru,kepsek'])->group(function () {
    
    // Manajemen Siswa, Mapel, dan Jadwal (CRUD)
    Route::resource('students', StudentController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('schedules', ScheduleController::class);

    // --- INPUT NILAI ---
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{student_id}/input', [GradeController::class, 'create'])->name('grades.create');
    Route::post('/grades/{student_id}/store', [GradeController::class, 'store'])->name('grades.store');

    // --- INPUT KEHADIRAN / ABSENSI ---
    Route::get('/attendances/{student_id}/input', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances/{student_id}/store', [AttendanceController::class, 'store'])->name('attendances.store');

    // --- CETAK RAPOR ---
    Route::get('/rapor', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/rapor/{student_id}/{semester}/pdf', [ReportController::class, 'downloadPDF'])->name('reports.pdf');
});

// ====================================================
// 4. AKSES DATA MASTER (Hanya Admin & Kepsek)
// ====================================================
Route::middleware(['auth', 'role:admin,kepsek'])->group(function () {
    Route::resource('users', UserController::class);
    Route::get('/teachers', [UserController::class, 'teachers'])->name('teachers.index');
    Route::resource('classrooms', ClassroomController::class);
    // Note: subjects sudah ada di grup atas, tapi tidak apa-apa jika admin butuh akses penuh di sini juga.
});

// ====================================================
// 5. AKSES KHUSUS SISWA
// ====================================================
Route::middleware(['auth', 'role:siswa'])->group(function () {
    // Siswa melihat nilai sendiri
    Route::get('/my-grades', [GradeController::class, 'myGrades'])->name('my.grades');
    
    // Siswa melihat jadwal sendiri
    Route::get('/my-schedule', [ScheduleController::class, 'mySchedule'])->name('my.schedule');
});