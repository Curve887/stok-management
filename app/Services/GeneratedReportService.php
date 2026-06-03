<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Jobs\GenerateInventoryReportJob;
use App\Models\GeneratedReport;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GeneratedReportService
{
    public function createQueued(User $user, string $type, string $format, array $filters = []): GeneratedReport
    {
        $report = GeneratedReport::query()->create([
            'user_id' => $user->id,
            'type' => $type,
            'format' => $format,
            'status' => ReportStatus::Pending,
            'disk' => 'local',
            'filters' => $filters ?: null,
        ]);

        GenerateInventoryReportJob::dispatch($report->id);

        return $report;
    }

    public function paginateForUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return GeneratedReport::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function authorizeDownload(GeneratedReport $report, User $user): void
    {
        if ($report->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }
    }
}
