<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\InventoryTransactionType;
use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ItemCategory;
use App\Models\Warehouse;
use App\Services\InventoryService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(private InventoryService $inventoryService) {}

    public function index(Request $request): View
    {
        $query = InventoryItem::query()
            ->with(['category', 'warehouse', 'location', 'donationItem.donation'])
            ->latest('received_at');

        if ($categoryId = $request->string('category')->trim()->value()) {
            $query->where('category_id', $categoryId);
        }

        if ($warehouseId = $request->string('warehouse')->trim()->value()) {
            $query->where('warehouse_id', $warehouseId);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        $items = $query->paginate(15)->withQueryString();
        $transactions = InventoryTransaction::with(['inventoryItem', 'performer'])->latest('created_at')->limit(15)->get();
        $categories = ItemCategory::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();

        return view('pages.warehouse.inventory.index', compact('items', 'transactions', 'categories', 'warehouses'));
    }

    public function adjust(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_type' => ['required', 'in:ADJUSTMENT,DAMAGE,RETURN'],
            'delta' => ['required', 'integer', 'not_in:0'],
            'notes' => ['required', 'string', 'max:500'],
        ]);

        try {
            $this->inventoryService->adjustStock(
                $inventoryItem,
                InventoryTransactionType::from($validated['transaction_type']),
                (int) $validated['delta'],
                $validated['notes'],
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Penyesuaian stok berhasil dicatat pada log inventaris.');
    }
}

