<?php

namespace App\Services;

class ItemSkuService
{
    protected array $abbreviations = [

        // Material
        'ALUMINIUM' => 'ALM',
        'ALUMINUM' => 'ALM',
        'STAINLESS' => 'SS',
        'GALVANIS' => 'GALV',
        'GALVANIZED' => 'GALV',
        'BESI' => 'BS',
        'BAJA' => 'BJ',
        'KUNINGAN' => 'KNG',
        'TEMBAGA' => 'TMB',
        'PLASTIK' => 'PLS',
        'TRIPLEK' => 'TPK',
        'PLYWOOD' => 'PLY',
        'FIBERGLASS' => 'FBG',
        'FIBER' => 'FBR',
        'HOLLOW' => 'HLW',

        // Komponen Karoseri
        'HIDROLIK' => 'HY',
        'HYDRAULIC' => 'HY',
        'ENGSEL' => 'ENG',
        'KARET' => 'KRT',
        'LAMPU' => 'LMP',
        'PINTU' => 'PNT',
        'BORDES' => 'BDS',
        'BRACKET' => 'BRK',
        'BUMPER' => 'BMP',
        'SPAKBOR' => 'SPK',
        'LANTAI' => 'LNT',
        'DINDING' => 'DND',
        'RANGKA' => 'RGK',
        'CHASSIS' => 'CHS',
        'SASIS' => 'CHS',
        'CROSSMEMBER' => 'CMB',
        'PENGUAT' => 'PGT',
        'PENYANGGA' => 'PYG',
        'PELINDUNG' => 'PLD',
        'PENUTUP' => 'PTP',
        'DUDUKAN' => 'DDK',
        'SAMBUNGAN' => 'SMB',
        'SILINDER' => 'CYL',
        'CYLINDER' => 'CYL',

        // Posisi
        'BELAKANG' => 'BLK',
        'DEPAN' => 'DPN',
        'KANAN' => 'KAN',
        'KIRI' => 'KIR',
        'ATAS' => 'ATS',
        'BAWAH' => 'BWH',
        'TENGAH' => 'TGH',
        'SAMPING' => 'SMP',
        'DALAM' => 'DLM',
        'LUAR' => 'LR',

        // Aksesori
        'INTERIOR' => 'INT',
        'EKSTERIOR' => 'EXT',
        'EXTERIOR' => 'EXT',
        'ACCESSORIES' => 'ACC',
        'AKSESORIS' => 'ACC',
        'HANDLE' => 'HND',
        'PEGANGAN' => 'PGG',
        'PENGUNCI' => 'PGC',
        'KUNCI' => 'KNC',
        'REFLEKTOR' => 'RFL',
        'REFLECTOR' => 'RFL',
        'STICKER' => 'STK',
        'STIKER' => 'STK',

        // Kelistrikan
        'KABEL' => 'KBL',
        'SAKLAR' => 'SKL',
        'SWITCH' => 'SWT',
        'CONNECTOR' => 'CON',
        'KONEKTOR' => 'CON',
        'TERMINAL' => 'TRM',
        'SEKRING' => 'SKR',
        'RELAY' => 'RLY',
        'BATTERY' => 'BATT',
        'BATERAI' => 'BATT',

        // Peralatan dan Consumable
        'GERINDA' => 'GRD',
        'AMPLAS' => 'AMP',
        'ELEKTRODA' => 'ELK',
        'SEALANT' => 'SLT',
        'SILICONE' => 'SLC',
        'SILIKON' => 'SLC',
        'THINNER' => 'THN',
        'HARDENER' => 'HDN',
        'PRIMER' => 'PRM',
        'EPOXY' => 'EPX',
        'PAINT' => 'PNTC',
        'WASHER' => 'WSH',
        'BEARING' => 'BRG',

        // Ukuran dan Bentuk
        'PANJANG' => 'PJG',
        'PENDEK' => 'PDK',
        'BESAR' => 'BSR',
        'KECIL' => 'KCL',
        'TEBAL' => 'TBL',
        'TIPIS' => 'TPS',
        'BULAT' => 'BLT',
        'KOTAK' => 'KTK',
        'PERSEGI' => 'PSG',
        'DIAMETER' => 'DIA',

        // Warna
        'HITAM' => 'HTM',
        'PUTIH' => 'PTH',
        'MERAH' => 'MRH',
        'KUNING' => 'KNG',
        'HIJAU' => 'HJU',
        'BIRU' => 'BRU',
        'SILVER' => 'SLV',
        'ORANGE' => 'ORG',

        // Istilah Umum
        'STANDARD' => 'STD',
        'STANDAR' => 'STD',
        'ORIGINAL' => 'ORI',
        'ASSEMBLY' => 'ASSY',
        'COMPLETE' => 'CPL',
        'MANUAL' => 'MNL',
        'OTOMATIS' => 'AUTO',
        'AUTOMATIC' => 'AUTO',
        'UNIVERSAL' => 'UNV',
        'HEAVY' => 'HVY',
        'DUTY' => 'DTY',

        // Material
        'ALUMUNIUM' => 'ALM',
        'GALVANIL' => 'GALV',
        'BETON' => 'BTN',
        'WERMESH' => 'WER',
        'STREEP' => 'STR',
        'SIKU' => 'SK',
        'KAYU' => 'KY',
        'MERBAU' => 'MER',
        'MAHONI' => 'MAH',
        'BORNEO' => 'BOR',
        'LEMBARAN' => 'LBR',

        // Komponen Karoseri
        'CABIN' => 'CBN',
        'TOPI' => 'TP',
        'STROK' => 'STRK',
        'GASPRING' => 'GSP',
        'ELBOW' => 'ELB',
        'PENAHAN' => 'PNH',
        'PENGAIT' => 'PGT',
        'PERISAI' => 'PRS',
        'BALON' => 'BLN',
        'LUBANG' => 'LBG',
        'KUNCIAN' => 'KCN',
        'SELOT' => 'SLT',
        'KLEM' => 'KLM',
        'CINCIN' => 'CIN',
        'HANDSGRIP' => 'HGP',
        'SPRING' => 'SPR',
        'BALANCE' => 'BAL',

        // Baut dan bahan penunjang
        'BAUD' => 'BT',
        'BAUT' => 'BT',
        'SEKRUP' => 'SKP',
        'PAYUNG' => 'PYG',
        'RIVET' => 'RVT',
        'KAWAT' => 'KWT',
        'DRAT' => 'DRT',
        'SELANG' => 'SLG',
        'KARPET' => 'KRP',
        'LAKBAN' => 'LKB',
        'SEALENT' => 'SLN',

        // Kelistrikan
        'SIKRING' => 'SKR',
        'PLAFON' => 'PLF',
        'SPIRAL' => 'SPR',
        'SOKET' => 'SKT',
        'CONTACT' => 'CTC',
        'PHASE' => 'PH',

        // Painting
        'DEMPUL' => 'DMP',
        'VERNISH' => 'VNS',
        'COMPOUND' => 'CMP',
        'METALIC' => 'MTL',
        'METALLIC' => 'MTL',
        'CUTTING' => 'CTG',
        'BLENDER' => 'BLD',
        'NOZZLE' => 'NZL',
        'HOLDER' => 'HLDR',
        'DIFFUSER' => 'DFS',
        'MESIN' => 'MSN',

        // Merek
        'DUROGLOSS' => 'DRG',
        'ALFAGLOSS' => 'AFG',
        'AUTOGLOW' => 'ATG',
        'BELKOTE' => 'BLK',
        'AQUAPROOF' => 'AQP',
        'DEXTONE' => 'DXT',
        'BANSBACH' => 'BSB',
        'MULTIPRO' => 'MTP',
        'PANASONIC' => 'PNS',
        'MITSUBISHI' => 'MTS',
        'SIKAFLEX' => 'SKF',
        'HENDERSON' => 'HDR',

        // Warna Inggris
        'BLACK' => 'HTM',
        'WHITE' => 'PTH',
        'RED' => 'MRH',
        'YELLOW' => 'KNG',
        'GREEN' => 'HJU',
        'BLUE' => 'BRU',
        'GREY' => 'GRY',
        'GRAY' => 'GRY',
        'GOLD' => 'GLD',
        'CLEAR' => 'CLR',
    ];

