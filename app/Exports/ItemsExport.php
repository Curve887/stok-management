<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly array $filters = []) {}

    public function collection()
    {
        $query = Item::query()->orderBy('item_name');

        if (! empty($this->filters['low_stock'])) {
            $query->lowStock();
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Kode Part',
            'Nama Barang',
            'UOM',
            'Stok Saat Ini',
            'Stok Minimum',
            'Lokasi',
        ];
    }

    public function map($item): array
    {
        return [
            $item->part_code,
            $item->item_name,
            $item->uom,
            $item->current_stock,
            $item->minimum_stock,
            $item->location,
        ];
    }
}
