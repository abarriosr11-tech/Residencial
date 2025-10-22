<?php

namespace App\Models\Residente;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Residente extends Model
{
    use HasFactory;

    protected $table = "cat_residente";
    protected $primaryKey = 'id_residente';


    protected $fillable = [
        'id_usuario',
        'id_usuario_reg',
        'id_usuario_edit',
        'nombre',
        'apellido',
        'telefono',
        'no_identificacion',
        'tiene_vehiculo',
        'cantidad_vehiculo',
        'tiene_motocicleta',
        'cantidad_motocicleta',
        'estado',
        'created_at',
        'updated_at'
    ];
}
