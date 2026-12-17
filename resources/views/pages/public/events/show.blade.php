@extends('layouts.app')

@section('title', $event->title.' — GoDonate')

@section('content')
    @php
        $cover = $event->cover_image
            ? (str_starts_with($event->cover_image, 'http') || str_starts_with($event->cover_image, '/images/') ? $event->cover_image : asset('storage/'.$event->cover_image))
            : 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80';
        $pct = $event->fulfillmentPercentage();
    @endphp

    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-6">
            <div class="flex items-center justify-between gap-4 text-xs text-slate-500">
                <a href="{{ route('events.index') }}" class="hover:text-slate-900 transition-colors">← Kembali ke Daftar Program</a>
                @auth
                    <form method="POST" action="{{ route('saved.toggle') }}">
                        @csrf
                        <input type="hidden" name="type" value="event">
                        <input type="hidden" name="id" value="{{ $event->id }}">
                        <button type="submit" class="gd-btn-outline text-xs">
                            {{ $isSaved ? '★ Tersimpan' : '☆ Simpan Program' }}
                        </button>
                    </form>
                @endauth
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                <div class="lg:col-span-7 space-y-6">
                    <div class="gd-card p-0 overflow-hidden">
                        <div class="aspect-[16/9] bg-slate-100 border-b border-slate-100">
                            <img src="{{ $cover }}" alt="{{ $event->title }}" onerror="this.onerror=null;this.src='/images/demo/event-sumba-library.svg';" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 sm:p-8 space-y-5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <x-status-badge :status="$event->status" />
                                @if($event->category)
                                    <span class="gd-pill">{{ $event->category->name }}</span>
                                @endif
                                <a href="{{ route('foundations.show', $event->foundation) }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">
                                    ✓ {{ $event->foundation->name }}
                                </a>
                            </div>

                            <h1 class="text-2xl sm:text-[32px] font-medium tracking-tight leading-snug text-slate-900">{{ $event->title }}</h1>

                            <p class="text-[15px] text-slate-700 leading-relaxed">{{ $event->objectives }}</p>

                            <div class="pt-5 border-t border-slate-100 space-y-3 text-sm text-slate-600 leading-relaxed">
                                <h2 class="text-base font-medium text-slate-900">Tentang Program</h2>
                                <p>{{ $event->description }}</p>
                                @if($event->expected_impact)
                                    <p class="text-slate-700">Dampak diharapkan: {{ $event->expected_impact }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="gd-card space-y-2">
                            <p class="text-xs text-slate-500">Penerima Manfaat</p>
                            <p class="text-2xl font-medium text-slate-900">{{ number_format($event->beneficiary_count) }} Orang</p>
                            <p class="text-sm text-slate-600">{{ $event->beneficiary_summary ?? 'Masyarakat dan pelajar di lokasi sasaran.' }}</p>
                        </div>

                        <div class="gd-card space-y-2">
                            <p class="text-xs text-slate-500">Lokasi Penyaluran</p>
                            @if($event->location)
                                <p class="text-base font-medium text-slate-900">{{ $event->location->village }}, {{ $event->location->regency }}</p>
                                <p class="text-sm text-slate-600">{{ $event->location->province }}</p>
                                @if($event->location->access_notes)
                                    <p class="text-xs text-slate-500 pt-2 border-t border-slate-100">{{ $event->location->access_notes }}</p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="gd-card space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-medium text-slate-900">Daftar Kebutuhan Barang</h2>
                            <span class="text-xs font-medium text-blue-600">{{ $pct }}% terpenuhi</span>
                        </div>

                        <div class="space-y-3">
                            @foreach($event->requirements as $req)
                                <div class="gd-panel space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p class="text-sm font-medium text-slate-900">{{ $req->item_name }}</p>
                                            <p class="text-xs text-slate-500">Min. kondisi: {{ $req->minimum_condition->label() }}</p>
                                        </div>
                                        <span class="gd-pill">{{ strtoupper($req->priority) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ $req->progressPercent() }}%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-slate-500">
                                        <span>Dialokasikan: {{ $req->quantity_allocated }} {{ $req->unit }}</span>
                                        <span>Target: {{ $req->quantity_target }} {{ $req->unit }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($event->impactReport && $event->impactReport->status->value === 'approved')
                        <div class="gd-card space-y-4 bg-emerald-50/40 border-emerald-200">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-medium text-slate-900">Laporan Dampak Tervalidasi</h2>
                                <x-status-badge :status="$event->impactReport->status" />
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ $event->impactReport->report_summary }}</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white rounded-xl p-4 border border-emerald-100">
                                    <p class="text-xs text-slate-500">Penerima Dijangkau</p>
                                    <p class="text-xl font-medium text-slate-900 mt-1">{{ number_format($event->impactReport->beneficiaries_reached) }}</p>
                                </div>
                                <div class="bg-white rounded-xl p-4 border border-emerald-100">
                                    <p class="text-xs text-slate-500">Barang Disalurkan</p>
                                    <p class="text-xl font-medium text-slate-900 mt-1">{{ number_format($event->impactReport->items_distributed) }} unit</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="gd-card space-y-4">
                        <h2 class="text-xl font-medium text-slate-900">Ikut Berkontribusi</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Kirim barang layak pakai melalui Donation Hub untuk diperiksa kualitasnya sebelum disalurkan ke lokasi tujuan.
                        </p>
                        <div class="space-y-2.5 pt-1">
                            <a href="{{ route('donor.donations.create', ['event' => $event->id]) }}" class="gd-btn-primary w-full py-3">
                                Donasikan Barang
                            </a>
                            @if($event->volunteerOpportunities->isNotEmpty())
                                <a href="#volunteer-section" class="gd-btn-ghost w-full py-3">
                                    Daftar sebagai Volunteer ({{ $event->volunteerOpportunities->count() }} Posisi)
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="gd-card space-y-3">
                        <h3 class="text-base font-medium text-slate-900">Jadwal Program</h3>
                        <dl class="divide-y divide-slate-100 text-sm">
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500">Mulai Pengumpulan</dt>
                                <dd class="text-slate-900 font-medium">{{ $event->registration_start?->format('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500">Batas Pengumpulan</dt>
                                <dd class="text-slate-900 font-medium">{{ $event->collection_deadline?->format('d M Y') ?? $event->registration_end?->format('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500">Rencana Distribusi</dt>
                                <dd class="text-slate-900 font-medium">{{ $event->distribution_date?->format('d M Y') ?? 'Menyesuaikan' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div id="volunteer-section" class="gd-card space-y-4">
                        <h3 class="text-base font-medium text-slate-900">Kesempatan Volunteer</h3>
                        @forelse($event->volunteerOpportunities as $opp)
                            <div class="gd-panel space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-medium text-slate-900">{{ $opp->title }}</span>
                                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $opp->remainingSlots() }} slot</span>
                                </div>
                                <p class="text-xs text-slate-600">{{ $opp->description }}</p>
                                <a href="{{ route('volunteers.show', $opp) }}" class="inline-block text-xs font-medium text-blue-600 hover:text-blue-700 pt-1">Lihat Syarat &amp; Daftar →</a>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada posisi volunteer terbuka pada program ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
