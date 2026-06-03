<?php

namespace App\Http\Controllers;

use App\Models\GeneratedReport;
use App\Services\GeneratedReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GeneratedReportController extends Controller
{
    public function __construct(
        private readonly GeneratedReportService $generatedReports,
    ) {}

    public function index(Request $request): View
    {
        return view('reports.history', [
            'reports' => $this->generatedReports->paginateForUser($request->user()->id),
        ]);
    }

    public function download(Request $request, GeneratedReport $report): StreamedResponse
    {
        $this->generatedReports->authorizeDownload($report, $request->user());

        if (! $report->isDownloadable()) {
            abort(404, 'File laporan tidak ditemukan atau belum selesai diproses.');
        }

        return Storage::disk($report->disk)->download(
            $report->path,
            $report->original_filename
        );
    }
}
