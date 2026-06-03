<?php

namespace App\Services;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Enums\AdjustmentType;
use App\Exceptions\InsufficientStockException;
use App\Models\StockAdjustment;
use Illuminate\Support\Facades\DB;

class StockAdjustmentService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function record(array $data, int $userId): StockAdjustment
    {
        return DB::transaction(function () use ($data, $userId) {
            $qty = (int) $data['qty'];
            $type = AdjustmentType::from($data['adjustment_type']);
            $item = $this->items->findForUpdate((int) $data['item_id']);

            if ($type === AdjustmentType::Decrease && $item->current_stock < $qty) {
                throw new InsufficientStockException($item->current_stock, $qty);
            }

            $adjustment = $this->transactions->createAdjustment([
                ...$data,
                'adjustment_type' => $type,
                'created_by' => $userId,
            ]);

            if ($type === AdjustmentType::Increase) {
                $item->increment('current_stock', $qty);
            } else {
                $item->decrement('current_stock', $qty);
            }

            $this->activityLog->log(
                $userId,
                'stock_adjustment.created',
                "Penyesuaian stok {$item->part_code}: {$type->value} {$qty}."
            );

            return $adjustment->load(['item', 'creator']);
        });
    }
}
