<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Middleware\IsAuthenticated;
use App\Http\Middleware\IsNotAuth;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('verify-auth', 'verify_auth')->name('verify-auth');
    Route::post('register', 'register')->name('register');
    Route::get('logout', 'logout')->name('logout');
});

Route::middleware(IsNotAuth::class)->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('dashboard', 'dashboard')->name('admin.dashboard');
            Route::get('departments', 'departments')->name('admin.departments');
            Route::view('courses', 'admin.files.courses')->name('admin.courses');
            Route::view('year-level', 'admin.files.yearlvl')->name('admin.year-levels');
            Route::view('sections', 'admin.files.sections')->name('admin.sections');
            Route::view('rooms', 'admin.files.rooms')->name('admin.rooms');
            Route::view('proctors', 'admin.files.proctors')->name('admin.proctors');
            Route::view('exams', 'admin.files.exam')->name('admin.exams');
            Route::view('subjects', 'admin.files.subjects')->name('admin.subjects');
            Route::get('faculties', 'faculties')->name('admin.faculties');
            Route::get('reports', 'reports')->name('admin.reports');
            Route::get('reports/download-pdf', 'downloadReportPdf')->name('admin.reports.download-pdf');
        });
            
        // Schedule routes
        Route::controller(ScheduleController::class)->prefix('admin')->middleware('web')->group(function () {
            Route::get('schedules', 'index')->name('admin.schedules');
            Route::get('schedules/course/{course}/years', 'showYears')->name('admin.schedules.years');
            Route::get('schedules/course/{course}/year/{year}/sections', 'showSections')->name('admin.schedules.sections');
            Route::get('schedules/section/{section}', 'viewSchedules')->name('admin.schedules.view');
            Route::post('schedules', 'store')->name('admin.schedules.store');
            Route::delete('schedules/{id}', 'destroy')->name('admin.schedules.destroy');
            Route::post('schedules/check-conflicts', 'checkConflicts')->name('admin.schedules.check-conflicts');
            Route::post('schedules/available-times', 'getAvailableTimes')->name('admin.schedules.available-times');
            Route::post('schedules/verify-time', 'verifyTime')->name('admin.schedules.verify-time');
            Route::post('schedules/available-proctors', 'getAvailableProctors')->name('admin.schedules.available-proctors');
        });
        // Department routes
        Route::post('departments/store', 'store_department')->name('departments.store');
        Route::put('departments/{id}', 'update_department')->name('departments.update');
        Route::delete('departments/{id}', 'delete_department')->name('departments.destroy');

        // Course routes
        Route::post('courses/store', 'store_course')->name('courses.store');
        Route::put('courses/{id}', 'update_course')->name('courses.update');
        Route::delete('courses/{id}', 'delete_course')->name('courses.destroy');

        // Section routes
        Route::post('sections/store', 'store_section')->name('sections.store');
        Route::put('sections/{id}', 'update_section')->name('sections.update');
        Route::delete('sections/{id}', 'delete_section')->name('sections.destroy');

        // Room routes
        Route::post('rooms/store', 'store_room')->name('room.store');
        Route::put('rooms/{id}', 'update_room')->name('room.update');
        Route::delete('rooms/{id}', 'delete_room')->name('room.destroy');

        // Proctor routes
        Route::post('proctors/store', 'store_proctor')->name('proctors.store');
        Route::put('proctors/{id}', 'update_proctor')->name('proctors.update');
        Route::delete('proctors/{id}', 'delete_proctor')->name('proctors.destroy');

        // Exam routes
        Route::post('exams/store', 'store_exam')->name('exams.store');
        Route::put('exams/{id}', 'update_exam')->name('exams.update');
        Route::post('exams/{id}/update-status', 'updateExamStatus')->name('exams.update-status');
        Route::delete('exams/{id}', 'delete_exam')->name('exams.destroy');

        // Subject routes
        Route::post('subject/store', 'store_subject')->name('subject.store');
        Route::put('subjects/{id}', 'update_subject')->name('subject.update');
        Route::delete('subjects/{id}', 'delete_subject')->name('subject.destroy');

        // Faculty routes
        Route::post('faculties/store', 'store_faculty')->name('faculties.store');
        Route::put('faculties/{id}', 'update_faculty')->name('faculties.update');
        Route::delete('faculties/{id}', 'delete_faculty')->name('faculties.destroy');

        // User routes
        Route::get('users', 'users')->name('admin.users');
        Route::post('users/store', 'store_user')->name('users.store');
        Route::put('users/{id}', 'update_user')->name('users.update');
        Route::delete('users/{id}', 'delete_user')->name('users.destroy');
    });
});

Route::controller(MainController::class)->group(function () {
    Route::get('/', 'index')->name('student.index');
    Route::get('/schedules/get', 'getSchedules')->name('schedules.get');
});

Route::middleware(IsAuthenticated::class)->group(function () {
    Route::view(uri: 'login', view: 'login')->name(name: 'login');
    Route::view(uri: 'register', view: 'register')->name(name: 'register.view');
    Route::view(uri: 'forgot-password', view: 'forgot')->name(name: 'forgot');
});
