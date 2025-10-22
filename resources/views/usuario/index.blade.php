@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Usuarios</h2>
    </div>

    <usuario-component  :crear-permiso="<?php echo app('auth')->user()->can('user-crear') ? 'true' : 'false'  ?>" 
                        :editar-permiso="<?php echo app('auth')->user()->can('user-editar') ? 'true' : 'false'  ?>" 
                        :cambio-pass-permiso="<?php echo app('auth')->user()->can('user-cambio-pass') ? 'true' : 'false'  ?>" />
</div>





@endsection