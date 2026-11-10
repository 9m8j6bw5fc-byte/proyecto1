@extends('layouts.app')

@section('titulo', 'Carrito de compras')

@section('contenido')
    <section aria-labelledby="titulo-carrito">
        <div class="introduccion">
            <h1 id="titulo-carrito">Carrito de compras</h1>
            <p>Revisa los productos que has agregado.</p>
        </div>

        @if (session('success'))
            <p class="mensaje-exito" role="status">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="mensaje-error" role="alert">{{ session('error') }}</p>
        @endif

        @if (empty($carrito))
            <p>Tu carrito está vacío.</p>
            <a class="boton" href="{{ route('productos.index') }}">Volver al catálogo</a>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carrito as $id => $item)
                        <tr>
                            <td>{{ $item['nombre'] }}</td>
                            <td>${{ number_format($item['precio'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('carrito.actualizar', $id) }}" method="POST" style="display: flex; gap: 5px;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1">
                                    <button type="submit" class="boton">Actualizar</button>
                                </form>
                            </td>
                            <td>${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('carrito.eliminar', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="boton boton-eliminar">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="acciones-finales">
                <p>Cantidad total de unidades: <strong>{{ $cantidadTotal }}</strong></p>
                <h3>Total: ${{ number_format($total, 0, ',', '.') }} COP</h3>
                <p>Total en dólares (aprox.): US${{ number_format($totalUsd, 2, ',', '.') }}</p>

                <a class="boton" href="{{ route('productos.index') }}">Seguir comprando</a>
                <form action="{{ route('pedidos.store') }}" method="POST" onsubmit="return confirm('¿Deseas confirmar este pedido?');" style="display: inline;">
                    @csrf
                    <button class="boton" type="submit">Confirmar pedido</button>
                </form>

                
                <form action="{{ route('carrito.vaciar') }}" method="POST" onsubmit="return confirm('¿Vaciar todos los productos del carrito?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button class="boton boton-eliminar" type="submit">Vaciar carrito</button>
                </form>
            </div>
        @endif
    </section>
@endsection