<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class emprestimo extends Model
{
    protected $table = 'emprestimos';
    protected $primaryKey = 'id_emprestimo';
    protected $fillable = [
        'id_funcionario',
        'id_chave',
        'data_retirada',
        'hora_retirada',
        'data_devolucao',
        'hora_devolucao',
        'status',
    ];

    public function funcionario()
    {
        return $this->belongsTo(funcionario::class, 'id_funcionario', 'id_funcionario');
    }

    public function chave()
    {
        return $this->belongsTo(chaves::class, 'id_chave', 'id_chave');
    }
}
