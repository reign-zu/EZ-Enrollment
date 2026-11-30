
<?php

use App\Http\Controllers\AcademicTermController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DropLogController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:student,teacher'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/deactivate', [ProfileController::class, 'deactivate'])
        ->name('profile.deactivate');

    Route::middleware('can:viewAny,App\Models\Subject')->group(function () {
        Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    });
    Route::get('/drop-logs', [DropLogController::class, 'index'])
        ->name('drop-logs.index');

    Route::get('/subjects/create', [SubjectController::class, 'create'])
        ->middleware('can:create,App\Models\Subject')
        ->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])
        ->middleware('can:create,App\Models\Subject')
        ->name('subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->middleware('can:update,subject')
        ->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
        ->middleware('can:update,subject')
        ->name('subjects.update');
    Route::patch('/subjects/{subject}', [SubjectController::class, 'update'])
        ->middleware('can:update,subject');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->middleware('can:delete,subject')
        ->name('subjects.destroy');
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])
        ->middleware(['can:viewAny,App\Models\Subject', 'can:view,subject'])
        ->name('subjects.show');

    Route::middleware('role:student')->group(function () {
        Route::post('/subjects/{subject}/enrollments', [EnrollmentController::class, 'store'])
            ->name('enrollments.store');
        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
            ->middleware('can:drop,enrollment')
            ->name('enrollments.destroy');
    });

    Route::middleware('role:teacher')->group(function () {
        Route::get('/academic-terms', [AcademicTermController::class, 'index'])->name('academic-terms.index');
        Route::get('/academic-terms/create', [AcademicTermController::class, 'create'])->name('academic-terms.create');
        Route::post('/academic-terms', [AcademicTermController::class, 'store'])->name('academic-terms.store');
        Route::get('/academic-terms/{academicTerm}/edit', [AcademicTermController::class, 'edit'])->name('academic-terms.edit');
        Route::put('/academic-terms/{academicTerm}', [AcademicTermController::class, 'update'])->name('academic-terms.update');
        Route::delete('/academic-terms/{academicTerm}', [AcademicTermController::class, 'destroy'])->name('academic-terms.destroy');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/teacher/enrollments/pending', [EnrollmentController::class, 'pending'])
            ->name('teacher.enrollments.pending');
        Route::delete('/teacher/enrollments/{enrollment}/drop', [EnrollmentController::class, 'teacherDrop'])
            ->middleware('can:dropAsTeacher,enrollment')
            ->name('teacher.enrollments.drop');
        Route::patch('/teacher/enrollments/{enrollment}', [EnrollmentController::class, 'decide'])
            ->middleware('can:decide,enrollment')
            ->name('teacher.enrollments.decide');
    });
});
