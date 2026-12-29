<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    // ==========================================
    // CUSTOMER TYPE CONSTANTS
    // ==========================================

    public const TYPE_REGULAR = 'regular';

    public const TYPE_DEALER = 'dealer';

    public const TYPE_LEASING = 'leasing';

    public const TYPE_PARTNER = 'partner';

    public const CUSTOMER_TYPES = [

        self::TYPE_REGULAR => 'Non Dealer & Non Leasing',

        self::TYPE_DEALER => 'Dealer',

        self::TYPE_LEASING => 'Leasing',

        self::TYPE_PARTNER => 'Mitra',

    ];

    // ==========================================
    // STATUS CONSTANTS
    // ==========================================

    public const STATUS_ACTIVE = 'aktif';

    public const STATUS_INACTIVE = 'tidak_aktif';

    public const STATUSES = [

        self::STATUS_ACTIVE => 'Aktif',

        self::STATUS_INACTIVE => 'Tidak Aktif',

    ];

    public const PPN_INCLUDE = 'include';
    public const PPN_EXCLUDE = 'exclude';
    public const PPN_NONE = 'non_ppn';

    // ==========================================
    // FILLABLE
    // ==========================================

    protected $fillable = [

        'customer_code',

        'customer_type',

        'customer_name',

        'email',

        'phone',

        'address',

        'notes',

        'status',

        'created_by',

        'updated_by',
        'ppn_status'

    ];

    // ==========================================
    // ACCESSOR CUSTOMER TYPE LABEL
    // ==========================================

    public function getCustomerTypeLabelAttribute(): string
    {
        return self::CUSTOMER_TYPES[$this->customer_type]
            ?? 'Belum Ditentukan';
    }

    // ==========================================
    // ACCESSOR STATUS LABEL
    // ==========================================

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]
            ?? 'Tidak Diketahui';
    }

    // ==========================================
    // SCOPE CUSTOMER AKTIF
    // ==========================================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }

    // ==========================================
    // SCOPE CUSTOMER TIDAK AKTIF
    // ==========================================

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_INACTIVE
        );
    }

    // ==========================================
    // SCOPE JENIS CUSTOMER
    // ==========================================

    public function scopeByType(
        Builder $query,
        string $type
    ): Builder {

        return $query->where(
            'customer_type',
            $type
        );
    }

    // ==========================================
    // CHECK STATUS CUSTOMER
    // ==========================================

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    // ==========================================
    // RELATIONSHIP CREATED BY
    // ==========================================

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // ==========================================
    // RELATIONSHIP UPDATED BY
    // ==========================================

    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    // ==========================================
    // RELATIONSHIP CUSTOMER CONTACTS
    // ==========================================

    public function contacts(): HasMany
    {
        return $this->hasMany(
            CustomerContact::class,
            'customer_id'
        );
    }

    // ==========================================
    // RELATIONSHIP JOB ORDER
    // ==========================================

    public function jobOrders(): HasMany
    {
        return $this->hasMany(
            JobOrder::class,
            'customer_id'
        );
    }
    public const PPN_STATUSES = [
        self::PPN_INCLUDE => 'Include',
        self::PPN_EXCLUDE => 'Exclude',
        self::PPN_NONE => 'Non PPN',
    ];
    public function getPpnStatusLabelAttribute(): string
    {
        return self::PPN_STATUSES[$this->ppn_status] ?? 'Belum Ditentukan';
    }
}
