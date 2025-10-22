<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$dato = DB::table('vw_gen_pago_estado_por_usuario')
    ->where('id_usuario', '=', Auth::user()->id_usuario)
    ->first();

?>

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Pagos</h2>
    </div>

    <?php

    if (!empty($dato)) {
        if ($dato->estado != 'SIN DATOS') {
    ?>
            <div class="text-center">
                <h2 style="font-weight: bold; color: <?php echo $dato->estado == 'SOLVENTE' ? 'green' : 'red' ?>;"> <?php echo $dato->estado ?> </h2>
            </div>
    <?php
        }
    }
    ?>

    <pago-component :crear-permiso="<?php echo app('auth')->user()->can('pagos-crear') ? 'true' : 'false'  ?>" :editar-permiso="<?php echo app('auth')->user()->can('pagos-editar') ? 'true' : 'false'  ?>" :eliminar-permiso="<?php echo app('auth')->user()->can('pagos-eliminar') ? 'true' : 'false'  ?>" />

</div>






@endsection