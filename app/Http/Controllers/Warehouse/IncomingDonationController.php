<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\DonationSubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncomingDonationController extends Controller
{
    public function __construct(private InventoryService $inventoryService) {}

    public function index(): View
    {
        $donations = Donation::query()
            ->with(['donor', 'items.category', 'warehouse'])
            ->where('submission_status', DonationSubmissionStatus::APPROVED->value)
            ->latest('approved_at')
            ->paginate(15);

        $warehouses = Warehouse::where('status', 'active')->get();

        return view('pages.warehouse.incoming.index', compact('donations', 'warehouses'));
    }

    public function confirmReceipt(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_id' => ['nullable', 'uuid', 'exists:warehouses,id'],
        ]);

        $warehouse = ! empty($validated['warehouse_id'])
            ? Warehouse::findOrFail($validated['warehouse_id'])
            : null;

        $this->inventoryService->confirmReceiptAtHub($donation, $request->user(), $warehouse);

        return redirect()
            ->route('warehouse.inspections.show', $donation)
            ->with('success', "Penerimaan paket {$donation->reference_code} di hub telah dikonfirmasi. Silakan lanjutkan inspeksi fisik.");
    }
}

