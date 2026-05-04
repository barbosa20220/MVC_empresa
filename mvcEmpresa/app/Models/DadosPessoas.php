<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DadosPessoas extends Model
{
    protected $fillable = [
        'funcionario_id',
        'cpf',
        'rg',
        'data_nascimento',
        'cep'
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }
}

