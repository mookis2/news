<?php

use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::apiResource('news', NewsController::class)->names([
    'index'   => 'api.news.index',
    'store'   => 'api.news.store',
    'show'    => 'api.news.show',
    'update'  => 'api.news.update',
    'destroy' => 'api.news.destroy',
]);