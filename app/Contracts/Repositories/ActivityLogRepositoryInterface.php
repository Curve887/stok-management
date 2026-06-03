<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ActivityLogRepositoryInterface
{
    public function create(?int $userId, string $activity, ?string $description = null): void;

    public function recent(int $limit = 10): Collection;

    public function paginate(int $perPage = 20): LengthAwarePaginator;
}
