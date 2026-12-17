@extends('layouts.app')

@section('title', 'Tentang GoDonate — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-10">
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="gd-card space-y-2.5">
                    <span class="text-xs font-mono font-semibold text-blue-600">01 · Give</span>
                    <h2 class="text-xl font-medium text-slate-900">Ekosistem Donasi</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Mempertemukan donatur barang layak pakai dengan kebutuhan riil masyarakat secara transparan.</p>
                </div>
                <div class="gd-card space-y-2.5">
                    <span class="text-xs font-mono font-semibold text-blue-600">02 · Participate</span>
                    <h2 class="text-xl font-medium text-slate-900">Ekosistem Volunteer</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Membuka partisipasi tenaga dan keahlian dengan pencatatan kehadiran dan sertifikat terverifikasi.</p>
                </div>
                <div class="gd-card space-y-2.5">
                    <span class="text-xs font-mono font-semibold text-blue-600">03 · Empower</span>
                    <h2 class="text-xl font-medium text-slate-900">Ekosistem Yayasan</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Mendukung yayasan daerah 3T dengan proses verifikasi, alokasi stok, dan pelaporan dampak terbuka.</p>
                </div>
            </div>

            <div class="gd-card space-y-5">
                <h2 class="text-2xl font-medium text-slate-900">Lokasi Donation Hub &amp; Drop-off Mitra</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($warehouses as $wh)
                        <div class="gd-panel space-y-2">
                            <span class="gd-pill bg-white">{{ $wh->type === 'hub' ? 'Donation Hub Pusat' : 'Drop-off Mitra' }}</span>
                            <h3 class="text-sm font-medium text-slate-900 pt-1">{{ $wh->name }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $wh->address }}, {{ $wh->city }}, {{ $wh->province }}</p>
                            @if($wh->phone)
                                <p class="text-xs font-medium text-blue-600">{{ $wh->phone }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
