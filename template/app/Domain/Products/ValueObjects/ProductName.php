<?php

namespace App\Domain\Products\ValueObjects;

/**
 * Value Object: nombre de producto.
 *
 * Mantiene reglas simples del dominio (no vacío, longitud).
 */
final class ProductName
{
    public function __construct(public readonly string $value)
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new \InvalidArgumentException('El nombre no puede estar vacío.');
        }
        if (mb_strlen($trimmed) > 255) {
            throw new \InvalidArgumentException('El nombre no puede exceder 255 caracteres.');
        }
    }
}


