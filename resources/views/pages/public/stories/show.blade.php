@extends('layouts.app')

@section('title', $story->title.' — GoDonate')

@section('content')
    @php
        $resolveImg = fn (?string $path, string $fallback) => $path
            ? (str_starts_with($path, 'http') || str_starts_with($path, '/images/') ? $path : asset('storage/'.$path))
            : $fallback;

        $storyCover = $resolveImg($story->cover_image, 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1400&q=80');
        $wordCount = str_word_count(strip_tags($story->body.' '.$story->excerpt));
        $readMinutes = max(1, (int) ceil($wordCount / 200));
        $authorName = $story->author?->name ?? 'Tim Redaksi GoDonate';
        $authorInitial = strtoupper(mb_substr($authorName, 0, 1));

        $blocks = collect(preg_split("/\r?\n\r?\n/", trim($story->body)))
            ->map(fn ($b) => trim($b))
            ->filter()
            ->values();
    @endphp

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&display=swap" rel="stylesheet">

    <div
        class="bg-white min-h-screen"
        x-data="{
            progress: 0,
            claps: 24,
            clapped: false,
            copied: false,
            updateProgress() {
                const el = this.$refs.articleBody;
                if (!el) return;
                const rect = el.getBoundingClientRect();
                const total = Math.max(1, el.offsetHeight - window.innerHeight * 0.5);
                const scrolled = Math.max(0, -rect.top);
                this.progress = Math.min(100, Math.round((scrolled / total) * 100));
            },
            clap() {
                this.claps++;
                this.clapped = true;
            },
            shareLink() {
                navigator.clipboard?.writeText(window.location.href);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        }"
        @scroll.window="updateProgress()"
    >
        {{-- Subtle Reading Progress Bar below Sticky Header --}}
        <div class="fixed top-[68px] inset-x-0 z-30 h-[2.5px] bg-slate-100 pointer-events-none">
            <div class="h-full bg-slate-900 transition-all duration-100" :style="'width: ' + progress + '%'"></div>
        </div>

        <article class="pt-10 sm:pt-14 pb-16 px-4 sm:px-6" x-ref="articleBody">
            {{-- Medium-style Centered Header (680px) --}}
            <header class="max-w-[680px] mx-auto space-y-5">
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <a href="{{ route('stories.index') }}" class="hover:text-slate-900 transition-colors no-underline text-slate-500">Dampak &amp; Cerita</a>
                    <span>/</span>
                    <span class="font-medium text-blue-600">{{ ucfirst($story->category) }}</span>
                </div>

                <h1 class="text-3xl sm:text-[42px] font-bold text-slate-950 tracking-[-0.025em] leading-[1.16]">
                    {{ $story->title }}
                </h1>

                <p class="text-lg sm:text-[21px] text-slate-500 leading-[1.5] font-normal">
                    {{ $story->excerpt }}
                </p>

                {{-- Author Byline --}}
                <div class="flex items-center gap-3.5 pt-2">
                    <span class="w-11 h-11 rounded-full bg-slate-900 text-white inline-flex items-center justify-center text-sm font-semibold shrink-0" aria-hidden="true">
                        {{ $authorInitial }}
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm">
                            <span class="font-medium text-slate-900">{{ $authorName }}</span>
                            @if($story->foundation)
                                <span class="text-slate-400">di</span>
                                <a href="{{ route('foundations.show', $story->foundation) }}" class="font-medium text-slate-800 hover:text-blue-600 no-underline">
                                    {{ $story->foundation->name }}
                                </a>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $readMinutes }} menit baca · {{ $story->published_at?->translatedFormat('d F Y') ?? $story->published_at?->format('d M Y') }}
                        </p>
                    </div>
                </div>

                {{-- Medium-style Action Strip --}}
                <div class="flex items-center justify-between gap-3 py-3 border-y border-slate-100 text-xs text-slate-500">
                    <div class="flex items-center gap-4">
                        <button
                            type="button"
                            @click="clap()"
                            class="inline-flex items-center gap-1.5 transition-colors cursor-pointer"
                            :class="clapped ? 'text-slate-950 font-medium' : 'text-slate-500 hover:text-slate-900'"
                            aria-label="Apresiasi cerita ini"
                        >
                            <svg class="w-5 h-5" :fill="clapped ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <span x-text="claps"></span>
                        </button>

                        @if($story->event)
                            <a href="{{ route('events.show', $story->event) }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-blue-600 no-underline transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="hidden sm:inline">Program terkait</span>
                            </a>
                        @endif
                    </div>

                    <button
                        type="button"
                        @click="shareLink()"
                        class="inline-flex items-center gap-1.5 text-slate-500 hover:text-slate-900 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        <span x-text="copied ? 'Tautan tersalin' : 'Bagikan'">Bagikan</span>
                    </button>
                </div>
            </header>

            {{-- Breakout Wide Cover Image (820px, Medium style) --}}
            <figure class="max-w-[820px] mx-auto my-8 sm:my-10 space-y-2.5">
                <div class="aspect-[16/9] rounded-xl overflow-hidden bg-slate-100">
                    <img
                        src="{{ $storyCover }}"
                        alt="{{ $story->title }}"
                        onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                        class="w-full h-full object-cover"
                    >
                </div>
                <figcaption class="text-center text-xs text-slate-400">
                    Dokumentasi lapangan {{ $story->foundation?->name ?? 'GoDonate' }}@if($story->event) — {{ $story->event->title }}@endif
                </figcaption>
            </figure>

            {{-- Editorial Serif Body (680px optimal reading measure) --}}
            <div
                class="max-w-[680px] mx-auto space-y-6 text-[18px] sm:text-[19.5px] leading-[1.85] text-slate-800"
                style="font-family: 'Source Serif 4', Georgia, Cambria, 'Times New Roman', Times, serif;"
            >
                @foreach($blocks as $block)
                    @if(str_starts_with($block, '## '))
                        <h2
                            class="text-2xl sm:text-[26px] font-bold text-slate-950 tracking-[-0.02em] leading-snug pt-5"
                            style="font-family: var(--font-sans);"
                        >
                            {{ ltrim(substr($block, 3)) }}
                        </h2>
                    @elseif(str_starts_with($block, '> '))
                        <blockquote class="border-l-[3px] border-slate-900 pl-5 sm:pl-6 py-1 my-7 italic text-[20px] sm:text-[22px] leading-[1.6] text-slate-700">
                            {{ ltrim(substr($block, 2)) }}
                        </blockquote>
                    @else
                        <p>{{ $block }}</p>
                    @endif
                @endforeach
            </div>

            {{-- Post-Article Tags & Related Program CTA --}}
            <footer class="max-w-[680px] mx-auto mt-12 pt-8 border-t border-slate-100 space-y-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="gd-pill bg-slate-100 text-slate-700 border-transparent px-3 py-1.5 text-xs">{{ ucfirst($story->category) }}</span>
                        @if($story->foundation)
                            <a href="{{ route('foundations.show', $story->foundation) }}" class="gd-pill bg-slate-100 text-slate-700 border-transparent hover:bg-slate-200/70 px-3 py-1.5 text-xs no-underline transition-colors">
                                {{ $story->foundation->name }}
                            </a>
                        @endif
                        <span class="gd-pill bg-slate-100 text-slate-700 border-transparent px-3 py-1.5 text-xs">Daerah 3T</span>
                    </div>

                    <button
                        type="button"
                        @click="clap()"
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs transition-colors cursor-pointer"
                        :class="clapped ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 text-slate-600 hover:border-slate-300'"
                    >
                        <svg class="w-4 h-4" :fill="clapped ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <span x-text="claps + ' Apresiasi'"></span>
                    </button>
                </div>

                @if($story->event)
                    <div class="rounded-2xl bg-[#f8f9fb] border border-slate-200/80 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-600">Program Terkait Cerita Ini</p>
                            <h3 class="text-base font-semibold text-slate-900">{{ $story->event->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $story->foundation?->name }}@if($story->event->location) · {{ $story->event->location->province }}@endif</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('events.show', $story->event) }}" class="gd-btn-outline text-xs py-2 px-3.5">Lihat Program</a>
                            <a href="{{ route('donor.donations.create', ['event' => $story->event->id]) }}" class="gd-btn-primary text-xs py-2 px-3.5">Donasikan Barang</a>
                        </div>
                    </div>
                @endif
            </footer>
        </article>

        {{-- More Stories Section (Medium-style soft gray footer band) --}}
        @if($moreStories->isNotEmpty())
            <section class="bg-[#f8f9fb] border-t border-slate-200/70 py-14 px-4 sm:px-6 lg:px-8">
                <div class="max-w-[960px] mx-auto space-y-6">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-slate-900">Baca Cerita Lainnya di GoDonate</h2>
                        <a href="{{ route('stories.index') }}" class="text-xs font-medium text-blue-600 hover:underline">Semua cerita</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($moreStories as $more)
                            @php
                                $mCover = $resolveImg($more->cover_image, 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80');
                            @endphp
                            <a href="{{ route('stories.show', $more) }}" class="group block bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-slate-300 transition-all no-underline">
                                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                                    <img src="{{ $mCover }}" alt="{{ $more->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                </div>
                                <div class="p-4 space-y-2">
                                    <p class="text-[11px] text-slate-500">{{ $more->author?->name ?? 'GoDonate' }} · {{ $more->published_at?->format('d M Y') }}</p>
                                    <h3 class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug line-clamp-2">{{ $more->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $more->excerpt }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
