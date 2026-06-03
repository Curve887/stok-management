<?php

namespace App\Repositories;

use App\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function create(?int $userId, string $activity, ?string $description = null): void
    {
        ActivityLog::query()->create([
            'user_id' => $userId,
            'activity' => $activity,
            'description' => $description,
            'created_at' => now(),
        ]);
    }

    public function recent(int $limit = 10): Collection
    {
        return ActivityLog::query()
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::query()
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
}
