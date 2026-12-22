@props(['event'])

@php
    $pct = $event->fulfillmentPercentage();
    $cover = $event->cover_image
        ? (str_starts_with($event->cover_image, 'http') || str_starts_with($event->cover_image, '/images/')
            ? $event->cover_image
            : asset('storage/'.$event->cover_image))
        : 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80';
    $urgentCount = $event->requirements->where('priority', 'urgent')->count();
@endphp

<article class="gd-card gd-card-hover p-0 overflow-hidden flex flex-col justify-between">
    <div>
        <div class="relative aspect-[16/10] bg-slate-100 border-b border-slate-100 overflow-hidden">
            <img
                src="{{ $cover }}"
                alt="{{ $event->title }}"
                loading="lazy"
                onerror="this.onerror=null;this.src='/images/demo/event-sumba-library.svg';"
                class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]"
            >
            <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                <!-- @if($urgentCount > 0)
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-rose-600 text-white shadow-xs">
                        Mendesak
                    </span>
                @else
                    <span></span>
                @endif -->
                @if($event->category)
                    <span class="gd-pill bg-white/95 backdrop-blur-xs text-slate-800 border-slate-200/80 shadow-xs">
                        {{ $event->category->name }}
                    </span>
                @endif
            </div>
        </div>

        <div class="p-5 pb-4 space-y-2.5">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="inline-flex items-center gap-1 font-medium text-slate-700 min-w-0" title="Yayasan terverifikasi">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.6 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="truncate">{{ $event->foundation?->name }}</span>
                    <span class="sr-only">(terverifikasi)</span>
                </span>
                @if($event->location)
                    <span class="text-slate-400 shrink-0">{{ $event->location->province }}</span>
                @endif
            </div>

            <h3 class="text-[17px] font-semibold leading-snug tracking-tight text-slate-900">
                <a href="{{ route('events.show', $event) }}" class="hover:text-blue-600 transition-colors no-underline text-slate-900">
                    {{ $event->title }}
                </a>
            </h3>

            <p class="text-[13.5px] text-slate-600 leading-relaxed line-clamp-2">
                {{ $event->description }}
            </p>
        </div>
    </div>

    <div class="px-5 pb-5 pt-2 space-y-3.5">
        <div>
            <div class="flex justify-between text-xs mb-1.5">
                <span class="text-slate-500">{{ number_format($event->beneficiary_count) }} penerima</span>
                <span class="font-semibold text-slate-900">{{ $pct }}% terpenuhi</span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full rounded-full {{ $pct >= 80 ? 'bg-emerald-500' : 'bg-blue-600' }} transition-all" style="width: {{ $pct }}%"></div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
            <a href="{{ route('events.show', $event) }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 transition-colors no-underline">
                Lihat detail
            </a>
            <a href="{{ route('donor.donations.create', ['event' => $event->id]) }}" class="gd-btn-ghost text-xs py-1.5 px-3">
                Donasi
            </a>
        </div>
    </div>
</article>
