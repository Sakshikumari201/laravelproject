<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\HearingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/cause-list', [HearingController::class, 'causeList'])->name('hearings.cause-list');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('cases', CaseController::class);
    Route::post('cases/{case}/documents', [CaseController::class, 'uploadDocument'])->name('cases.documents.upload');
    Route::post('cases/{case}/hearings', [CaseController::class, 'scheduleHearing'])->name('cases.hearings.schedule');
    
    Route::post('cases/{case}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('cases/{case}/notices', [NoticeController::class, 'store'])->name('cases.notices.store');
    Route::patch('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    
    Route::post('hearings/{hearing}/adjourn', [HearingController::class, 'adjourn'])->name('hearings.adjourn');
    Route::post('hearings/{hearing}/attendance', [HearingController::class, 'updateAttendance'])->name('hearings.attendance');
});

require __DIR__.'/auth.php';
