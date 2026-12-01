<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maquinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laboratorio_id')->constrained('laboratorios')->cascadeOnDelete();
            $table->string('identificacao', 50);
            $table->string('processador', 100)->default('Intel Core i5');
            $table->string('placa_video', 100)->default('NVIDIA RTX 3050');
            $table->string('memoria_ram', 50)->default('16GB');
            $table->string('status', 30)->default('disponivel');
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->unique(['laboratorio_id', 'identificacao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maquinas');
    }
};
