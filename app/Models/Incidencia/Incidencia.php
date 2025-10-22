<?php

namespace App\Models\Incidencia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model
{
    use HasFactory;

    protected $table = "gen_incidencia";
    protected $primaryKey = 'id_incidencia';


    protected $fillable = [
        'id_cat_adjunto',
        'id_usuario_reg',
        'id_usuario_edit',
        'fecha',
        'asunto',
        'descripcion',
        'estado',
        'comentario',
        'fecha_cierre',
        'created_at',
        'updated_at'
    ];
}
