<?php

use App\Http\Controllers\MiControlador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/listar',[MiControlador::class,'listar']);
Route::get('/listar2',[MiControlador::class,'listar2']);
Route::get('/listar3',[MiControlador::class,'listar3']);
Route::get('/listar4',[MiControlador::class,'listar4']);
Route::get('/listar5',[MiControlador::class,'listar5']);
Route::get('/listar6',[MiControlador::class,'listar6']);


