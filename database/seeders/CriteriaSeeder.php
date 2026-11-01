<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criterias = [
            ['name' => 'UNP'],
            ['name' => 'HIDROLIK'],
            ['name' => 'PIPA KOTAK / HOLLOW'],
            ['name' => 'PIPA HITAM'],
            ['name' => 'PLAT'],
            ['name' => 'SIKU'],
            ['name' => 'BESI BETON'],
            ['name' => 'BAHAN BESI LAINNYA'],
            ['name' => 'PLAT STREEP'],
            ['name' => 'KENI / ELBOW'],
            ['name' => 'STROKPER'],
            ['name' => 'KAYU'],
            ['name' => 'KARET'],
            ['name' => 'GAS'],
            ['name' => 'PANTING'],
            ['name' => 'KELISTRIKAN'],
            ['name' => 'BAHAN PENUNJANG'],
            ['name' => 'ALAT KERJA'],
            ['name' => 'SEALENT'],
            ['name' => 'ENGSEL'],
            ['name' => 'TOPI CABIN'],
            ['name' => 'ACCESORIES'],
            ['name' => 'STIKER'],
            ['name' => 'ALUMUNIUM'],
            ['name' => 'INTERIOR'],
            ['name' => 'ASSET TOOLS'],
            ['name' => 'BBM'],
            ['name' => 'TERPAL'],
            ['name' => 'PAINTING'],
            ['name' => 'MAINTANCE / SERVICE'],
            ['name' => 'PIPA KOTAK'],
            ['name' => 'PERBESIAN'],
            ['name' => 'ACP']
        ];

        // Memasukkan data ke dalam tabel criterias
        DB::table('criterias')->insert($criterias);
    }
}