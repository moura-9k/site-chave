<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class chaves extends Model
{
    protected $table = 'chaves';
    protected $primaryKey = 'id_chave';

    protected $fillable = [
        'identificacao',
        'local',
        'numero',
        'descricao',
        'status',
    ];

    public function emprestimos()
    {
        return $this->hasMany(emprestimo::class, 'id_chave');
    }
}