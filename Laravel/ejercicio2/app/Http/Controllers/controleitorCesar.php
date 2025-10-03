<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class controleitorCesar extends Controller
{
    public function cesar($cadena)
    {
        $cadena = trim($cadena);
        $cadenaOriginal = $cadena;

            $cadenaCesar = '';
            for ($i = 0; $i < strlen($cadena); $i++) {
                $letra = $cadena[$i];
                if ($letra === 'z'){
                    $cadenaCesar .= chr(ord(A));
                } else if ($letra === '9'){
                    $cadenaCesar .= chr(ord(0));
                } else {
                $cadenaCesar .= chr(ord($letra) + 1);
                }
            }

        return response()->json([
                'cadenaOG' => $cadenaOriginal,
                'CadenaCesar' => $cadenaCesar
        ]);
    }

    public function contarPalabras($cadena){
        $cadenaOriginal = $cadena;
        $cadena = trim($cadena);
        $palabras = preg_split('/\s+/', $cadena);
        $cantidad = count($palabras);

        return response() -> json(
            ['cadenaOG' => $cadenaOriginal,
            'N Palabras' => $palabras]
        );
    }

    public function palindromer($cadena)
    {


        if (!preg_match('/^[a-zA-Z\s]+$/', $cadena)) {
            return response()->json([
                'error' => 'La cadena solo debe contener letras y espacios, sin números ni caracteres especiales.'
            ], 400);
        }

        $normalizada = strtolower(str_replace(' ', '', $cadena));

        $esPalindromo = $normalizada === strrev($normalizada);

        return response()->json([
            'resultado' => $esPalindromo ? 'si es un palindromo' : 'no es un palindromo'
        ]);
    }
}
