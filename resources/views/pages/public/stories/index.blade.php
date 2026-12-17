@extends('layouts.app')

@section('title', 'Dampak & Cerita — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-12">
            <div class="max-w-2xl space-y-2">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Transparansi</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Laporan Dampak &amp; Cerita Lapangan</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Data tervalidasi admin dipisahkan secara jelas dari laporan awal yang masih dalam proses pemeriksaan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="gd-card space-y-5 border-emerald-200 bg-emerald-50/30">
                    <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">● Tervalidasi Admin</span>
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs text-slate-500">Penerima Manfaat</p>
                            <p class="text-3xl font-medium text-slate-900 mt-1">{{ number_format($stats['verified']['beneficiaries']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Barang Dikirim</p>
                            <p class="text-3xl font-medium text-slate-900 mt-1">{{ number_format($stats['verified']['items_distributed']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Jam Volunteer</p>
                            <p class="text-2xl font-medium text-slate-900 mt-1">{{ number_format($stats['verified']['volunteer_hours'], 1) }} jam</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Yayasan Terverifikasi</p>
                            <p class="text-2xl font-medium text-slate-900 mt-1">{{ number_format($stats['verified']['foundations']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="gd-card space-y-5">
                    <span class="gd-pill bg-amber-50 text-amber-700 border-amber-200">○ Menunggu Audit Admin</span>
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs text-slate-500">Penerima (Dilaporkan Awal)</p>
                            <p class="text-3xl font-medium text-slate-700 mt-1">{{ number_format($stats['reported_pending']['beneficiaries']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Laporan Menunggu Review</p>
                            <p class="text-3xl font-medium text-slate-700 mt-1">{{ number_format($stats['reported_pending']['pending_reports']) }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">Angka pada panel ini baru digabungkan ke statistik utama setelah dokumentasi kegiatan disahkan admin.</p>
                </div>
            </div>

            @if($reports->isNotEmpty())
                <div class="space-y-5">
                    <h2 class="text-2xl font-medium text-slate-900">Laporan Kegiatan Tervalidasi</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($reports as $report)
                            <div class="gd-card space-y-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium text-blue-600">{{ $report->foundation->name }}</span>
                                    <x-status-badge :status="$report->status" />
                                </div>
                                <h3 class="text-lg font-medium text-slate-900">{{ $report->event->title }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $report->report_summary }}</p>
                                <div class="flex gap-5 text-xs text-slate-700 pt-3 border-t border-slate-100">
                                    <span><strong>{{ number_format($report->beneficiaries_reached) }}</strong> penerima</span>
                                    <span><strong>{{ number_format($report->items_distributed) }}</strong> barang disalurkan</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="space-y-5">
                <h2 class="text-2xl font-medium text-slate-900">Cerita Komunitas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stories as $story)
                        @php
                            $storyCover = $story->cover_image
                                ? (str_starts_with($story->cover_image, 'http') || str_starts_with($story->cover_image, '/images/') ? $story->cover_image : asset('storage/'.$story->cover_image))
                                : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80';
                        @endphp
                        <article class="gd-card gd-card-hover p-0 overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="aspect-[16/10] bg-slate-100 border-b border-slate-100">
                                    <img src="{{ $storyCover }}" alt="{{ $story->title }}" loading="lazy" onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';" class="w-full h-full object-cover">
                                </div>
                                <div class="p-5 space-y-2.5">
                                    <span class="gd-pill">{{ ucfirst($story->category) }}</span>
                                    <h3 class="text-lg font-medium text-slate-900 pt-1">
                                        <a href="{{ route('stories.show', $story) }}" class="hover:text-blue-600">{{ $story->title }}</a>
                                    </h3>
                                    <p class="text-sm text-slate-600 line-clamp-3">{{ $story->excerpt }}</p>
                                </div>
                            </div>
                            <div class="px-5 pb-5">
                                <a href="{{ route('stories.show', $story) }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Baca cerita →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $stories->links() }}</div>
            </div>
        </div>
    </section>
@endsection
