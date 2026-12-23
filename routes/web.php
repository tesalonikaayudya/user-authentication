<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResetPasswordController;

Route::get('/', [LoginController::class, 'login']) ->name('login');
Route::post('actionLogin', [LoginController::class, 'actionLogin']) ->name('actionLogin');

Route::get('master', [HomeController::class, 'index']) ->name('master')->middleware('auth');
Route::get('actionLogout', [LoginController::class, 'actionLogout']) ->name('actionLogout')->middleware('auth');    

Route::get('registrasi', [LoginController::class, 'registrasi'])->name('registrasi');
Route::post('create', [LoginController::class, 'create'])->name('create');

Route::get('forgot-password', [ResetPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('forgot-password', [ResetPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');
