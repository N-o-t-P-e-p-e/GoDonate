@extends('layouts.dashboard')

@section('title', 'Paket Masuk Hub — GoDonate')
@section('page_title', 'Penerimaan Paket Donasi di Hub')

@section('content')
    <div class="gd-card space-y-5">
        <h2 class="text-lg font-medium text-slate-900">Donasi Disetujui Menunggu / Tiba di Hub</h2>

        <div class="space-y-3">
            @foreach($donations as $donation)
                <div class="gd-panel flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-medium text-slate-900">{{ $donation->reference_code }}</span>
                            <x-status-badge :status="$donation->shipping_status" />
                        </div>
                        <p class="text-sm font-medium text-slate-800">{{ $donation->items->pluck('name')->implode(', ') }} · <span class="font-normal text-slate-500">{{ $donation->donor->name }}</span></p>
                        <p class="text-xs text-slate-500">Resi: {{ $donation->courier_name ?? '-' }} {{ $donation->tracking_number ?? '' }} · {{ $donation->warehouse?->name ?? 'Hub Utama' }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if(in_array($donation->shipping_status->value, ['not_shipped', 'waiting_shipment', 'in_transit'], true))
                            <form method="POST" action="{{ route('warehouse.incoming.receive', $donation) }}" class="flex items-center gap-2">
                                @csrf
                                <select name="warehouse_id" class="gd-input text-xs py-1.5">
                                    @foreach($warehouses as $wh)
                                        <option value="{{ $wh->id }}" @selected($donation->warehouse_id === $wh->id)>{{ $wh->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="gd-btn-primary text-xs py-2 px-3 shrink-0">Terima di Hub</button>
                            </form>
                        @endif
                        <a href="{{ route('warehouse.inspections.show', $donation) }}" class="gd-btn-outline text-xs">Inspeksi →</a>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $donations->links() }}
    </div>
@endsection
