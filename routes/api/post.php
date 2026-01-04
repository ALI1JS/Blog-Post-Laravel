<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('create', [PostController::class, "create"])
    ->middleware("auth:sanctum");

Route::post('update/{id}', [PostController::class, "update"])
    ->middleware("auth:sanctum");

Route::delete('delete/{id}', [PostController::class, "delete"])
    ->middleware("auth:sanctum");

Route::get('all', [PostController::class, "getAll"])
    ->middleware("auth:sanctum");

Route::get('{id}', [PostController::class, "get"]);

Route::get('', [PostController::class, "getAllForAll"]);

Route::get('search', [PostController::class, "search"]);