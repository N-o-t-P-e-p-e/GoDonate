@extends('layouts.app')

@section('title', $story->title.' — GoDonate')

@section('content')
    @php
        $storyCover = $story->cover_image
            ? (str_starts_with($story->cover_image, 'http') || str_starts_with($story->cover_image, '/images/') ? $story->cover_image : asset('storage/'.$story->cover_image))
            : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80';
    @endphp

    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container max-w-3xl space-y-6">
            <a href="{{ route('stories.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Kembali ke Dampak &amp; Cerita</a>

            <article class="gd-card p-0 overflow-hidden">
                <div class="aspect-[16/9] bg-slate-100 border-b border-slate-100">
                    <img src="{{ $storyCover }}" alt="{{ $story->title }}" onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';" class="w-full h-full object-cover">
                </div>
                <div class="p-6 sm:p-10 space-y-5">
                    <span class="gd-pill">{{ ucfirst($story->category) }}</span>
                    <h1 class="text-3xl sm:text-[34px] font-medium text-slate-900 tracking-tight">{{ $story->title }}</h1>
                    <p class="text-xs text-slate-500 pb-4 border-b border-slate-100">
                        {{ $story->author?->name }} · {{ $story->published_at?->format('d M Y') }}
                        @if($story->foundation) · {{ $story->foundation->name }} @endif
                    </p>
                    <p class="text-[17px] text-slate-700 leading-relaxed">{{ $story->excerpt }}</p>
                    <div class="text-[15px] leading-relaxed text-slate-600 whitespace-pre-line">{{ $story->body }}</div>
                </div>
            </article>
        </div>
    </section>
@endsection
