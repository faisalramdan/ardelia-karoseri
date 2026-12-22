<?php

namespace App\Services;

use App\Models\JobOrderSequence;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use LogicException;

class JobOrderNumberService
{
    public function generate(string $jobOrderDate): string
    {
        // Generate nomor harus berada dalam database transaction.
        if (DB::transactionLevel() === 0) {
            throw new LogicException(
                'Generate nomor Job Order harus menggunakan database transaction.'
            );
        }

        $date = Carbon::parse($jobOrderDate);

        $year = (int) $date->format('Y');
        $month = $date->format('m');

        // Membuat sequence tahun baru apabila belum tersedia.
        DB::table('job_order_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mengunci sequence agar tidak terjadi nomor duplikat.
        $sequence = JobOrderSequence::query()
            ->where('year', $year)
            ->lockForUpdate()
            ->firstOrFail();

        $nextNumber = $sequence->last_number + 1;

        $sequence->update([
            'last_number' => $nextNumber,
        ]);

        // Format: JO/YYYY/MM/0001
        return sprintf(
            'JO/%04d/%s/%s',
            $year,
            $month,
            str_pad(
                (string) $nextNumber,
                4,
                '0',
                STR_PAD_LEFT
            )
        );
    }
}
