<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;


class MiControlador extends Controller
{
    function monedillas($cantidad)
    {

        $centimos = round($cantidad * 100);

        $monedas = [200, 100, 50, 20, 10, 5, 2, 1];

        $resultado = [];

        foreach ($monedas as $moneda) {
            if ($centimos >= $moneda) {
                $cantidadMonedas = intdiv($centimos, $moneda);
                $resultado[] = $cantidadMonedas . " moneda(s) de " . ($moneda >= 100 ? ($moneda / 100) . "€" : $moneda . "cts");
                $centimos %= $moneda;
            }
        }

        return response()->json([
            "cantidad" => $cantidad,
            "detalle" => $resultado
        ], 200, ['content-type' => 'application/json; charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

}