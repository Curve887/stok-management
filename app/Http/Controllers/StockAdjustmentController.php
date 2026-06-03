<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ItemRepositoryInterface;
use App\Contracts\Repositories\StockTransactionRepositoryInterface;
use App\Enums\AdjustmentType;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\Stock\StoreStockAdjustmentRequest;
use App\Services\StockAdjustmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly StockTransactionRepositoryInterface $transactions,
        private readonly ItemRepositoryInterface $items,
        private readonly StockAdjustmentService $adjustmentService,
    ) {}

    public function index(Request $request): View
    {
        return view('stock-adjustments.index', [
            'adjustments' => $this->transactions->paginateAdjustments($request->only('item_id')),
        ]);
    }

    public function create(): View
    {
        return view('stock-adjustments.create', [
            'items' => $this->items->searchOptions(),
            'adjustmentTypes' => AdjustmentType::cases(),
        ]);
    }

    public function store(StoreStockAdjustmentRequest $request): RedirectResponse
    {
        try {
            $this->adjustmentService->record($request->validated(), $request->user()->id);
        } catch (InsufficientStockException $e) {
            return back()->withErrors(['qty' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('stock-adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil dicatat.');
    }
}
