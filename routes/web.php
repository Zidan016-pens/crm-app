<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::resource('customers', CustomerController::class);
    Route::resource('interactions', InteractionController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('users', UsersController::class)->middleware('role:1');
    Route::get('/audits', [AuditController::class, 'index'])->name('audits.index')->middleware('role:1');
    Route::post('/audits/{auditId}/{href}/restore', [AuditController::class, 'restore'])->name('audits.restore');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
