<?php

use App\Http\Controllers\ConditionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimerController;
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
        ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
        ->name('tasks.complete');

    Route::patch('/tasks/{task}/reopen', [TaskController::class, 'reopen'])
        ->name('tasks.reopen');

    Route::patch('/tasks/{task}/subtasks/{subtask}/toggle', [SubtaskController::class, 'toggle'])
        ->scopeBindings()
        ->name('tasks.subtasks.toggle');

    // === B: Gugun ===
    Route::get('/condition', [ConditionController::class, 'index'])->name('condition.index');
    Route::post('/condition', [ConditionController::class, 'store'])->name('condition.store');
    Route::post('/tasks/{task}/timer/start', [TimerController::class, 'start'])->name('tasks.timer.start');
    Route::post('/timer/stop', [TimerController::class, 'stop'])->name('timer.stop');
});

require __DIR__.'/auth.php';
