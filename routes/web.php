<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HostelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('hostel.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/hostel/dashboard', [HostelController::class, 'index'])->name('hostel.index');
    Route::post('/hostel/allocate', [HostelController::class, 'allocateRoom'])->name('hostel.allocate');
    Route::post('/hostel/allocations/{allocation}/cancel', [HostelController::class, 'cancelAllocation'])->name('hostel.cancel');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('rooms', RoomController::class)->except('show');
    Route::get('/allocations', [AllocationController::class, 'index'])->name('allocations.index');
    Route::patch('/allocations/{allocation}/status', [AllocationController::class, 'updateStatus'])->name('allocations.status');
    Route::delete('/allocations/{allocation}', [AllocationController::class, 'destroy'])->name('allocations.destroy');
});