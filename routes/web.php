<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return response() -> json([
        'message' => "MSU MCEST REGISTRAR API is RUNNING",
    ]);
});
