@extends('layouts.app')

@section('title', 'Program Donasi — GoDonate')

@section('content')
    @php
        $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('province') || request()->filled('status');
        $showSpotlight = ! $hasFilters && $events->currentPage() === 1 && $events->isNotEmpty();
        $featuredEvent = $showSpotlight ? $events->first() : null;
        $gridEvents = $showSpotlight ? $events->slice(1) : $events;
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            {{-- Editorial Header + Quick CTA --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl space-y-3">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Program Donasi Terverifikasi</p>
                    <h1 class="text-3xl sm:text-[38px] gd-section-title">Pilih Program yang Ingin Anda Bantu</h1>
                    <p class="text-[15px] text-slate-600 leading-relaxed">
                        Seluruh program diselenggarakan oleh yayasan terverifikasi dengan daftar kebutuhan barang dan progres penyaluran yang transparan.
                    </p>
                </div>
            </div>

            {{-- 1-Click Category Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a
                    href="{{ route('events.index', request()->except(['category', 'page'])) }}"
                    class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ ! request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                >
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    @php $activeCat = request('category') === $cat->id; @endphp
                    <a
                        href="{{ route('events.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                        class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ $activeCat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                    >
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            {{-- Clean Search, Province & Sort Bar --}}
            <form method="GET" action="{{ route('events.index') }}" class="gd-card p-3.5 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="lg:col-span-5 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama program atau kebutuhan..." class="gd-input pl-10 text-sm">
                </div>

                <select name="province" class="gd-input lg:col-span-3 text-sm" aria-label="Filter provinsi">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>

                <select name="sort" class="gd-input lg:col-span-2 text-sm" aria-label="Urutkan program">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="beneficiaries" @selected(request('sort') === 'beneficiaries')>Penerima Terbanyak</option>
                </select>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="gd-btn-primary w-full text-sm py-2.5">Cari</button>
                    @if($hasFilters || request('sort'))
                        <a href="{{ route('events.index') }}" class="gd-btn-outline text-xs py-2.5 px-3 shrink-0" title="Reset filter">Reset</a>
                    @endif
                </div>
            </form>

            @if($events->isEmpty())
                <x-empty-state
                    title="Belum ada program yang sesuai"
                    description="Coba ubah kata kunci atau reset filter untuk melihat seluruh program aktif."
                    :actionUrl="route('events.index')"
                    actionLabel="Tampilkan Semua"
                />
            @else
                {{-- Featured Spotlight Program (breaks monotony on main browse view) --}}
                @if($featuredEvent)
                    @php
                        $fPct = $featuredEvent->fulfillmentPercentage();
                        $fCover = $featuredEvent->cover_image
                            ? (str_starts_with($featuredEvent->cover_image, 'http') || str_starts_with($featuredEvent->cover_image, '/images/')
                                ? $featuredEvent->cover_image
                                : asset('storage/'.$featuredEvent->cover_image))
                            : 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1400&q=80';
                    @endphp
                    <article class="gd-card p-0 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                        <div class="lg:col-span-6 relative min-h-[240px] lg:min-h-[340px] bg-slate-100 overflow-hidden">
                            <img
                                src="{{ $fCover }}"
                                alt="{{ $featuredEvent->title }}"
                                onerror="this.onerror=null;this.src='/images/demo/event-sumba-library.svg';"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute top-4 left-4 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-900/90 text-white backdrop-blur-xs">Program Sorotan</span>
                                @if($featuredEvent->category)
                                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-white/95 text-slate-800 shadow-xs">{{ $featuredEvent->category->name }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-6">
                            <div class="space-y-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="inline-flex items-center gap-1.5 font-medium text-blue-700">
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.6 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z" clip-rule="evenodd"/></svg>
                                        <span>{{ $featuredEvent->foundation?->name }}</span>
                                    </span>
                                    @if($featuredEvent->location)
                                        <span class="text-slate-500">{{ $featuredEvent->location->regency }}, {{ $featuredEvent->location->province }}</span>
                                    @endif
                                </div>

                                <h2 class="text-2xl sm:text-[26px] font-semibold text-slate-900 tracking-tight leading-snug">
                                    <a href="{{ route('events.show', $featuredEvent) }}" class="hover:text-blue-600 transition-colors no-underline text-slate-900">
                                        {{ $featuredEvent->title }}
                                    </a>
                                </h2>

                                <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $featuredEvent->description }}
                                </p>

                                @if($featuredEvent->requirements->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 pt-1">
                                        @foreach($featuredEvent->requirements->take(3) as $req)
                                            <span class="gd-pill bg-slate-50 text-slate-700 border-slate-200/80 text-[11px]">
                                                {{ $req->item_name }} ({{ $req->remainingQuantity() }} lagi)
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-4 pt-4 border-t border-slate-100">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-slate-500">{{ number_format($featuredEvent->beneficiary_count) }} penerima manfaat</span>
                                        <span class="font-semibold text-slate-900">{{ $fPct }}% kebutuhan terpenuhi</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600 transition-all" style="width: {{ $fPct }}%"></div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('donor.donations.create', ['event' => $featuredEvent->id]) }}" class="gd-btn-primary text-xs sm:text-sm py-2.5 px-5">
                                        Donasikan Barang
                                    </a>
                                    <a href="{{ route('events.show', $featuredEvent) }}" class="gd-btn-outline text-xs sm:text-sm py-2.5 px-4">
                                        Lihat Detail Program
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endif

                {{-- Remaining Programs Grid --}}
                @if($gridEvents->isNotEmpty())
                    <div class="space-y-4">
                        @if($featuredEvent)
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-medium text-slate-900">Program Lainnya</h2>
                                <span class="text-xs text-slate-500">Menampilkan {{ $events->count() }} dari {{ $events->total() }} program</span>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($gridEvents as $event)
                                <x-event-card :event="$event" />
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>{{ $events->links() }}</div>
            @endif
        </div>
    </section>
@endsection
