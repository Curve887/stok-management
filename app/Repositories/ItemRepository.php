<?php

namespace App\Repositories;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ItemRepository implements ItemRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Item::query()->orderByDesc('updated_at');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('part_code', 'like', "%{$search}%")
                    ->orWhere('item_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['low_stock'])) {
            $query->lowStock();
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findOrFail(int $id): Item
    {
        return Item::query()->findOrFail($id);
    }

    public function findForUpdate(int $id): Item
    {
        return Item::query()->lockForUpdate()->findOrFail($id);
    }

    public function create(array $data): Item
    {
        return Item::query()->create($data);
    }

    public function update(Item $item, array $data): Item
    {
        $item->update($data);

        return $item->fresh();
    }

    public function delete(Item $item): void
    {
        $item->delete();
    }

    public function countAll(): int
    {
        return Item::query()->count();
    }

    public function countLowStock(): int
    {
        return Item::query()->lowStock()->count();
    }

    public function lowStock(int $limit = 10): Collection
    {
        return Item::query()
            ->lowStock()
            ->orderBy('current_stock')
            ->limit($limit)
            ->get();
    }

    public function searchOptions(string $term = '', int $limit = 20): Collection
    {
        $query = Item::query()
            ->select(['id', 'part_code', 'item_name', 'current_stock', 'uom'])
            ->orderBy('item_name');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('part_code', 'like', "%{$term}%")
                    ->orWhere('item_name', 'like', "%{$term}%");
            });
        }

        return $query->limit($limit)->get();
    }
}
