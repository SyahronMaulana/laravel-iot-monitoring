<?php

use App\Http\Controllers\Api\CommandApiController;
use App\Http\Controllers\Api\ControlApiController;
use App\Http\Controllers\Api\SensorApiController;
use Illuminate\Support\Facades\Route;

Route::post('/sensor', [SensorApiController::class, 'store']);
Route::get('/control', [ControlApiController::class, 'show']);
Route::get('/command', [CommandApiController::class, 'next']);
Route::post('/command/complete', [CommandApiController::class, 'complete']);
