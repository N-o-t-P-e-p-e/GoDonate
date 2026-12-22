@extends('layouts.dashboard')

@section('title', 'Ringkasan Donation Hub — GoDonate')
@section('page_title', 'Operasional Donation Hub')

@section('content')
    @php
        $hubSteps = [
            [
                'title' => 'Terima & Inspeksi Paket',
                'hint' => 'Periksa fisik & jumlah layak — otomatis tercatat diterima & masuk stok.',
                'href' => route('warehouse.incoming.index'),
                'count' => $stats['needs_receive_or_inspect'].' paket',
                'state' => $stats['needs_receive_or_inspect'] > 0 ? 'warning' : 'done',
            ],
            [
                'title' => 'Kelola Stok di Rak',
                'hint' => 'Stok lolos inspeksi siap dialokasikan oleh Admin Platform ke event.',
                'href' => route('warehouse.inventory.index'),
                'count' => number_format($stats['available_stock']).' unit siap',
                'state' => $stats['available_stock'] > 0 ? 'active' : 'idle',
            ],
            [
                'title' => 'Kemas & Kirim ke Yayasan',
                'hint' => 'Kemas paket sesuai instruksi alokasi admin & masukkan nomor resi.',
                'href' => route('warehouse.shipments.index'),
                'count' => $stats['preparing_shipments'].' siap kirim',
                'state' => $stats['preparing_shipments'] > 0 ? 'warning' : ($stats['dispatched_stock'] > 0 ? 'done' : 'idle'),
            ],
        ];
    @endphp

    {{-- 1. Visual 3-Step Hub Pipeline --}}
    <x-workflow-steps
        title="Alur Kerja Donation Hub"
        subtitle="Penerimaan & inspeksi kini digabung dalam 1 langkah — barang layak langsung menjadi stok siap alokasi."
        :steps="$hubSteps"
    />

    {{-- 2. Stock Snapshot Strip --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Stok Tersedia di Rak</p>
            <p class="text-2xl font-medium text-emerald-600 mt-1">{{ number_format($stats['available_stock']) }} <span class="text-xs font-normal text-slate-400">unit</span></p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Direservasi untuk Event</p>
            <p class="text-2xl font-medium text-blue-600 mt-1">{{ number_format($stats['reserved_stock']) }} <span class="text-xs font-normal text-slate-400">unit</span></p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Sudah Dikirim ke Yayasan</p>
            <p class="text-2xl font-medium text-slate-900 mt-1">{{ number_format($stats['dispatched_stock']) }} <span class="text-xs font-normal text-slate-400">unit</span></p>
        </div>
    </div>

    {{-- 3. Two Focused Action Queues (Inbound & Outbound) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="gd-card space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-medium text-slate-900">Antrean Masuk &amp; Inspeksi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Langsung periksa fisik barang — status penerimaan tercatat otomatis.</p>
                </div>
                <a href="{{ route('warehouse.incoming.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 shrink-0">Semua</a>
            </div>

            @forelse($recentIncoming as $don)
                <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-semibold text-slate-900">{{ $don->reference_code }}</span>
                            <x-status-badge :status="$don->shipping_status" />
                        </div>
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $don->items->pluck('name')->implode(', ') }}</p>
                        <p class="text-xs text-slate-500">Donatur: {{ $don->donor->name }} · Resi: {{ $don->tracking_number ?? 'Belum diisi' }}</p>
                    </div>
                    <a href="{{ route('warehouse.inspections.show', $don) }}" class="gd-btn-primary text-xs py-2 px-3 shrink-0">
                        {{ $don->shipping_status->value === 'received_at_hub' ? 'Lanjut Inspeksi' : 'Terima & Inspeksi' }}
                    </a>
                </div>
            @empty
                <div class="gd-panel text-center py-8">
                    <p class="text-sm font-medium text-slate-700">Semua paket masuk sudah diinspeksi</p>
                    <p class="text-xs text-slate-500 mt-1">Paket baru yang disetujui admin akan muncul otomatis di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="gd-card space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-medium text-slate-900">Siap Dikemas &amp; Diberangkatkan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Instruksi pengiriman dari alokasi admin yang siap dikirim ke yayasan.</p>
                </div>
                <a href="{{ route('warehouse.shipments.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 shrink-0">Semua</a>
            </div>

            @forelse($pendingShipments as $ship)
                <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-semibold text-slate-900">{{ $ship->shipment_code }}</span>
                            <x-status-badge :status="$ship->status" />
                        </div>
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $ship->allocation->event->title }}</p>
                        <p class="text-xs text-slate-500">Tujuan: {{ $ship->allocation->foundation->name }} · {{ $ship->items->sum('quantity') }} unit</p>
                    </div>
                    <a href="{{ route('warehouse.shipments.index') }}" class="gd-btn-ghost text-xs py-2 px-3 shrink-0">Kemas &amp; Kirim</a>
                </div>
            @empty
                <div class="gd-panel text-center py-8">
                    <p class="text-sm font-medium text-slate-700">Tidak ada pengiriman tertunda</p>
                    <p class="text-xs text-slate-500 mt-1">Pengiriman baru muncul setelah Admin mengalokasikan stok ke event.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
