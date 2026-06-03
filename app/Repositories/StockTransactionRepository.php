<?php

namespace App\Repositories;

use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Models\StockAdjustment;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockTransactionRepository implements StockTransactionRepositoryInterface
{
    public function paginateStockIns(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = StockIn::query()
            ->with(['item:id,part_code,item_name', 'supplier:id,supplier_name', 'creator:id,name'])
            ->orderByDesc('received_date')
            ->orderByDesc('id');

        if (! empty($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('received_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('received_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function paginateStockOuts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = StockOut::query()
            ->with(['item:id,part_code,item_name', 'creator:id,name'])
            ->orderByDesc('used_date')
            ->orderByDesc('id');

        if (! empty($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('used_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('used_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function paginateAdjustments(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = StockAdjustment::query()
            ->with(['item:id,part_code,item_name', 'creator:id,name'])
            ->orderByDesc('created_at');

        if (! empty($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function createStockIn(array $data): StockIn
    {
        return StockIn::query()->create($data);
    }

    public function createStockOut(array $data): StockOut
    {
        return StockOut::query()->create($data);
    }

    public function createAdjustment(array $data): StockAdjustment
    {
        return StockAdjustment::query()->create($data);
    }
}
