@extends('layouts.dashboard')

@section('title', 'Admin Dashboard — GoDonate')
@section('page_title', 'Ringkasan Platform Admin')

@section('content')
    @php
        $adminSteps = [
            [
                'title' => 'Verifikasi Masuk',
                'hint' => 'Setujui yayasan, publikasi program, & pengajuan donasi barang.',
                'href' => route('admin.verifications.index'),
                'count' => $stats['total_verifications'].' antrean',
                'state' => $stats['total_verifications'] > 0 ? 'warning' : 'done',
            ],
            [
                'title' => 'Alokasi & Kirim ke Hub',
                'hint' => 'Cocokkan stok hub ke kebutuhan event sekaligus buat instruksi kirim.',
                'href' => route('admin.allocations.index'),
                'count' => number_format($stats['available_stock']).' stok siap',
                'state' => $stats['available_stock'] > 0 ? 'active' : 'idle',
            ],
            [
                'title' => 'Pantau Distribusi',
                'hint' => 'Monitor pengiriman hub ke yayasan & selesaikan alokasi tertunda.',
                'href' => route('admin.shipments.index'),
                'count' => $stats['active_shipments'].' berjalan',
                'state' => $stats['allocations_without_shipment'] > 0 ? 'warning' : ($stats['active_shipments'] > 0 ? 'active' : 'idle'),
            ],
            [
                'title' => 'Audit Laporan & Aduan',
                'hint' => 'Tinjau laporan dampak yayasan & selesaikan pengaduan terbuka.',
                'href' => $stats['pending_reports'] > 0 ? route('admin.reports.index') : route('admin.governance.index'),
                'count' => $stats['total_governance'].' terbuka',
                'state' => $stats['total_governance'] > 0 ? 'warning' : 'done',
            ],
        ];
    @endphp

    {{-- 1. Visual 4-Step Admin Governance & Distribution Pipeline --}}
    <x-workflow-steps
        title="Alur Pengelolaan Platform"
        subtitle="Pantau dan selesaikan antrean dari verifikasi awal hingga audit laporan dampak."
        :steps="$adminSteps"
    />

    {{-- 2. Unified Priority Queue (Direct Deep-Links into Right Tabs) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="gd-card space-y-3.5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Verifikasi Yayasan</h2>
                    <p class="text-xs text-slate-500">{{ $stats['pending_foundations'] }} menunggu keputusan</p>
                </div>
                <a href="{{ route('admin.verifications.index', ['tab' => 'foundations']) }}" class="gd-btn-outline text-xs py-1.5 px-2.5">Tinjau</a>
            </div>
            @forelse($pendingFoundations as $f)
                <div class="gd-panel flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <p class="font-medium text-slate-900 truncate">{{ $f->name }}</p>
                        <p class="text-slate-500 truncate">{{ $f->city }}, {{ $f->province }}</p>
                    </div>
                    <x-status-badge :status="$f->verification_status" />
                </div>
            @empty
                <p class="text-xs text-slate-500 py-2">Tidak ada antrean yayasan.</p>
            @endforelse
        </div>

        <div class="gd-card space-y-3.5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Persetujuan Program</h2>
                    <p class="text-xs text-slate-500">{{ $stats['pending_events'] }} menunggu publikasi</p>
                </div>
                <a href="{{ route('admin.verifications.index', ['tab' => 'events']) }}" class="gd-btn-outline text-xs py-1.5 px-2.5">Tinjau</a>
            </div>
            @forelse($pendingEvents as $e)
                <div class="gd-panel flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <p class="font-medium text-slate-900 truncate">{{ $e->title }}</p>
                        <p class="text-slate-500 truncate">{{ $e->foundation->name }}</p>
                    </div>
                    <x-status-badge :status="$e->status" />
                </div>
            @empty
                <p class="text-xs text-slate-500 py-2">Tidak ada antrean program.</p>
            @endforelse
        </div>

        <div class="gd-card space-y-3.5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Review Donasi Barang</h2>
                    <p class="text-xs text-slate-500">{{ $stats['pending_donations'] }} menunggu izin kirim</p>
                </div>
                <a href="{{ route('admin.verifications.index', ['tab' => 'donations']) }}" class="gd-btn-outline text-xs py-1.5 px-2.5">Tinjau</a>
            </div>
            @forelse($pendingDonations as $d)
                <div class="gd-panel flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <p class="font-medium text-slate-900 truncate">{{ $d->items->pluck('name')->implode(', ') }}</p>
                        <p class="text-slate-500 truncate"><span class="font-mono">{{ $d->reference_code }}</span> · {{ $d->donor->name }}</p>
                    </div>
                    <x-status-badge :status="$d->submission_status" />
                </div>
            @empty
                <p class="text-xs text-slate-500 py-2">Tidak ada antrean donasi.</p>
            @endforelse
        </div>
    </div>

    {{-- 3. Compact Platform Health Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Total Pengguna</p>
            <p class="text-2xl font-medium text-slate-900 mt-1">{{ $stats['users'] }}</p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Barang Tersalurkan</p>
            <p class="text-2xl font-medium text-emerald-600 mt-1">{{ number_format($stats['dispatched_stock']) }}</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="gd-card gd-card-hover p-4 sm:p-5 no-underline">
            <p class="text-xs text-slate-500">Laporan Dampak Pending</p>
            <p class="text-2xl font-medium {{ $stats['pending_reports'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1">{{ $stats['pending_reports'] }}</p>
        </a>
        <a href="{{ route('admin.governance.index') }}" class="gd-card gd-card-hover p-4 sm:p-5 no-underline">
            <p class="text-xs text-slate-500">Pengaduan Terbuka</p>
            <p class="text-2xl font-medium {{ $stats['open_complaints'] > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1">{{ $stats['open_complaints'] }}</p>
        </a>
    </div>
@endsection
