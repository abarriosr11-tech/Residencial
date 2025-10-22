<?php

namespace App\Models\VisitanteCodigo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitanteCodigo extends Model
{
    use HasFactory;

    protected $table = "gen_codigo_visitante";
    protected $primaryKey = 'id_codigo_visitante';


    protected $fillable = [
        'id_visitante',
        'id_usuario_reg',
        'id_usuario_edit',
        'fecha_visita',
        'fecha_entrada',
        'fecha_salida',
        'fecha_limite', 
        'codigo',
        'cantidad_personas',
        'comentario',
        'estado',
        'created_at',
        'updated_at'
    ];
}
