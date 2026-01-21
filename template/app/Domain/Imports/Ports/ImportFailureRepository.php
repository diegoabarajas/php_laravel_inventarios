<?php

namespace App\Domain\Imports\Ports;

use App\Domain\Imports\ImportFailure;

interface ImportFailureRepository
{
    public function log(ImportFailure $failure): void;

    /**
     * @return ImportFailure[]
     */
    public function listByBatch(string $batchId, int $limit = 100): array;
}


