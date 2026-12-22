<?php

namespace App\Services;

use App\Models\Customer;

class CustomerNumberService
{
    // ==========================================
    // CUSTOMER NUMBER CONFIGURATION
    // ==========================================

    public const PREFIX = 'CST';

    public const MIN_DIGITS = 3;

    // ==========================================
    // GET LAST CUSTOMER NUMBER
    // ==========================================

    private function getLastNumber(): int
    {
        $lastNumber = Customer::query()

            ->whereRaw(
                "customer_code REGEXP '^CST-[0-9]+$'"
            )

            ->selectRaw(
                'MAX(CAST(SUBSTRING(customer_code, 5) AS UNSIGNED)) AS last_number'
            )

            ->value('last_number');

        return (int) $lastNumber;
    }

    // ==========================================
    // FORMAT CUSTOMER NUMBER
    // ==========================================

    private function formatNumber(int $number): string
    {
        return self::PREFIX . '-' . str_pad(
            (string) $number,
            self::MIN_DIGITS,
            '0',
            STR_PAD_LEFT
        );
    }

    // ==========================================
    // PREVIEW CUSTOMER CODE
    // ==========================================

    public function preview(): string
    {
        return $this->formatNumber(
            $this->getLastNumber() + 1
        );
    }

    // ==========================================
    // GENERATE CUSTOMER CODE
    // ==========================================

    public function generate(): string
    {
        return $this->formatNumber(
            $this->getLastNumber() + 1
        );
    }
}
