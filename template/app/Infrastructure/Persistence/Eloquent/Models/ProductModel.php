<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent (Infraestructura).
 *
 * Importante: este modelo NO se usa en el dominio.
 */
final class ProductModel extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category',
    ];

    // Para money/decimals, Laravel devuelve string si usas decimal en la DB.
    protected $casts = [
        'price' => 'string',
        'stock' => 'integer',
    ];
}


