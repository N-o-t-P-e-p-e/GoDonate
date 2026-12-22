@props([
    'title' => 'Alur Kerja Anda',
    'subtitle' => null,
    'steps' => [],
])

@php
    $colClass = match (count($steps)) {
        3 => 'md:grid-cols-3',
        5 => 'md:grid-cols-5',
        default => 'sm:grid-cols-2 xl:grid-cols-4',
    };
@endphp

<section class="gd-card p-5 space-y-4" aria-label="{{ $title }}">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <div>
            <h2 class="text-sm font-semibold text-slate-900">{{ $title }}</h2>
            @if($subtitle)
                <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
        <span class="text-[11px] font-medium text-slate-400">Klik tahap untuk langsung menuju halaman terkait</span>
    </div>

    <ol class="grid grid-cols-1 {{ $colClass }} gap-3">
        @foreach($steps as $index => $step)
            @php
                $state = $step['state'] ?? 'idle'; // done | active | warning | idle
                $count = $step['count'] ?? null;
                $href = $step['href'] ?? null;

                $cardStyles = match ($state) {
                    'done' => 'bg-emerald-50/50 border-emerald-200/80 hover:border-emerald-300',
                    'active' => 'bg-blue-50/60 border-blue-200 hover:border-blue-300',
                    'warning' => 'bg-amber-50/70 border-amber-200 hover:border-amber-300',
                    default => 'bg-slate-50/70 border-slate-200/80 hover:border-slate-300 hover:bg-white',
                };

                $badgeStyles = match ($state) {
                    'done' => 'bg-emerald-600 text-white',
                    'active' => 'bg-blue-600 text-white',
                    'warning' => 'bg-amber-500 text-white',
                    default => 'bg-white text-slate-600 border border-slate-200',
                };

                $countStyles = match ($state) {
                    'done' => 'bg-emerald-100 text-emerald-800',
                    'active' => 'bg-blue-100 text-blue-700',
                    'warning' => 'bg-amber-100 text-amber-800',
                    default => 'bg-slate-200/70 text-slate-600',
                };
            @endphp

            <li class="min-w-0">
                @if($href)
                    <a href="{{ $href }}" class="group block h-full rounded-xl border p-3.5 transition-all no-underline {{ $cardStyles }}">
                @else
                    <div class="h-full rounded-xl border p-3.5 {{ $cardStyles }}">
                @endif
                    <div class="flex items-center justify-between gap-2">
                        <span class="w-6 h-6 rounded-full inline-flex items-center justify-center text-[11px] font-semibold shrink-0 {{ $badgeStyles }}">
                            @if($state === 'done')
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.75" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </span>

                        @if($count !== null)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $countStyles }}">
                                {{ $count }}
                            </span>
                        @endif
                    </div>

                    <p class="text-[13px] font-semibold text-slate-900 mt-2.5 leading-snug group-hover:text-blue-700 transition-colors">
                        {{ $step['title'] }}
                    </p>
                    @if(!empty($step['hint']))
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            {{ $step['hint'] }}
                        </p>
                    @endif
                @if($href)
                    </a>
                @else
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
</section>
