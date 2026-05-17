<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CakeOrderController;

Route::get('/', function () {
    return redirect('/cake-order');
});

Route::get('/cake-order', [CakeOrderController::class, 'create']);

Route::post('/cake-order', [CakeOrderController::class, 'store']);