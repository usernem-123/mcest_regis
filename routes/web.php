<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;

Route::get('/', function(){
    return response() -> json([
        'message' => "MSU MCEST REGISTRAR API is RUNNING",
    ]);
});

Route::middleware(['auth', 'permission:manage_staff'])
    ->prefix('super-admin')
    ->controller(SuperAdminController::class)
    ->group(function (){
        Route::get('/staff' , 'getStaff');
        Route::post('/staff', 'storeStaff');
        Route::put('/staff/{user}', 'updateStaff');
        Route::delete('/staff/{user}', 'deleteStaff');
    });
