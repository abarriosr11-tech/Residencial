@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Visitantes</h2>
    </div>
   
    <visitante-component    :crear-permiso="<?php echo app('auth')->user()->can('visitantes-crear') ? 'true' : 'false'  ?>" 
                            :editar-permiso="<?php echo app('auth')->user()->can('visitantes-editar') ? 'true' : 'false'  ?>" 
                            :generar-codigo-permiso="<?php echo app('auth')->user()->can('visitantes-generar-codigo') ? 'true' : 'false'  ?>" />

</div>





@endsection