<?php

namespace App\Jobs;

use App\Contracts\Repositories\ActivityLogRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogActivityJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly ?int $userId,
        public readonly string $activity,
        public readonly ?string $description = null,
    ) {}

    public function handle(ActivityLogRepositoryInterface $activityLogs): void
    {
        $activityLogs->create($this->userId, $this->activity, $this->description);
    }
}
