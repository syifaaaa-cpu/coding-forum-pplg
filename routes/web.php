<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\CommentController; // Tambahkan ini
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Dashboard (Bawaan Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute yang memerlukan Login
Route::middleware('auth')->group(function () {
    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Diskusi
    Route::get('/discussions/create', [DiscussionController::class, 'create'])->name('discussions.create');
    Route::post('/discussions', [DiscussionController::class, 'store'])->name('discussions.store');

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/users/{user}/approve', [AdminDashboardController::class, 'approve'])->name('admin.users.approve');
    Route::post('/admin/users/{user}/reject', [AdminDashboardController::class, 'reject'])->name('admin.users.reject');

    // Rute Komentar (Wajib ada di dalam grup auth agar hanya user login yang bisa komentar)
    Route::post('/discussions/{discussion}/comments', [CommentController::class, 'store'])->name('comments.store');
});

// Rute publik (bisa diakses tanpa login)
Route::get('/discussions/{discussion}', [DiscussionController::class, 'show'])->name('discussions.show');
// Rute Edit & Hapus Komentar
Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
Route::post('/comments/{comment}/like', [CommentController::class, 'like'])->name('comments.like');

require __DIR__.'/auth.php';
