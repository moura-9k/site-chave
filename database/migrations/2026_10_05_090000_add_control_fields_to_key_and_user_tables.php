<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chaves', function (Blueprint $table) {
            if (! Schema::hasColumn('chaves', 'identificacao')) {
                $table->string('identificacao', 50)->nullable()->after('id_chave');
            }

            if (! Schema::hasColumn('chaves', 'local')) {
                $table->string('local', 100)->nullable()->after('identificacao');
            }

            $table->string('status')->default('Disponível')->change();
        });

        DB::table('chaves')->orderBy('id_chave')->get()->each(function ($chave): void {
            $updates = [];

            if ($chave->identificacao === null) {
                $updates['identificacao'] = 'Chave ' . $chave->numero;
            }

            if ($chave->local === null) {
                $updates['local'] = 'Não informado';
            }

            if ($chave->status === 'Em uso') {
                $updates['status'] = 'Emprestada';
            }

            if ($updates !== []) {
                DB::table('chaves')->where('id_chave', $chave->id_chave)->update($updates);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('Operador');
            }

            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status', 20)->default('Ativo');
            }
        });
    }

    public function down(): void
    {
        DB::table('chaves')->where('status', 'Emprestada')->update(['status' => 'Em uso']);
        DB::table('chaves')->where('status', 'Manutenção')->update(['status' => 'Disponível']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status']);
        });

        Schema::table('chaves', function (Blueprint $table) {
            $table->dropColumn(['identificacao', 'local']);
            $table->enum('status', ['Disponível', 'Em uso'])->default('Disponível')->change();
        });
    }
};
