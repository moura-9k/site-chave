<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'Operador')->update(['role' => 'Funcionário']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'Funcionário')->update(['role' => 'Operador']);
    }
};
