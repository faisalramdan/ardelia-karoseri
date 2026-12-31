<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPembelian extends Model
{
    protected $table = 'permintaan_pembelian';
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date', 'diproses_pada' => 'datetime'];

    public const STATUS = [
        'pending' => ['Pending', 'warning'],
        'approved' => ['Approved', 'success'],
        'rejected' => ['Reject', 'danger'],
        'selesai' => ['Selesai', 'info'],
        'canceled' => ['Canceled', 'secondary'],
    ];

    public function detail()
    {
        return $this->hasMany(PermintaanPembelianDetail::class);
    }
    public function pemohon()
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }
    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    // Dipakai di form Purchase Order
    public function scopeBisaDitarikPO($q)
    {
        return $q->where('status', 'approved');
    }

    public function bisaDiedit(): bool
    {
        return in_array($this->status, ['pending', 'rejected']);
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, ['pending', 'rejected']);
    }

    public static function nomorBaru(int $tahun, int $bulan): array
    {
        $urut = (int) static::where('tahun', $tahun)->lockForUpdate()->max('urut') + 1;
        $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$bulan - 1];

        return [
            'tahun' => $tahun,
            'urut' => $urut,
            'nomor' => sprintf('%04d/ARD/PR/%s/%d', $urut, $romawi, $tahun)
        ];
    }
}
