<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTrainingController;
use App\Http\Controllers\TraineeController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\TrainingCategoryController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/training/{training}', [PublicTrainingController::class, 'show'])->name('public-trainings.show');
Route::post('/training/{training}/register', [PublicTrainingController::class, 'register'])->name('public-trainings.register');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [PasswordController::class, 'update'])->name('profile.password.update');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::resource('training-categories', TrainingCategoryController::class);
    Route::resource('institutions', InstitutionController::class);
    Route::resource('trainings', TrainingController::class);
    Route::get('/trainings/{training}/export/pdf', [TrainingController::class, 'exportPdf'])->name('trainings.export.pdf');
    Route::get('/trainings/{training}/export/excel', [TrainingController::class, 'exportExcel'])->name('trainings.export.excel');
    Route::resource('trainers', TrainerController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::get('/trainees', [TraineeController::class, 'index'])->name('trainees.index');
    Route::get('/trainees/{trainee}', [TraineeController::class, 'show'])->name('trainees.show');
    Route::resource('professions', ProfessionController::class);
    Route::resource('users', UserManagementController::class)->except(['show']);
});
