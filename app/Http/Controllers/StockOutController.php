<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\Stock\StoreStockOutRequest;
use App\Services\StockOutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function __construct(
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ItemRepositoryInterface $items,
        private readonly StockOutService $stockOutService,
    ) {}

    public function index(Request $request): View
    {
        return view('stock-outs.index', [
            'stockOuts' => $this->transactions->paginateStockOuts($request->only('item_id', 'date_from', 'date_to')),
        ]);
    }

    public function create(): View
    {
        return view('stock-outs.create', [
            'items' => $this->items->searchOptions(),
        ]);
    }

    public function store(StoreStockOutRequest $request): RedirectResponse
    {
        try {
            $this->stockOutService->record($request->validated(), $request->user()->id);
        } catch (InsufficientStockException $e) {
            return back()->withErrors(['qty' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Barang keluar berhasil dicatat.');
    }
}
