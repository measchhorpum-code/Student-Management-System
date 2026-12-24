<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AcademicYearController,AuthController,DashboardController,StudentController,TeacherController,SchoolClassController,SubjectController,AttendanceController,ExaminationController,PaymentController,ReportController,ParentGuardianController,FeeCategoryController,StudentFeeController,GradeController,SettingsController,UserController};

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login']);
    Route::get('/forgot-password',[AuthController::class,'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password',[AuthController::class,'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}',[AuthController::class,'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',[AuthController::class,'resetPassword'])->name('password.update');
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('students',StudentController::class);
    Route::resource('teachers',TeacherController::class);
    Route::resource('classes',SchoolClassController::class);
    Route::resource('subjects',SubjectController::class);
    Route::resource('academic-years', AcademicYearController::class)->except(['show'])->middleware('role:super_admin,school_admin');
    Route::resource('parents', ParentGuardianController::class);
    Route::get('/attendance',[AttendanceController::class,'index'])->name('attendance.index')->middleware('role:super_admin,school_admin,teacher');
    Route::post('/attendance',[AttendanceController::class,'store'])->name('attendance.store')->middleware('role:super_admin,school_admin,teacher');
    Route::get('/attendance/history',[AttendanceController::class,'history'])->name('attendance.history')->middleware('role:super_admin,school_admin,teacher');
    Route::resource('examinations',ExaminationController::class);
    Route::get('/examinations/{examination}/scores',[GradeController::class,'scores'])->name('examinations.scores')->middleware('role:super_admin,school_admin,teacher');
    Route::post('/examinations/{examination}/scores',[GradeController::class,'storeScores'])->name('examinations.scores.store')->middleware('role:super_admin,school_admin,teacher');
    Route::get('/grades/scales',[GradeController::class,'scales'])->name('grades.scales')->middleware('role:super_admin,school_admin,teacher');
    Route::post('/grades/scales',[GradeController::class,'storeScale'])->name('grades.scales.store')->middleware('role:super_admin,school_admin');
    Route::get('/finance/payments',[PaymentController::class,'index'])->name('payments.index')->middleware('role:super_admin,school_admin,accountant');
    Route::post('/finance/payments',[PaymentController::class,'store'])->name('payments.store')->middleware('role:super_admin,school_admin,accountant');
    Route::get('/finance/categories',[FeeCategoryController::class,'index'])->name('fee-categories.index')->middleware('role:super_admin,school_admin,accountant');
    Route::post('/finance/categories',[FeeCategoryController::class,'store'])->name('fee-categories.store')->middleware('role:super_admin,school_admin,accountant');
    Route::put('/finance/categories/{feeCategory}',[FeeCategoryController::class,'update'])->name('fee-categories.update')->middleware('role:super_admin,school_admin,accountant');
    Route::delete('/finance/categories/{feeCategory}',[FeeCategoryController::class,'destroy'])->name('fee-categories.destroy')->middleware('role:super_admin,school_admin,accountant');
    Route::get('/finance/student-fees',[StudentFeeController::class,'index'])->name('student-fees.index')->middleware('role:super_admin,school_admin,accountant');
    Route::post('/finance/student-fees',[StudentFeeController::class,'store'])->name('student-fees.store')->middleware('role:super_admin,school_admin,accountant');
    Route::delete('/finance/student-fees/{studentFee}',[StudentFeeController::class,'destroy'])->name('student-fees.destroy')->middleware('role:super_admin,school_admin,accountant');
    Route::get('/reports',[ReportController::class,'index'])->name('reports.index')->middleware('role:super_admin,school_admin,accountant,teacher,staff');
    Route::get('/reports/students/csv',[ReportController::class,'studentsCsv'])->name('reports.students.csv')->middleware('role:super_admin,school_admin,teacher,staff');
    Route::get('/reports/payments/csv',[ReportController::class,'paymentsCsv'])->name('reports.payments.csv')->middleware('role:super_admin,school_admin,accountant');
    Route::get('/reports/students/print',[ReportController::class,'printStudents'])->name('reports.students.print')->middleware('role:super_admin,school_admin,teacher,staff');
    Route::get('/settings',[SettingsController::class,'index'])->name('settings.index')->middleware('role:super_admin,school_admin');
    Route::put('/settings',[SettingsController::class,'update'])->name('settings.update')->middleware('role:super_admin,school_admin');
    Route::get('/settings/users',[UserController::class,'index'])->name('users.index')->middleware('role:super_admin,school_admin');
    Route::post('/settings/users',[UserController::class,'store'])->name('users.store')->middleware('role:super_admin,school_admin');
    Route::put('/settings/users/{user}',[UserController::class,'update'])->name('users.update')->middleware('role:super_admin,school_admin');
    Route::get('/profile',[AuthController::class,'profile'])->name('profile');
    Route::put('/profile',[AuthController::class,'updateProfile'])->name('profile.update');
    Route::put('/profile/password',[AuthController::class,'changePassword'])->name('password.change');
});
