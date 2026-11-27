
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AcademicTermController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DropRequestController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Subject Management
Route::resource('subjects', SubjectController::class);

// Academic Term Management
Route::resource('academic-terms', AcademicTermController::class);

// Student Enrollments
Route::get('/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');

Route::post('/enrollments', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');

// Drop Requests
Route::resource('drop-requests', DropRequestController::class)
    ->only(['index', 'store', 'show']);

Route::post('/drop-requests/{dropRequest}/review',
    [DropRequestController::class, 'review'])
    ->name('drop-requests.review');



// Reports
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
