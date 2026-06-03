<?php

namespace App\Jobs;

use App\Enums\ReportStatus;
use App\Models\GeneratedReport;
use App\Services\ActivityLogService;
use App\Services\ReportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class GenerateInventoryReportJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function __construct(
        public readonly int $reportId,
    ) {}

    public function handle(ReportService $reports, ActivityLogService $activityLog): void
    {
        $report = GeneratedReport::query()->findOrFail($this->reportId);

        $report->update(['status' => ReportStatus::Processing]);

        $path = $reports->generateToStorage(
            $report->type,
            $report->format,
            $report->filters ?? []
        );

        $filename = basename($path);

        $report->update([
            'status' => ReportStatus::Completed,
            'path' => $path,
            'original_filename' => $filename,
            'completed_at' => now(),
            'error_message' => null,
        ]);

        $activityLog->logSync(
            $report->user_id,
            'report.generated',
            "Laporan {$report->typeLabel()} ({$report->format}) siap diunduh."
        );
    }

    public function failed(?Throwable $exception): void
    {
        $report = GeneratedReport::query()->find($this->reportId);

        if (! $report) {
            return;
        }

        $report->update([
            'status' => ReportStatus::Failed,
            'error_message' => $exception?->getMessage() ?? 'Terjadi kesalahan saat membuat laporan.',
        ]);
    }
}
