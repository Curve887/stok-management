<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use App\Exports\StockTransactionsExport;
use App\Http\Requests\Report\ExportReportRequest;
use App\Models\Item;
use App\Services\GeneratedReportService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reports,
        private readonly GeneratedReportService $generatedReports,
    ) {}

    public function index(): View
    {
        return view('reports.index');
    }

    public function export(ExportReportRequest $request): Response|BinaryFileResponse|RedirectResponse
    {
        $type = $request->string('type')->toString();
        $format = $request->string('format')->toString();
        $filters = $request->only('date_from', 'date_to', 'low_stock');

        if ($request->boolean('async')) {
            $this->generatedReports->createQueued(
                $request->user(),
                $type,
                $format,
                $filters
            );

            return redirect()
                ->route('reports.history')
                ->with(
                    'success',
                    'Laporan sedang diproses. Refresh halaman ini untuk mengunduh setelah status Selesai.'
                );
        }

        if ($format === 'excel') {
            $export = match ($type) {
                'transactions' => new StockTransactionsExport($filters),
                default => new ItemsExport(array_merge($filters, $type === 'low_stock' ? ['low_stock' => true] : [])),
            };

            $filename = "{$type}_".now()->format('Ymd_His').'.xlsx';

            return Excel::download($export, $filename);
        }

        $viewData = match ($type) {
            'low_stock' => [
                'items' => Item::query()->lowStock()->orderBy('item_name')->get(),
                'title' => 'Laporan Stok Menipis',
            ],
            'transactions' => [
                'items' => collect(),
                'title' => 'Gunakan export Excel untuk riwayat transaksi.',
            ],
            default => [
                'items' => Item::query()
                    ->when($request->boolean('low_stock'), fn ($q) => $q->lowStock())
                    ->orderBy('item_name')
                    ->get(),
                'title' => 'Laporan Barang',
            ],
        };

        $pdf = Pdf::loadView('reports.pdf.inventory', $viewData);

        return $pdf->download("{$type}_".now()->format('Ymd_His').'.pdf');
    }
}
