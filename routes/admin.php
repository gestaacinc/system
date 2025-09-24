<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController; // We'll create this later
use App\Http\Controllers\Admin\BatchController; // New BatchController

// Admin Auth Routes
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


// Protected Admin Routes
Route::middleware(['auth', 'role:Super Admin'])->group(function () {
    // Use the dedicated controller for the dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Add resource routes for Courses. This creates index, create, store, etc.
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::resource('courses', CourseController::class)->except(['show', 'create', 'edit']);
    // You can add more resource routes here later...
    // Route::resource('batches', BatchController::class);
    Route::resource('batches', BatchController::class)->except(['show', 'create', 'edit']);
});