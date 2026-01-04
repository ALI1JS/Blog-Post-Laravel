<?php

use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    require __DIR__ . '/api/auth.php';
});

Route::prefix('post')->group(function () {
    require __DIR__ . '/api/post.php';
});
Route::prefix('profile')->group(function () {
    require __DIR__ . '/api/profile.php';
});