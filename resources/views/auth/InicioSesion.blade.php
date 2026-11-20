@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <section>
        <h2>Iniciar sesión</h2>

        @if (session('success'))
            <p class="mensaje-exito" role="status">{{ session('success') }}</p>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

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

            <button type="submit">Iniciar sesión</button>
        </form>

        <a href="{{ route('google.redirect') }}" class="boton">Continuar con Google</a>
    </section>
@endsection