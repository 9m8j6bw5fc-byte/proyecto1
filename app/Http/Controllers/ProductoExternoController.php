<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Support\Facades\Http;

class ProductoExternoController extends Controller
{
    public function convertir(Producto $producto)
    {
        $response = Http::get(
            'https://api.frankfurter.dev/v2/rate/cop/usd'
        );

        $tasaCambio = $response->json('rate');
        $precioCop = (float) $producto->precio;
        $precioUsd = $precioCop * $tasaCambio;

        return response()->json([
            'producto' => [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
            ],
            'precio_cop' => $precioCop,
            'precio_usd' => round($precioUsd, 2),
        ]);
    }
}