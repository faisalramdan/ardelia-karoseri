<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class ItemsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $items;

    public function __construct(Collection $items)
    {
        $this->items = $items;
    }

    public function collection(): Collection
    {
        return $this->items;
    }

    public function headings(): array
    {
        return [
            'No',
            'SKU',
            'Nama Barang',
            'Kriteria',

            'Satuan',
        ];
    }

    public function map($item): array
    {
        static $no = 0;

        return [
            ++$no,
            $item->sku,
            $item->name,
            $item->criteria?->name ?? '-',

            $item->unit?->name ?? '-',
        ];
    }
}