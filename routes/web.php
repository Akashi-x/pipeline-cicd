<?php

use App\Http\Controllers\CoursController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CoursController::class, 'index']);
Route::post('/cours', [CoursController::class, 'store']);
Route::delete('/cours/{cours}', [CoursController::class, 'destroy']);
