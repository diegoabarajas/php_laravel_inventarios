<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class ImportFailureModel extends Model
{
    protected $table = 'import_failures';

    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'row_number',
        'errors',
        'raw_row',
        'created_at',
    ];

    protected $casts = [
        'errors' => 'array',
        'raw_row' => 'array',
        'created_at' => 'datetime',
    ];
}


