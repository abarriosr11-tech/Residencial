<?php

namespace App\Models\Pago;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = "gen_pago";
    protected $primaryKey = 'id_pago';


    protected $fillable = [
        'id_usuario',
        'id_usuario_reg',
        'id_usuario_edit',
        'fecha_pago',
        'fecha_inicio',
        'fecha_final',
        'no_recibo',
        'precio',
        'comentario',
        'created_at',
        'updated_at'
    ];

}
