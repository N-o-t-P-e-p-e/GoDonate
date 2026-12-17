@extends('layouts.dashboard')

@section('title', 'Dashboard Yayasan — GoDonate')
@section('page_title', $foundation->name)

@section('content')
    <div class="gd-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500">Status Verifikasi:</span>
                <x-status-badge :status="$foundation->verification_status" />
            </div>
            <p class="text-sm text-slate-600">{{ $foundation->city }}, {{ $foundation->province }} · {{ $foundation->operational_area ?? '-' }}</p>
            @if($foundation->verification_notes)
                <p class="text-xs text-rose-600">Catatan Admin: {{ $foundation->verification_notes }}</p>
            @endif
        </div>
        <div class="shrink-0">
            @if($foundation->isApproved())
                <a href="{{ route('foundation.events.create') }}" class="gd-btn-primary">+ Buat Program Baru</a>
            @else
                <span class="gd-pill">Menunggu persetujuan admin</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Program Aktif</p>
            <p class="text-3xl font-medium text-emerald-600 mt-1.5">{{ $stats['active_events'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Pendaftar Volunteer</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['pending_volunteers'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Pengiriman Berjalan</p>
            <p class="text-3xl font-medium text-blue-600 mt-1.5">{{ $stats['incoming_shipments'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Distribusi Selesai</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['completed_distributions'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-slate-900">Program Yayasan</h2>
                <a href="{{ route('foundation.events.index') }}" class="text-xs font-medium text-blue-600">Kelola Semua →</a>
            </div>
            @forelse($events->take(5) as $ev)
                <div class="gd-panel flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <x-status-badge :status="$ev->status" />
                        <p class="text-sm font-medium text-slate-900">{{ $ev->title }}</p>
                        <p class="text-xs text-slate-500">{{ $ev->requirements->count() }} kebutuhan · {{ $ev->volunteerOpportunities->count() }} volunteer</p>
                    </div>
                    <a href="{{ route('foundation.events.edit', $ev) }}" class="gd-btn-outline text-xs shrink-0">Detail</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada program dibuat.</p>
            @endforelse
        </div>

        <div class="lg:col-span-5 gd-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-slate-900">Barang Masuk</h2>
                <a href="{{ route('foundation.shipments.index') }}" class="text-xs font-medium text-blue-600">Kelola →</a>
            </div>
            @forelse($shipments->take(5) as $ship)
                <div class="gd-panel space-y-1.5">
                    <div class="flex justify-between items-center gap-2">
                        <span class="font-mono text-xs font-medium text-slate-900">{{ $ship->shipment_code }}</span>
                        <x-status-badge :status="$ship->status" />
                    </div>
                    <p class="text-xs text-slate-600">{{ $ship->allocation->event->title }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada pengiriman alokasi barang.</p>
            @endforelse
        </div>
    </div>
@endsection
