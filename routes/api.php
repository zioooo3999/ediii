<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GreetingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('greetings')->name('greetings.')->group(function () {
    Route::get('/', [GreetingController::class, 'index'])->name('index');
    Route::get('/latest', [GreetingController::class, 'show'])->name('latest');
    Route::get('/{id}', [GreetingController::class, 'show'])->name('show');
    Route::put('{id}', [GreetingController::class, 'update'])->name('update');
    Route::post('/', [GreetingController::class, 'store'])->name('store');
    Route::delete('{id}', [GreetingController::class, 'destroy'])->name('destroy');
});

