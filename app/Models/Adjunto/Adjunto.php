<?php

namespace App\Models\Adjunto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjunto extends Model
{
    use HasFactory;

    protected $table = "cat_adjunto";
    protected $primaryKey = 'id_cat_adjunto';


    protected $fillable = [
        'id_usuario_reg',
        'id_usuario_edit',
        'file_mimetype',
        'file_filename',
        'route',
        'created_at',
        'updated_at'
    ];
}
