<?php

use app\Http\Controllers\MiControlador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return response()->json(["Dato" => "hola mundo"], 201);
});

Route:get('/iniciar', [MiControlador::class, 'iniciar']);