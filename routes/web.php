<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tasks', TaskController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
        ->name('tasks.complete');

    Route::patch('/tasks/{task}/reopen', [TaskController::class, 'reopen'])
        ->name('tasks.reopen');

    Route::patch('/tasks/{task}/subtasks/{subtask}/toggle', [SubtaskController::class, 'toggle'])
        ->scopeBindings()
        ->name('tasks.subtasks.toggle');

    // === A: AI ===
    Route::get('/ai', [AiController::class, 'index'])->name('ai.index');

    Route::middleware('throttle:ai-prompt')->group(function () {
        Route::post('/ai/plan', [AiController::class, 'plan'])->name('ai.plan');
    });

    Route::post('/ai/tasks', [AiController::class, 'store'])->name('ai.tasks.store');
    Route::post('/ai/clear', [AiController::class, 'clear'])->name('ai.clear');
    Route::post('/ai/conversations', [AiController::class, 'newConversation'])->name('ai.conversations.store');
    Route::get('/ai/conversations/{conversation}', [AiController::class, 'show'])->name('ai.conversations.show');

    // === B: Gugun ===
    Route::get('/condition', [ConditionController::class, 'index'])->name('condition.index');
    Route::post('/condition', [ConditionController::class, 'store'])->name('condition.store');
    Route::post('/tasks/{task}/timer/start', [TimerController::class, 'start'])->name('tasks.timer.start');
    Route::post('/timer/stop', [TimerController::class, 'stop'])->name('timer.stop');
});

require __DIR__.'/auth.php';
