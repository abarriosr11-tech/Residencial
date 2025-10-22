@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Visitantes</h2>
    </div>

    <ver-visitante-component :cambiar-estado-permiso="<?php echo app('auth')->user()->can('ver-visitantes-cambiar-estado') ? 'true' : 'false'  ?>"  />

</div>





@endsection