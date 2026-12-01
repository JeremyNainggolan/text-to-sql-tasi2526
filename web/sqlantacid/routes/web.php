<?php

use App\Http\Controllers\Chat\ChatController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
});

Route::get('/chat', [ChatController::class, 'index']);