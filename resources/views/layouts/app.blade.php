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
                             <div style="position: absolute; top: 16px; left: 24px;">
                        <span>Hola, {{ auth()->user()->name }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="position: absolute; top: 16px; right: 24px;">
                        @csrf
                        <button type="submit">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="position: absolute; top: 16px; left: 24px;">Iniciar sesión</a>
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
