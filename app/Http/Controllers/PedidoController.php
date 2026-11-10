<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío.');
        }

        try {
            $pedido = DB::transaction(function () use ($carrito) {
                $total = 0;

                foreach ($carrito as $id => $item) {
                    $producto = Producto::find($id);

                    if (!$producto) {
                        throw new \RuntimeException('Uno de los productos ya no existe.');
                    }

                    if ($item['cantidad'] < 1 || $item['cantidad'] > $producto->stock) {
                        throw new \RuntimeException("Stock insuficiente para {$producto->nombre}.");
                    }

                    $total += $item['precio'] * $item['cantidad'];
                }

                $pedido = Pedido::create([
                    'total' => $total,
                    'estado' => 'pendiente',
                ]);

                foreach ($carrito as $id => $item) {
                    $producto = Producto::find($id);

                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                        'subtotal' => $item['precio'] * $item['cantidad'],
                    ]);

                    $producto->decrement('stock', $item['cantidad']);
                }

                return $pedido;
            });

            session()->forget('carrito');

            return redirect()->route('carrito.index')->with('success', 'Pedido confirmado correctamente.');
        } catch (\RuntimeException $e) {
            return redirect()->route('carrito.index')->with('error', $e->getMessage());
        }
    }
}