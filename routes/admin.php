<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
Route::get('/login', fn () => redirect()->route('admin.dashboard'))->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.authenticate');
Route::group([], function () {
 Route::get('/', function () { return view('admin.dashboard', ['counts' => [ 'Фильмы' => \App\Models\Film::count(), 'Категории' => \App\Models\Category::count(), 'Отзывы' => \App\Models\Review::count(), 'Зрители' => \App\Models\User::count(), 'Оценки' => \App\Models\Rating::count() ]]); })->name('admin.dashboard');
 Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
 Route::name('admin.')->group(function () {
 Route::resource('countries', \App\Http\Controllers\Admin\CountryController::class)->except('show');
 Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except('show');
 Route::resource('films', \App\Http\Controllers\Admin\FilmController::class);
 Route::resource('films.categories', \App\Http\Controllers\Admin\CategoryFilmController::class)->only(['index','create','store','destroy']);
 Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index','edit','update','destroy']);
 Route::patch('users/{user}/restore',[\App\Http\Controllers\Admin\UserController::class,'restore'])->name('users.restore');
 Route::resource('reviews', \App\Http\Controllers\Admin\ReviewFilmController::class)->only(['index','destroy']);
 Route::patch('reviews/{review}/approved',[\App\Http\Controllers\Admin\ReviewFilmController::class,'approved'])->name('reviews.approved');
 Route::resource('ratings', \App\Http\Controllers\Admin\RatingFilmController::class)->only(['index','destroy']);
 });
});
