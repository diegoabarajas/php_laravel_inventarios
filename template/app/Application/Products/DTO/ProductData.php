<?php

namespace App\Application\Products\DTO;

/**
 * DTO de entrada/salida para casos de uso.
 *
 * Evita que Controllers pasen Request/Eloquent hacia el dominio.
 */
final class ProductData
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $price,
        public readonly int $stock,
        public readonly string $category,
    ) {}
}


