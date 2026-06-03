<?php

namespace App\Services;

use App\Contracts\Repositories\ActivityLogRepositoryInterface;
use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
        private readonly ActivityLogRepositoryInterface $activityLogs,
    ) {}

    public function summary(): array
    {
        $today = Carbon::today();

        return [
            'total_items' => $this->items->countAll(),
            'low_stock_count' => $this->items->countLowStock(),
            'stock_in_today' => StockIn::query()->whereDate('received_date', $today)->count(),
            'stock_out_today' => StockOut::query()->whereDate('used_date', $today)->count(),
            'low_stock_items' => $this->items->lowStock(8),
            'recent_activities' => $this->activityLogs->recent(8),
        ];
    }
}
