<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\FilmController;
use App\Http\Controllers\Api\V1\GenderController;
use App\Http\Controllers\Api\V1\RatingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('films', [FilmController::class, 'films']);
    Route::get('films/{id}', [FilmController::class, 'film']);
    Route::get('films/{id}/reviews', [ReviewController::class, 'filmReviews']);
    Route::get('categories', [CategoryController::class, 'categories']);
    Route::get('countries', [CountryController::class, 'countries']);
    Route::get('genders', [GenderController::class, 'genders']);
    Route::post('auth/signup', [AuthController::class, 'signup']);
    Route::post('auth/signin', [AuthController::class, 'signin']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/signout', [AuthController::class, 'signout']);
        Route::get('users/{id}', [UserController::class, 'profile']);
        Route::put('users', [UserController::class, 'update']);
        Route::delete('users', [UserController::class, 'destroy']);
        Route::get('users/{uid}/reviews', [ReviewController::class, 'listReviews']);
        Route::post('users/{uid}/reviews', [ReviewController::class, 'addReviews']);
        Route::delete('users/{uid}/reviews/{id}', [ReviewController::class, 'deleteReviews']);
        Route::get('users/{uid}/ratings', [RatingController::class, 'listRatings']);
        Route::post('users/{uid}/ratings', [RatingController::class, 'addRatings']);
        Route::delete('users/{uid}/ratings/{id}', [RatingController::class, 'deleteRatings']);
    });
});
