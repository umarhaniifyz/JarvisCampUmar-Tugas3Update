<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\LoanController; 

// ROUTE UNTUK ITEMS
Route::get('/items', [ItemController::class, 'index']);
Route::post('/items', [ItemController::class, 'store']);
Route::put('/items/{id}', [ItemController::class, 'update']);
Route::delete('/items/{id}', [ItemController::class, 'destroy']);

// ROUTE UNTUK CATEGORIES
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

// ROUTE UNTUK LOANS
Route::get('/loans', [LoanController::class, 'index']);
Route::post('/loans', [LoanController::class, 'store']);
Route::put('/loans/{id}/approve', [LoanController::class, 'approve']);
Route::put('/loans/{id}/return', [LoanController::class, 'return']);