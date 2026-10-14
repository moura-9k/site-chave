<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class funcionario extends Model
{
    protected $table = 'funcionarios' ;
    protected $primaryKey = 'id_funcionario';
    protected $fillable = [
        'nome',
        'email',
        'senha',
        'cpf',
        'data_nascimento',
        'cargo',
        'user_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function emprestimos()
    {
        return $this->hasMany(emprestimo::class, 'id_funcionario', 'id_funcionario');
    }
}
