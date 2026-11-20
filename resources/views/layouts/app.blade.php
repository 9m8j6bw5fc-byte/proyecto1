<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Proyecto 1</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <header class="cabecera">
        <div class="contenedor barra-navegacion">
            <a class="marca" href="{{ url('/inicio') }}">{{ $nombreProyecto ?? 'Proyecto 1' }}</a>
            <nav aria-label="Navegación principal">
                <a href="{{ url('/inicio') }}" @if(request()->is('inicio')) aria-current="page" @endif>Inicio</a>
                <a href="{{ url('/categorias') }}" @if(request()->is('categorias')) aria-current="page" @endif>Categorías</a>
                <a href="{{ route('productos.index') }}" @if(request()->is('productos', 'productos/*')) aria-current="page" @endif>Productos</a>
                <a href="{{ route('carrito.index') }}">🛒 Carrito</a>

                @auth
                    <span style="padding: 12px 20px; color: white;">Hola, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: white; cursor: pointer; padding: 12px 20px; font: inherit;">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a href="{{ route('registro') }}">Registrarse</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="contenedor contenido">
        @yield('contenido')
    </main>
    <footer class="pie"><p>Proyecto formativo de desarrollo web</p></footer>
</body>
</html>
