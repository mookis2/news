<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

Route::get('/', [NewsController::class, 'index'])->name('home');

Route::get('news/trashed', [NewsController::class, 'trashed'])->name('news.trashed');
Route::patch('news/{id}/restore', [NewsController::class, 'restore'])->name('news.restore');

Route::resource('news', NewsController::class);