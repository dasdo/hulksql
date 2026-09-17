<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $modules = \App\Models\Module::with('challenges')->orderBy('order')->get();
    $progress = request()->user()->progress()->where('completed', true)->pluck('challenge_id');

    return Inertia::render('Dashboard', [
        'modules' => $modules,
        'completedChallenges' => $progress,
    ]);
})->middleware(['auth', 'verified', 'not_archived'])->name('dashboard');

Route::get('/workspace/{challenge}', function (\App\Models\Challenge $challenge) {
    $nextChallenge = \App\Models\Challenge::where('module_id', $challenge->module_id)
        ->where('order', '>', $challenge->order)
        ->orderBy('order', 'asc')
        ->first();

    return Inertia::render('Workspace', [
        'challenge' => $challenge->load('module'),
        'nextChallengeId' => $nextChallenge ? $nextChallenge->id : null,
    ]);
})->middleware(['auth', 'verified', 'not_archived'])->name('workspace');

Route::post('/workspace/{challenge}/execute', [\App\Http\Controllers\Api\ExecutionController::class, 'execute'])
    ->middleware(['auth', 'verified', 'not_archived'])
    ->name('workspace.execute');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\TeacherController::class, 'index'])->name('dashboard');
    Route::post('/groups', [\App\Http\Controllers\TeacherController::class, 'storeGroup'])->name('groups.store');
    Route::post('/groups/{group}/archive', [\App\Http\Controllers\TeacherController::class, 'archiveGroup'])->name('groups.archive');
    Route::post('/assign-student', [\App\Http\Controllers\TeacherController::class, 'assignStudent'])->name('students.assign');
});

require __DIR__.'/auth.php';
