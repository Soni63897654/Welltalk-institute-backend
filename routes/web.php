<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    AuthController,
    UserController,
    CategoryController,
    CourseController,
    DashboardController,
    TeacherController,
    StudentController,
    EnrollmentController,
    SpecializationController,
    TransformationStageController
};

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/loginData', [AuthController::class, 'loginData'])->name('loginData');

});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    /*
    |--------------------------------------------------------------------------
    | USERS MANAGEMENT
    |--------------------------------------------------------------------------
    */
     Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/fetch', [UserController::class, 'fetchUsers'])->name('fetch');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::post('/edit', [UserController::class, 'edit'])->name('edit');
        Route::post('/update', [UserController::class, 'update'])->name('update');
        Route::post('/delete', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/teachers')->name('teachers.')->group(function () {
        Route::get('/', [TeacherController::class, 'index'])->name('index');
        Route::get('/fetch', [TeacherController::class, 'fetch'])->name('fetch');
        Route::post('/store', [TeacherController::class, 'store'])->name('store');
        Route::post('/edit', [TeacherController::class, 'edit'])->name('edit');
        Route::post('/update', [TeacherController::class, 'update'])->name('update');
        Route::post('/delete', [TeacherController::class, 'destroy'])->name('destroy');
        Route::post('/status', [TeacherController::class, 'changeStatus'])->name('status');
    });

    Route::prefix('admin/students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/fetch', [StudentController::class, 'fetch'])->name('fetch');
        Route::post('/store', [StudentController::class, 'store'])->name('store');
        Route::post('/edit', [StudentController::class, 'edit'])->name('edit');
        Route::post('/update', [StudentController::class, 'update'])->name('update');
        Route::post('/delete', [StudentController::class, 'destroy'])->name('destroy');
        Route::post('/status', [StudentController::class, 'changeStatus'])->name('status');
    });

    Route::prefix('admin/enrollments')->name('enrollments.')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('index');
        Route::get('/fetch', [EnrollmentController::class, 'fetch'])->name('fetch');
        Route::post('/store', [EnrollmentController::class, 'store'])->name('store');
        Route::post('/edit', [EnrollmentController::class, 'edit'])->name('edit');
        Route::post('/update', [EnrollmentController::class, 'update'])->name('update');
        Route::post('/status', [EnrollmentController::class, 'changeStatus'])->name('status');
        Route::post('/delete', [EnrollmentController::class, 'destroy'])->name('destroy');
    });
    /*
    |--------------------------------------------------------------------------
    | CATEGORIES MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/fetch', [CategoryController::class, 'fetchCategory'])->name('categories.fetch');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/categories/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');
    /*
    |--------------------------------------------------------------------------
    | COURSES MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/courses')->name('courses.')->group(function () {
        Route::get('/', [CourseController::class, 'index'])->name('index');
        Route::get('/fetch', [CourseController::class, 'fetchCourse'])->name('fetch');
        Route::post('/store', [CourseController::class, 'store'])->name('store');
        Route::post('/edit', [CourseController::class, 'edit'])->name('edit');
        Route::post('/update', [CourseController::class, 'update'])->name('update');
        Route::post('/destroy', [CourseController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/specializations')->name('specializations.')->group(function () {
        Route::get('/', [SpecializationController::class, 'index'])->name('index');
        Route::get('/fetch', [SpecializationController::class, 'fetchSpecialization'])->name('fetch');
        Route::post('/store', [SpecializationController::class, 'store'])->name('store');
        Route::post('/edit', [SpecializationController::class, 'edit'])->name('edit');
        Route::post('/update', [SpecializationController::class, 'update'])->name('update');
        Route::post('/destroy', [SpecializationController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/transformation-stages')->name('transformationStages.')->group(function () {
        Route::get('/', [TransformationStageController::class, 'index'])->name('index');
        Route::get('/fetch', [TransformationStageController::class, 'fetch'])->name('fetch');
        Route::post('/store', [TransformationStageController::class, 'store'])->name('store');
        Route::post('/edit', [TransformationStageController::class, 'edit'])->name('edit');
        Route::post('/update', [TransformationStageController::class, 'update'])->name('update');
        Route::post('/destroy', [TransformationStageController::class, 'destroy'])->name('destroy');
    });

});