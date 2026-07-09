<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EbookController;
use App\Http\Controllers\Api\OrderController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ebooks/{slug}', [EbookController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);

Route::get('/ebooks', [EbookController::class, 'index']);