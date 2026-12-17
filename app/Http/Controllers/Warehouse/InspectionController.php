<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Http\Requests\InspectDonationItemRequest;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function __construct(private InventoryService $inventoryService) {}

    public function show(Donation $donation): View
    {
        $donation->load(['donor', 'items.category', 'items.images', 'items.inventoryItems', 'warehouse.locations']);
        $warehouses = Warehouse::with('locations')->where('status', 'active')->get();

        return view('pages.warehouse.inspections.show', compact('donation', 'warehouses'));
    }

    public function inspect(InspectDonationItemRequest $request, DonationItem $item): RedirectResponse
    {
        $this->inventoryService->inspectDonationItem(
            $item,
            $request->validated(),
            $request->user(),
            $request->file('inspection_photo')
        );

        return back()->with('success', "Hasil inspeksi untuk \"{$item->name}\" berhasil disimpan.");
    }
}

