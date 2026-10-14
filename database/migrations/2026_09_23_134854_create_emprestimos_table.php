<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id('id_emprestimo');

            $table->foreignId('id_funcionario')
                ->constrained('funcionarios', 'id_funcionario')
                ->cascadeOnDelete();

            $table->foreignId('id_chave')
                ->constrained('chaves', 'id_chave')
                ->cascadeOnDelete();

            $table->date('data_retirada');
            $table->time('hora_retirada');

            $table->date('data_devolucao')->nullable();
            $table->time('hora_devolucao')->nullable();

            $table->enum('status', ['Em uso', 'Devolvida'])
                  ->default('Em uso');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};