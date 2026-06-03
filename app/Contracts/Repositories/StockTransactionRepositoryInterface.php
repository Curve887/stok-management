<?php

namespace App\Contracts\Repositories;

use App\Models\StockAdjustment;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StockTransactionRepositoryInterface
{
    public function paginateStockIns(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function paginateStockOuts(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function paginateAdjustments(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function createStockIn(array $data): StockIn;

    public function createStockOut(array $data): StockOut;

    public function createAdjustment(array $data): StockAdjustment;
}
