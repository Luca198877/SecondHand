<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [UserController::class, 'store']);// register è il nome della rotta e qui sto registrando gli utenti
Route::post('/login', [UserController::class, 'login']);// login è il nome della rotta e qui sto prendendo un singolo utente tramite l'id

Route::middleware('auth:sanctum')->get('/dashboard', function (Request $request) {
    return response()->json([
        'message' => 'Benvenuto nella dashboard!',
        'user' => $request->user(),
    ]);
});

Route::get('/user/{id}', [UserController::class, 'show']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/product/{id}', [ProductController::class, 'show']);