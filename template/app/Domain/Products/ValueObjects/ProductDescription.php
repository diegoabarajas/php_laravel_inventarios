<?php

namespace App\Domain\Products\ValueObjects;

/**
 * Value Object: descripción.
 *
 * Acepta vacío, pero limita tamaño para evitar abusos.
 */
final class ProductDescription
{
    public function __construct(public readonly string $value)
    {
        if (mb_strlen($value) > 2000) {
            throw new \InvalidArgumentException('La descripción no puede exceder 2000 caracteres.');
        }
    }
}


