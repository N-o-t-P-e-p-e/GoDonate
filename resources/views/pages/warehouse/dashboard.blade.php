@extends('layouts.dashboard')

@section('title', 'Ringkasan Donation Hub — GoDonate')
@section('page_title', 'Operasional Donation Hub')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Paket Transit</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ $stats['incoming_transit'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Antre Inspeksi</p><p class="text-2xl font-medium text-amber-600 mt-1.5">{{ $stats['pending_inspection'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Stok Tersedia</p><p class="text-2xl font-medium text-emerald-600 mt-1.5">{{ number_format($stats['available_stock']) }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Direservasi</p><p class="text-2xl font-medium text-blue-600 mt-1.5">{{ number_format($stats['reserved_stock']) }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Dikirim</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ number_format($stats['dispatched_stock']) }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Siap Kemas</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ $stats['preparing_shipments'] }}</p></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="gd-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-slate-900">Paket Masuk Terbaru</h2>
                <a href="{{ route('warehouse.incoming.index') }}" class="text-xs font-medium text-blue-600">Kelola →</a>
            </div>
            @foreach($recentIncoming as $don)
                <div class="gd-panel flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <p class="font-mono text-xs font-medium text-slate-900">{{ $don->reference_code }}</p>
                        <p class="text-sm text-slate-700">{{ $don->items->pluck('name')->implode(', ') }}</p>
                        <x-status-badge :status="$don->shipping_status" />
                    </div>
                    <a href="{{ route('warehouse.inspections.show', $don) }}" class="gd-btn-ghost text-xs shrink-0">Inspeksi →</a>
                </div>
            @endforeach
        </div>

        <div class="gd-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-slate-900">Siap Diberangkatkan</h2>
                <a href="{{ route('warehouse.shipments.index') }}" class="text-xs font-medium text-blue-600">Semua →</a>
            </div>
            @forelse($pendingShipments as $ship)
                <div class="gd-panel flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <p class="font-mono text-xs font-medium text-slate-900">{{ $ship->shipment_code }}</p>
                        <p class="text-sm text-slate-700">{{ $ship->allocation->event->title }}</p>
                        <x-status-badge :status="$ship->status" />
                    </div>
                    <a href="{{ route('warehouse.shipments.index') }}" class="gd-btn-primary text-xs py-1.5 px-3 shrink-0">Kirim</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada pengiriman tertunda.</p>
            @endforelse
        </div>
    </div>
@endsection
