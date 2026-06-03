<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly ItemRepositoryInterface $items,
    ) {}

    public function currentStock(Request $request): View
    {
        return view('inventory.current-stock', [
            'items' => $this->inventory->currentStock($request->only('search')),
        ]);
    }

    public function lowStock(): View
    {
        return view('inventory.low-stock', [
            'items' => $this->inventory->lowStock(),
        ]);
    }

    public function stockCard(Item $item): View
    {
        $data = $this->inventory->stockCard($item);

        return view('inventory.stock-card', $data);
    }
}
