<?php

use App\Http\Controllers\Controleitor;
use App\Http\Controllers\controleitorCesar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/contador/{cadena}/{caracter}',[Controleitor::class, 'contador']);

Route::get('/cesar/{cadena}',[controleitorCesar::class, 'cesar']);

Route::get('/contarPalabras/{cadena}',[controleitorCesar::class,'contarPalabras']);

Route ::get('/palindromer/{cadena}',[controleitorCesar::class,'palindromer']);
