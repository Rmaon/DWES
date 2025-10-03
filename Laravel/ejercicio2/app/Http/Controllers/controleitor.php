<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class controleitor extends Controller
{
    public function contador($cadena, $caracter = "a")
    {
        $count = 0;
        $cadena = trim($cadena);
        $caracter = trim($caracter);
        $cadenaArray = str_split($cadena);
        for ($i = 0; $i < count($cadenaArray); $i++) {
            if ($caracter == $cadenaArray[$i]) {
                $count++;
            }
        }

        return response()->json([
            'cadena' => $cadena,
            'caracter' => $caracter,
            'count' => $count
        ]);

    }
}
