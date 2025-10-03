<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class controleitor extends Controller
{
    //
    public function getUsers(){

        $quer = DB::table('personas');
        return response()->json($quer);
    }

}
