<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CommentController; // ✅ បន្ថែមថ្មីសម្រាប់ Comment

// --- 1. Public Routes (អ្នកណាក៏មើលបាន - មិនបាច់ Login) ---
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/category/{name}', [MovieController::class, 'filterByGenre'])->name('movie.category');

// --- 2. Login / Register Routes ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/live-search', [MovieController::class, 'liveSearch'])->name('movie.liveSearch');
// --- 3. User Routes (ត្រូវ Login ជាមុនសិន) ---
Route::middleware(['auth'])->group(function () {
    
    // Movie Details (មើលរឿង)
    Route::get('/movie/{id}', [MovieController::class, 'show'])->name('movie.show');

    // Watch Movie (មើលវីដេអូ)
    Route::get('/movie/{id}/watch', [MovieController::class, 'watch'])->name('movie.watch');

    // ✅ Payment System (កែថ្មី៖ ត្រូវមាន {id} សម្រាប់ Pay-Per-View)
    Route::get('/payment/{id}', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/{id}', [PaymentController::class, 'process'])->name('payment.process');

    // ✅ Profile Routes (កែប្រែព័ត៌មានផ្ទាល់ខ្លួន)
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.index');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // ✅ Favorites Routes (My List)
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
    Route::get('/my-list', [FavoriteController::class, 'index'])->name('favorites.index');

    // ✅ Comment Routes
    Route::post('/movie/{id}/comment', [CommentController::class, 'store'])->name('comment.store');
    Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->name('comment.delete');
    // ✅ Purchase History Route
    Route::get('/purchases', [App\Http\Controllers\AuthController::class, 'purchases'])->name('user.purchases');
    Route::get('/history', [App\Http\Controllers\MovieController::class, 'history'])->name('user.history')->middleware('auth');
});

// --- 4. Admin Routes (សម្រាប់តែ Admin ប៉ុណ្ណោះ) ---
Route::middleware(['auth', 'is_admin'])->group(function () {
    
    // Dashboard & Others
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AuthController::class, 'users'])->name('admin.users');
    Route::get('/settings', [AuthController::class, 'settings'])->name('admin.settings');

    // CRUD Operations (គ្រប់គ្រងរឿង)
    Route::get('/add-movie', [MovieController::class, 'create'])->name('movie.create');
    Route::post('/store-movie', [MovieController::class, 'store'])->name('movie.store');
    Route::get('/movie/{id}/edit', [MovieController::class, 'edit'])->name('movie.edit');
    Route::put('/movie/{id}', [MovieController::class, 'update'])->name('movie.update');
    Route::delete('/movie/{id}', [MovieController::class, 'destroy'])->name('movie.delete');
    // ✅ Manage Episodes Routes
    Route::get('/movie/{id}/episodes', [App\Http\Controllers\EpisodeController::class, 'index'])->name('admin.episodes');
    Route::post('/movie/{id}/episodes', [App\Http\Controllers\EpisodeController::class, 'store'])->name('episodes.store');
    Route::delete('/episodes/{id}', [App\Http\Controllers\EpisodeController::class, 'destroy'])->name('episodes.delete');
    // ✅ Route សម្រាប់ Update
    Route::put('/episodes/{id}', [App\Http\Controllers\EpisodeController::class, 'update'])->name('episodes.update');
});