<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/devolucion/{cantidad}', function ($cantidad) {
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
    ]);
});

Route::post('/calcular-edad', function (Request $request) {

    $fechaNacimiento = $request->input('fecha_nacimiento'); 
    $fechaActual = $request->input('fecha_actual')

    $hoy = $fechaActual ? Carbon::parse($fechaActual) : Carbon::now();
    $nacimiento = Carbon::parse($fechaNacimiento);

    $edad = $nacimiento->diffInYears($hoy);

    return response()->json([
        "fecha_nacimiento" => $nacimiento->toDateString(),
        "fecha_actual" => $hoy->toDateString(),
        "edad" => $edad
    ]);
});

Route::post('/suma-digitos', function (Request $request) {
    $num1 = $request->input('num1');
    $num2 = $request->input('num2');

    $sumaDigitos = function ($numero) {
        return array_sum(str_split(abs($numero))); // abs() por si envían negativos
    };

    $resultado = [
        "num1" => $num1,
        "suma_num1" => $num1 !== null ? $sumaDigitos($num1) : null,
    ];

    if ($num2 !== null) {
        $resultado["num2"] = $num2;
        $resultado["suma_num2"] = $sumaDigitos($num2);

        if ($resultado["suma_num1"] > $resultado["suma_num2"]) {
            $resultado["mayor"] = "El número {$num1} tiene mayor suma de dígitos.";
        } elseif ($resultado["suma_num1"] < $resultado["suma_num2"]) {
            $resultado["mayor"] = "El número {$num2} tiene mayor suma de dígitos.";
        } else {
            $resultado["mayor"] = "Ambos números tienen la misma suma de dígitos.";
        }
    }

    return response()->json($resultado);
});