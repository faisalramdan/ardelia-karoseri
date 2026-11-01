<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'BATANG',
            'SET',
            'LEMBAR',
            'PCS',
            '6 METER',
            'METER',
            'TABUNG',
            'LITER',
            'GALON',
            'KALENG',
            'KALENG/LITER',
            'GULUNG',
            'CM',
            'KG',
            'ROLL',
            '1 SET (ISI 2)',
            'ONS',
            'BUAH',
        ];

        foreach ($units as $unit) {
            DB::table('units')->updateOrInsert(
                ['name' => $unit],
                ['name' => $unit]
            );
        }
    }
}