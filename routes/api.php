<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('site_settings', \App\Http\Controllers\Api\SiteSettingApiController::class);
Route::apiResource('categories', \App\Http\Controllers\Api\CategoryApiController::class);