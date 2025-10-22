<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Estilos CSS personalizados para el correo */
        /* Agrega aquí tu diseño personalizado */
    </style>
</head>

<body>

    <h1>Fecha Incidencia: {{ $fecha }}</h1>
    <h1>Asunto: {{ $asunto }}</h1>
    <h2>Descripción: {{ $descripcion }}</h2>
    <br>
    <br>
    <h1>Fecha Cierre: {{ $fecha_cierre }}</h1>
    <h1>Comentario de Cierre: {{ $comentario }}</h1>

</body>

</html>