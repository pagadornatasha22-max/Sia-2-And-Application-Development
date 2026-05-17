<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\DashboardController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| RECIPES (FULL CRUD FIXED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');

    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');

    Route::get('/recipes/{id}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');

    Route::put('/recipes/{id}', [RecipeController::class, 'update'])->name('recipes.update');

    Route::delete('/recipes/{id}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
    Route::get('/api-posts', [RecipeController::class, 'apiPosts'])->middleware('auth');
});

/*
|--------------------------------------------------------------------------
| API PAGE (PUBLIC API DISPLAY)
|--------------------------------------------------------------------------
*/
Route::get('/api-posts', [RecipeController::class, 'apiPosts'])
    ->middleware('auth')
    ->name('api.posts');

/*
|--------------------------------------------------------------------------
| INTERNAL API (YOUR USERS API)
|--------------------------------------------------------------------------
*/
Route::get('/api/users', function () {
    return response()->json(User::all());
})->middleware('auth')->name('api.users');

/*
|--------------------------------------------------------------------------
| AUTH DASHBOARDS
|--------------------------------------------------------------------------
*/
Route::get('/admin-dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::get('/user-dashboard', function () {
    return view('user.dashboard');
})->middleware('auth')->name('user.dashboard');

require __DIR__.'/auth.php';