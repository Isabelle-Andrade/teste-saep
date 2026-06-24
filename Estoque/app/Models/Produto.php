<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Estoque;

class Produto extends Model
{
    protected $fillable = [
        'id_produto',
        'tipo_produto',
        'peso',
        'textura',
        'cor',
    ];
}
