<?php

namespace App\Exports;

use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockTransactionsExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly array $filters = []) {}

    public function collection(): Collection
    {
        $rows = collect();

        $stockIns = StockIn::query()
            ->with('item:id,part_code,item_name')
            ->when(! empty($this->filters['date_from']), fn ($q) => $q->whereDate('received_date', '>=', $this->filters['date_from']))
            ->when(! empty($this->filters['date_to']), fn ($q) => $q->whereDate('received_date', '<=', $this->filters['date_to']))
            ->orderByDesc('received_date')
            ->limit(5000)
            ->get();

        foreach ($stockIns as $row) {
            $rows->push([
                'Masuk',
                $row->received_date->format('Y-m-d'),
                $row->item?->part_code,
                $row->item?->item_name,
                $row->qty,
                $row->remarks,
            ]);
        }

        $stockOuts = StockOut::query()
            ->with('item:id,part_code,item_name')
            ->when(! empty($this->filters['date_from']), fn ($q) => $q->whereDate('used_date', '>=', $this->filters['date_from']))
            ->when(! empty($this->filters['date_to']), fn ($q) => $q->whereDate('used_date', '<=', $this->filters['date_to']))
            ->orderByDesc('used_date')
            ->limit(5000)
            ->get();

        foreach ($stockOuts as $row) {
            $rows->push([
                'Keluar',
                $row->used_date->format('Y-m-d'),
                $row->item?->part_code,
                $row->item?->item_name,
                $row->qty,
                $row->remarks,
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Tipe', 'Tanggal', 'Kode Part', 'Nama Barang', 'Qty', 'Keterangan'];
    }
}
