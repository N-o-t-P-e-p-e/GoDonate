@extends('layouts.app')

@section('title', 'Kesempatan Volunteer — GoDonate')

@section('content')
    @php
        $hasFilters = request()->filled('q') || request()->filled('category');
        $categoryImages = [
            'teaching' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80',
            'medical' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=900&q=80',
            'technology' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=900&q=80',
            'logistics' => 'https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=900&q=80',
            'documentation' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=900&q=80',
            'general' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=900&q=80',
        ];
        $categoryLabels = [
            'teaching' => 'Pengajar',
            'medical' => 'Kesehatan',
            'logistics' => 'Logistik',
            'technology' => 'Teknologi',
            'documentation' => 'Dokumentasi',
            'general' => 'Umum',
        ];
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-10">
            {{-- Editorial Header --}}
            <div class="max-w-2xl space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Volunteer Terverifikasi</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Berbagi Tenaga &amp; Keahlian Langsung di Lapangan</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Pilih misi sosial sesuai minat Anda, bergabung bersama yayasan terverifikasi, dan dapatkan sertifikat kontribusi resmi yang dapat diverifikasi publik.
                </p>
            </div>

            {{-- Wide Cinematic Volunteer Banner --}}
            <div class="aspect-[21/9] rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm bg-slate-100">
                <img
                    src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1400&q=80"
                    alt="Relawan berkolaborasi dalam kegiatan sosial"
                    loading="lazy"
                    class="w-full h-full object-cover"
                >
            </div>

            {{-- 3-Step Volunteer Flow Strip --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="gd-card space-y-2">
                    <h2 class="text-lg font-medium text-slate-900">Pilih Misi Sesuai Minat</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Temukan peran pengajar, kesehatan, logistik, teknologi, atau dokumentasi di berbagai daerah.</p>
                </div>
                <div class="gd-card space-y-2">
                    <h2 class="text-lg font-medium text-slate-900">Daftar dalam 2 Langkah</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Ceritakan motivasi singkat serta ketersediaan waktu Anda untuk ditinjau pengurus yayasan.</p>
                </div>
                <div class="gd-card space-y-2">
                    <h2 class="text-lg font-medium text-slate-900">Hadir &amp; Raih Sertifikat</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Setiap jam pengabdian divalidasi yayasan dan langsung dilengkapi sertifikat resmi terverifikasi.</p>
                </div>
            </div>

            {{-- Uniform 1-Click Category Pills + Search Bar --}}
            <div class="space-y-4">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a
                        href="{{ route('volunteers.index', request()->except(['category', 'page'])) }}"
                        class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ ! request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                    >
                        Semua Peran
                    </a>
                    @foreach($categoryLabels as $slug => $label)
                        @php $activeCat = request('category') === $slug; @endphp
                        <a
                            href="{{ route('volunteers.index', array_merge(request()->except('page'), ['category' => $slug])) }}"
                            class="px-3.5 py-2 rounded-full text-xs font-medium border transition-colors shrink-0 no-underline {{ $activeCat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('volunteers.index') }}" class="gd-card p-3.5 sm:p-4 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="sm:col-span-9 lg:col-span-10 relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama posisi atau lokasi kegiatan..." class="gd-input pl-10 text-sm">
                    </div>
                    <div class="sm:col-span-3 lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="gd-btn-primary w-full text-sm py-2.5">Cari</button>
                        @if($hasFilters)
                            <a href="{{ route('volunteers.index') }}" class="gd-btn-outline text-xs py-2.5 px-3 shrink-0">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if($opportunities->isEmpty())
                <x-empty-state title="Belum ada posisi volunteer terbuka" description="Cek kembali dalam waktu dekat atau ubah filter pencarian Anda." :actionUrl="route('volunteers.index')" actionLabel="Tampilkan Semua" />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($opportunities as $opp)
                        @php
                            $cardImg = $opp->event->cover_image
                                ? (str_starts_with($opp->event->cover_image, 'http') || str_starts_with($opp->event->cover_image, '/images/') ? $opp->event->cover_image : asset('storage/'.$opp->event->cover_image))
                                : ($categoryImages[$opp->category] ?? $categoryImages['general']);
                        @endphp
                        <article class="gd-card gd-card-hover p-0 overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="relative h-40 bg-slate-100 overflow-hidden">
                                    <img src="{{ $cardImg }}" alt="{{ $opp->title }}" loading="lazy" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-white/95 text-slate-800 shadow-xs">{{ $categoryLabels[$opp->category] ?? ucfirst($opp->category) }}</span>
                                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-emerald-600 text-white shadow-xs">Sisa {{ $opp->remainingSlots() }} slot</span>
                                    </div>
                                </div>

                                <div class="p-5 space-y-2.5">
                                    <p class="text-xs font-medium text-blue-600">✓ {{ $opp->event->foundation->name }}</p>
                                    <h2 class="text-base font-semibold text-slate-900 leading-snug">
                                        <a href="{{ route('volunteers.show', $opp) }}" class="hover:text-blue-600 transition-colors no-underline text-slate-900">{{ $opp->title }}</a>
                                    </h2>
                                    <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $opp->description }}</p>
                                    @if(!empty($opp->required_skills))
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach(array_slice($opp->required_skills, 0, 3) as $skill)
                                                <span class="gd-pill text-[11px]">{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs bg-slate-50/50">
                                <span class="text-slate-500 truncate">{{ $opp->location }} · {{ $opp->start_date->format('d M') }}</span>
                                <a href="{{ route('volunteers.show', $opp) }}" class="gd-btn-primary text-xs py-1.5 px-3 shrink-0">Daftar</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $opportunities->links() }}</div>
            @endif
        </div>
    </section>
@endsection
