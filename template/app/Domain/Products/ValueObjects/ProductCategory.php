<?php

namespace App\Domain\Products\ValueObjects;

/**
 * Value Object: categoría.
 */
final class ProductCategory
{
    public function __construct(public readonly string $value)
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new \InvalidArgumentException('La categoría no puede estar vacía.');
        }
        if (mb_strlen($trimmed) > 100) {
            throw new \InvalidArgumentException('La categoría no puede exceder 100 caracteres.');
        }
    }
}


