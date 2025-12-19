<?php

use App\Http\Controllers\ContasController;     
use App\Http\Controllers\Auth\AuthController;     
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/all-contas', [ContasController::class, 'getContas'])->middleware('auth:sanctum');

Route::post('/all-my-contas', [ContasController::class, 'getMyContas'])->middleware('auth:sanctum');

Route::post('/add-conta', [ContasController::class, 'addConta'])->middleware('auth:sanctum');

Route::post('/delete-conta', [ContasController::class, 'deleteConta'])->middleware('auth:sanctum');

Route::post('/fetch-saldo', [ContasController::class, 'fetchSaldo'])->middleware('auth:sanctum');


// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

