<?php

namespace App\Services;

use App\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Jobs\LogActivityJob;

class ActivityLogService
{
    public function __construct(
        private readonly ActivityLogRepositoryInterface $activityLogs,
    ) {}

    public function log(?int $userId, string $activity, ?string $description = null): void
    {
        LogActivityJob::dispatch($userId, $activity, $description);
    }

    public function logSync(?int $userId, string $activity, ?string $description = null): void
    {
        $this->activityLogs->create($userId, $activity, $description);
    }
}
