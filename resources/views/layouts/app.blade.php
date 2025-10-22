<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SAGAR</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/estilos.css') }}" />

    <style>
        .nav-link.active {
            font-weight: bold !important;
            text-decoration: underline;
            /* Subrayado rojo */
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light  shadow-sm nav-per">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    SAGAR
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto text-center nav-per-ul">
                        <!-- Authentication Links -->
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else

                        @can('pagos-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'pagos'  ? 'nav-link active' : 'nav-link' }}" href="{{url('pagos')}}">Pagos</a>
                        </li>
                        @endcan

                        @can('visitantes-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'visitantes'  ? 'nav-link active' : 'nav-link' }}" href="{{url('visitantes')}}">Visitantes</a>
                        </li>
                        @endcan

                        @can('ver-visitantes-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'vervisitantes'  ? 'nav-link active' : 'nav-link' }}" href="{{url('vervisitantes')}}">Ver Visitantes</a>
                        </li>
                        @endcan

                        @can('residente-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'residentes'  ? 'nav-link active' : 'nav-link' }}" href="{{url('residentes')}}">Residente</a>
                        </li>
                        @endcan

                        @can('incidencias-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'incidencias'  ? 'nav-link active' : 'nav-link' }}" href="{{url('incidencias')}}">Incidencias</a>
                        </li>
                        @endcan

                        @can('usuario-acceso')
                        <li class="nav-item">
                            <a class="{{ Request::path() === 'usuarios'  ? 'nav-link active' : 'nav-link' }}" href="{{url('usuarios')}}">Usuarios</a>
                        </li>
                        @endcan

                        <li class="nav-item">
                            <a class="nav-link" href="#"> {{ Auth::user()->username }}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                Cerrar sesión
                                <i class="fa-solid fa-arrow-right-from-bracket"></i></a>


                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>

                        <!--  <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->nombre }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div> -->
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>







    <script src="{{ asset('assets/js/sweetalert2@11.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.7.0.min.js') }}"></script>
</body>

</html>