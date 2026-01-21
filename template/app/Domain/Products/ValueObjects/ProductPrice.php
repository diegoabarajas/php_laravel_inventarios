<?php

namespace App\Domain\Products\ValueObjects;

/**
 * Value Object: precio.
 *
 * Se guarda como string decimal para evitar problemas de float.
 */
final class ProductPrice
{
    public function __construct(public readonly string $value)
    {
        // Validación simple: número >= 0 con hasta 2 decimales.
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $value)) {
            throw new \InvalidArgumentException('El precio debe ser numérico (máx 2 decimales).');
        }
    }
}


