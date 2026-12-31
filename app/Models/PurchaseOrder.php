<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date', 'diproses_pada' => 'datetime'];


    public const STATUS = [
        'pending' => ['Pending', 'warning'],
        'approved' => ['Approved', 'success'],
        'rejected' => ['Rejected', 'danger'],
        'cancelled' => ['Cancelled', 'secondary'],
        'completed' => ['Completed', 'primary'],
    ];


    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class);
    }
    public function permintaan()
    {
        return $this->belongsTo(PermintaanPembelian::class, 'permintaan_pembelian_id');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    // Panggil di dalam DB::transaction
    public static function nomorBaru(int $tahun, int $bulan): array
    {
        $urut = (int) static::where('tahun', $tahun)->lockForUpdate()->max('urut') + 1;
        $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$bulan - 1];

        return [
            'tahun' => $tahun,
            'urut' => $urut,
            'nomor' => sprintf('%04d/ARD/PO/%s/%d', $urut, $romawi, $tahun)
        ];
    }
}
