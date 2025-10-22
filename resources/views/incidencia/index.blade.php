@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Incidencia</h2>
    </div>

    <incidencia-component   :crear-permiso="<?php echo app('auth')->user()->can('incidencias-crear') ? 'true' : 'false'  ?>" 
                            :editar-permiso="<?php echo app('auth')->user()->can('incidencias-editar') ? 'true' : 'false'  ?>" 
                            :cambio-estado-permiso="<?php echo app('auth')->user()->can('incidencias-cambio-estado') ? 'true' : 'false'  ?>"/>
</div>





@endsection