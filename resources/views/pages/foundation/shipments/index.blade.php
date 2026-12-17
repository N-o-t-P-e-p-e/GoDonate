@extends('layouts.dashboard')

@section('title', 'Barang Masuk Yayasan — GoDonate')
@section('page_title', 'Konfirmasi Penerimaan Barang')

@section('content')
    <div class="space-y-5">
        @forelse($shipments as $shipment)
            <div class="gd-card space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-medium text-slate-900">{{ $shipment->shipment_code }}</span>
                        <x-status-badge :status="$shipment->status" />
                    </div>
                    <p class="text-base font-medium text-slate-900">{{ $shipment->allocation->event->title }}</p>
                    <p class="text-xs text-slate-500">
                        Kurir: {{ $shipment->courier_name ?? '-' }} · Resi: {{ $shipment->tracking_number ?? '-' }} · Dari {{ $shipment->warehouse?->name }}
                    </p>
                </div>

                <div class="gd-panel text-xs space-y-1 text-slate-700">
                    @foreach($shipment->items as $si)
                        <p>• {{ $si->inventoryItem->item_name }} — <span class="font-medium text-slate-900">{{ $si->quantity }} {{ $si->inventoryItem->unit }}</span></p>
                    @endforeach
                </div>

                @if(in_array($shipment->status->value, ['shipped', 'in_transit', 'delivered'], true))
                    <form method="POST" action="{{ route('foundation.shipments.confirm', $shipment) }}" enctype="multipart/form-data" class="p-4 rounded-xl bg-blue-50/50 border border-blue-200 space-y-4">
                        @csrf
                        <p class="text-sm font-medium text-slate-900">Konfirmasi Penerimaan Barang</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($shipment->items as $si)
                                <div>
                                    <label class="gd-label">Jumlah Diterima: {{ $si->inventoryItem->item_name }}</label>
                                    <input type="number" name="received_quantities[{{ $si->id }}]" value="{{ $si->quantity }}" min="0" class="gd-input">
                                </div>
                            @endforeach
                        </div>
                        <label class="flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" name="has_discrepancy" value="1">
                            <span>Ada selisih jumlah / kerusakan barang (Laporkan Selisih)</span>
                        </label>
                        <div>
                            <label class="gd-label">Catatan (opsional)</label>
                            <textarea name="discrepancy_notes" rows="2" class="gd-input"></textarea>
                        </div>
                        <div>
                            <label class="gd-label">Foto Bukti Penerimaan (opsional)</label>
                            <input type="file" name="receipt_evidence" accept="image/*,.pdf" class="gd-input text-xs">
                        </div>
                        <button type="submit" class="gd-btn-primary text-xs">Konfirmasi Diterima</button>
                    </form>
                @endif
            </div>
        @empty
            <x-empty-state title="Belum ada pengiriman masuk" description="Pengiriman dari Donation Hub untuk program Anda akan muncul di sini." />
        @endforelse
        {{ $shipments->links() }}
    </div>
@endsection
