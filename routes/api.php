<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



// Example public route
Route::get('/status', function () {
    return response()->json(['status' => 'API is running']);
});

// Example resource route for users (replace with your controllers)
// Route::apiResource('users', App\Http\Controllers\UserController::class);

// Example protected route (requires authentication)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
