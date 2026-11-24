<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TechnologyController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/projects', [ProjectController::class, 'index'])
    ->middleware('throttle:60,1');

Route::get('/technologies', [TechnologyController::class, 'index'])
    ->middleware('throttle:60,1');    