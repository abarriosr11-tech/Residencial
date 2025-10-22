<?php

namespace App\Models\Visitante;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitante extends Model
{
    use HasFactory;

    protected $table = "cat_visitante";
    protected $primaryKey = 'id_visitante';


    protected $fillable = [
        'id_usuario_reg',
        'id_usuario_edit',
        'nombre',
        'apellido',
        'no_identificacion',
        'no_placa',
        'tipo',
        'comentario',
        'created_at',
        'updated_at'
    ];
    
}
