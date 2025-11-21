<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ComplimentController;
use App\Http\Controllers\MoodScoreController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::resource('compliments', ComplimentController::class)->only(['index','create','store','destroy']);
Route::resource('moods', MoodScoreController::class)->only(['index','create','store','destroy']);
