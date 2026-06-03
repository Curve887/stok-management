<?php

namespace App\Services;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Models\StockIn;
use Illuminate\Support\Facades\DB;

class StockInService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function record(array $data, int $userId): StockIn
    {
        return DB::transaction(function () use ($data, $userId) {
            $item = $this->items->findForUpdate((int) $data['item_id']);

            $stockIn = $this->transactions->createStockIn([
                ...$data,
                'created_by' => $userId,
            ]);

            $item->increment('current_stock', (int) $data['qty']);

            $this->activityLog->log(
                $userId,
                'stock_in.created',
                "Barang masuk: {$item->part_code} +{$data['qty']} {$item->uom}."
            );

            return $stockIn->load(['item', 'supplier', 'creator']);
        });
    }
}
