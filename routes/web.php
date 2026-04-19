<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/debug', function () {
    return response()->json([
        'method' => request()->method()
    ]);
});
Route::get('/test', function () {
    return response()->json([
        'message' => 'API jalan'
    ]);
});