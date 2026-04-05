<?php

use App\Http\Controllers\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::prefix('/v1/auth')->group(function () {
    Route::post('/signup', [Authenticate::class, 'signup'])->middleware('throttle:1.2');
    Route::post('/signin', [Authenticate::class, 'signin'])->middleware('throttle:1.10');
    Route::post('/signout', [Authenticate::class, 'signout'])->middleware('throttle:1.5');
});
