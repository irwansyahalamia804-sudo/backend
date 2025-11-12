<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalDetailController;
use App\Http\Controllers\RentalItemController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::apiResource('/user', UserController::class);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::apiResource('/barang', BarangController::class);
Route::apiResource('/rental-detail', RentalDetailController::class);
Route::apiResource('/rental', RentalController::class);
Route::patch('/rental/{rental_id}/status', [RentalController::class, 'updateStatus']);