<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Trang chủ → danh sách khóa học
Route::get('/', [CourseController::class, 'index']);


// ======================
// COURSE (CRUD)
// ======================
Route::resource('courses', CourseController::class);

// Soft delete
Route::get('courses-trash', [CourseController::class, 'trash'])->name('courses.trash');
Route::post('courses-restore/{id}', [CourseController::class, 'restore'])->name('courses.restore');
Route::delete('courses-force/{id}', [CourseController::class, 'forceDelete'])->name('courses.forceDelete');


// ======================
// LESSON
// ======================

// Danh sách bài học theo khóa học
Route::get('courses/{course_id}/lessons', [LessonController::class, 'index'])
    ->name('lessons.index');

// Thêm bài học
Route::post('lessons', [LessonController::class, 'store'])
    ->name('lessons.store');

// Xóa bài học
Route::delete('lessons/{lesson}', [LessonController::class, 'destroy'])
    ->name('lessons.destroy');


// ======================
// ENROLLMENT (Đăng ký)
// ======================

// Form đăng ký (optional nếu bạn làm view riêng)
Route::get('enrollments/create/{course_id}', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

// Lưu đăng ký
Route::post('enrollments', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');

// Danh sách học viên theo khóa học
Route::get('courses/{course_id}/enrollments', [EnrollmentController::class, 'index'])
    ->name('enrollments.index');


// ======================
// DASHBOARD
// ======================
Route::get('dashboard', function () {
    return view('dashboard');
})->name('dashboard');