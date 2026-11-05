<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUserTracking;

class Item extends Model
{
    use HasFactory, HasUserTracking;

    protected $fillable = [
        'name',
        'criteria_id',
        'sku',
        'unit_id',
        'stock',
    ];

    // Relasi ke Kriteria
    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    // Relasi ke Satuan
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}