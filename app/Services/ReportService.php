<?php

namespace App\Services;

use App\Exports\ItemsExport;
use App\Exports\StockTransactionsExport;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    public function generateToStorage(string $type, string $format, array $filters = []): string
    {
        $filename = sprintf('%s_%s.%s', $type, now()->format('Ymd_His'), $format === 'pdf' ? 'pdf' : 'xlsx');
        $path = 'reports/'.$filename;

        if ($format === 'excel') {
            $export = match ($type) {
                'items' => new ItemsExport($filters),
                'transactions' => new StockTransactionsExport($filters),
                default => new ItemsExport($filters),
            };
            Excel::store($export, $path, 'local');

            return $path;
        }

        $viewData = match ($type) {
            'items' => ['items' => $this->itemsForReport($filters), 'title' => 'Laporan Barang'],
            'low_stock' => [
                'items' => Item::query()->lowStock()->orderBy('item_name')->get(),
                'title' => 'Laporan Stok Menipis',
            ],
            default => ['items' => $this->itemsForReport($filters), 'title' => 'Laporan Inventori'],
        };

        $pdf = Pdf::loadView('reports.pdf.inventory', $viewData);
        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }

    private function itemsForReport(array $filters)
    {
        $query = Item::query()->orderBy('item_name');

        if (! empty($filters['low_stock'])) {
            $query->lowStock();
        }

        return $query->get();
    }
}
