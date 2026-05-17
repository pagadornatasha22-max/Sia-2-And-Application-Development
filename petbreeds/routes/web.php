<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;

Route::get('/', function () {
    return redirect('/items');
});

Route::get('/items', [PetController::class, 'index']);

Route::get('/items/{id}', [PetController::class, 'show']);