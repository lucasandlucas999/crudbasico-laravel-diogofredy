<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('product', ProductController::class)->except('store');
Route::post('product', [ProductController::class, 'store']);//->middleware('authvendedor');