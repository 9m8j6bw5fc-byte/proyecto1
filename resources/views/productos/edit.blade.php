@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <section aria-labelledby="titulo-editar">
        <div class="introduccion">
            <h1 id="titulo-editar">Editar producto</h1>

            <p>
                Modifique la información del producto seleccionado.
            </p>
        </div>

        <form
            action="{{ route('productos.update', $producto) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="nombre">Nombre</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                >

                @error('nombre')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                >{{ old('descripcion', $producto->descripcion) }}</textarea>

                @error('descripcion')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="precio">Precio</label>

                <input
                    type="number"
                    id="precio"
                    name="precio"
                    min="0"
                    step="0.01"
                    value="{{ old('precio', $producto->precio) }}"
                >

                @error('precio')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="stock">Cantidad disponible</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="{{ old('stock', $producto->stock) }}"
                >

                @error('stock')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div>
                <button type="submit">
                    Guardar cambios
                </button>

                <a href="{{ route('productos.index') }}">
                    Cancelar
                </a>
            </div>
        </form>
    </section>
@endsection



