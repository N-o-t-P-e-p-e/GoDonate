@extends('layouts.dashboard')

@section('title', 'Dashboard Donatur — GoDonate')
@section('page_title', 'Ringkasan Donatur')

@section('content')
    @php
        $donorSteps = [
            [
                'title' => 'Daftarkan Barang',
                'hint' => 'Isi detail & foto barang layak pakai untuk event atau pool hub.',
                'href' => route('donor.donations.create'),
                'count' => $stats['total_donations'] > 0 ? $stats['total_donations'].' donasi' : 'Mulai',
                'state' => $stats['total_donations'] > 0 ? 'done' : 'active',
            ],
            [
                'title' => 'Verifikasi Admin',
                'hint' => 'Admin memeriksa kelayakan sebelum paket dikirim ke hub.',
                'href' => route('donor.donations.index'),
                'count' => $stats['pending_review'] > 0 ? $stats['pending_review'].' ditinjau' : 'Selesai',
                'state' => $stats['pending_review'] > 0 ? 'active' : ($stats['approved_donations'] > 0 ? 'done' : 'idle'),
            ],
            [
                'title' => 'Kirim & Isi Resi',
                'hint' => 'Kirim/antar paket ke hub lalu masukkan nomor resi pengiriman.',
                'href' => $needsTrackingDonations->isNotEmpty() ? route('donor.donations.show', $needsTrackingDonations->first()).'#pengiriman' : route('donor.donations.index'),
                'count' => $stats['needs_tracking'] > 0 ? $stats['needs_tracking'].' perlu resi' : 'Beres',
                'state' => $stats['needs_tracking'] > 0 ? 'warning' : ($stats['in_progress'] > 0 ? 'done' : 'idle'),
            ],
            [
                'title' => 'Pantau Penyaluran',
                'hint' => 'Inspeksi hub, alokasi event, hingga laporan dampak yayasan.',
                'href' => route('donor.donations.index'),
                'count' => $stats['total_items_actual'] > 0 ? $stats['total_items_actual'].' unit lolos' : $stats['in_progress'].' berjalan',
                'state' => $stats['total_items_actual'] > 0 ? 'done' : ($stats['in_progress'] > 0 ? 'active' : 'idle'),
            ],
        ];
    @endphp

    {{-- 1. Visual Donor Journey --}}
    <x-workflow-steps
        title="Alur Donasi Barang Anda"
        subtitle="Ikuti 4 tahap sederhana dari pendaftaran hingga barang diterima masyarakat."
        :steps="$donorSteps"
    />

    {{-- 2. Immediate Action Banner (only shown when user has something to do now) --}}
    @if($needsTrackingDonations->isNotEmpty() || $needsRevisionDonations->isNotEmpty())
        <section class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 space-y-3" aria-label="Perlu tindakan Anda">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Perlu Tindakan Anda Sekarang</p>
                    <p class="text-sm text-amber-950 mt-0.5">Selesaikan langkah ini agar paket Anda segera diproses di Donation Hub.</p>
                </div>
            </div>
            <div class="space-y-2.5">
                @foreach($needsTrackingDonations as $don)
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900">
                                <span class="font-mono text-xs text-blue-700 mr-1.5">{{ $don->reference_code }}</span>
                                {{ $don->items->pluck('name')->implode(', ') }}
                            </p>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Pengajuan disetujui — kirim ke <span class="font-medium text-slate-800">{{ $don->warehouse?->name ?? 'Donation Hub' }}</span> lalu masukkan nomor resi.
                            </p>
                        </div>
                        <a href="{{ route('donor.donations.show', $don) }}#pengiriman" class="gd-btn-primary text-xs py-2 px-3.5 shrink-0">Isi Resi Sekarang</a>
                    </div>
                @endforeach

                @foreach($needsRevisionDonations as $don)
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900">
                                <span class="font-mono text-xs text-amber-700 mr-1.5">{{ $don->reference_code }}</span>
                                {{ $don->items->pluck('name')->implode(', ') }}
                            </p>
                            <p class="text-xs text-slate-600 mt-0.5">Admin meminta perbaikan data: {{ $don->review_notes ?? 'Periksa detail donasi Anda.' }}</p>
                        </div>
                        <a href="{{ route('donor.donations.show', $don) }}" class="gd-btn-outline text-xs py-2 px-3.5 shrink-0">Lihat Catatan</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. Compact Summary + Recent Donations & Side Context --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <div class="grid grid-cols-3 gap-3 sm:gap-4">
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Total Donasi</p>
                    <p class="text-2xl font-medium text-slate-900 mt-1">{{ $stats['total_donations'] }}</p>
                </div>
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Unit Diajukan</p>
                    <p class="text-2xl font-medium text-slate-900 mt-1">{{ number_format($stats['total_items_declared']) }}</p>
                </div>
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Lolos Inspeksi Hub</p>
                    <p class="text-2xl font-medium text-emerald-600 mt-1">{{ number_format($stats['total_items_actual']) }}</p>
                </div>
            </div>

            <div class="gd-card space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-medium text-slate-900">Donasi Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Klik Lacak untuk melihat posisi barang secara lengkap.</p>
                    </div>
                    <a href="{{ route('donor.donations.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lihat semua</a>
                </div>

                @if($donations->isEmpty())
                    <x-empty-state
                        title="Belum ada donasi barang"
                        description="Mulai kirim barang layak pakai pertama Anda dan pantau perjalanannya hingga diterima masyarakat."
                        :actionUrl="route('donor.donations.create')"
                        actionLabel="Mulai Donasi Pertama"
                    />
                @else
                    <div class="space-y-3">
                        @foreach($donations->take(5) as $donation)
                            @php
                                $sub = $donation->submission_status->value;
                                $ship = $donation->shipping_status->value;
                                $hint = match (true) {
                                    in_array($sub, ['pending_review', 'under_review'], true) => 'Menunggu persetujuan admin sebelum dikirim.',
                                    $sub === 'approved' && in_array($ship, ['not_shipped', 'waiting_shipment'], true) && blank($donation->tracking_number) => 'Langkah Anda: kirim paket & isi nomor resi.',
                                    $ship === 'in_transit' => 'Paket menuju Donation Hub — menunggu petugas menerima.',
                                    $ship === 'received_at_hub' => 'Tiba di hub — sedang antre pemeriksaan fisik.',
                                    $ship === 'inspected' => 'Lolos inspeksi & siap/sedang disalurkan ke yayasan.',
                                    default => 'Buka halaman lacak untuk detail status terbaru.',
                                };
                            @endphp
                            <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-semibold text-slate-900">{{ $donation->reference_code }}</span>
                                        <x-status-badge :status="$donation->submission_status" />
                                        <x-status-badge :status="$donation->shipping_status" />
                                    </div>
                                    <p class="text-sm font-medium text-slate-900 truncate">{{ $donation->items->pluck('name')->implode(', ') }}</p>
                                    <p class="text-xs text-slate-500">{{ $hint }}</p>
                                </div>
                                <a href="{{ route('donor.donations.show', $donation) }}" class="gd-btn-outline text-xs shrink-0">Lacak</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="gd-card space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Program Sedang Butuh Barang</h3>
                    <a href="{{ route('needs.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua</a>
                </div>
                @foreach($recommendedEvents as $ev)
                    <a href="{{ route('donor.donations.create', ['event' => $ev->id]) }}" class="block gd-panel hover:border-slate-300 transition-colors no-underline">
                        <p class="text-sm font-medium text-slate-900">{{ $ev->title }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $ev->foundation->name }} · {{ $ev->location?->province }}</p>
                        <p class="text-[11px] font-medium text-blue-600 mt-1.5">Donasi ke program ini →</p>
                    </a>
                @endforeach
            </div>

            <div class="gd-card space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Notifikasi Terbaru</h3>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua</a>
                </div>
                @forelse($recentNotifications as $notif)
                    <div class="text-xs pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                        <p class="font-medium text-slate-800">{{ $notif->title }}</p>
                        <p class="text-slate-500 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada notifikasi baru.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
