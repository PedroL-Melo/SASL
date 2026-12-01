<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laboratorios', function (Blueprint $table) {
            $table->string('especificacoes_padrao', 150)
                ->default('Intel Core i5 | RTX 3050 | 16GB RAM')
                ->after('status_laboratorio');
        });
    }

    public function down(): void
    {
        Schema::table('laboratorios', function (Blueprint $table) {
            $table->dropColumn('especificacoes_padrao');
        });
    }
};
