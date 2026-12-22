@extends('layouts.app')

@section('title', 'Dampak & Cerita — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-10">
            <div class="max-w-2xl space-y-3">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Transparansi &amp; Dampak</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Laporan Dampak &amp; Cerita Lapangan</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Data tervalidasi admin dipisahkan secara jelas dari laporan awal yang masih dalam proses pemeriksaan agar setiap bantuan dapat dipertanggungjawabkan.
                </p>
            </div>

            <div class="aspect-[21/9] rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm bg-slate-100">
                <img
                    src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1400&q=80"
                    alt="Dampak penyaluran bantuan sosial di komunitas"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                    class="w-full h-full object-cover"
                >
            </div>

            {{-- Verified Impact Numbers (open layout, no boxes) --}}
            <div class="space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-2xl font-medium text-slate-900">Dampak Terverifikasi</h2>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        Diaudit admin platform
                    </span>
                </div>

                <dl class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 border-y border-slate-200/80 py-8">
                    @foreach([
                        ['value' => number_format($stats['verified']['beneficiaries']), 'label' => 'Penerima manfaat'],
                        ['value' => number_format($stats['verified']['items_distributed']), 'label' => 'Unit barang disalurkan'],
                        ['value' => number_format($stats['verified']['volunteer_hours'], 0), 'label' => 'Jam volunteer tervalidasi'],
                        ['value' => number_format($stats['verified']['foundations']), 'label' => 'Yayasan terverifikasi'],
                    ] as $i => $stat)
                        <div class="flex flex-col-reverse gap-2 px-2 sm:px-6 {{ $i > 0 ? 'lg:border-l lg:border-slate-200/80' : '' }} {{ $i % 2 === 1 ? 'border-l border-slate-200/80' : '' }}">
                            <dt class="text-xs sm:text-sm text-slate-500">{{ $stat['label'] }}</dt>
                            <dd class="text-3xl sm:text-[40px] font-semibold tracking-tight text-slate-900 leading-none">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if($stats['reported_pending']['pending_reports'] > 0)
                    <p class="flex items-start gap-2 text-xs sm:text-sm text-slate-500 leading-relaxed">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0" aria-hidden="true"></span>
                        <span>
                            <strong class="text-slate-700 font-medium">{{ $stats['reported_pending']['pending_reports'] }} laporan</strong>
                            ({{ number_format($stats['reported_pending']['beneficiaries']) }} penerima dilaporkan) masih diaudit dan belum dihitung dalam angka di atas.
                        </span>
                    </p>
                @endif
            </div>

            {{-- Verified Field Reports — editorial rows --}}
            @if($reports->isNotEmpty())
                <div class="space-y-6">
                    <h2 class="text-2xl font-medium text-slate-900">Laporan dari Lapangan</h2>

                    <div class="divide-y divide-slate-200/80">
                        @foreach($reports as $report)
                            @php
                                $mediaPath = $report->media->first()?->media_path ?? $report->event?->cover_image;
                                $reportImg = $mediaPath
                                    ? (str_starts_with($mediaPath, 'http') || str_starts_with($mediaPath, '/images/') ? $mediaPath : asset('storage/'.$mediaPath))
                                    : 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80';
                            @endphp
                            <article class="py-8 first:pt-2 grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 items-center">
                                <a href="{{ route('events.show', $report->event) }}" class="md:col-span-4 block aspect-[4/3] rounded-xl overflow-hidden bg-slate-100">
                                    <img src="{{ $reportImg }}" alt="{{ $report->event->title }}" loading="lazy" class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-300">
                                </a>

                                <div class="md:col-span-8 space-y-4">
                                    <div class="space-y-1.5">
                                        <p class="text-xs text-slate-500">
                                            <span class="font-medium text-blue-600">{{ $report->foundation->name }}</span>
                                            @if($report->event->location?->province) · {{ $report->event->location->province }} @endif
                                            @if($report->execution_date) · {{ $report->execution_date->format('d M Y') }} @endif
                                        </p>
                                        <h3 class="text-xl font-semibold text-slate-900 leading-snug">
                                            <a href="{{ route('events.show', $report->event) }}" class="hover:text-blue-600 transition-colors no-underline text-slate-900">{{ $report->event->title }}</a>
                                        </h3>
                                    </div>

                                    <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $report->report_summary }}</p>

                                    <div class="flex flex-wrap gap-x-8 gap-y-2 pt-1">
                                        <p class="text-sm text-slate-500"><span class="text-lg font-semibold text-slate-900">{{ number_format($report->beneficiaries_reached) }}</span> penerima</p>
                                        <p class="text-sm text-slate-500"><span class="text-lg font-semibold text-slate-900">{{ number_format($report->items_distributed) }}</span> unit disalurkan</p>
                                    </div>
                                </div>
                            </article>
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
                                <a href="{{ route('stories.show', $story) }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Baca cerita</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $stories->links() }}</div>
            </div>
        </div>
    </section>
@endsection
