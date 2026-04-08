<?php

use App\Http\Middleware\ValidateRequestIp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware(ValidateRequestIp::class)->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::get('/', function () {
        return response()
            ->json([
                'responseCode' => 404,
                'responseMessage' => 'You\'re not lost; you\'re just taking the scenic route!',
            ]);
    });

    Route::any('wormhole', function () {
        return response()
            ->json([
                'responseCode' => 200,
                'responseMessage' => 'Fantastic!, You\'re lost in the wormhole!',
            ]);
    })->name('wormhole');
});
