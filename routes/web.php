<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/cau-chuyen', [PageController::class, 'story'])->name('story');
Route::get('/thuc-don', [PageController::class, 'menu'])->name('menu');
Route::get('/chi-nhanh', [PageController::class, 'branches'])->name('branches');
Route::get('/lien-he', [PageController::class, 'contact'])->name('contact');
