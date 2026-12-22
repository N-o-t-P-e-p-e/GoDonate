@extends('layouts.app')

@section('title', $foundation->name.' — GoDonate')

@section('content')
    @php
        $resolveImg = fn (?string $path, string $fallback) => $path
            ? (str_starts_with($path, 'http') || str_starts_with($path, '/images/') ? $path : asset('storage/'.$path))
            : $fallback;

        $cover = $resolveImg(
            $foundation->cover_image,
            $foundation->events->first()?->cover_image
                ? $resolveImg($foundation->events->first()->cover_image, 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1400&q=80')
                : 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1400&q=80'
        );

        $galleryItems = $foundation->media->map(fn ($m) => [
            'url' => $resolveImg($m->image_path, $cover),
            'caption' => $m->caption ?? 'Dokumentasi kegiatan '.$foundation->name,
            'date' => $m->taken_at?->format('d M Y'),
        ])->values();

        if ($galleryItems->isEmpty()) {
            $galleryItems = $foundation->events
                ->filter(fn ($e) => filled($e->cover_image))
                ->map(fn ($e) => [
                    'url' => $resolveImg($e->cover_image, $cover),
                    'caption' => $e->title,
                    'date' => $e->published_at?->format('d M Y'),
                ])
                ->values();
        }

        $firstActiveEvent = $foundation->events->first(fn ($e) => $e->status->value === 'published');
        $initials = collect(explode(' ', $foundation->name))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    @endphp

    <section
        class="py-8 sm:py-10 px-4 sm:px-6 lg:px-8"
        x-data="{
            gallery: @js($galleryItems),
            lightboxIndex: null,
            copied: false,
            openPhoto(idx) { this.lightboxIndex = idx; },
            closePhoto() { this.lightboxIndex = null; },
            prevPhoto() {
                if (this.lightboxIndex === null || !this.gallery.length) return;
                this.lightboxIndex = (this.lightboxIndex - 1 + this.gallery.length) % this.gallery.length;
            },
            nextPhoto() {
                if (this.lightboxIndex === null || !this.gallery.length) return;
                this.lightboxIndex = (this.lightboxIndex + 1) % this.gallery.length;
            }
        }"
        @keydown.escape.window="closePhoto()"
        @keydown.arrow-left.window="prevPhoto()"
        @keydown.arrow-right.window="nextPhoto()"
    >
        <div class="gd-container space-y-6">
            {{-- Top Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('foundations.index') }}" class="gd-btn-text -ml-3 text-xs sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Daftar Yayasan</span>
                </a>

                <button
                    type="button"
                    @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                    class="gd-btn-outline text-xs py-1.5 px-3"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    <span x-text="copied ? 'Tautan tersalin' : 'Bagikan Profil'">Bagikan Profil</span>
                </button>
            </div>

            {{-- Hero Banner + Impact Strip --}}
            <div class="gd-card p-0 overflow-hidden">
                <div class="relative h-56 sm:h-72 bg-slate-900">
                    <img src="{{ $cover }}" alt="{{ $foundation->name }}" class="w-full h-full object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/45 to-slate-900/10"></div>

                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 text-white flex flex-col sm:flex-row sm:items-end gap-4">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-white text-slate-900 font-semibold text-lg inline-flex items-center justify-center shrink-0 shadow-md border border-white/60 overflow-hidden">
                            @if($foundation->logo)
                                <img src="{{ $resolveImg($foundation->logo, $cover) }}" alt="Logo {{ $foundation->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $initials }}
                            @endif
                        </div>

                        <div class="space-y-2 min-w-0">
                            <!-- <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-medium px-3 py-1 rounded-full bg-emerald-500/95 text-white">
                                    ✓ Yayasan Terverifikasi
                                </span>
                                @if($foundation->category)
                                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm border border-white/25">
                                        {{ $foundation->category }}
                                    </span>
                                @endif
                                @if($foundation->established_year)
                                    <span class="text-xs text-slate-200">Berdiri sejak {{ $foundation->established_year }}</span>
                                @endif
                            </div> -->

                            <h1 class="text-2xl sm:text-3xl lg:text-[36px] font-semibold tracking-tight text-white leading-tight">
                                {{ $foundation->name }}
                            </h1>

                            <p class="text-xs sm:text-sm text-slate-200 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $foundation->city }}, {{ $foundation->province }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 4-Column Verified Impact Strip --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-slate-100 bg-white">
                    <div class="p-4 sm:px-6">
                        <p class="text-[11px] text-slate-500">{{ $metrics['beneficiaries_verified'] ? 'Penerima Terbantu (Valid)' : 'Target Penerima Program' }}</p>
                        <p class="text-xl sm:text-2xl font-semibold text-slate-900 mt-0.5">{{ number_format($metrics['beneficiaries']) }} <span class="text-xs font-normal text-slate-500">orang</span></p>
                    </div>
                    <div class="p-4 sm:px-6">
                        <p class="text-[11px] text-slate-500">Barang Tersalurkan</p>
                        <p class="text-xl sm:text-2xl font-semibold text-emerald-600 mt-0.5">{{ number_format($metrics['items_distributed']) }} <span class="text-xs font-normal text-slate-500">unit</span></p>
                    </div>
                    <div class="p-4 sm:px-6">
                        <p class="text-[11px] text-slate-500">Program Sosial</p>
                        <p class="text-xl sm:text-2xl font-semibold text-blue-600 mt-0.5">{{ $metrics['events_count'] }} <span class="text-xs font-normal text-slate-500">program</span></p>
                    </div>
                    <div class="p-4 sm:px-6">
                        <p class="text-[11px] text-slate-500">Laporan Tervalidasi</p>
                        <p class="text-xl sm:text-2xl font-semibold text-slate-900 mt-0.5">{{ $metrics['reports_count'] }} <span class="text-xs font-normal text-slate-500">laporan</span></p>
                    </div>
                </div>
            </div>

            {{-- Main 2-Column Content --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Left Column (8) --}}
                <div class="lg:col-span-8 space-y-6">
                    {{-- About, Mission & Focus Areas --}}
                    <div class="gd-card p-6 sm:p-7 space-y-5">
                        <div class="space-y-3">
                            <h2 class="text-lg font-semibold text-slate-900">Profil &amp; Misi Yayasan</h2>
                            <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $foundation->description }}</p>

                            @if($foundation->mission)
                                <div class="pt-4 border-t border-slate-100 space-y-1.5">
                                    <h3 class="text-sm font-semibold text-slate-900">Misi Kami</h3>
                                    <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $foundation->mission }}</p>
                                </div>
                            @endif
                        </div>

                        @if(!empty($foundation->focus_areas))
                            <div class="pt-4 border-t border-slate-100 space-y-2.5">
                                <p class="text-xs font-semibold text-slate-700">Bidang Fokus Utama</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($foundation->focus_areas as $area)
                                        <span class="gd-pill bg-slate-50 text-slate-700 border-slate-200/80">{{ $area }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Interactive Field Documentation Gallery --}}
                    @if($galleryItems->isNotEmpty())
                        <div class="gd-card p-6 sm:p-7 space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-lg font-semibold text-slate-900">Dokumentasi Kegiatan Lapangan</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Klik foto untuk memperbesar dan membaca keterangan dokumentasi.</p>
                                </div>
                                <span class="gd-pill bg-white">{{ $galleryItems->count() }} foto</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach($galleryItems as $idx => $photo)
                                    <button
                                        type="button"
                                        @click="openPhoto({{ $idx }})"
                                        class="group text-left rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-50 hover:border-blue-300 transition-all cursor-pointer {{ $idx === 0 && $galleryItems->count() > 2 ? 'sm:col-span-2' : '' }}"
                                    >
                                        <div class="relative {{ $idx === 0 && $galleryItems->count() > 2 ? 'aspect-[21/9]' : 'aspect-[16/10]' }} overflow-hidden bg-slate-100">
                                            <img
                                                src="{{ $photo['url'] }}"
                                                alt="{{ $photo['caption'] }}"
                                                loading="lazy"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                            >
                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                                            <div class="absolute inset-x-0 bottom-0 p-3.5 text-white flex items-end justify-between gap-2">
                                                <p class="text-xs sm:text-sm font-medium leading-snug line-clamp-2">{{ $photo['caption'] }}</p>
                                                @if(!empty($photo['date']))
                                                    <span class="text-[11px] text-slate-200 shrink-0">{{ $photo['date'] }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Foundation Programs --}}
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-xl font-semibold text-slate-900">Program Sosial Yayasan</h2>
                            <span class="text-xs text-slate-500">{{ $foundation->events->count() }} program aktif &amp; selesai</span>
                        </div>

                        @if($foundation->events->isEmpty())
                            <div class="gd-card text-center py-10">
                                <p class="text-sm font-medium text-slate-700">Belum ada program publik saat ini</p>
                                <p class="text-xs text-slate-500 mt-1">Program baru yang disetujui admin akan otomatis tampil di sini.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @foreach($foundation->events as $event)
                                    <x-event-card :event="$event" />
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Verified Impact Reports --}}
                    @if($foundation->impactReports->isNotEmpty())
                        <div class="gd-card p-6 sm:p-7 space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-lg font-semibold text-slate-900">Jejak Laporan Dampak Tervalidasi</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Rekam jejak penyaluran yang telah diaudit dan disetujui admin platform.</p>
                                </div>
                                <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">✓ Diaudit Admin</span>
                            </div>

                            <div class="space-y-3">
                                @foreach($foundation->impactReports as $report)
                                    <div class="gd-panel space-y-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <a href="{{ route('events.show', $report->event) }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600 no-underline">
                                                {{ $report->event->title }}
                                            </a>
                                            <span class="text-[11px] text-slate-500">{{ $report->execution_date?->format('d M Y') ?? $report->reviewed_at?->format('d M Y') }}</span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $report->report_summary }}</p>
                                        <div class="flex flex-wrap gap-4 text-xs text-slate-700 pt-1">
                                            <span><strong>{{ number_format($report->beneficiaries_reached) }}</strong> penerima manfaat</span>
                                            <span><strong>{{ number_format($report->items_distributed) }}</strong> unit tersalurkan</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Sticky Sidebar (4) --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                    {{-- Quick Support Card --}}
                    <div class="gd-card p-5 space-y-3.5">
                        <h2 class="text-base font-semibold text-slate-900">Dukung {{ $foundation->name }}</h2>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Kirim barang layak pakai melalui Donation Hub atau bergabung sebagai relawan pada program aktif yayasan ini.
                        </p>
                        <div class="space-y-2 pt-1">
                            <a href="{{ $firstActiveEvent ? route('donor.donations.create', ['event' => $firstActiveEvent->id]) : route('donor.donations.create') }}" class="gd-btn-primary w-full py-2.5 text-xs sm:text-sm">
                                Donasikan Barang
                            </a>
                            @if($openVolunteerOpportunities->isNotEmpty())
                                <a href="{{ route('volunteers.show', $openVolunteerOpportunities->first()) }}" class="gd-btn-ghost w-full py-2.5 text-xs sm:text-sm">
                                    Gabung Volunteer ({{ $openVolunteerOpportunities->count() }} Posisi)
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Legal & Transparency Card --}}
                    <div class="gd-card p-5 space-y-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm font-semibold text-slate-900">Transparansi &amp; Legalitas</h2>
                            <span class="text-[11px] font-medium text-emerald-700">✓ Terverifikasi</span>
                        </div>

                        <dl class="divide-y divide-slate-100 text-xs">
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">No. Legalitas / SK</dt>
                                <dd class="font-mono text-slate-900 text-right break-all">{{ $foundation->legal_number ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">Penanggung Jawab</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ $foundation->pic_name ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">Tahun Berdiri</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ $foundation->established_year ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">Wilayah Kerja</dt>
                                <dd class="text-slate-800 text-right">{{ $foundation->operational_area ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">Diverifikasi Pada</dt>
                                <dd class="text-slate-800 text-right">{{ $foundation->verified_at?->format('d M Y') ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2.5">
                                <dt class="text-slate-500 shrink-0">Pengurus Aktif</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ $metrics['members_count'] }} orang</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Contact & Office Card --}}
                    <div class="gd-card p-5 space-y-3">
                        <h2 class="text-sm font-semibold text-slate-900">Kontak &amp; Sekretariat</h2>
                        <div class="space-y-2.5 text-xs text-slate-600">
                            <p class="leading-relaxed">
                                <span class="block text-slate-400 mb-0.5">Alamat</span>
                                <span class="text-slate-800">{{ $foundation->address }}, {{ $foundation->city }}, {{ $foundation->province }}</span>
                            </p>
                            <p>
                                <span class="block text-slate-400 mb-0.5">Email Resmi</span>
                                <a href="mailto:{{ $foundation->email }}" class="text-blue-600 hover:underline font-medium">{{ $foundation->email }}</a>
                            </p>
                            <p>
                                <span class="block text-slate-400 mb-0.5">Telepon / WhatsApp</span>
                                <span class="text-slate-800 font-medium">{{ $foundation->phone }}</span>
                            </p>
                            @if($foundation->website)
                                <p>
                                    <span class="block text-slate-400 mb-0.5">Website</span>
                                    <a href="{{ $foundation->website }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline font-medium break-all">{{ $foundation->website }}</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        {{-- Interactive Lightbox Modal --}}
        <div
            x-cloak
            x-show="lightboxIndex !== null"
            x-transition.opacity
            @click.self="closePhoto()"
            class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto dokumentasi"
        >
            <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl" x-show="lightboxIndex !== null">
                <button
                    type="button"
                    @click="closePhoto()"
                    class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-slate-900/80 text-white inline-flex items-center justify-center hover:bg-slate-900 cursor-pointer"
                    aria-label="Tutup pratinjau"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="relative bg-slate-950 aspect-[16/10] max-h-[70vh] flex items-center justify-center">
                    <img
                        :src="lightboxIndex !== null ? gallery[lightboxIndex]?.url : ''"
                        :alt="lightboxIndex !== null ? gallery[lightboxIndex]?.caption : ''"
                        class="w-full h-full object-contain"
                    >

                    <button
                        x-show="gallery.length > 1"
                        type="button"
                        @click="prevPhoto()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 text-slate-900 inline-flex items-center justify-center hover:bg-white cursor-pointer shadow"
                        aria-label="Foto sebelumnya"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <button
                        x-show="gallery.length > 1"
                        type="button"
                        @click="nextPhoto()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 text-slate-900 inline-flex items-center justify-center hover:bg-white cursor-pointer shadow"
                        aria-label="Foto berikutnya"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="p-4 sm:px-6 flex items-center justify-between gap-4 bg-white">
                    <p class="text-sm font-medium text-slate-900" x-text="lightboxIndex !== null ? gallery[lightboxIndex]?.caption : ''"></p>
                    <span class="text-xs text-slate-500 shrink-0" x-text="lightboxIndex !== null ? ((lightboxIndex + 1) + ' / ' + gallery.length) : ''"></span>
                </div>
            </div>
        </div>
    </section>
@endsection
