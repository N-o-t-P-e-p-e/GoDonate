@extends('layouts.dashboard')

@section('title', 'Distribusi — GoDonate')
@section('page_title', 'Manajemen Pengiriman Distribusi')

@section('content')
    <div class="space-y-6">
        @if($pendingAllocations->isNotEmpty())
            <div class="gd-card space-y-4">
                <h2 class="text-lg font-medium text-slate-900">Alokasi Siap Dibuatkan Pengiriman</h2>
                @foreach($pendingAllocations as $alloc)
                    <form method="POST" action="{{ route('admin.shipments.store', $alloc) }}" class="p-4 rounded-xl bg-blue-50/50 border border-blue-200 space-y-3">
                        @csrf
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-900"><span class="font-mono text-blue-700">{{ $alloc->allocation_code }}</span> — {{ $alloc->event->title }} ({{ $alloc->foundation->name }})</span>
                            <span class="text-xs text-slate-600">{{ $alloc->items->sum('quantity') }} unit</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <input type="text" name="destination_address" placeholder="Alamat tujuan (otomatis jika kosong)" class="gd-input text-xs sm:col-span-2">
                            <button type="submit" class="gd-btn-primary text-xs">Buat Pengiriman</button>
                        </div>
                    </form>
                @endforeach
            </div>
        @endif

        <div class="gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Daftar Pengiriman</h2>
            <div class="space-y-3">
                @foreach($shipments as $ship)
                    <div class="gd-panel flex flex-wrap items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-medium text-slate-900">{{ $ship->shipment_code }}</span>
                                <x-status-badge :status="$ship->status" />
                            </div>
                            <p class="text-sm font-medium text-slate-800">{{ $ship->allocation->event->title }} → {{ $ship->allocation->foundation->name }}</p>
                            <p class="text-xs text-slate-500">Kurir: {{ $ship->courier_name ?? '-' }} · Resi: {{ $ship->tracking_number ?? '-' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $shipments->links() }}
        </div>
    </div>
@endsection
