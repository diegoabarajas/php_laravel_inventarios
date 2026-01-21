<?php

namespace App\Domain\Products\ValueObjects;

/**
 * Value Object: stock.
 */
final class ProductStock
{
    public function __construct(public readonly int $value)
    {
        if ($value < 0) {
            throw new \InvalidArgumentException('El stock no puede ser negativo.');
        }
    }
}


