<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ParentGuardianController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/language', [LocaleController::class, 'update'])->name('language.update');
Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware('role:super_admin,school_admin')->group(function () {
        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/template', [CertificateController::class, 'template'])->name('certificates.template');
        Route::get('/certificates/students/{student}/graduation', [CertificateController::class, 'graduation'])->name('certificates.graduation');
        Route::resource('students', StudentController::class)->except(['index', 'show']);
        Route::resource('teachers', TeacherController::class);
        Route::resource('classes', SchoolClassController::class)->except(['index', 'show']);
        Route::resource('subjects', SubjectController::class)->except(['index', 'show']);
        Route::resource('academic-years', AcademicYearController::class)->except(['show']);
        Route::resource('parents', ParentGuardianController::class);
        Route::resource('examinations', ExaminationController::class)->except(['index', 'show']);
        Route::post('/grades/scales', [GradeController::class, 'storeScale'])->name('grades.scales.store');
        Route::put('/grades/scales/{gradingScale}', [GradeController::class, 'updateScale'])->name('grades.scales.update');
        Route::delete('/grades/scales/{gradingScale}', [GradeController::class, 'destroyScale'])->name('grades.scales.destroy');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/settings/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/settings/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/settings/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/settings/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware('role:super_admin,school_admin,teacher')->group(function () {
        Route::resource('students', StudentController::class)->only(['index', 'show']);
        Route::resource('classes', SchoolClassController::class)->only(['index', 'show']);
        Route::resource('subjects', SubjectController::class)->only(['index', 'show']);
        Route::resource('examinations', ExaminationController::class)->only(['index', 'show']);
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
        Route::get('/examinations/{examination}/scores', [GradeController::class, 'scores'])->name('examinations.scores');
        Route::post('/examinations/{examination}/scores', [GradeController::class, 'storeScores'])->name('examinations.scores.store');
        Route::delete('/examinations/{examination}/scores/{studentScore}', [GradeController::class, 'destroyScore'])->name('examinations.scores.destroy');
        Route::get('/grades/scales', [GradeController::class, 'scales'])->name('grades.scales');
    });

    Route::middleware('role:super_admin,school_admin,accountant')->group(function () {
        Route::get('/finance/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/finance/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::put('/finance/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/finance/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
        Route::get('/finance/categories', [FeeCategoryController::class, 'index'])->name('fee-categories.index');
        Route::post('/finance/categories', [FeeCategoryController::class, 'store'])->name('fee-categories.store');
        Route::put('/finance/categories/{feeCategory}', [FeeCategoryController::class, 'update'])->name('fee-categories.update');
        Route::delete('/finance/categories/{feeCategory}', [FeeCategoryController::class, 'destroy'])->name('fee-categories.destroy');
        Route::get('/finance/student-fees', [StudentFeeController::class, 'index'])->name('student-fees.index');
        Route::post('/finance/student-fees', [StudentFeeController::class, 'store'])->name('student-fees.store');
        Route::put('/finance/student-fees/{studentFee}', [StudentFeeController::class, 'update'])->name('student-fees.update');
        Route::delete('/finance/student-fees/{studentFee}', [StudentFeeController::class, 'destroy'])->name('student-fees.destroy');
        Route::get('/reports/payments/csv', [ReportController::class, 'paymentsCsv'])->name('reports.payments.csv');
    });

    Route::middleware('role:super_admin,school_admin,accountant,teacher,staff')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/students/csv', [ReportController::class, 'studentsCsv'])->name('reports.students.csv');
        Route::get('/reports/students/print', [ReportController::class, 'printStudents'])->name('reports.students.print');
    });

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'changePassword'])->name('password.change');
});
