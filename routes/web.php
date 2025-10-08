<?php

use App\Http\Controllers\DiscountController;
use App\Http\Controllers\NationalityController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.login');
});

Route::get('/forgot-password', function () {
    return view('pages.forgot-password');
});

Route::prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user'); // to fetch user(s) and display view users page

    Route::get('/create', [UserController::class, 'create']); // display form page to create user 

    Route::post('/', [UserController::class, 'store'])->name('user'); // to process data sent from create user page

    Route::get('/{id}/edit', [UserController::class, 'edit']); // display edit user page

    Route::put('/{id}', [UserController::class, 'update']); // to update newly edited user

    Route::delete('/{id}', [UserController::class, 'destroy']); // to delete requested user
});

Route::prefix('nationality')->group(function () {
    Route::get('/', [NationalityController::class, 'index']);

    Route::get('/create', [NationalityController::class, 'create']);

    Route::post('/', [NationalityController::class, 'store']);

    Route::get('/{id}/edit', [NationalityController::class, 'edit']);

    Route::put('/{id}', [NationalityController::class, 'update']);

    Route::delete('/{id}', [NationalityController::class, 'destroy']);
});

Route::prefix('discount')->group(function () {
    Route::get('/', [DiscountController::class, 'index']);

    Route::get('/create', [DiscountController::class, 'create']);

    Route::post('/', [DiscountController::class, 'store']);

    Route::get('/{id}/edit', [DiscountController::class, 'edit']);

    Route::put('/{id}', [DiscountController::class, 'update']);

    Route::delete('/{id}', [DiscountController::class, 'destroy']);
});

Route::prefix('station')->group(function () {
    Route::get('/', [StationController::class, 'index']);

    Route::get('/create', [StationController::class, 'create']);

    Route::post('/', [StationController::class, 'store']);

    Route::get('/{id}/edit', [StationController::class, 'edit']);

    Route::put('/{id}', [StationController::class, 'update']);

    Route::delete('/{id}', [StationController::class, 'destroy']);
});

Route::prefix('route')->group(function () {
    Route::get('/', [RouteController::class, 'index']);

    Route::get('/create', [RouteController::class, 'create']);

    Route::post('/', [RouteController::class, 'store']);

    Route::get('/{id}/edit', [RouteController::class, 'edit']);

    Route::put('/{id}', [RouteController::class, 'update']);

    Route::delete('/{id}', [RouteController::class, 'destroy']);
});
