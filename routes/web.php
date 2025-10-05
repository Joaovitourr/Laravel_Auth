<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\isAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login']);

Route::prefix('admin')->middleware(['auth', isAdmin::class])->group(function(){
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::delete('/delete_post', [PostController::class, 'deletePost'])->name('delete.post');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login_auth', [AuthController::class, 'authLogin'])->name('auth.login');


Route::prefix('user')->middleware(['auth'])->group(function(){
    Route::get('/', [UserController::class, 'dashboard'])->name('user.dashboard');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/post', [MainController::class, 'post'])->middleware(['auth'])->name('post');





Route::fallback(function(){
    abort(404); 
});

