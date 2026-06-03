<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\Stock\StoreStockInRequest;
use App\Services\StockInService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function __construct(
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ItemRepositoryInterface $items,
        private readonly SupplierRepositoryInterface $suppliers,
        private readonly StockInService $stockInService,
    ) {}

    public function index(Request $request): View
    {
        return view('stock-ins.index', [
            'stockIns' => $this->transactions->paginateStockIns($request->only('item_id', 'date_from', 'date_to')),
        ]);
    }

    public function create(): View
    {
        return view('stock-ins.create', [
            'items' => $this->items->searchOptions(),
            'suppliers' => $this->suppliers->allOptions(),
        ]);
    }

    public function store(StoreStockInRequest $request): RedirectResponse
    {
        try {
            $this->stockInService->record($request->validated(), $request->user()->id);
        } catch (InsufficientStockException $e) {
            return back()->withErrors(['qty' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('stock-ins.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }
}
