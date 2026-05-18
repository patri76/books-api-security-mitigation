<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;

Route::controller(AuthController::class)->group(function () {

    Route::post('register', 'register');

    Route::post('login', 'login');

    // SECURE
    Route::post('passwordRecover', 'passwordRecovery')
        ->middleware('throttle:3,1');

});

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    // SECURE
    Route::put('/email-change', [AuthController::class, 'updateEmail']);

    // SECURE
    Route::get('/user', [AuthController::class, 'getUserInfo']);

    Route::get('/user/books', [BookController::class, 'showByUser']);

    Route::get('/books', [BookController::class, 'index']);

    Route::get('/books/{id}', [BookController::class, 'show']);

    Route::post('/books', [BookController::class, 'store']);

    Route::put('/books/{id}', [BookController::class, 'update']);

    Route::delete('/books/{id}', [BookController::class, 'destroy']);

});
