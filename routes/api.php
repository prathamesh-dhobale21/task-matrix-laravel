<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadApiController;

Route::get('/leads', [LeadApiController::class, 'index']);
Route::post('/leads', [LeadApiController::class, 'store']);
Route::put('/leads/{lead}', [LeadApiController::class, 'update']);
Route::delete('/leads/{lead}', [LeadApiController::class, 'destroy']);
