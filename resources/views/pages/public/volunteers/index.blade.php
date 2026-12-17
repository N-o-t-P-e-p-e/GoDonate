@extends('layouts.app')

@section('title', 'Kesempatan Volunteer — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            <div class="max-w-2xl space-y-2">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Volunteer</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Berbagi Tenaga &amp; Keahlian di Lapangan</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Setiap jam pengabdian Anda divalidasi oleh yayasan penyelenggara dan dilengkapi sertifikat resmi yang dapat diverifikasi.
                </p>
            </div>

            <form method="GET" action="{{ route('volunteers.index') }}" class="gd-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari posisi atau lokasi..." class="gd-input sm:col-span-2">
                <select name="category" class="gd-input">
                    <option value="">Semua Kategori</option>
                    <option value="teaching" @selected(request('category') === 'teaching')>Pengajar (Teaching)</option>
                    <option value="medical" @selected(request('category') === 'medical')>Kesehatan (Medical)</option>
                    <option value="logistics" @selected(request('category') === 'logistics')>Logistik</option>
                    <option value="technology" @selected(request('category') === 'technology')>Teknologi</option>
                    <option value="documentation" @selected(request('category') === 'documentation')>Dokumentasi</option>
                    <option value="general" @selected(request('category') === 'general')>Umum</option>
                </select>
                <button type="submit" class="gd-btn-primary">Cari Peluang</button>
            </form>

            @if($opportunities->isEmpty())
                <x-empty-state title="Belum ada posisi volunteer terbuka" description="Cek kembali dalam waktu dekat atau lihat program donasi barang yang aktif." :actionUrl="route('events.index')" actionLabel="Lihat Program" />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($opportunities as $opp)
                        <article class="gd-card gd-card-hover flex flex-col justify-between gap-5">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="gd-pill">{{ ucfirst($opp->category) }}</span>
                                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Sisa {{ $opp->remainingSlots() }} slot</span>
                                </div>
                                <h2 class="text-lg font-medium text-slate-900">
                                    <a href="{{ route('volunteers.show', $opp) }}" class="hover:text-blue-600 transition-colors">{{ $opp->title }}</a>
                                </h2>
                                <p class="text-xs font-medium text-blue-600">✓ {{ $opp->event->foundation->name }}</p>
                                <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $opp->description }}</p>
                                @if(!empty($opp->required_skills))
                                    <div class="flex flex-wrap gap-1.5 pt-1">
                                        @foreach($opp->required_skills as $skill)
                                            <span class="gd-pill text-[11px]">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 truncate">{{ $opp->location }}</span>
                                <a href="{{ route('volunteers.show', $opp) }}" class="gd-btn-ghost text-xs py-1.5 px-3 shrink-0">Daftar →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $opportunities->links() }}</div>
            @endif
        </div>
    </section>
@endsection
