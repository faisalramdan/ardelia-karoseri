<?php

namespace App\Models;

use App\Models\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerContact extends Model
{
    use HasUserTracking;

    // ==========================================
    // TABLE
    // ==========================================

    protected $table = 'customer_contacts';

    // ==========================================
    // FILLABLE
    // ==========================================

    protected $fillable = [

        'customer_id',

        'contact_name',

        'position',

        'phone',

        'created_by',

        'updated_by',

    ];

    // ==========================================
    // RELATIONSHIP CUSTOMER
    // ==========================================

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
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
}
