<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\JobOrder;
use App\Models\JobOrderDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseOrder;
use App\Models\PermintaanPembelian;

class ActivityLogObserver
{
    // ==========================================
    // CREATED
    // ==========================================

    public function created(Model $model): void
    {
        $description = $model instanceof JobOrderDocument
            ? 'Document Uploaded'
            : 'Created';

        $this->writeLog($model, $description, [
            'new' => $model->getAttributes(),
        ]);
    }

    // ==========================================
    // UPDATED
    // ==========================================


    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        // Abaikan perubahan timestamp.
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $original = [];

        foreach (array_keys($changes) as $key) {
            $original[$key] = $model->getRawOriginal($key);
        }

        $description = 'Updated';

        // ==========================================
        // KHUSUS JOB ORDER
        // ==========================================

        if ($model instanceof JobOrder) {

            if (array_key_exists('status', $changes)) {

                $description = match ($changes['status']) {

                    JobOrder::STATUS_COMPLETED => 'Completed',

                    JobOrder::STATUS_CANCELLED => 'Cancelled',

                    default => 'Status Updated',

                };

            } elseif (array_key_exists('project_price', $changes)) {

                $description = 'Price Updated';

            }

        }

        // ==========================================
        // KHUSUS PURCHASE ORDER
        // ==========================================

        if ($model instanceof PurchaseOrder) {

            if (array_key_exists('status', $changes)) {

                $description = match ($changes['status']) {

                    'approved' => 'Purchase Order Approved',

                    'rejected' => 'Purchase Order Rejected',

                    'cancelled' => 'Purchase Order Cancelled',

                    'completed' => 'Purchase Order Completed',

                    default => 'Purchase Order Status Updated',

                };

            }

        }

        // ==========================================
        // KHUSUS DOKUMEN JOB ORDER
        // ==========================================

        if ($model instanceof JobOrderDocument) {

            $description = 'Document Updated';

        }
        if ($model instanceof PermintaanPembelian) {
            if (array_key_exists('status', $changes)) {
                $description = match ($changes['status']) {
                    'approved' => 'Permintaan Pembelian Approved',
                    'rejected' => 'Permintaan Pembelian Rejected',
                    'selesai' => 'Permintaan Pembelian Selesai',
                    default => 'Permintaan Pembelian Status Updated',
                };
            }
        }

        $this->writeLog($model, $description, [

            'old' => $original,

            'new' => $changes,

        ]);
    }


    // ==========================================
    // DELETED
    // ==========================================

    public function deleted(Model $model): void
    {
        $description = $model instanceof JobOrderDocument
            ? 'Document Deleted'
            : 'Deleted';

        $this->writeLog($model, $description, [

            'old' => $model->getAttributes(),

        ]);
    }

    // ==========================================
    // PROTEKSI DATA SENSITIF
    // ==========================================

    private function sanitizeProperties(
        Model $model,
        array $properties
    ): array {

        foreach (['old', 'new'] as $section) {

            if (!isset($properties[$section])) {
                continue;
            }

            /// ==========================================
// PROTEKSI DATA JOB ORDER
// ==========================================

            if ($model instanceof JobOrder) {

                // Abaikan atribut Konsumen yang sudah tidak digunakan.
                unset($properties[$section]['consumer_id']);

                // Proteksi Harga Project.
                if (
                    array_key_exists(
                        'project_price',
                        $properties[$section]
                    )
                ) {

                    $properties[$section]['project_price'] =
                        '[Restricted]';

                }

            }

            // ==========================================
            // PROTEKSI DOKUMEN JOB ORDER
            // ==========================================

            if ($model instanceof JobOrderDocument) {

                $allowedFields = [

                    'id',
                    'job_order_id',
                    'created_by',
                    'updated_by',
                    'created_at',

                ];

                $properties[$section] = array_intersect_key(

                    $properties[$section],

                    array_flip($allowedFields)

                );

            }

        }

        return $properties;
    }

    // ==========================================
    // WRITE ACTIVITY LOG
    // ==========================================

    private function writeLog(
        Model $model,
        string $description,
        array $properties
    ): void {

        // Hindari pencatatan ActivityLog itu sendiri.

        if ($model instanceof ActivityLog) {
            return;
        }

        // ==========================================
        // NAMA MODUL
        // ==========================================

        $logName = match (true) {
            $model instanceof PermintaanPembelian => 'Permintaan Pembelian',
            $model instanceof PurchaseOrder => 'Purchase Order',
            default => class_basename($model),
        };

        // ==========================================
        // REFERENSI JOB ORDER
        // ==========================================

        if ($model instanceof JobOrder) {

            $properties['job_order_id'] = $model->getKey();

            $properties['job_order_number'] =
                $model->job_order_number;

        }

        if ($model instanceof JobOrderDocument) {

            // Gabungkan aktivitas dokumen
            // ke dalam modul JobOrder.

            $logName = 'JobOrder';

            $properties['job_order_id'] =
                $model->job_order_id;

            $properties['document_id'] =
                $model->getKey();

        }

        // ==========================================
        // SANITASI DATA
        // ==========================================

        $properties = $this->sanitizeProperties(

            $model,

            $properties

        );

        // ==========================================
        // SIMPAN ACTIVITY LOG
        // ==========================================

        ActivityLog::create([

            'user_id' => Auth::id(),

            'log_name' => $logName,

            'description' => $description,

            'subject_type' => get_class($model),

            'subject_id' => $model->getKey(),

            'properties' => $properties,

            'ip_address' => request()->ip(),

            'user_agent' => request()->userAgent(),

        ]);
    }
}
