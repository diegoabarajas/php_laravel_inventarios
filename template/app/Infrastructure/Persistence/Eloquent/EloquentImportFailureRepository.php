<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Imports\ImportFailure;
use App\Domain\Imports\Ports\ImportFailureRepository;
use App\Infrastructure\Persistence\Eloquent\Models\ImportFailureModel;

final class EloquentImportFailureRepository implements ImportFailureRepository
{
    public function log(ImportFailure $failure): void
    {
        ImportFailureModel::query()->create([
            'batch_id' => $failure->batchId,
            'row_number' => $failure->rowNumber,
            'errors' => $failure->errors,
            'raw_row' => $failure->rawRow,
            'created_at' => $failure->createdAt->format('Y-m-d H:i:s'),
        ]);
    }

    public function listByBatch(string $batchId, int $limit = 100): array
    {
        $rows = ImportFailureModel::query()
            ->where('batch_id', $batchId)
            ->orderBy('row_number')
            ->limit($limit)
            ->get();

        $out = [];
        foreach ($rows as $row) {
            $out[] = new ImportFailure(
                batchId: (string) $row->batch_id,
                rowNumber: (int) $row->row_number,
                errors: (array) $row->errors,
                rawRow: (array) $row->raw_row,
                createdAt: new \DateTimeImmutable($row->created_at),
            );
        }

        return $out;
    }
}


