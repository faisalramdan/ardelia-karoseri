<?php

namespace App\Models;

use App\Models\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobOrderDocument extends Model
{
    use HasFactory, HasUserTracking;

    protected $table = 'job_order_documents';

    // ==========================================
    // KATEGORI DOKUMEN
    // ==========================================

    public const DOCUMENT_TYPES = [
        'purchase_order' => 'Surat Pemesanan / PO',
        'vehicle_photo' => 'Foto Kendaraan',
        'technical_drawing' => 'Gambar Teknik',
        'specification' => 'Spesifikasi Teknis',
        'quotation' => 'Surat Penawaran',
        'other' => 'Dokumen Lainnya',
    ];

    public const TECHNICAL_TYPES = [
        'vehicle_photo',
        'technical_drawing',
        'specification',
    ];

    // ==========================================
    // FILLABLE
    // ==========================================

    protected $fillable = [
        'job_order_id',
        'document_name',
        'document_type',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'document_type' => 'other',
    ];

    // ==========================================
    // CASTS
    // ==========================================

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function jobOrder(): BelongsTo
    {
        return $this->belongsTo(JobOrder::class);
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getDocumentTypeLabelAttribute(): string
    {
        return self::DOCUMENT_TYPES[$this->document_type] ?? '-';
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;

        if ($bytes >= 1048576) {
            return number_format(
                $bytes / 1048576,
                2,
                ',',
                '.'
            ) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format(
                $bytes / 1024,
                2,
                ',',
                '.'
            ) . ' KB';
        }

        return $bytes . ' B';
    }

    public function getFileExtensionAttribute(): string
    {
        return strtoupper(
            pathinfo(
                $this->original_name,
                PATHINFO_EXTENSION
            )
        );
    }

    // ==========================================
    // QUERY SCOPES
    // ==========================================

    public function scopeByType(
        Builder $query,
        string $type
    ): Builder {
        return $query->where('document_type', $type);
    }

    // ==========================================
    // DOCUMENT HELPERS
    // ==========================================

    public function isImage(): bool
    {
        return str_starts_with(
            (string) $this->mime_type,
            'image/'
        );
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isRestricted(): bool
    {
        return !in_array(
            $this->document_type,
            self::TECHNICAL_TYPES,
            true
        );
    }
}
