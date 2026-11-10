<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);
        $total = 0;
        $cantidadTotal = 0;

        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
            $cantidadTotal += $item['cantidad'];
        }

        $response = \Illuminate\Support\Facades\Http::get('https://api.frankfurter.dev/v2/rate/cop/usd');
        $tasaCambio = $response->json('rate');
        $totalUsd = $total * $tasaCambio;

        return view('carrito.index', compact('carrito', 'total', 'cantidadTotal', 'totalUsd'));
    }

    public function agregar(Producto $producto)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad']++;
        } else {
            $carrito[$producto->id] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
            ];
        }

        session()->put('carrito', $carrito);

        return redirect()->route('productos.index')->with('success', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request, $id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $producto = \App\Models\Producto::find($id);
            $cantidad = $request->input('cantidad', 1);

            if ($producto && $cantidad > $producto->stock) {
                return redirect()->route('carrito.index')->with('error', "No hay suficiente stock. Disponibles: {$producto->stock}.");
            }

            $carrito[$id]['cantidad'] = $cantidad;
            session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }

    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function vaciar()
    {
        session()->forget('carrito');

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado.');
    }
}