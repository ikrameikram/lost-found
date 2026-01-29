<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ObjController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ROUTES PUBLIQUES
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/objects', [ObjController::class, 'index']);
// ROUTES PROTEGEES
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [UserController::class, 'logout']);
    Route::post('/objects', [ObjController::class, 'store']);
    Route::get('/my-objects', [ObjController::class, 'userObjects']);
    Route::put('/objects/{id}', [ObjController::class, 'update']);
    Route::delete('/objects/{id}', [ObjController::class, 'destroy']);

    Route::middleware('admin')->group(function () {
        Route::get('/admin/objects', [ObjController::class, 'indexAdmin']);
    });
});