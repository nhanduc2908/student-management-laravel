<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\ScheduleController;
use App\Http\Controllers\Student\RegistrationController;
use App\Http\Controllers\Student\TranscriptController;
use App\Http\Controllers\Student\FinanceController;
use App\Http\Controllers\Student\AssignmentController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\MessageController;
use App\Http\Controllers\Student\ForumController;
use App\Http\Controllers\Student\ProfileController;

// Route trang chủ
Route::get('/', function () {
    return redirect()->route('login');
});

// Route đăng nhập/đăng xuất
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route cho sinh viên (cần đăng nhập và role student)
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Khóa học
    Route::get('/courses', [CourseController::class, 'index'])->name('courses');
    Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
    
    // Lịch học
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    
    // Đăng ký học phần
    Route::get('/register', [RegistrationController::class, 'index'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
    Route::delete('/register/{id}', [RegistrationController::class, 'destroy'])->name('register.destroy');
    
    // Bảng điểm
    Route::get('/transcript', [TranscriptController::class, 'index'])->name('transcript');
    
    // Học phí
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance');
    Route::post('/finance/payment/{invoiceId}', [FinanceController::class, 'payment'])->name('finance.payment');
    
    // Bài tập
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments');
    Route::get('/assignments/{id}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{id}/upload', [AssignmentController::class, 'upload'])->name('assignments.upload');
    Route::get('/assignments/download/{id}', [AssignmentController::class, 'download'])->name('assignments.download');
    
    // Thông báo
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    
    // Tin nhắn
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::get('/messages/{userId}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    
    // Diễn đàn
    Route::get('/forum', [ForumController::class, 'index'])->name('forum');
    Route::get('/forum/{id}', [ForumController::class, 'show'])->name('forum.show');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::post('/forum/{postId}/comment', [ForumController::class, 'comment'])->name('forum.comment');
    
    // Hồ sơ
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.changePassword');
});