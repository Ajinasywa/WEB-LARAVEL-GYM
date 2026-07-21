<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\UserController;

// Public Routes
Route::middleware('web')->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('beranda');

    Route::get('/jadwal', function () {
        return view('jadwal');
    })->name('jadwal');

    Route::get('/jadwal/detail', function () {
        return view('jadwal-detail');
    })->name('jadwal.detail');

    Route::get('/membership', function () {
        return view('membership');
    })->name('membership');

    Route::get('/booking', function () {
        return view('booking');
    })->name('booking');
});

// Login Selection Page
Route::get('/pilih-login', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    if (Auth::check()) {
        return redirect()->route('user.dashboard');
    }
    return view('auth.choose-login');
})->name('login.selection');

// Admin Routes
Route::prefix('admin')->group(function () {
    // Guest admin routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
        Route::get('/password/request', function() {
            return view('admin.auth.passwords.email');
        })->name('admin.password.request');
    });
    
    // Protected admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [ContentController::class, 'dashboard'])->name('admin.dashboard');

        // Schedule Management
        Route::get('/content/schedule', [ContentController::class, 'editSchedule'])->name('admin.content.schedule');
        Route::post('/content/schedule', [ContentController::class, 'storeSchedule'])->name('admin.content.schedule.store');
        Route::put('/content/schedule/{id}', [ContentController::class, 'updateSchedule'])->name('admin.content.schedule.update');
        Route::delete('/content/schedule/{id}', [ContentController::class, 'deleteSchedule'])->name('admin.content.schedule.delete');
        
        // Trainer Management
        Route::get('/content/trainers', [ContentController::class, 'editTrainers'])->name('admin.content.trainers');
        Route::post('/content/trainers', [ContentController::class, 'storeTrainer'])->name('admin.content.trainers.store');
        Route::put('/content/trainers/{id}', [ContentController::class, 'updateTrainer'])->name('admin.content.trainers.update');
        Route::delete('/content/trainers/{id}', [ContentController::class, 'deleteTrainer'])->name('admin.content.trainers.delete');
        
        // Membership Management
        Route::get('/content/membership', [ContentController::class, 'editMembership'])->name('admin.content.membership');
        Route::post('/content/membership', [ContentController::class, 'storeMembership'])->name('admin.content.membership.store');
        Route::put('/content/membership/{id}', [ContentController::class, 'updateMembership'])->name('admin.content.membership.update');
        Route::delete('/content/membership/{id}', [ContentController::class, 'deleteMembership'])->name('admin.content.membership.delete');
        
        // Other content routes
        Route::get('/content/home', [ContentController::class, 'editHome'])->name('admin.content.home');
        Route::post('/content/home', [ContentController::class, 'updateHome']);
        
        // Booking Detail
        Route::get('/booking/{id}', [ContentController::class, 'showBookingDetail'])->name('admin.booking.detail');
        
        // Logout routes
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('/logout', [AdminAuthController::class, 'logout']);
    });
});

// User Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});