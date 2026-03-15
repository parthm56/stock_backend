<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\StoreBranchController;
use App\Http\Controllers\AuthController;


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout',              [AuthController::class,    'logout']);
    Route::get('/stock-entries',        [StockEntryController::class, 'index']);
    Route::post('/stock-entries',       [StockEntryController::class, 'store']);
    Route::delete('/stock-entries/{id}',[StockEntryController::class, 'destroy']);
    Route::get('/store-branches',       [StoreBranchController::class, 'index']);
});

