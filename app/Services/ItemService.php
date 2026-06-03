<?php

namespace App\Services;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class ItemService
{
    public function __construct(
        private readonly ItemRepositoryInterface $items,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function create(array $data, int $userId): Item
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['current_stock'] = $data['current_stock'] ?? 0;
            $item = $this->items->create($data);

            $this->activityLog->log(
                $userId,
                'item.created',
                "Barang {$item->part_code} — {$item->item_name} ditambahkan."
            );

            return $item;
        });
    }

    public function update(Item $item, array $data, int $userId): Item
    {
        unset($data['current_stock']);

        return DB::transaction(function () use ($item, $data, $userId) {
            $updated = $this->items->update($item, $data);

            $this->activityLog->log(
                $userId,
                'item.updated',
                "Barang {$updated->part_code} diperbarui."
            );

            return $updated;
        });
    }

    public function delete(Item $item, int $userId): void
    {
        DB::transaction(function () use ($item, $userId) {
            $code = $item->part_code;
            $this->items->delete($item);

            $this->activityLog->log(
                $userId,
                'item.deleted',
                "Barang {$code} dihapus."
            );
        });
    }
}
