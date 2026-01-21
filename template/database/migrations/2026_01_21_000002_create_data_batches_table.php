<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Ejemplos: products_import, products_export
            $table->string('type', 50);

            // queued|processing|completed|failed
            $table->string('status', 20);

            // Motivo en caso de fallo
            $table->string('reason')->nullable();

            // Entrada (import)
            $table->string('file_path')->nullable();

            // Salida (export)
            $table->string('result_path')->nullable();

            // Progreso (opcional)
            $table->unsignedInteger('total_rows')->nullable();
            $table->unsignedInteger('processed_rows')->nullable();

            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_batches');
    }
};


