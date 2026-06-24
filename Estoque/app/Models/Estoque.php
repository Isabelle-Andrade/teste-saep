<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produto;

class Estoque extends Model
{
    protected $fillable = [
        'id_estoque',
        'unidade_medida',
        'aplicacao',
        'quantidade',
    ];

    public function Produto()
    {
        return $this->belongsTo(Produto::class);
    }

}
