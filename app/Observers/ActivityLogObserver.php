<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    /**
     * Mencatat data baru.
     */
    public function created(Model $model): void
    {
        $this->writeLog($model, 'Created', [
            'new' => $model->getAttributes(),
        ]);
    }

    /**
     * Mencatat perubahan data.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        // Hapus updated_at agar tidak memenuhi log
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $original = [];

        foreach (array_keys($changes) as $key) {
            $original[$key] = $model->getRawOriginal($key);
        }

        $this->writeLog($model, 'Updated', [
            'old' => $original,
            'new' => $changes,
        ]);
    }

    /**
     * Mencatat penghapusan data.
     */
    public function deleted(Model $model): void
    {
        $this->writeLog($model, 'Deleted', [
            'old' => $model->getAttributes(),
        ]);
    }

    /**
     * Menyimpan Activity Log ke database.
     */
    private function writeLog(
        Model $model,
        string $description,
        array $properties
    ): void {
        // Hindari mencatat ActivityLog itu sendiri
        if ($model instanceof ActivityLog) {
            return;
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'log_name' => class_basename($model),
            'description' => $description,
            'subject_type' => get_class($model),
            'subject_id' => $model->getKey(),
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}