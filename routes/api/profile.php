<?php 

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get("get", [ProfileController::class, "get"])->middleware("auth:sanctum");
Route::post("update", [ProfileController::class, "update"])->middleware("auth:sanctum");