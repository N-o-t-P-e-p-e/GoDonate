@extends('layouts.app')

@section('title', 'Tentang GoDonate — GoDonate')

@section('content')
    @php
        $v = $stats['verified'];
        $steps = [
            ['title' => 'Donatur mendaftarkan barang', 'body' => 'Detail, foto, dan kondisi barang diajukan lebih dulu untuk ditinjau admin sebelum dikirim.'],
            ['title' => 'Diperiksa di Donation Hub', 'body' => 'Petugas gudang memeriksa fisik unit per unit. Hanya barang layak yang masuk inventaris.'],
            ['title' => 'Dialokasikan ke program', 'body' => 'Stok dicocokkan dengan kebutuhan yayasan terverifikasi, lalu dikirim dalam satu pengiriman.'],
            ['title' => 'Diterima & dilaporkan', 'body' => 'Yayasan mengonfirmasi penerimaan dan mengunggah laporan dampak yang diaudit admin.'],
        ];
        $principles = [
            ['title' => 'Kurasi sebelum dikirim', 'body' => 'Ongkos kirim ke daerah kepulauan mahal. Karena itu tidak ada barang yang diberangkatkan sebelum lolos pemeriksaan fisik.'],
            ['title' => 'Transparan dari awal sampai akhir', 'body' => 'Setiap donasi punya kode referensi yang bisa dilacak, dari verifikasi hingga laporan penerimaan yayasan.'],
            ['title' => 'Angka yang bisa dipertanggungjawabkan', 'body' => 'Statistik dampak hanya dihitung dari laporan yang sudah diaudit. Laporan yang masih ditinjau dipisahkan.'],
        ];
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-10">
            {{-- Hero (unchanged) --}}
            <div class="max-w-2xl space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Tentang Ekosistem</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Menghubungkan Sumber Daya dan Harapan di Daerah 3T</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    GoDonate mengelola pengumpulan, pemeriksaan kualitas, penyimpanan, hingga penyaluran barang secara terpusat agar setiap bantuan tiba dalam kondisi layak dan sesuai kebutuhan masyarakat.
                </p>
            </div>

            <div class="aspect-[21/9] rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm bg-slate-100">
                <img
                    src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1400&q=80"
                    alt="Kolaborasi donasi untuk komunitas"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                    class="w-full h-full object-cover"
                >
            </div>
        </div>
    </section>

    {{-- 1. Impact Numbers Strip --}}
    <section class="px-4 sm:px-6 lg:px-8">
        <div class="gd-container">
            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 border-y border-slate-200/80 py-10">
                @foreach([
                    ['value' => number_format($v['beneficiaries']), 'label' => 'Penerima manfaat terverifikasi'],
                    ['value' => number_format($v['items_distributed']), 'label' => 'Unit barang tersalurkan'],
                    ['value' => number_format($v['foundations']), 'label' => 'Yayasan mitra terverifikasi'],
                    ['value' => number_format($v['volunteer_hours'], 0), 'label' => 'Jam kontribusi volunteer'],
                ] as $i => $stat)
                    <div class="flex flex-col-reverse gap-2 px-2 sm:px-6 {{ $i > 0 ? 'lg:border-l lg:border-slate-200/80' : '' }} {{ $i % 2 === 1 ? 'border-l border-slate-200/80' : '' }}">
                        <dt class="text-xs sm:text-sm text-slate-500">{{ $stat['label'] }}</dt>
                        <dd class="text-3xl sm:text-[40px] font-semibold tracking-tight text-slate-900 leading-none">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- 2. The Problem — editorial split --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="gd-container grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
            <div class="lg:col-span-5">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Mengapa Kami Ada</p>
                <h2 class="text-2xl sm:text-[32px] gd-section-title mt-3">Niat baik sering tertahan di logistik.</h2>
            </div>
            <div class="lg:col-span-7 space-y-5 text-[15px] sm:text-base text-slate-600 leading-relaxed">
                <p>
                    Donasi barang ke daerah Tertinggal, Terdepan, dan Terluar kerap dikirim langsung tanpa penyaringan. Akibatnya, sebagian isi paket tidak sesuai kebutuhan—pakaian rusak, buku kurikulum lama, atau perangkat tanpa pengisi daya—padahal ongkos kirim antarpulau sudah terlanjur dibayar.
                </p>
                <p>
                    Yayasan lokal yang sumber dayanya terbatas akhirnya menghabiskan waktu untuk menyortir, bukan mendampingi masyarakat. GoDonate hadir untuk memindahkan pekerjaan itu ke satu titik terpusat: <span class="text-slate-900 font-medium">Donation Hub</span>.
                </p>
            </div>
        </div>
    </section>

    {{-- 3. How It Works — centered horizontal timeline --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white border-y border-slate-200/70">
        <div class="gd-container space-y-12">
            <div class="max-w-2xl mx-auto text-center space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Cara Kerja</p>
                <h2 class="text-2xl sm:text-[32px] gd-section-title">Empat langkah dari rumah donatur ke tangan penerima</h2>
            </div>

            <ol class="relative grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-8">
                <span class="hidden md:block absolute top-4 left-[12.5%] right-[12.5%] h-px bg-slate-200" aria-hidden="true"></span>
                @foreach($steps as $i => $step)
                    <li class="relative flex flex-col items-center text-center space-y-3">
                        <span class="relative z-10 w-8 h-8 rounded-full inline-flex items-center justify-center text-xs font-semibold ring-4 ring-white {{ $loop->last ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-white' }}">
                            {{ $i + 1 }}
                        </span>
                        <h3 class="text-base font-semibold text-slate-900 pt-1">{{ $step['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed max-w-[240px]">{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 4. Three Ecosystems — centered compact columns --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-12">
            <div class="max-w-2xl mx-auto text-center space-y-3 pb-5">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Satu Platform, Tiga Peran</p>
                <h2 class="text-2xl sm:text-[32px] gd-section-title">Setiap orang bisa ikut ambil bagian</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-12">
                @foreach([
                    ['tag' => 'Yayasan', 'title' => 'Buka program bantuan', 'route' => route('foundations.index'), 'cta' => 'Lihat yayasan', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'text-amber-600 bg-amber-50'],
                    ['tag' => 'Volunteer', 'title' => 'Sumbangkan tenaga & keahlian', 'route' => route('volunteers.index'), 'cta' => 'Cari peluang', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'text-emerald-600 bg-emerald-50'],
                    ['tag' => 'Donatur', 'title' => 'Berikan barang layak pakai', 'route' => route('needs.index'), 'cta' => 'Lihat kebutuhan', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'text-blue-600 bg-blue-50'],
                ] as $eco)
                    <div class="flex flex-col items-center text-center space-y-3.5">
                        <span class="w-12 h-12 rounded-xl inline-flex items-center justify-center pb-5" aria-hidden="true">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $eco['icon'] }}"/></svg>
                        </span>
                        <div class="space-y-1">
                            <p class="text-xs font-medium text-slate-500">{{ $eco['tag'] }}</p>
                            <h3 class="text-m font-semibold text-slate-900">{{ $eco['title'] }}</h3>
                        </div>
                        <a href="{{ $eco['route'] }}" class="inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700 no-underline">
                            {{ $eco['cta'] }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Principles — image + numbered list --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white border-y border-slate-200/70">
        <div class="gd-container grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-slate-100">
                    <img
                        src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80"
                        alt="Relawan menyortir barang donasi"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    >
                </div>
            </div>

            <div class="lg:col-span-7 space-y-8">
                <div class="space-y-3">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Prinsip Kami</p>
                    <h2 class="text-2xl sm:text-[32px] gd-section-title">Kepercayaan dibangun dari proses yang jujur</h2>
                </div>

                <ol class="divide-y divide-slate-200/80">
                    @foreach($principles as $i => $p)
                        <li class="flex gap-5 py-5 first:pt-0">
                            <span class="text-sm font-mono font-semibold text-blue-600 pt-0.5 shrink-0">0{{ $i + 1 }}</span>
                            <div class="space-y-1.5">
                                <h3 class="text-base font-semibold text-slate-900">{{ $p['title'] }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $p['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- 6. Hub Locations — clean list --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="gd-container grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
            <div class="lg:col-span-4 space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Titik Penerimaan</p>
                <h2 class="text-2xl sm:text-[32px] gd-section-title">Donation Hub &amp; Drop-off Mitra</h2>
                <p class="text-sm text-slate-600 leading-relaxed">Kirim atau antar barang Anda ke salah satu lokasi berikut setelah pengajuan disetujui.</p>
            </div>

            <ul class="lg:col-span-8 divide-y divide-slate-200/80 border-t border-slate-200/80">
                @foreach($warehouses as $wh)
                    <li class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-start">
                        <div class="sm:col-span-5 space-y-1">
                            <p class="text-[11px] font-medium {{ $wh->type === 'hub' ? 'text-blue-600' : 'text-emerald-600' }}">
                                {{ $wh->type === 'hub' ? 'Donation Hub Pusat' : 'Drop-off Mitra' }}
                            </p>
                            <h3 class="text-base font-semibold text-slate-900">{{ $wh->name }}</h3>
                        </div>
                        <p class="sm:col-span-5 text-sm text-slate-600 leading-relaxed">{{ $wh->address }}, {{ $wh->city }}, {{ $wh->province }}</p>
                        <p class="sm:col-span-2 text-sm font-medium text-slate-900 sm:text-right">{{ $wh->phone ?? '—' }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 7. Closing CTA --}}
    <section class="pb-8 px-4 sm:px-6 lg:px-8">
        <div class="gd-container text-center max-w-2xl mx-auto space-y-6 pt-4">
            <h2 class="text-2xl sm:text-[34px] gd-section-title">Mulai dari barang yang Anda miliki hari ini.</h2>
            <p class="text-[15px] text-slate-600">Satu paket buku atau sepasang seragam bisa berarti banyak bagi sekolah di pulau terluar.</p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary">Donasikan Barang</a>
                <a href="{{ route('volunteers.index') }}" class="gd-btn-outline py-2.5 px-5 text-sm">Jadi Volunteer</a>
            </div>
        </div>
    </section>
@endsection
