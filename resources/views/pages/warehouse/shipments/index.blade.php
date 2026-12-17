@extends('layouts.dashboard')

@section('title', 'Pengiriman Keluar — GoDonate')
@section('page_title', 'Kemas & Kirim ke Yayasan')

@section('content')
    <div class="space-y-4">
        @forelse($shipments as $shipment)
            <div class="gd-card space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-medium text-slate-900">{{ $shipment->shipment_code }}</span>
                        <x-status-badge :status="$shipment->status" />
                    </div>
                    <p class="text-base font-medium text-slate-900">{{ $shipment->allocation->foundation->name }} — {{ $shipment->allocation->event->title }}</p>
                    <p class="text-xs text-slate-500">Alamat: {{ $shipment->destination_address }}</p>
                </div>

                <div class="gd-panel text-xs text-slate-700 space-y-1">
                    @foreach($shipment->items as $si)
                        <p>• {{ $si->inventoryItem->inventory_code }} — {{ $si->inventoryItem->item_name }}: <span class="font-medium text-slate-900">{{ $si->quantity }} {{ $si->inventoryItem->unit }}</span></p>
                    @endforeach
                </div>

                @if(in_array($shipment->status->value, ['preparing', 'ready_to_ship'], true))
                    <form method="POST" action="{{ route('warehouse.shipments.dispatch', $shipment) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div><label class="gd-label">Ekspedisi / Kurir</label><input type="text" name="courier_name" value="{{ $shipment->courier_name }}" required class="gd-input" placeholder="JNE Cargo"></div>
                        <div><label class="gd-label">Nomor Resi</label><input type="text" name="tracking_number" value="{{ $shipment->tracking_number }}" required class="gd-input"></div>
                        <div><label class="gd-label">Bukti Kirim (opsional)</label><input type="file" name="dispatch_evidence" accept="image/*,.pdf" class="gd-input text-xs"></div>
                        <button type="submit" class="gd-btn-primary">Berangkatkan</button>
                    </form>
                @endif
            </div>
        @empty
            <x-empty-state title="Belum ada pengiriman" description="Pengiriman yang dibuat admin dari alokasi stok akan tampil di sini." />
        @endforelse
        {{ $shipments->links() }}
    </div>
@endsection
