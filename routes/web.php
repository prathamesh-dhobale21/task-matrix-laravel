<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

Route::get('/', function () {
    return view('welcome');
});

// Landing form submit
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

// Dashboard routes
Route::get('/dashboard', [LeadController::class, 'index'])->name('leads.index');
Route::resource('leads', LeadController::class)->except(['show', 'store']);
