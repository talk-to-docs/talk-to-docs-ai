<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::post('/documents', [DashboardController::class, 'store'])->name('documents.store');
Route::get('/documents/{document}', [DashboardController::class, 'show'])->name('documents.show');
Route::delete('/documents/{document}', [DashboardController::class, 'destroy'])->name('documents.destroy');
Route::post('/documents/{document}/chunk', [DashboardController::class, 'chunk'])->name('documents.chunk');
Route::post('/documents/{document}/embed', [DashboardController::class, 'embed'])->name('documents.embed');
Route::post('/documents/{document}/ask', [DashboardController::class, 'ask'])->name('documents.ask');
