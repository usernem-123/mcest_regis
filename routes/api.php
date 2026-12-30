<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(StudentApiController::class)->group(function () {
    Route::get('/students' , 'index');
    Route::post('/students', 'store');
    Route::get('/students/{id}' ,'show');
    Route::put('/students/{id}', 'update');
    Route::delete('/students/{id}', 'destroy');
});