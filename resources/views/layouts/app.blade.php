<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Portfolio personal de Isabella Bruni">

    <title>@yield('title', 'Portfolio | Isabella Bruni')</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">

</head>

<body>

    <!-- BARRA DE NAVEGACIÓN -->

    <header class="site-header">

        <a class="logo" href="{{ route('inicio') }}">
            IB<span>.</span>
        </a>

        <nav class="main-nav">

            <a href="{{ route('inicio') }}"
               class="{{ request()->routeIs('inicio') ? 'active' : '' }}">
                Inicio
            </a>

            <a href="{{ route('sobre-mi') }}"
               class="{{ request()->routeIs('sobre-mi') ? 'active' : '' }}">
                Sobre mí
            </a>

            <a href="{{ route('galeria') }}"
               class="{{ request()->routeIs('galeria') ? 'active' : '' }}">
                Galería
            </a>

            <a href="{{ route('trabajos') }}"
               class="{{ request()->routeIs('trabajos') ? 'active' : '' }}">
                Mis trabajos
            </a>

            <a href="{{ route('proyectos') }}"
               class="{{ request()->routeIs('proyectos') ? 'active' : '' }}">
                Proyectos
            </a>

            <a href="{{ route('contacto') }}"
               class="{{ request()->routeIs('contacto') ? 'active' : '' }}">
                Contacto
            </a>

        </nav>

    </header>


    <!-- CONTENIDO DE CADA PÁGINA -->

    <main>

        @yield('content')

    </main>


    <!-- PIE DE PÁGINA -->

    <footer class="site-footer">

        <p>
            Isabella Bruni
            <span>·</span>
            Portfolio personal
            <span>·</span>
            2026
        </p>

        <a href="{{ route('inicio') }}">
            Volver al inicio ↑
        </a>

    </footer>

</body>

</html>