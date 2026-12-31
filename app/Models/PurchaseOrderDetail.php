<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    public function item() { return $this->belongsTo(Item::class); }
}
