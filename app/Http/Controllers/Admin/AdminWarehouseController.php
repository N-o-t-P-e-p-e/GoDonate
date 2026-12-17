<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminWarehouseController extends Controller
{
    public function index(): View
    {
        $warehouses = Warehouse::with(['locations', 'inventoryItems'])->orderBy('type')->get();

        return view('pages.admin.warehouses.index', compact('warehouses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:warehouses,code'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:hub,drop_off'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $warehouse = Warehouse::create($validated + ['status' => 'active']);
        WarehouseLocation::create([
            'warehouse_id' => $warehouse->id,
            'code' => 'A-01',
            'name' => 'Rak Utama A-01',
        ]);

        return back()->with('success', "Lokasi {$warehouse->name} berhasil ditambahkan.");
    }
}

