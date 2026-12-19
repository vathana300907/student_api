<?php

use App\Http\Controllers\Api\MajorApiController;
use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('students', StudentApiController::class);
Route::apiResource('majors', MajorApiController::class)->only(['index', 'store']);