<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\dashboardAdminController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login', 301);

Route::get('/login', [authController::class, 'login'])->name('login');
Route::post('/login', [authController::class, 'Authenticate'])->name('proses-Login');


Route::post('/save-theme', [Controller::class, 'save'])->name('theme.save');

Route::resource('/dashboard', dashboardAdminController::class);
