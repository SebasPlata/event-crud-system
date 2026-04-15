<?php

use Illuminate\Support\Facades\Route;

Route::apiResource('events', \App\Http\Controllers\Api\EventController::class);