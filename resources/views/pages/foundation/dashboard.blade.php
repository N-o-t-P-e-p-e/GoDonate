@extends('layouts.dashboard')

@section('title', 'Dashboard Yayasan — GoDonate')
@section('page_title', $foundation->name)

@section('content')
    @php
        $isApproved = $foundation->isApproved();
        $foundationSteps = [
            [
                'title' => 'Verifikasi Yayasan',
                'hint' => $isApproved ? 'Legalitas terverifikasi — yayasan siap membuka program.' : 'Tunggu persetujuan admin atas dokumen legalitas Anda.',
                'href' => route('foundation.profile'),
                'count' => $isApproved ? 'Terverifikasi' : $foundation->verification_status->label(),
                'state' => $isApproved ? 'done' : 'warning',
            ],
            [
                'title' => 'Buat & Ajukan Program',
                'hint' => 'Tentukan kebutuhan barang & kuota volunteer lalu ajukan publikasi.',
                'href' => $isApproved ? route('foundation.events.create') : route('foundation.events.index'),
                'count' => $stats['active_events'].' aktif',
                'state' => $stats['draft_or_revision'] > 0 ? 'warning' : ($stats['active_events'] > 0 ? 'done' : ($isApproved ? 'active' : 'idle')),
            ],
            [
                'title' => 'Terima Barang & Relawan',
                'hint' => 'Konfirmasi kiriman dari hub & kelola pendaftar volunteer.',
                'href' => $stats['awaiting_confirmation'] > 0 ? route('foundation.shipments.index') : route('foundation.volunteers.index'),
                'count' => ($stats['awaiting_confirmation'] + $stats['pending_volunteers']).' antrean',
                'state' => ($stats['awaiting_confirmation'] + $stats['pending_volunteers']) > 0 ? 'warning' : 'idle',
            ],
            [
                'title' => 'Kirim Laporan Dampak',
                'hint' => 'Unggah bukti penyaluran agar donatur melihat dampak nyata.',
                'href' => $eventsNeedingReport->isNotEmpty() ? route('foundation.reports.create', $eventsNeedingReport->first()) : route('foundation.events.index'),
                'count' => $stats['events_needing_report'] > 0 ? $stats['events_needing_report'].' belum lapor' : 'Lengkap',
                'state' => $stats['events_needing_report'] > 0 ? 'active' : ($stats['completed_distributions'] > 0 ? 'done' : 'idle'),
            ],
        ];

        $hasUrgentTasks = ! $isApproved
            || $actionableShipments->isNotEmpty()
            || $pendingVolunteerApps->isNotEmpty()
            || $draftOrRevisionEvents->isNotEmpty();
    @endphp

    {{-- 1. Visual Foundation Pipeline --}}
    <x-workflow-steps
        title="Alur Operasional Yayasan"
        subtitle="Kelola program sosial dari pengajuan hingga laporan dampak penerima manfaat."
        :steps="$foundationSteps"
    />

    {{-- 2. Focused Action Queue --}}
    @if($hasUrgentTasks)
        <section class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 space-y-3" aria-label="Perlu tindakan yayasan">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Perlu Tindakan Yayasan Sekarang</p>
                <p class="text-sm text-amber-950 mt-0.5">Tugas prioritas agar penyaluran barang dan koordinasi relawan berjalan lancar.</p>
            </div>

            <div class="space-y-2.5">
                @unless($isApproved)
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900">Verifikasi yayasan sedang berstatus: {{ $foundation->verification_status->label() }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $foundation->verification_notes ?? 'Admin platform sedang memeriksa dokumen legalitas yayasan Anda.' }}</p>
                        </div>
                        <a href="{{ route('foundation.profile') }}" class="gd-btn-outline text-xs shrink-0">Lihat Profil &amp; Dokumen</a>
                    </div>
                @endunless

                @foreach($actionableShipments->take(3) as $ship)
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900">
                                <span class="font-mono text-xs text-blue-700 mr-1.5">{{ $ship->shipment_code }}</span>
                                {{ $ship->allocation->event->title }}
                            </p>
                            <p class="text-xs text-slate-600 mt-0.5">Pengiriman barang dari Donation Hub menunggu konfirmasi penerimaan.</p>
                        </div>
                        <a href="{{ route('foundation.shipments.index') }}" class="gd-btn-primary text-xs py-2 px-3.5 shrink-0">Konfirmasi Barang</a>
                    </div>
                @endforeach

                @if($pendingVolunteerApps->isNotEmpty())
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $pendingVolunteerApps->count() }} pendaftar volunteer menunggu seleksi</p>
                            <p class="text-xs text-slate-600 mt-0.5">Tinjau motivasi pendaftar dan terima relawan yang sesuai kebutuhan program.</p>
                        </div>
                        <a href="{{ route('foundation.volunteers.index') }}" class="gd-btn-ghost text-xs py-2 px-3.5 shrink-0">Seleksi Volunteer</a>
                    </div>
                @endif

                @foreach($draftOrRevisionEvents->take(2) as $ev)
                    <div class="bg-white rounded-xl border border-amber-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $ev->title }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ $ev->status->value === 'revision_required' ? 'Admin meminta revisi: '.($ev->review_notes ?? 'Periksa detail program.') : 'Masih berupa draft — lengkapi lalu ajukan ke admin.' }}
                            </p>
                        </div>
                        <a href="{{ route('foundation.events.edit', $ev) }}" class="gd-btn-outline text-xs shrink-0">Lanjutkan Program</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. Compact Summary + Programs & Incoming Goods --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Program Aktif</p>
            <p class="text-2xl font-medium text-emerald-600 mt-1">{{ $stats['active_events'] }}</p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Antre Seleksi Volunteer</p>
            <p class="text-2xl font-medium text-slate-900 mt-1">{{ $stats['pending_volunteers'] }}</p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Kiriman Berjalan</p>
            <p class="text-2xl font-medium text-blue-600 mt-1">{{ $stats['incoming_shipments'] }}</p>
        </div>
        <div class="gd-card p-4 sm:p-5">
            <p class="text-xs text-slate-500">Distribusi Diterima</p>
            <p class="text-2xl font-medium text-slate-900 mt-1">{{ $stats['completed_distributions'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-medium text-slate-900">Program Yayasan</h2>
                <a href="{{ route('foundation.events.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Kelola Semua</a>
            </div>
            @forelse($events->take(5) as $ev)
                <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$ev->status" />
                            <span class="text-xs text-slate-500">{{ $ev->fulfillmentPercentage() }}% terpenuhi</span>
                        </div>
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $ev->title }}</p>
                        <p class="text-xs text-slate-500">{{ $ev->requirements->count() }} kebutuhan barang · {{ $ev->volunteerOpportunities->count() }} posisi volunteer</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($ev->status->value === 'published' && ! $ev->impactReport)
                            <a href="{{ route('foundation.reports.create', $ev) }}" class="gd-btn-ghost text-xs py-1.5 px-3">Buat Laporan</a>
                        @endif
                        <a href="{{ route('foundation.events.edit', $ev) }}" class="gd-btn-outline text-xs">Kelola</a>
                    </div>
                </div>
            @empty
                <x-empty-state
                    title="Belum ada program dibuat"
                    description="Buat program sosial pertama Anda untuk mulai menerima alokasi barang dan relawan."
                    :actionUrl="$isApproved ? route('foundation.events.create') : route('foundation.profile')"
                    :actionLabel="$isApproved ? '+ Buat Program' : 'Cek Verifikasi'"
                />
            @endforelse
        </div>

        <div class="lg:col-span-5 gd-card space-y-4 self-start">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-medium text-slate-900">Pengiriman Barang Masuk</h2>
                <a href="{{ route('foundation.shipments.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua</a>
            </div>
            @forelse($shipments->take(5) as $ship)
                <div class="gd-panel flex items-center justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-semibold text-slate-900">{{ $ship->shipment_code }}</span>
                            <x-status-badge :status="$ship->status" />
                        </div>
                        <p class="text-xs text-slate-600 truncate">{{ $ship->allocation->event->title }}</p>
                    </div>
                    <a href="{{ route('foundation.shipments.index') }}" class="gd-btn-outline text-xs shrink-0">Lihat</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada pengiriman barang dari Donation Hub.</p>
            @endforelse
        </div>
    </div>
@endsection
