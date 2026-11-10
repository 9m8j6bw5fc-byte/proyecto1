@extends('layouts.app')
@section('titulo', 'Crear producto')
@section('contenido')
    <section>
        <h2>Registrar producto</h2>
        <p>
            Complete la información para registrar un producto.
        </p>

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf

            <div>
                <label for="nombre">Nombre</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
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
                >{{ old('descripcion') }}</textarea>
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
                    value="{{ old('precio') }}"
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
                    value="{{ old('stock', 0) }}"
                >
                @error('stock')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <button type="submit">
                Guardar producto
            </button>
            <a href="{{ route('productos.index') }}">
                Cancelar
            </a>
        </form>
    </section>
@endsection