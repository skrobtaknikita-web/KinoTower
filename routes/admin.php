<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.authenticate');
Route::middleware('auth:admin')->group(function () {
 Route::get('/', function () { return view('admin.dashboard', ['counts' => [ 'Фильмы' => \App\Models\Film::count(), 'Пользователи' => \App\Models\User::count(), 'Категории' => \App\Models\Category::count(), 'Отзывы' => \App\Models\Review::count() ]]); })->name('admin.dashboard');
 Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});
