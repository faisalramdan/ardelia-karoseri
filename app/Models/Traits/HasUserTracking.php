<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait HasUserTracking
{
    protected static function bootHasUserTracking(): void
    {
        // Saat data pertama kali dibuat
        static::creating(function (Model $model) {
            if (Auth::check()) {
                $model->created_by ??= Auth::id();
                $model->updated_by ??= Auth::id();
            }
        });

        // Saat data diperbarui
        static::updating(function (Model $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    // User yang membuat data
    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'created_by'
        );
    }

    // User yang terakhir mengubah data
    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'updated_by'
        );
    }
}