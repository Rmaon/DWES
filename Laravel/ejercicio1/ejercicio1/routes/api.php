<?php

use App\Http\Controllers\MiControlador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

/* Llamar al controller y usar la <caja></caja>*/
Route::get('/monedillas/{cantidad}', [MiControlador::class, 'monedillas']);
?>
