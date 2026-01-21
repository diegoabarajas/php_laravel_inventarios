<?php

namespace App\Domain\Imports;

/**
 * Entidad de dominio para rastrear una importación masiva.
 */
final class ImportBatch
{
    public function __construct(
        public readonly string $id, // UUID
        public readonly string $type, // 'products'
        public readonly string $status, // 'queued'|'processing'|'completed'|'failed'
        public readonly ?string $reason,
        public readonly ?string $filePath, // ruta en storage (entrada)
        public readonly ?string $resultPath, // ruta en storage (salida, para export)
        public readonly ?int $totalRows,
        public readonly ?int $processedRows,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
    ) {}
}


