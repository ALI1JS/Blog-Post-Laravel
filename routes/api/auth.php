<?php

use App\Http\Controllers\auth;
use Illuminate\Support\Facades\Route;


Route::post("signup", [auth::class, "signup"]);
Route::post("login", [auth::class, "login"]);
Route::patch("password/change", [auth::class, "changePassword"])->middleware("auth:sanctum");