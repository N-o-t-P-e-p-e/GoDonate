@extends('layouts.app')

@section('title', 'GoDonate — Donasi Barang & Volunteer untuk Daerah 3T')

@section('content')
    {{-- 1. HERO SECTION (Balanced 2-column split, wide 1320px container, compact outer margin) --}}
    <section class="pt-10 pb-14 sm:pt-14 sm:pb-16 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="gd-pill bg-blue-50 text-blue-700 border-blue-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        Donation Hub &amp; Volunteer untuk Daerah 3T
                    </span>

                    <h1 class="gd-display-hero">
                        Salurkan barang layak pakai dengan tenang, tepat sasaran, dan transparan.
                    </h1>

                    <p class="text-[16px] leading-relaxed text-slate-600 max-w-xl">
                        Setiap barang yang Anda kirimkan diperiksa di Donation Hub, dialokasikan ke program yayasan terverifikasi, dan dapat dilacak hingga tiba di masyarakat penerima.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary px-6 py-3">Donasikan Barang</a>
                        <a href="{{ route('volunteers.index') }}" class="gd-btn-ghost px-6 py-3">Jadi Volunteer</a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 font-semibold">✓</span> Inspeksi Fisik Hub</span>
                        <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 font-semibold">✓</span> Yayasan Terverifikasi</span>
                        <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 font-semibold">✓</span> Pelacakan 12 Tahap</span>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative gd-mockup overflow-hidden">
                        <div class="aspect-[4/3] bg-slate-100">
                            <img
                                src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1400&q=80"
                                alt="Anak-anak penerima manfaat program pendidikan dan bantuan sosial"
                                onerror="this.onerror=null;this.src='/images/demo/event-sumba-library.svg';"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="absolute bottom-4 left-4 right-4 sm:right-auto bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-xl px-4 py-3 shadow-sm flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <div class="text-xs">
                                <p class="font-medium text-slate-900">Terhubung ke {{ number_format($stats['verified']['foundations']) }} Yayasan Terverifikasi</p>
                                <p class="text-slate-500">Distribusi tervalidasi ke Nusa Tenggara Timur, Papua &amp; wilayah 3T</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Clean Horizontal Impact Metrics Bar --}}
            <div class="gd-card p-0 overflow-hidden">
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
                    <div class="p-6">
                        <p class="text-xs text-slate-500">Barang Lolos Inspeksi</p>
                        <p class="text-2xl sm:text-3xl font-medium text-slate-900 mt-1.5 tracking-tight">{{ number_format($stats['verified']['items_received']) }} <span class="text-sm font-normal text-slate-500">unit</span></p>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-500">Yayasan Terverifikasi</p>
                        <p class="text-2xl sm:text-3xl font-medium text-slate-900 mt-1.5 tracking-tight">{{ number_format($stats['verified']['foundations']) }} <span class="text-sm font-normal text-slate-500">lembaga</span></p>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-500">Jam Volunteer Tervalidasi</p>
                        <p class="text-2xl sm:text-3xl font-medium text-slate-900 mt-1.5 tracking-tight">{{ number_format($stats['verified']['volunteer_hours'], 0) }} <span class="text-sm font-normal text-slate-500">jam</span></p>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-500">Penerima Manfaat</p>
                        <p class="text-2xl sm:text-3xl font-medium text-blue-600 mt-1.5 tracking-tight">{{ number_format($stats['verified']['beneficiaries']) }} <span class="text-sm font-normal text-slate-500">orang</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. PROGRAM DONASI PILIHAN --}}
    <section class="py-14 px-4 sm:px-6 lg:px-8 border-t border-slate-200/70 bg-white">
        <div class="gd-container space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Program Aktif</p>
                    <h2 class="text-2xl sm:text-3xl gd-section-title">Program Donasi Pilihan</h2>
                </div>
                <a href="{{ route('events.index') }}" class="gd-btn-outline w-fit">Lihat Semua Program →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featuredEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. CARA KERJA DONATION HUB (2-column split with real packing photo) --}}
    <section class="py-14 sm:py-16 px-4 sm:px-6 lg:px-8 border-t border-slate-200/70">
        <div class="gd-container grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-2">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Centralized Donation Hub</p>
                    <h2 class="text-2xl sm:text-3xl gd-section-title">Tiga langkah sederhana dari rumah Anda hingga ke pelosok negeri.</h2>
                </div>

                <div class="space-y-4">
                    <div class="gd-card p-5 flex items-start gap-4">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 font-mono text-xs font-semibold inline-flex items-center justify-center shrink-0">01</span>
                        <div>
                            <h3 class="text-base font-medium text-slate-900">Daftarkan Barang &amp; Unggah Foto</h3>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">Pilih program atau Pool Umum, isi kondisi barang, dan dapatkan Reference Code pengiriman.</p>
                        </div>
                    </div>

                    <div class="gd-card p-5 flex items-start gap-4">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 font-mono text-xs font-semibold inline-flex items-center justify-center shrink-0">02</span>
                        <div>
                            <h3 class="text-base font-medium text-slate-900">Inspeksi Fisik di Donation Hub</h3>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">Petugas gudang memeriksa kelayakan fisik sehingga bantuan yang dikirim ke 3T selalu aman dan layak pakai.</p>
                        </div>
                    </div>

                    <div class="gd-card p-5 flex items-start gap-4">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 font-mono text-xs font-semibold inline-flex items-center justify-center shrink-0">03</span>
                        <div>
                            <h3 class="text-base font-medium text-slate-900">Alokasi &amp; Laporan Dampak Terbuka</h3>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">Admin mengalokasikan stok ke kebutuhan yayasan dan Anda menerima kabar saat bantuan diterima.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm aspect-[4/3] bg-slate-100">
                    <img
                        src="https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=1200&q=80"
                        alt="Petugas dan relawan memeriksa dan mengemas barang donasi"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='/images/demo/item-books.svg';"
                        class="w-full h-full object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- 4. KEBUTUHAN MENDESAK & PELUANG VOLUNTEER --}}
    <section class="py-14 px-4 sm:px-6 lg:px-8 border-t border-slate-200/70 bg-white">
        <div class="gd-container grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 gd-card p-6 space-y-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-medium text-slate-900">Kebutuhan Barang Mendesak</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Barang spesifik yang paling dibutuhkan yayasan saat ini.</p>
                    </div>
                    <a href="{{ route('needs.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua →</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($urgentNeeds->take(4) as $need)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-0.5">
                                <p class="text-sm font-medium text-slate-900">{{ $need->item_name }}</p>
                                <p class="text-xs text-slate-500">{{ $need->event->title }} · {{ $need->event->location?->province }}</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-xs font-medium text-slate-700">Kurang {{ $need->remainingQuantity() }} {{ $need->unit }}</span>
                                <a href="{{ route('donor.donations.create', ['event' => $need->event_id]) }}" class="gd-btn-ghost text-xs py-1.5 px-3">Donasi</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 gd-card p-6 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-medium text-slate-900">Bergabung Volunteer</h2>
                            <p class="text-sm text-slate-500 mt-0.5">Berbagi tenaga dan keahlian di lapangan.</p>
                        </div>
                        <a href="{{ route('volunteers.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua →</a>
                    </div>

                    <div class="aspect-[16/9] rounded-xl overflow-hidden border border-slate-100 bg-slate-100">
                        <img
                            src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1000&q=80"
                            alt="Relawan menyiapkan paket bantuan komunitas"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="space-y-2.5">
                        @foreach($volunteerOpportunities as $opp)
                            <a href="{{ route('volunteers.show', $opp) }}" class="block gd-panel hover:border-slate-300 transition-colors">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-sm font-medium text-slate-900">{{ $opp->title }}</span>
                                    <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full shrink-0">{{ $opp->remainingSlots() }} slot</span>
                                </div>
                                <p class="text-xs text-slate-500">{{ $opp->location }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. CERITA DAMPAK --}}
    @if($stories->isNotEmpty())
        <section class="py-14 px-4 sm:px-6 lg:px-8 border-t border-slate-200/70">
            <div class="gd-container space-y-8">
                <div class="flex items-end justify-between gap-4">
                    <div class="space-y-1.5">
                        <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Cerita Lapangan</p>
                        <h2 class="text-2xl sm:text-3xl gd-section-title">Jejak Kebaikan Bersama</h2>
                    </div>
                    <a href="{{ route('stories.index') }}" class="gd-btn-outline">Semua Cerita →</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($stories->take(2) as $story)
                        @php
                            $storyCover = $story->cover_image
                                ? (str_starts_with($story->cover_image, 'http') || str_starts_with($story->cover_image, '/images/') ? $story->cover_image : asset('storage/'.$story->cover_image))
                                : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80';
                        @endphp
                        <article class="gd-card gd-card-hover p-0 overflow-hidden flex flex-col justify-between">
                            <div class="aspect-[16/9] bg-slate-100 border-b border-slate-100 overflow-hidden">
                                <img src="{{ $storyCover }}" alt="{{ $story->title }}" loading="lazy" onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 space-y-2.5">
                                <p class="text-xs text-slate-500">{{ $story->foundation?->name ?? 'Komunitas GoDonate' }} · {{ $story->published_at?->format('d M Y') }}</p>
                                <h3 class="text-lg font-medium text-slate-900">
                                    <a href="{{ route('stories.show', $story) }}" class="hover:text-blue-600 transition-colors">{{ $story->title }}</a>
                                </h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $story->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. AJAKAN SEDERHANA --}}
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="gd-container">
            <div class="gd-card p-8 sm:p-10 bg-blue-50/60 border-blue-200/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="max-w-xl space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-tight">
                        Siap memulai kontribusi pertama Anda?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Mulai dari satu paket barang layak pakai, atau daftarkan yayasan Anda untuk membuka program bantuan di wilayah 3T.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary">Donasikan Barang</a>
                    <a href="{{ route('foundation.register') }}" class="gd-btn-outline">Daftarkan Yayasan</a>
                </div>
            </div>
        </div>
    </section>
@endsection
