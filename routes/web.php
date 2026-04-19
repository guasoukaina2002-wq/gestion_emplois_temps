<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\FormateursController;
use App\Http\Controllers\Admin\GroupesController;
use App\Http\Controllers\Admin\PlanningController as AdminPlanning;
use App\Http\Controllers\Admin\SallesController;
use App\Http\Controllers\Admin\SeancesController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Formateur\DashboardController as FormateurDashboard;
use App\Http\Controllers\Formateur\PlanningController as FormateurPlanning;
use App\Http\Controllers\Formateur\ProfileController;
use App\Http\Controllers\PdfExportController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\Stagiaire\DashboardController as StagiaireDashboard;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PlanningController::class, 'index'])->name('home');
Route::get('/api/groupes', [PlanningController::class, 'groupesByFiliere'])->name('api.groupes');

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('formateurs', FormateursController::class);
    Route::resource('salles', SallesController::class);
    Route::resource('groupes', GroupesController::class);
    Route::resource('seances', SeancesController::class);

    // Planning
    Route::get('/planning/groupes', [AdminPlanning::class, 'groupesList'])->name('planning.groupes');
    Route::get('/planning/formateurs', [AdminPlanning::class, 'formateursList'])->name('planning.formateurs');
    Route::get('/planning/salles', [AdminPlanning::class, 'sallesList'])->name('planning.salles');
    Route::get('/planning/groupe/{groupe}', [AdminPlanning::class, 'groupe'])->name('planning.groupe');
    Route::get('/planning/formateur/{formateur}', [AdminPlanning::class, 'formateur'])->name('planning.formateur');
    Route::get('/planning/salle/{salle}', [AdminPlanning::class, 'salle'])->name('planning.salle');

    // Export PDF
    Route::get('/export/groupe/{groupe}', [PdfExportController::class, 'exportGroupe'])->name('export.groupe');
    Route::get('/export/formateur/{formateur}', [PdfExportController::class, 'exportFormateur'])->name('export.formateur');
    Route::get('/export/salle/{salle}', [PdfExportController::class, 'exportSalle'])->name('export.salle');
});

// Formateur routes
Route::prefix('formateur')->name('formateur.')->middleware(['role:formateur'])->group(function () {
    Route::get('/', [FormateurDashboard::class, 'index'])->name('dashboard');
    Route::get('/planning', [FormateurPlanning::class, 'index'])->name('planning');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Export PDF
    Route::get('/export/groupe/{groupe}', [PdfExportController::class, 'exportGroupe'])->name('export.groupe');
    Route::get('/export/formateur/{formateur}', [PdfExportController::class, 'exportFormateur'])->name('export.formateur');
});

// Stagiaire routes
Route::prefix('stagiaire')->name('stagiaire.')->middleware(['role:stagiaire'])->group(function () {
    Route::get('/', [StagiaireDashboard::class, 'index'])->name('dashboard');
});
