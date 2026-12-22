@extends('layouts.app')

@section('title', 'Yayasan Terverifikasi — GoDonate')

@section('content')
    @php
        $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('province');
        $resolveImg = fn (?string $path, string $fallback) => $path
            ? (str_starts_with($path, 'http') || str_starts_with($path, '/images/') ? $path : asset('storage/'.$path))
            : $fallback;
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            {{-- Editorial Header --}}
            <div class="max-w-2xl space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Organisasi Mitra</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Yayasan Terverifikasi</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Seluruh lembaga telah melewati pemeriksaan dokumen legalitas dan rekam jejak program sosial sebelum dapat membuka penggalangan barang.
                </p>
            </div>

            {{-- Uniform 1-Click Category Pills + Daftarkan Yayasan on Far Right --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 overflow-x-auto min-w-0">
                    @if($categories->isNotEmpty())
                        <a
                            href="{{ route('foundations.index', request()->except(['category', 'page'])) }}"
                            class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ ! request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                        >
                            Semua Bidang
                        </a>
                        @foreach($categories as $cat)
                            @php $activeCat = request('category') === $cat; @endphp
                            <a
                                href="{{ route('foundations.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                                class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ $activeCat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                            >
                                {{ $cat }}
                            </a>
                        @endforeach
                    @endif
                </div>

                <a href="{{ route('foundation.register') }}" class="gd-btn-outline text-xs sm:text-sm py-2 px-4 shrink-0">
                    + Daftarkan Yayasan
                </a>
            </div>

            {{-- Uniform Search & Filter Bar --}}
            <form method="GET" action="{{ route('foundations.index') }}" class="gd-card p-3.5 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="lg:col-span-6 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama yayasan, kota, atau bidang..." class="gd-input pl-10 text-sm">
                </div>

                <select name="province" class="gd-input lg:col-span-4 text-sm" aria-label="Filter provinsi">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="gd-btn-primary w-full text-sm py-2.5">Cari</button>
                    @if($hasFilters)
                        <a href="{{ route('foundations.index') }}" class="gd-btn-outline text-xs py-2.5 px-3 shrink-0">Reset</a>
                    @endif
                </div>
            </form>

            @if($foundations->isEmpty())
                <x-empty-state title="Belum ada yayasan ditemukan" description="Coba ubah kata kunci atau reset filter pencarian Anda." :actionUrl="route('foundations.index')" actionLabel="Tampilkan Semua" />
            @else
                {{-- Redesigned Foundation Cards with Slim Cover + Overlapping Monogram/Logo --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($foundations as $foundation)
                        @php
                            $fCover = $resolveImg($foundation->cover_image, 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=900&q=80');
                            $initials = collect(explode(' ', $foundation->name))
                                ->filter()
                                ->take(2)
                                ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
                                ->implode('');
                        @endphp
                        <article class="gd-card gd-card-hover p-0 overflow-hidden flex flex-col justify-between">
                            <div>
                                {{-- Slim Cover Strip --}}
                                <div class="relative h-32 bg-slate-100 overflow-hidden">
                                    <img src="{{ $fCover }}" alt="{{ $foundation->name }}" loading="lazy" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/55 via-transparent to-transparent"></div>
                                    <span class="absolute top-3 right-3 text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-emerald-600/95 text-white shadow-xs">
                                        ✓ Terverifikasi
                                    </span>
                                </div>

                                <div class="px-5 pb-5">
                                    {{-- Overlapping Avatar + Category --}}
                                    <div class="flex items-end justify-between gap-2 -mt-6 relative z-10 mb-3">
                                        <span class="w-12 h-12 rounded-xl bg-white border-2 border-white shadow-sm text-slate-900 font-semibold text-sm inline-flex items-center justify-center overflow-hidden">
                                            @if($foundation->logo)
                                                <img src="{{ $resolveImg($foundation->logo, $fCover) }}" alt="Logo {{ $foundation->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ $initials }}
                                            @endif
                                        </span>
                                    </div>

                                    <div class="space-y-2">
                                        <h2 class="text-base font-semibold text-slate-900 leading-snug">
                                            <a href="{{ route('foundations.show', $foundation) }}" class="hover:text-blue-600 transition-colors no-underline text-slate-900">{{ $foundation->name }}</a>
                                        </h2>
                                        <p class="text-xs text-slate-500">{{ $foundation->city }}, {{ $foundation->province }}</p>
                                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $foundation->description }}</p>

                                        @if(!empty($foundation->focus_areas))
                                            <div class="flex flex-wrap gap-1.5 pt-1">
                                                @foreach(array_slice($foundation->focus_areas, 0, 2) as $area)
                                                    <span class="gd-pill text-[11px] bg-slate-50">{{ $area }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-500">
                                    <strong class="text-slate-800">{{ $foundation->events_count }}</strong> program ·
                                    <strong class="text-slate-800">{{ $foundation->impact_reports_count ?? 0 }}</strong> laporan
                                </span>
                                <a href="{{ route('foundations.show', $foundation) }}" class="font-medium text-blue-600 hover:text-blue-700 no-underline">Lihat Profil →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $foundations->links() }}</div>
            @endif
        </div>
    </section>
@endsection
