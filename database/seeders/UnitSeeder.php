<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // INI YANG KURANG SEBELUMNYA

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'BATANG'],
            ['name' => 'SET'],
            ['name' => 'LEMBAR'],
            ['name' => 'PCS'],
            ['name' => '6 METER'],
            ['name' => 'METER'],
            ['name' => 'TABUNG'],
            ['name' => 'LITER'],
            ['name' => 'GALON'],
            ['name' => 'KALENG'],
            ['name' => 'KALENG/LITER'],
            ['name' => 'GULUNG'],
            ['name' => 'CM'],
            ['name' => 'KG'],
            ['name' => 'ROLL'],
            ['name' => '1 SET (ISI 2)'],
            ['name' => 'ONS'],
            ['name' => 'BUAH'],
        ];

        // Memasukkan data ke dalam tabel units
        DB::table('units')->insert($units);
    }
}
