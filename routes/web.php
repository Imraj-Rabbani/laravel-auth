<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [UserController::class, "home"])->name("home");

Route::get('/register', [UserController::class, "showRegister"])->name("register");
Route::get('/login', [UserController::class, "showLogin"])->name("login");

Route::post('/register', [UserController::class, "register"])->name("post.register");
Route::post('/login', [UserController::class, "login"])->name("post.login");
Route::post('/logout', [UserController::class, "logout"])->name("logout");


Route::middleware('auth')->group(function () {
    Route::post('/create/user', [UserController::class, "createUser"])->name("user.create");
    Route::get('/users', [UserController::class, 'showUsers'])->name('show.users');
});


