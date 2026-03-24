<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

// Šis maršrutas automatiškai gaus /api/ prefiksą
Route::apiResource('news', NewsController::class);