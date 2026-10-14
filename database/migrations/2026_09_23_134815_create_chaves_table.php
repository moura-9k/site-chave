<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chaves', function (Blueprint $table) {
            $table->id('id_chave');
            $table->integer('numero')->unique();
            $table->string('descricao', 100)->nullable();
            $table->enum('status', ['Disponível', 'Em uso'])
                  ->default('Disponível');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chaves');
    }
};