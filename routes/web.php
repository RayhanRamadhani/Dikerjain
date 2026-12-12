<?php

use App\Http\Controllers\ConditionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tasks', TaskController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    // === B: Gugun ===
    Route::get('/condition', [ConditionController::class, 'index'])->name('condition.index');
    Route::post('/condition', [ConditionController::class, 'store'])->name('condition.store');
});

require __DIR__.'/auth.php';
