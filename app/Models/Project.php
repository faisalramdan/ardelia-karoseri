<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, HasUserTracking;

    protected $table = 'projects';

    /**
     * Daftar Jenis Project.
     */
    public const PROJECT_TYPES = [
        'production' => 'Produksi',
        'service' => 'Service',
        'internal_service' => 'Service Internal',
    ];

    protected $fillable = [
        'project_code',
        'project_type',
        'project_name',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /**
     * Menampilkan label Jenis Project.
     */
    public function getProjectTypeLabelAttribute(): string
    {
        return self::PROJECT_TYPES[$this->project_type] ?? '-';
    }

    /**
     * Scope untuk Project aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    /**
     * Scope untuk Project tidak aktif.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', false);
    }

    /**
     * Scope berdasarkan Jenis Project.
     */
    public function scopeByType(
        Builder $query,
        string $type
    ): Builder {
        return $query->where('project_type', $type);
    }

    // ==========================================
// RELATIONSHIP JOB ORDER
// ==========================================

    public function jobOrders(): HasMany
    {
        return $this->hasMany(
            JobOrder::class,
            'project_id'
        );
    }
}