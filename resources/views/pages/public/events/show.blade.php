@extends('layouts.app')

@section('title', $event->title.' — GoDonate')

@section('content')
    @php
        $resolveImg = fn (?string $path, string $fallback) => $path
            ? (str_starts_with($path, 'http') || str_starts_with($path, '/images/') ? $path : asset('storage/'.$path))
            : $fallback;

        $cover = $resolveImg($event->cover_image, 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1400&q=80');
        $pct = $event->fulfillmentPercentage();
        $totalTarget = (int) $event->requirements->sum('quantity_target');
        $totalAllocated = (int) $event->requirements->sum('quantity_allocated');
        $deadlineDate = $event->collection_deadline ?? $event->registration_end;

        $categoryIcons = [
            'education' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'clothing' => 'M6.5 4.5L9 3h6l2.5 1.5L21 8l-2.5 3.5L17 10.5V20H7v-9.5l-1.5 1L3 8l3.5-3.5z',
            'health' => 'M4.5 12.75l6 6 9-13.5M12 4.5v15m7.5-7.5h-15',
            'electronics' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'household' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            'infrastructure' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ];

        $fieldPhotos = $event->foundation?->media?->take(3) ?? collect();
        $shipmentCount = $event->allocations->flatMap->shipments->unique('id')->count();
        $contributeCount = $event->requirements->count() + $event->volunteerOpportunities->count();
    @endphp

    <section class="py-8 sm:py-10 px-4 sm:px-6 lg:px-8" x-data="{ tab: 'overview', copied: false }">
        <div class="gd-container space-y-6">
            {{-- Top Breadcrumb & Quick Actions --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('events.index') }}" class="gd-btn-text -ml-3 text-xs sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Daftar Program</span>
                </a>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                        class="gd-btn-outline text-xs py-1.5 px-3"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        <span x-text="copied ? 'Tautan tersalin' : 'Bagikan'">Bagikan</span>
                    </button>

                    @auth
                        <form method="POST" action="{{ route('saved.toggle') }}">
                            @csrf
                            <input type="hidden" name="type" value="event">
                            <input type="hidden" name="id" value="{{ $event->id }}">
                            <button type="submit" class="{{ $isSaved ? 'gd-btn-ghost' : 'gd-btn-outline' }} text-xs py-1.5 px-3">
                                {{ $isSaved ? '★ Tersimpan' : '☆ Simpan' }}
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            {{-- Visual Program Hero Banner + Metadata Strip --}}
            <div class="gd-card p-0 overflow-hidden">
                <div class="relative h-60 sm:h-80 bg-slate-900">
                    <img
                        src="{{ $cover }}"
                        alt="{{ $event->title }}"
                        onerror="this.onerror=null;this.src='/images/demo/event-sumba-library.svg';"
                        class="w-full h-full object-cover opacity-90"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/40 to-slate-900/10"></div>

                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 text-white space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$event->status" />
                            @if($event->category)
                                <span class="text-xs font-medium px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm border border-white/25">
                                    {{ $event->category->name }}
                                </span>
                            @endif
                            <a href="{{ route('foundations.show', $event->foundation) }}" class="text-xs font-medium px-3 py-1 rounded-full bg-blue-600/90 hover:bg-blue-600 text-white no-underline transition-colors">
                                ✓ {{ $event->foundation->name }}
                            </a>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight text-white max-w-4xl leading-tight">
                            {{ $event->title }}
                        </h1>

                        @if($event->location)
                            <p class="text-xs sm:text-sm text-slate-200 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $event->location->village }}, {{ $event->location->regency }}, {{ $event->location->province }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Key Info Strip --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-slate-100 bg-white text-xs sm:text-sm">
                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Target Penerima</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ number_format($event->beneficiary_count) }} Orang</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Kebutuhan Barang</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ $event->requirements->count() }} Jenis · {{ $pct }}%</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Batas Pengumpulan</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ $deadlineDate?->format('d M Y') ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Rencana Distribusi</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ $event->distribution_date?->format('d M Y') ?? 'Menyesuaikan' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main 2-Column Layout: 2 Focused Tabs (8) + Sticky Action Card (4) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start" id="program-tabs">
                {{-- Left Column: 2 Clean Tabs --}}
                <div class="lg:col-span-8 space-y-5">
                    <div class="flex items-center gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Bagian detail program">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'overview').toString()"
                            @click="tab = 'overview'"
                            class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium transition-colors cursor-pointer shrink-0"
                            :class="tab === 'overview' ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300'"
                        >
                            Ringkasan, Jadwal &amp; Dampak
                        </button>

                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(tab === 'contribute').toString()"
                            @click="tab = 'contribute'"
                            class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium transition-colors cursor-pointer shrink-0 inline-flex items-center gap-2"
                            :class="tab === 'contribute' ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300'"
                        >
                            <span>Kebutuhan &amp; Volunteer</span>
                            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="tab === 'contribute' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'">{{ $contributeCount }}</span>
                        </button>
                    </div>

                    {{-- TAB 1 (Default): Ringkasan, Galeri, Jadwal & Dampak --}}
                    <div x-show="tab === 'overview'" class="space-y-6">
                        {{-- Clean Narrative Overview (Uniform calm typography, no colored boxes) --}}
                        <div class="gd-card p-6 space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-1.5">
                                    <h3 class="text-sm font-semibold text-slate-900">Tujuan Utama</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $event->objectives }}</p>
                                </div>
                                <div class="space-y-1.5">
                                    <h3 class="text-sm font-semibold text-slate-900">Target &amp; Dampak</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $event->expected_impact ?? ($event->beneficiary_summary ?? number_format($event->beneficiary_count).' penerima manfaat di lokasi sasaran.') }}</p>
                                </div>
                            </div>

                            <div class="pt-5 border-t border-slate-100 space-y-1.5">
                                <h3 class="text-sm font-semibold text-slate-900">Ringkasan Kegiatan</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $event->description }}</p>
                                @if($event->location?->access_notes)
                                    <p class="text-xs text-slate-500 pt-1">Catatan akses lokasi: {{ $event->location->access_notes }}</p>
                                @endif
                            </div>

                            @if($fieldPhotos->isNotEmpty())
                                <div class="pt-5 border-t border-slate-100 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-sm font-semibold text-slate-900">Galeri Lapangan Penyelenggara</h3>
                                        <a href="{{ route('foundations.show', $event->foundation) }}" class="text-xs font-medium text-blue-600 hover:underline">Lihat semua foto</a>
                                    </div>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach($fieldPhotos as $photo)
                                            <div class="relative aspect-[4/3] rounded-xl overflow-hidden border border-slate-200/80 bg-slate-100">
                                                <img src="{{ $resolveImg($photo->image_path, $cover) }}" alt="{{ $photo->caption ?? $event->foundation->name }}" loading="lazy" class="w-full h-full object-cover">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Schedule & Distribution Transparency --}}
                        <div class="gd-card p-6 space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-semibold text-slate-900">Jadwal &amp; Transparansi Penyaluran</h3>
                                <span class="text-xs text-slate-500">{{ $event->allocations->count() }} alokasi · {{ $shipmentCount }} pengiriman</span>
                            </div>

                            <ol class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                <li class="gd-panel space-y-1">
                                    <p class="text-slate-500">1. Mulai Pengumpulan</p>
                                    <p class="text-sm font-semibold text-slate-900">{{ $event->registration_start?->format('d M Y') ?? '-' }}</p>
                                </li>
                                <li class="gd-panel space-y-1">
                                    <p class="text-slate-500">2. Batas Pengumpulan</p>
                                    <p class="text-sm font-semibold text-slate-900">{{ $deadlineDate?->format('d M Y') ?? '-' }}</p>
                                </li>
                                <li class="gd-panel space-y-1">
                                    <p class="text-slate-500">3. Rencana Distribusi</p>
                                    <p class="text-sm font-semibold text-slate-900">{{ $event->distribution_date?->format('d M Y') ?? 'Menyesuaikan' }}</p>
                                </li>
                            </ol>

                            @if($event->impactReport && $event->impactReport->status->value === 'approved')
                                <div class="pt-5 border-t border-slate-100 space-y-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-sm font-semibold text-slate-900">Data Dampak Tervalidasi</h4>
                                        <x-status-badge :status="$event->impactReport->status" />
                                    </div>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $event->impactReport->report_summary }}</p>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="gd-panel">
                                            <p class="text-xs text-slate-500">Penerima Dijangkau</p>
                                            <p class="text-xl font-semibold text-slate-900 mt-1">{{ number_format($event->impactReport->beneficiaries_reached) }} Orang</p>
                                        </div>
                                        <div class="gd-panel">
                                            <p class="text-xs text-slate-500">Barang Disalurkan</p>
                                            <p class="text-xl font-semibold text-emerald-600 mt-1">{{ number_format($event->impactReport->items_distributed) }} Unit</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Related Stories / Articles --}}
                            @if($relatedStories->isNotEmpty())
                                <div class="pt-5 border-t border-slate-100 space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-sm font-semibold text-slate-900">Cerita &amp; Artikel Dampak</h4>
                                        <a href="{{ route('stories.index') }}" class="text-xs font-medium text-blue-600 hover:underline">Semua cerita</a>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        @foreach($relatedStories as $story)
                                            @php
                                                $sCover = $resolveImg($story->cover_image, 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80');
                                            @endphp
                                            <a href="{{ route('stories.show', $story) }}" class="group rounded-xl border border-slate-200/80 overflow-hidden bg-white hover:border-slate-300 transition-all no-underline flex flex-col">
                                                <div class="aspect-[16/9] bg-slate-100 overflow-hidden">
                                                    <img src="{{ $sCover }}" alt="{{ $story->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                                </div>
                                                <div class="p-3.5 space-y-1.5 flex-1">
                                                    <span class="gd-pill text-[10px]">{{ ucfirst($story->category) }}</span>
                                                    <p class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug line-clamp-2">{{ $story->title }}</p>
                                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $story->excerpt }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- TAB 2: Kebutuhan Barang & Volunteer (Unified Cards) --}}
                    <div x-cloak x-show="tab === 'contribute'" class="space-y-6">
                        {{-- Item Requirements Cards --}}
                        <div class="space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-base font-semibold text-slate-900">Kebutuhan Barang ({{ $event->requirements->count() }})</h2>
                                <span class="text-xs text-slate-500">{{ $pct }}% terpenuhi</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($event->requirements as $req)
                                    @php
                                        $reqPct = $req->progressPercent();
                                        $remaining = $req->remainingQuantity();
                                        $iconPath = $categoryIcons[$req->category?->slug ?? ''] ?? 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4';
                                        $prioStyle = match ($req->priority) {
                                            'urgent' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'high' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <div class="gd-card p-5 flex flex-col justify-between gap-4">
                                        <div class="space-y-3">
                                            <div class="flex items-start justify-between gap-3">
                                                <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconPath }}"/></svg>
                                                </span>
                                                <span class="gd-pill text-[10px] {{ $prioStyle }}">{{ strtoupper($req->priority) }}</span>
                                            </div>

                                            <div>
                                                <h3 class="text-base font-semibold text-slate-900 leading-snug">{{ $req->item_name }}</h3>
                                                <p class="text-xs text-slate-500 mt-1">{{ $req->category?->name ?? 'Umum' }} · Min. {{ $req->minimum_condition->label() }}</p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3 flex items-baseline justify-between">
                                                <span class="text-xs text-slate-500">{{ $remaining > 0 ? 'Masih dibutuhkan' : 'Status' }}</span>
                                                <span class="text-base font-semibold {{ $remaining > 0 ? 'text-slate-900' : 'text-emerald-700' }}">
                                                    {{ $remaining > 0 ? "{$remaining} {$req->unit}" : 'Terpenuhi ✓' }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            <div class="space-y-1">
                                                <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                                    <div class="h-full rounded-full {{ $reqPct >= 100 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $reqPct }}%"></div>
                                                </div>
                                                <div class="flex justify-between text-[11px] text-slate-500">
                                                    <span>{{ $req->quantity_allocated }} / {{ $req->quantity_target }} {{ $req->unit }}</span>
                                                    <span class="font-medium text-slate-700">{{ $reqPct }}%</span>
                                                </div>
                                            </div>

                                            @if($remaining > 0)
                                                <a href="{{ route('donor.donations.create', ['event' => $event->id]) }}" class="gd-btn-ghost w-full text-xs py-2">
                                                    Donasikan Barang Ini
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Volunteer Opportunities Cards (in same tab) --}}
                        <div id="volunteer-section" class="pt-6 border-t border-slate-200/70 space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-base font-semibold text-slate-900">Kesempatan Volunteer ({{ $event->volunteerOpportunities->count() }})</h2>
                                <span class="text-xs text-slate-500">Sertifikat resmi tervalidasi</span>
                            </div>

                            @if($event->volunteerOpportunities->isEmpty())
                                <div class="gd-card p-6 text-center">
                                    <p class="text-sm font-medium text-slate-700">Belum ada posisi volunteer terbuka pada program ini</p>
                                    <p class="text-xs text-slate-500 mt-1">Anda tetap dapat berkontribusi melalui donasi barang di atas.</p>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($event->volunteerOpportunities as $opp)
                                        <div class="gd-card p-5 flex flex-col justify-between gap-4">
                                            <div class="space-y-3">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="gd-pill text-[11px]">{{ ucfirst($opp->category) }}</span>
                                                    <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">Sisa {{ $opp->remainingSlots() }} slot</span>
                                                </div>

                                                <div>
                                                    <h3 class="text-base font-semibold text-slate-900 leading-snug">{{ $opp->title }}</h3>
                                                    <p class="text-xs text-slate-600 line-clamp-2 mt-1 leading-relaxed">{{ $opp->description }}</p>
                                                </div>

                                                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3 text-xs text-slate-600 space-y-1">
                                                    <p class="truncate"><span class="text-slate-400">Lokasi:</span> <strong class="text-slate-800">{{ $opp->location }}</strong></p>
                                                    <p><span class="text-slate-400">Jadwal:</span> <strong class="text-slate-800">{{ $opp->start_date->format('d M') }} – {{ $opp->end_date->format('d M Y') }}</strong></p>
                                                </div>
                                            </div>

                                            <a href="{{ route('volunteers.show', $opp) }}" class="gd-btn-primary w-full text-xs py-2">
                                                Lihat Syarat &amp; Daftar
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Sticky Sidebar (4) --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                    <div class="gd-card p-6 space-y-5">
                        <div class="space-y-3">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-xs font-medium text-slate-500">Progres Pemenuhan</span>
                                <span class="text-2xl font-semibold text-slate-900">{{ $pct }}%</span>
                            </div>
                            <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $pct >= 80 ? 'bg-emerald-500' : 'bg-blue-600' }} transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-500">
                                <span><strong class="text-slate-900">{{ number_format($totalAllocated) }}</strong> dialokasikan</span>
                                <span>Target <strong class="text-slate-900">{{ number_format($totalTarget) }}</strong> unit</span>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <a href="{{ route('donor.donations.create', ['event' => $event->id]) }}" class="gd-btn-primary w-full py-3 text-sm">
                                Donasikan Barang
                            </a>
                            @if($event->volunteerOpportunities->isNotEmpty())
                                <button type="button" @click="tab = 'contribute'; $nextTick(() => document.getElementById('volunteer-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' }))" class="gd-btn-ghost w-full py-2.5 text-sm cursor-pointer">
                                    Daftar Volunteer ({{ $event->volunteerOpportunities->count() }} Posisi)
                                </button>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-400">Penyelenggara</p>
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $event->foundation->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $event->foundation->city }}, {{ $event->foundation->province }}</p>
                            </div>
                            <a href="{{ route('foundations.show', $event->foundation) }}" class="gd-btn-outline text-xs py-1.5 px-3 shrink-0">Profil</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
