<?php

namespace App\Contracts\Repositories;

use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ItemRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findOrFail(int $id): Item;

    public function findForUpdate(int $id): Item;

    public function create(array $data): Item;

    public function update(Item $item, array $data): Item;

    public function delete(Item $item): void;

    public function countAll(): int;

    public function countLowStock(): int;

    /** @return Collection<int, Item> */
    public function lowStock(int $limit = 10): Collection;

    public function searchOptions(string $term = '', int $limit = 20): Collection;
}
