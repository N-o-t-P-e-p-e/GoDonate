<?php

use App\Http\Controllers\Warehouse\IncomingDonationController;
use App\Http\Controllers\Warehouse\InspectionController;
use App\Http\Controllers\Warehouse\InventoryController;
use App\Http\Controllers\Warehouse\WarehouseDashboardController;
use App\Http\Controllers\Warehouse\WarehouseShipmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('warehouse')
    ->middleware(['auth', 'role:warehouse_operator,platform_admin'])
    ->name('warehouse.')
    ->group(function (): void {
        Route::get('/dashboard', WarehouseDashboardController::class)->name('dashboard');
        Route::get('/incoming', [IncomingDonationController::class, 'index'])->name('incoming.index');
        Route::post('/incoming/{donation}/receive', [IncomingDonationController::class, 'confirmReceipt'])->name('incoming.receive');
        Route::get('/inspections/{donation}', [InspectionController::class, 'show'])->name('inspections.show');
        Route::post('/inspections/items/{item}', [InspectionController::class, 'inspect'])->name('inspections.inspect');
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/{inventoryItem}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
        Route::get('/shipments', [WarehouseShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/shipments/{shipment}/dispatch', [WarehouseShipmentController::class, 'dispatch'])->name('shipments.dispatch');
    });

