<?php

namespace App\Domain\Imports;

/**
 * Registro de error de validación por fila durante importación.
 */
final class ImportFailure
{
    /**
     * @param array<string, string[]> $errors
     * @param array<string, mixed> $rawRow
     */
    public function __construct(
        public readonly string $batchId,
        public readonly int $rowNumber,
        public readonly array $errors,
        public readonly array $rawRow,
        public readonly \DateTimeImmutable $createdAt,
    ) {}
}


