<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/login/estilos.css') }}">
</head>

<body class="style-log">
    <section class="h-100">
        <div class="container">
            <div class="m-0 vh-100 row justify-content-center align-items-center">
                <div class="card-wrapper">

                    <div class="card fat">
                        <div class="card-body">
                            <div class="text-center">
                                <h4 class="card-title">Iniciar sesión</h4>
                            </div>
                            <form method="POST" action="{{ route('iniciarsesion') }}" novalidate="">
                                @csrf
                                <div class="form-group">
                                    <label for="email">Correo</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>
                                <br>

                                <div class="form-group">
                                    <label for="password">Constraseña

                                    </label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" data-eye>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                </div>


                                <br>

                                <div class="form-group m-0 text-center">
                                    <button type="submit" class="btn btn-primary ">
                                        Acceder
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="footer" style="color: #ffffff">
                        Sistema Automatizado de Gestión Administrativa en Residencial &copy; <?php echo date('Y'); ?>
                    </div>
                </div>
            </div>
    </section>


</body>

</html>