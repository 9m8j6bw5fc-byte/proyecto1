@extends('layouts.app')
@section('titulo', 'Productos')
@section('contenido')
    <section aria-labelledby="titulo-catalogo">
        <div class="introduccion">
            <h1 id="titulo-catalogo">Catálogo de productos</h1>
            <p>Consulta los productos registrados en nuestra aplicación.</p>
        </div>
        @if (session('success'))
            <p class="mensaje-exito" role="status">{{ session('success') }}</p>
        @endif
        <div class="acciones-catalogo">
            <a class="boton" href="{{ route('productos.create') }}">Agregar producto</a>
        </div>
        <div class="productos-grid">
            @forelse ($productos as $producto)
                @php
                    $nombre = mb_strtolower($producto->nombre);
                    $imagen = match (true) {
                        str_contains($nombre, 'portátil'), str_contains($nombre, 'portatil'), str_contains($nombre, 'computador') => 'portatil.svg',
                        str_contains($nombre, 'teclado') => 'teclado.svg',
                        str_contains($nombre, 'mouse'), str_contains($nombre, 'ratón') => 'mouse.svg',
                        default => 'generico.svg',
                    };
                @endphp
                <article class="producto-card">
                    <img class="producto-imagen" src="{{ asset('images/productos/' . $imagen) }}" alt="Ilustración de {{ $producto->nombre }}" width="320" height="190">
                    <div class="producto-contenido">
                        <h2>{{ $producto->nombre }}</h2>
                        <p class="producto-descripcion">{{ $producto->descripcion }}</p>
                        <p class="producto-precio"><span class="solo-lectores">Precio: </span>${{ number_format($producto->precio, 0, ',', '.') }}</p>
                        <p class="producto-stock">Unidades disponibles: {{ $producto->stock }}</p>
                        <details class="producto-detalles">
                            <summary>Ver producto</summary>
                            <div class="detalle-contenido">
                                <p><strong>Producto:</strong> {{ $producto->nombre }}</p>
                                <p><strong>Unidades disponibles:</strong> {{ $producto->stock }}</p>
                            </div>
                        </details>
                        <form action="{{ route('carrito.agregar', $producto) }}" method="POST" style="margin-bottom: 5px;">
                            @csrf
                            <button type="submit" class="boton">Agregar al carrito</button>
                        </form>
                        <div class="acciones-producto">
                            <a
                                class="boton"
                                href="{{ route('productos.edit', $producto) }}"
                            >
                                Editar
                            </a>

                            <form
                                action="{{ route('productos.destroy', $producto) }}"
                                method="POST"
                                onsubmit="return confirm('¿Está seguro de eliminar este producto?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="boton boton-eliminar">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="estado-vacio">No hay productos registrados.</p>
            @endforelse
        </div>
    </section>
@endsection
