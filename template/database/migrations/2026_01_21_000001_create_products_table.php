<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Campos del producto (según enunciado)
            $table->string('name');
            $table->text('description')->default(''); // permitimos vacío
            $table->decimal('price', 12, 2); // 9999999999.99
            $table->unsignedInteger('stock');
            $table->string('category', 100);

            $table->timestamps();

            // Índices útiles para listados y filtros futuros
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};


