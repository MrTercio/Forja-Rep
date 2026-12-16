<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0f0d">
    <title>@yield('title', 'Forja Rep') · Forja Rep</title>
    <meta name="description" content="Entrena a tu ritmo, registra tu progreso y sube de nivel en Forja Rep.">
    <link rel="stylesheet" href="{{ asset('css/gymverse.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="Forja Rep, inicio">
                <span class="brand-mark">F</span><span>Forja<span class="brand-light"> Rep</span></span>
            </a>
            <nav class="main-nav" aria-label="Navegación principal">
                <a href="{{ route('routines.index') }}">Rutinas</a>
                <a href="{{ route('rankings') }}">Rankings</a>
                @auth
                    <a href="{{ route('dashboard') }}">Mi progreso</a>
                    <a href="{{ route('workouts.index') }}">Historial</a>
                    @can('manage-exercises')<a href="{{ route('admin.exercises.index') }}">Administración</a>@endcan
                    <form method="POST" action="{{ route('logout') }}" class="nav-form">
                        @csrf
                        <button class="nav-link" type="submit">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a class="button button-small" href="{{ route('register') }}">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="contenido">
        @if (session('status'))
            <div class="container"><p class="notice" role="status">{{ session('status') }}</p></div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="brand brand-footer" href="{{ route('home') }}"><span class="brand-mark">F</span><span>Forja<span class="brand-light"> Rep</span></span></a>
            <p>Un entrenamiento cada vez.</p>
        </div>
    </footer>
</body>
</html>