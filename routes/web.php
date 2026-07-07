<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\SecurityTestController;

Route::get('/security-test', [SecurityTestController::class, 'index']);
Route::post('/security-test', [SecurityTestController::class, 'store'])->name('security.store');