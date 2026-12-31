<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPembelianDetail extends Model
{
    protected $table = 'permintaan_pembelian_detail';
    protected $guarded = [];
    public $timestamps = false;

    public function item() { return $this->belongsTo(Item::class); }
}
