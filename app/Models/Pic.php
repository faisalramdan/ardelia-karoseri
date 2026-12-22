<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pic extends Model
{
    use HasFactory, HasUserTracking;

    protected $table = 'pics';

    protected $fillable = [
        'pic_code',
        'pic_name',
        'phone',
        'email',
        'address',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * User yang membuat data PIC.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User yang terakhir mengubah data PIC.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Filter PIC aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Filter PIC nonaktif.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    // ==========================================
// RELATIONSHIP JOB ORDER
// ==========================================

    public function jobOrders(): HasMany
    {
        return $this->hasMany(
            JobOrder::class,
            'pic_id'
        );
    }
}