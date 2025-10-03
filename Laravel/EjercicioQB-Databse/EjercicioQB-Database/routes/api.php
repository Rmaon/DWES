<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\controleitor;

Route::get('/getUser',[controleitor::class,'getUser']);

