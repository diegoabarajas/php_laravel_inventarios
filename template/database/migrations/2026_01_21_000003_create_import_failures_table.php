<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_failures', function (Blueprint $table) {
            $table->id();

            $table->uuid('batch_id');
            $table->unsignedInteger('row_number');

            // Estructura esperada:
            // errors: { "name": ["El nombre es obligatorio"], ... }
            $table->json('errors');
            $table->json('raw_row');

            $table->timestamp('created_at');

            $table->index(['batch_id', 'row_number']);

            // FK opcional: si se borra el batch, se limpia auditoría asociada.
            $table->foreign('batch_id')
                ->references('id')
                ->on('data_batches')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_failures');
    }
};


