@extends('layouts.app')

@section('title', 'Papan Kebutuhan Barang — GoDonate')

@section('content')
    @php
        $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('priority') || request()->filled('province');
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            {{-- Editorial Header --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl space-y-3">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Papan Kebutuhan</p>
                    <h1 class="text-3xl sm:text-[38px] gd-section-title">Barang yang Sedang Dibutuhkan</h1>
                    <p class="text-[15px] text-slate-600 leading-relaxed">
                        Temukan barang spesifik yang dibutuhkan sekolah, posyandu, dan komunitas di daerah 3T lalu kirim lewat Donation Hub.
                    </p>
                </div>
            </div>

            {{-- Uniform 1-Click Category Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a
                    href="{{ route('needs.index', request()->except(['category', 'page'])) }}"
                    class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ ! request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                >
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    @php $activeCat = request('category') === $cat->id; @endphp
                    <a
                        href="{{ route('needs.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                        class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ $activeCat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                    >
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            {{-- Uniform Search & Filter Bar --}}
            <form method="GET" action="{{ route('needs.index') }}" class="gd-card p-3.5 sm:p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <div class="lg:col-span-5 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang atau program..." class="gd-input pl-10 text-sm">
                </div>

                <select name="priority" class="gd-input lg:col-span-2 text-sm" aria-label="Filter prioritas">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" @selected(request('priority') === 'urgent')>Mendesak (Urgent)</option>
                    <option value="high" @selected(request('priority') === 'high')>Prioritas Tinggi</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Normal</option>
                </select>

                <select name="province" class="gd-input lg:col-span-3 text-sm" aria-label="Filter provinsi">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="gd-btn-primary w-full text-sm py-2.5">Cari</button>
                    @if($hasFilters)
                        <a href="{{ route('needs.index') }}" class="gd-btn-outline text-xs py-2.5 px-3 shrink-0">Reset</a>
                    @endif
                </div>
            </form>

            @if($needs->isEmpty())
                <x-empty-state title="Tidak ada kebutuhan yang cocok" description="Coba ubah filter atau kata kunci untuk melihat seluruh kebutuhan aktif." :actionUrl="route('needs.index')" actionLabel="Lihat Semua" />
            @else
                {{-- Minimal & Clean Need Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($needs as $need)
                        @php
                            $pct = $need->progressPercent();
                            $remaining = $need->remainingQuantity();
                            $isUrgent = $need->priority === 'urgent';
                            $isHigh = $need->priority === 'high';
                        @endphp
                        <article class="gd-card gd-card-hover p-5 flex flex-col justify-between gap-5">
                            <div class="space-y-3">
                                {{-- Top Meta Line --}}
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-medium text-slate-500">{{ $need->category?->name ?? 'Umum' }}</span>
                                    @if($isUrgent)
                                        <span class="inline-flex items-center gap-1.5 font-medium text-rose-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                                            Mendesak
                                        </span>
                                    @elseif($isHigh)
                                        <span class="inline-flex items-center gap-1.5 font-medium text-amber-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                                            Prioritas
                                        </span>
                                    @endif
                                </div>

                                {{-- Item Name & Program Context --}}
                                <div class="space-y-1">
                                    <h2 class="text-[17px] font-semibold text-slate-900 leading-snug">{{ $need->item_name }}</h2>
                                    <p class="text-xs text-slate-500 line-clamp-1">
                                        <a href="{{ route('events.show', $need->event) }}" class="hover:text-blue-600 transition-colors">{{ $need->event->title }}</a>
                                        @if($need->event->location?->province)
                                            <span> · {{ $need->event->location->province }}</span>
                                        @endif
                                    </p>
                                </div>

                                {{-- Clean Remaining Need + Progress Bar --}}
                                <div class="pt-1 space-y-2">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <p class="text-sm font-semibold text-slate-900">Butuh {{ number_format($remaining) }} {{ $need->unit }}</p>
                                        <span class="text-xs text-slate-400">Min. {{ $need->minimum_condition->label() }}</span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full {{ $isUrgent ? 'bg-rose-500' : 'bg-blue-600' }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Simple Footer --}}
                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-500">{{ $need->quantity_allocated }}/{{ $need->quantity_target }} terkumpul</span>
                                <a href="{{ route('donor.donations.create', ['event' => $need->event_id]) }}" class="gd-btn-ghost text-xs py-1.5 px-3 shrink-0">
                                    Donasikan
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $needs->links() }}</div>
            @endif
        </div>
    </section>
@endsection
