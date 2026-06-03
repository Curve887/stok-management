<?php

namespace App\Services;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Exceptions\InsufficientStockException;
use App\Models\StockOut;
use Illuminate\Support\Facades\DB;

class StockOutService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function record(array $data, int $userId): StockOut
    {
        return DB::transaction(function () use ($data, $userId) {
            $qty = (int) $data['qty'];
            $item = $this->items->findForUpdate((int) $data['item_id']);

            if ($item->current_stock < $qty) {
                throw new InsufficientStockException($item->current_stock, $qty);
            }

            $stockOut = $this->transactions->createStockOut([
                ...$data,
                'created_by' => $userId,
            ]);

            $item->decrement('current_stock', $qty);

            $this->activityLog->log(
                $userId,
                'stock_out.created',
                "Barang keluar: {$item->part_code} -{$qty} {$item->uom}."
            );

            return $stockOut->load(['item', 'creator']);
        });
    }
}
