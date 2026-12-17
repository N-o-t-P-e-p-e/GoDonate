@extends('layouts.dashboard')

@section('title', 'Dashboard Donatur — GoDonate')
@section('page_title', 'Ringkasan Donatur')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Total Pengajuan</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['total_donations'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Donasi Disetujui</p>
            <p class="text-3xl font-medium text-emerald-600 mt-1.5">{{ $stats['approved_donations'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Barang Didaftarkan</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['total_items_declared'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Lolos Inspeksi Hub</p>
            <p class="text-3xl font-medium text-blue-600 mt-1.5">{{ $stats['total_items_actual'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 gd-card space-y-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-medium text-slate-900">Donasi Terbaru</h2>
                <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary text-xs py-2 px-3.5">+ Donasikan Barang</a>
            </div>

            @if($donations->isEmpty())
                <x-empty-state
                    title="Belum ada donasi barang"
                    description="Mulai kirim barang layak pakai pertama Anda dan pantau perjalanannya hingga diterima masyarakat."
                    :actionUrl="route('donor.donations.create')"
                    actionLabel="Mulai Donasi"
                />
            @else
                <div class="space-y-3">
                    @foreach($donations->take(5) as $donation)
                        <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-medium text-slate-900">{{ $donation->reference_code }}</span>
                                    <x-status-badge :status="$donation->submission_status" />
                                    <x-status-badge :status="$donation->shipping_status" />
                                </div>
                                <p class="text-sm font-medium text-slate-800">{{ $donation->items->pluck('name')->implode(', ') }}</p>
                                <p class="text-xs text-slate-500">{{ $donation->event ? $donation->event->title : 'Pool Umum Donation Hub' }}</p>
                            </div>
                            <a href="{{ route('donor.donations.show', $donation) }}" class="gd-btn-outline text-xs shrink-0">Lacak →</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="gd-card space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-medium text-slate-900">Notifikasi</h3>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua →</a>
                </div>
                @forelse($recentNotifications as $notif)
                    <div class="text-xs pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                        <p class="font-medium text-slate-800">{{ $notif->title }}</p>
                        <p class="text-slate-500 mt-1">{{ $notif->message }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada notifikasi baru.</p>
                @endforelse
            </div>

            <div class="gd-card space-y-3">
                <h3 class="text-base font-medium text-slate-900">Program Rekomendasi</h3>
                @foreach($recommendedEvents as $ev)
                    <a href="{{ route('events.show', $ev) }}" class="block gd-panel hover:border-slate-300 transition-colors">
                        <p class="text-sm font-medium text-slate-900">{{ $ev->title }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $ev->foundation->name }} · {{ $ev->location?->province }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
