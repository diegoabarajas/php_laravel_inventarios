<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * Modelo para rastrear procesos largos (import/export).
 */
final class DataBatchModel extends Model
{
    use HasUuids;

    protected $table = 'data_batches';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'type',
        'status',
        'reason',
        'file_path',
        'result_path',
        'total_rows',
        'processed_rows',
    ];

    protected $casts = [
        'total_rows' => 'integer',
        'processed_rows' => 'integer',
    ];
}


