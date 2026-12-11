<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Application (permissions are enforced inside each controller with "can:*" middleware)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::resource('students', StudentController::class)->except('show');

    Route::resource('teachers', TeacherController::class)->except('show');

    Route::resource('classes', SchoolClassController::class)
        ->except('show')
        ->parameters(['classes' => 'schoolClass']);

    Route::resource('subjects', SubjectController::class)->except('show');
    Route::resource('schedules', ScheduleController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    Route::resource('grades', GradeController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/report-card', [ReportController::class, 'reportCard'])->name('reports.report-card');

    Route::resource('events', EventController::class)->except('show');
    Route::resource('announcements', AnnouncementController::class)->except('show');

 //help
Route::get('/help', function () {
return view('help.index');
})->middleware(['auth', 'verified'])->name('help');

});

require __DIR__.'/notifications.php';

require __DIR__.'/information.php';
