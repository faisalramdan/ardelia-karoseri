<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOrderSequence extends Model
{
    protected $table = 'job_order_sequences';

    protected $primaryKey = 'year';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'year',
        'last_number',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'last_number' => 'integer',
        ];
    }
}
