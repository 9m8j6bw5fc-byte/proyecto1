<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
         $productos = Producto::all();

        return view('productos.index', [
        'productos' => $productos
        ]);
    }
     public function create()
    {
        return view('productos.create');
    }
    public function store(Request $request)
    {
        $datos = $request->validate([
        'nombre' => ['required', 'string', 'max:100'],
        'descripcion' => ['nullable', 'string'],
        'precio' => ['required', 'numeric', 'min:0'],
        'stock' => ['required', 'integer', 'min:0'],
        ]);

        Producto::create($datos);

        return redirect()
        ->route('productos.index')
        ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', [
            'producto' => $producto
        ]);
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $producto->update($datos);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
            $producto->delete();

            return redirect()
                ->route('productos.index')
                ->with('success', 'Producto eliminado correctamente.');
    }
    

}



