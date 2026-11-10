<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UbicacionController extends Controller
{
    public function index(Request $request)
{
    $response = Http::get('https://api-colombia.com/api/v1/Department', [
        'sortBy' => 'name',
        'sortDirection' => 'asc',
    ]);

    if ($response->failed()) {
        return view('ubicaciones.index', [
            'departamentos' => [],
            'ciudades' => [],
            'error' => 'Error al consultar',
        ]);
    }

    $departamentoId = $request->query('departamento_id');
    $ciudades = [];

    if ($departamentoId) {
        $responseCiudades = Http::get("https://api-colombia.com/api/v1/Department/{$departamentoId}/cities");
        if (!$responseCiudades->failed()) {
            $ciudades = $responseCiudades->json();
        }
    }

    return view('ubicaciones.index', [
        'departamentos' => $response->json(),
        'ciudades' => $ciudades,
        'error' => null,
    ]);
}
}