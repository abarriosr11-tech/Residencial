@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center">
        <h2 style="font-weight: bold;">Residentes</h2>
    </div>
   
    <residente-component    :editar-permiso="<?php echo app('auth')->user()->can('residente-editar') ? 'true' : 'false'  ?>"  />
</div>





@endsection