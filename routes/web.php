<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Namaste Workshop!';
});

Route::get('/tasks', [PageController::class, 'index']);
Route::post('/tasks', [PageController::class, 'store']);