    protected array $phraseAbbreviations = [
        'PIPA KOTAK' => 'HLW',
        'PIPA HITAM' => 'PH',
        'PLAT HITAM' => 'EZER',
        'PLAT STREEP' => 'PS',
        'BESI BETON' => 'BS',
        'TOPI CABIN' => 'TC',
        'BAUD PAYUNG' => 'BP',
        'BAUT PAYUNG' => 'BP',
        'MATA GERINDA' => 'MG',
        'MATA BOR' => 'MB',
        'MATA POTONG' => 'MP',
        'DUMP TRUCK' => 'DUMP',
        'CONTACT TIP' => 'CT',
        'CARBON BRUSH' => 'CB',
        'CARBOND BRUSH' => 'CB',
        'SPRING BALANCE' => 'SPB',
    ];

    public function generate(string $name): string
    {
        // Normalisasi nama barang.
        $name = mb_strtoupper(trim($name), 'UTF-8');
        $name = preg_replace('/\s+/u', ' ', $name);

        if ($name === '') {
            return '';
        }

        // ==========================================
        // FORMAT KHUSUS
        // ==========================================

        // UNP
        // UNP 80 => UNP0080
        if (preg_match('/^UNP\s*(\d+)$/', $name, $matches)) {
            return 'UNP' . str_pad(
                $matches[1],
                4,
                '0',
                STR_PAD_LEFT
            );
        }

        // Hidrolik Dump Truck NON PTO
        if (
            preg_match(
                '/^(?:HIDROLIK|HYDRAULIC) DUMP TRUCK NON[\s-]*PTO$/',
                $name
            )
        ) {
            return 'HYDUMPNON';
        }

        // Hidrolik Dump Truck PTO
        if (
            preg_match(
                '/^(?:HIDROLIK|HYDRAULIC) DUMP TRUCK PTO$/',
                $name
            )
        ) {
            return 'HYDUMPPTO';
        }

        // Besi Beton
        // Besi Beton 10 => BS0010
        if (
            preg_match(
                '/^BESI BETON\s*(\d+)\s*(?:MM)?$/',
                $name,
                $matches
            )
        ) {
            return 'BS' . str_pad(
                $matches[1],
                4,
                '0',
                STR_PAD_LEFT
            );
        }

        // Plat Hitam dengan ukuran bilangan bulat
        // Plat Hitam 2 mm => EZER002
        if (
            preg_match(
                '/^PLAT HITAM\s*(\d+)\s*MM$/',
                $name,
                $matches
            )
        ) {
            return 'EZER' . str_pad(
                $matches[1],
                3,
                '0',
                STR_PAD_LEFT
            );
        }

        // Pipa Kotak / Hollow
        // Mempertahankan pemisah ukuran agar tidak ambigu.
        if (
            preg_match(
                '/^(?:PIPA KOTAK|HOLLOW)\s*(\d+(?:[.,]\d+)?)\s*[X×]\s*(\d+(?:[.,]\d+)?)\s*[X×]\s*(\d+(?:[.,]\d+)?)\s*MM$/u',
                $name,
                $matches
            )
        ) {
            return 'HLW'
                . $this->normalizeNumber($matches[1])
                . 'X'
                . $this->normalizeNumber($matches[2])
                . 'X'
                . $this->normalizeNumber($matches[3]);
        }

        // ==========================================
        // NORMALISASI UKURAN
        // ==========================================

        // Desimal: 1.7 => 1D7
        // Pecahan: 3/4 => 3F4
        // Pecahan campuran: 2 1/2 => 2M1F2

        $name = preg_replace(
            '/(?<=\d)\s+(?=\d+\s*\/\s*\d+)/',
            'M',
            $name
        );

        $name = preg_replace(
            '/(?<=\d)\s*\/\s*(?=\d)/',
            'F',
            $name
        );

        $name = preg_replace(
            '/(?<=\d)[.,](?=\d)/',
            'D',
            $name
        );

        // ==========================================
        // GENERATE BERDASARKAN KAMUS
        // ==========================================

        // Prioritaskan frasa yang lebih panjang.
        $phrases = $this->phraseAbbreviations;

        uksort($phrases, function ($a, $b) {
            return strlen($b) <=> strlen($a);
        });

        $dictionary = $phrases + $this->abbreviations;

        $patterns = array_map(
            fn($word) => preg_quote($word, '/'),
            array_keys($dictionary)
        );

        $pattern = '/\b(?:'
            . implode('|', $patterns)
            . ')\b/u';

        // Proses frasa dan kata dalam satu kali penggantian.
        $name = preg_replace_callback(
            $pattern,
            function ($matches) use ($dictionary) {
                return $dictionary[$matches[0]];
            },
            $name
        );

        // ==========================================
        // FINALISASI SKU
        // ==========================================

        // Hanya mengizinkan huruf kapital dan angka.
        $sku = preg_replace('/[^A-Z0-9]/', '', $name);

        return $sku;
    }

    protected function normalizeNumber(string $number): string
    {
        return str_replace(
            ['.', ','],
            'D',
            $number
        );
    }
}