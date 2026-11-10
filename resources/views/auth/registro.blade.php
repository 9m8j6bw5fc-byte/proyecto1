@extends('layouts.app')

@section('titulo', 'Registro de usuario')

@section('contenido')
    <section>
        <h2>Crear cuenta</h2>
        @if (session('success'))
            <p class="mensaje-exito" role="status">{{ session('success') }}</p>
        @endif

        <form action="{{ route('registro.submit') }}" method="POST">
            @csrf

            <div>
                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <small>{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <small>{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
                @error('password') <small>{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit">Registrarme</button>
        </form>
    </section>
@endsection