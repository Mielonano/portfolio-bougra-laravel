<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════════════════════
// PUBLIC PORTFOLIO ROUTES — No login required
// ═══════════════════════════════════════════════════════════════

Route::get('/',                 [PortfolioController::class, 'home'])->name('home');
Route::get('/about',            [PortfolioController::class, 'about'])->name('about');
Route::get('/projects',         [PortfolioController::class, 'projects'])->name('projects');
Route::get('/skills',           [PortfolioController::class, 'skills'])->name('skills');
Route::get('/certifications',   [PortfolioController::class, 'certifications'])->name('certifications');
Route::get('/contact',          [PortfolioController::class, 'contact'])->name('contact');

// ═══════════════════════════════════════════════════════════════
// AUTH ROUTES
// ═══════════════════════════════════════════════════════════════

Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ═══════════════════════════════════════════════════════════════
// PROTECTED DASHBOARD ROUTES — Require login
// ═══════════════════════════════════════════════════════════════

Route::middleware('auth')->group(function () {

    // Dashboard overview
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Skills CRUD ──────────────────────────────────────────────
    // GET    /dashboard/skills           — list (with search)
    // GET    /dashboard/skills/create    — create form
    // GET    /dashboard/skills/{id}/edit — edit form
    // POST   /skills                     — store new
    // PUT    /skills/{skill}             — update existing
    // DELETE /skills/{skill}             — delete

    Route::prefix('dashboard/skills')->name('dashboard.skills.')->group(function () {
        Route::get('/',             [SkillController::class, 'index'])->name('index');
        Route::get('/create',       [SkillController::class, 'create'])->name('create');
        Route::get('/{skill}/edit', [SkillController::class, 'edit'])->name('edit');
    });

    Route::post('/skills',              [SkillController::class, 'store'])->name('skills.store');
    Route::put('/skills/{skill}',       [SkillController::class, 'update'])->name('skills.update');
    Route::delete('/skills/{skill}',    [SkillController::class, 'destroy'])->name('skills.destroy');

    // ── Certifications CRUD ──────────────────────────────────────
    // GET    /dashboard/certifications           — list
    // GET    /dashboard/certifications/create    — create form
    // GET    /dashboard/certifications/{id}/edit — edit form
    // POST   /certifications                     — store new
    // PUT    /certifications/{cert}              — update
    // DELETE /certifications/{cert}              — delete

    Route::prefix('dashboard/certifications')->name('dashboard.certifications.')->group(function () {
        Route::get('/',                    [CertificationController::class, 'index'])->name('index');
        Route::get('/create',              [CertificationController::class, 'create'])->name('create');
        Route::get('/{certification}/edit',[CertificationController::class, 'edit'])->name('edit');
    });

    Route::post('/certifications',                      [CertificationController::class, 'store'])->name('certifications.store');
    Route::put('/certifications/{certification}',       [CertificationController::class, 'update'])->name('certifications.update');
    Route::delete('/certifications/{certification}',    [CertificationController::class, 'destroy'])->name('certifications.destroy');
});
