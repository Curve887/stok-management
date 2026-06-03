<?php

namespace App\Services;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Models\Item;
use App\Models\StockAdjustment;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class InventoryService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
    ) {}

    public function currentStock(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->items->paginate($filters, $perPage);
    }

    public function lowStock(int $perPage = 15): LengthAwarePaginator
    {
        return $this->items->paginate(['low_stock' => true], $perPage);
    }

    public function stockCard(Item $item, int $perPage = 20): array
    {
        $stockIns = StockIn::query()
            ->where('item_id', $item->id)
            ->selectRaw("'in' as type, id, qty, received_date as transaction_date, remarks, created_at")
            ->get();

        $stockOuts = StockOut::query()
            ->where('item_id', $item->id)
            ->selectRaw("'out' as type, id, qty, used_date as transaction_date, remarks, created_at")
            ->get();

        $adjustments = StockAdjustment::query()
            ->where('item_id', $item->id)
            ->selectRaw("adjustment_type as type, id, qty, DATE(created_at) as transaction_date, remarks, created_at")
            ->get();

        /** @var Collection<int, object> $history */
        $history = $stockIns
            ->concat($stockOuts)
            ->concat($adjustments)
            ->sortByDesc(fn ($row) => $row->transaction_date.' '.$row->created_at)
            ->values();

        $page = request()->integer('page', 1);
        $offset = ($page - 1) * $perPage;
        $slice = $history->slice($offset, $perPage)->values();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $slice,
            $history->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return [
            'item' => $item,
            'history' => $paginator,
        ];
    }
}
