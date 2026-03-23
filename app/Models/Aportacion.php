<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
// use Illuminate\Database\Eloquent\Model;

class Aportacion extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'aportacions';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'sector',
        'genero',
        'articulo',
        'eje_tematico',
        'tipo_solicitud',
        'texto_original',
        'propuesta',
        'archivos',
    ];
}
