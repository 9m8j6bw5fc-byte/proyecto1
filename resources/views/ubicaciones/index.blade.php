@extends('layouts.app')

@section('titulo', 'Dirección de entrega')

@section('contenido')
    <section>
        <div class="introduccion">
            <h1 id="titulo-ubicacion">Dirección de entrega</h1>
            <p>Selecciona el departamento y la ciudad donde se realizará la entrega.</p>
        </div>

        @if ($error)
            <p class="mensaje-error" role="alert">{{ $error }}</p>
        @else
            <form method="GET" action="{{ route('ubicaciones.index') }}">
                <div class="campo-formulario">
                    <label for="departamento">Departamento</label>
                    <select id="departamento" name="departamento_id" onchange="this.form.submit()">
                        <option value="">Selecciona un departamento</option>
                        @foreach ($departamentos as $departamento)
                            <option value="{{ $departamento['id'] }}" @selected(request('departamento_id') == $departamento['id'])>
                                {{ $departamento['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="ciudad">Ciudad</label>
                    <select id="ciudad" name="ciudad" required>
                        <option value="">Selecciona una ciudad</option>
                        @foreach ($ciudades as $ciudad)
                            <option value="{{ $ciudad['id'] }}">{{ $ciudad['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="direccion">Dirección exacta</label>
                    <input type="text" id="direccion" name="direccion" placeholder="Ej: Calle 123 #45-67" required>
                </div>

                <button type="submit" class="boton">Guardar dirección</button>
            </form>
        @endif
    </section>
@endsection