<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('pendente')->after('email');
            $table->string('status_usuario', 30)->nullable()->default('ativo')->change();
        });

        // Migra registros antigos caso existam
        DB::table('users')->where('status_usuario', 'professor')->update(['role' => 'admin']);
        DB::table('users')->where('status_usuario', 'aluno')->update(['role' => 'aluno']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
