<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\SystemLogController;
use PHPUnit\Event\Telemetry\System;
use App\Http\Controllers\StudentController;
use Inertia\Inertia;

Route::get('/', function(){
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'permission:manage_staff'])
    ->prefix('super-admin')
    ->controller(SuperAdminController::class)
    ->group(function (){
        Route::get('/staff' , 'getStaff');
        Route::post('/staff', 'storeStaff');
        Route::put('/staff/{user}', 'updateStaff');
        Route::delete('/staff/{user}', 'deleteStaff');
        Route::put('/staff/{user}/role', 'assignRole');
        Route::get('/system-status' , 'sysStatus');
        Route::put('/system-status' , 'updateSysStatus');
    });
    
Route::middleware(['auth', 'permission:manage_backups'])
    ->prefix('super-admin')
    ->controller(BackupController::class)
    ->group(function () {
        Route::get('/backups', 'backup');
        Route::post('/backups', 'createBackup');
        Route::get('/backups/{filename}/download', 'downloadBackup');
        Route::delete('/backups/{filename}', 'deleteBackup');
    });
    
Route::middleware(['auth', 'permission:view_logs'])
    ->prefix('super-admin')
    ->controller(SystemLogController::class)
    ->group(function (){
        Route::get('/logs', 'index');
    });
    
Route::middleware(['auth'])
    ->prefix('records')
    ->controller(StudentController::class)
    ->group(function () {
        Route::get('/students', 'fetchStudents');
        Route::post('/students', 'createStudent');
    });
