<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/users', function () {
    return new JsonResponse([
        'data' => [
            'message' => 'Hello: '.\Illuminate\Support\Facades\Auth::user()->name,
            'users' => collect(config('clients.users'))->values(),
        ],
    ]);
});

Route::get('/public', function () {
    return new JsonResponse([
        'data' => [
            'message' => 'Hello!',
        ],
    ]);
});

