<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;

/* =====================
   FRONTEND
===================== */

Route::get('/', fn() => view('acceuil'));
Route::get('/apropos', fn() => view('apropos'));
Route::get('/competence', fn() => view('competence'));

Route::get('/projects', [ProjectController::class, 'index']);

/* =====================
   CONTACT
===================== */

Route::get('/contact', fn() => view('contact'));
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/* =====================
   ADMIN
===================== */

Route::prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD (IMPORTANT)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // PROJECTS
    Route::get('/projects', [AdminController::class, 'index'])->name('projects');
    Route::get('/projects/create', [AdminController::class, 'create'])->name('projects.create');
    Route::post('/projects', [AdminController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}/edit', [AdminController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{id}', [AdminController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [AdminController::class, 'destroy'])->name('projects.destroy');
});
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/projects', [AdminController::class, 'index'])->name('projects');

    // ⭐ MESSAGES
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
});