<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HsController;
use App\Http\Controllers\SvController;
use App\Http\Controllers\MailController;

Route::get('/', function () {
    return view('welcome');
});

// Bài 1: Học sinh
Route::get('/hs', [HsController::class, 'hs']);
Route::post('/hs', [HsController::class, 'hs_store'])->name('hs_store');

// Bài 2: Sinh viên
Route::get('/sv', [SvController::class, 'sv']);
Route::post('/sv', [SvController::class, 'sv_store'])->name('sv_store');

// Bài 3: Gửi mail
Route::get('/guimail', [MailController::class, 'guimail']);
