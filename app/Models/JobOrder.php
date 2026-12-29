<?php

namespace App\Models;

use App\Models\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobOrder extends Model
{
    use HasFactory, HasUserTracking;

    protected $table = 'job_orders';

    // ==========================================
    // KONSTANTA STATUS
    // ==========================================

    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    // ==========================================
    // FILLABLE
    // ==========================================

    protected $fillable = [

        // Informasi Job Order
        'job_order_number',
        'job_order_date',
        'project_type',
        'customer_id',
        'order_number',
        'sales_name',
        'request_date',

        // Informasi Kendaraan
        'vehicle_brand',
        'vehicle_type',
        'vehicle_year',
        'plate_number',
        'chassis_number',
        'engine_number',
        'unit_arrival_date',
        'target_completion_date',

        // Informasi Pengerjaan
        'project_id',
        'pic_id',
        'project_price',
        'specification',

        // Status
        'status',

        // Penyelesaian
        'completion_date',
        'completion_notes',
        'completed_by',
        'completed_at',

        // Pembatalan
        'cancellation_reason',
        'cancelled_by',
        'cancelled_at',

        // User Tracking
        'created_by',
        'updated_by',

        'consumer_name',
        'ppn_status',
        'karoseri_price',
        'price_difference',
        'job_description',
    ];

    protected $attributes = [
        'status' => self::STATUS_ACTIVE,
    ];

    // ==========================================
    // CASTS
    // ==========================================

    protected function casts(): array
    {
        return [
            'job_order_date' => 'date',
            'request_date' => 'date',
            'vehicle_year' => 'integer',
            'unit_arrival_date' => 'date',
            'target_completion_date' => 'date',
            'project_price' => 'decimal:2',
            'completion_date' => 'date',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            // tambahkan ke casts()
            'karoseri_price' => 'decimal:2',
            'price_difference' => 'decimal:2',

        ];
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(Pic::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(JobOrderDocument::class);
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? '-';
    }

    public function getProjectTypeLabelAttribute(): string
    {
        return Project::PROJECT_TYPES[$this->project_type] ?? '-';
    }

    public function getVehicleNameAttribute(): string
    {
        return trim(
            $this->vehicle_brand . ' ' . ($this->vehicle_type ?? '')
        );
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format(
            (float) $this->project_price,
            0,
            ',',
            '.'
        );
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE =>
                'bg-success-subtle text-success',

            self::STATUS_COMPLETED =>
                'bg-info-subtle text-info',

            self::STATUS_CANCELLED =>
                'bg-danger-subtle text-danger',

            default =>
                'bg-secondary-subtle text-secondary',
        };
    }

    // ==========================================
    // QUERY SCOPES
    // ==========================================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeByType(
        Builder $query,
        string $type
    ): Builder {
        return $query->where('project_type', $type);
    }

    // ==========================================
    // STATUS HELPERS
    // ==========================================

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function isLocked(): bool
    {
        return !$this->isActive();
    }

    public function isInternalService(): bool
    {
        return $this->project_type === 'internal_service';
    }

    // accessor
    public function getPpnStatusLabelAttribute(): string
    {
        return Customer::PPN_STATUSES[$this->ppn_status] ?? 'Belum Ditentukan';
    }
}
