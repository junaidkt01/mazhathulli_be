<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'Mazhathulli E-Commerce & Publications API',
        'status' => 'operational',
        'version' => '1.0.0',
        'endpoints' => '/api/v1',
    ]);
});

// Fallback named login route for API authentication redirect guards
Route::get('/login', function () {
    return response()->json([
        'status' => 'error',
        'message' => 'Unauthenticated. Please authenticate via POST /api/v1/admin/login',
    ], 401);
})->name('login');
