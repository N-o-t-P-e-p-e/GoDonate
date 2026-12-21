@props(['showErrors' => false])

@php
    $flashes = collect([
        'success' => ['role' => 'status', 'box' => 'bg-emerald-50 border-emerald-200 text-emerald-900', 'dot' => 'bg-emerald-600'],
        'status' => ['role' => 'status', 'box' => 'bg-blue-50 border-blue-200 text-blue-900', 'dot' => 'bg-blue-600'],
        'warning' => ['role' => 'alert', 'box' => 'bg-amber-50 border-amber-200 text-amber-900', 'dot' => 'bg-amber-600'],
        'error' => ['role' => 'alert', 'box' => 'bg-rose-50 border-rose-200 text-rose-900', 'dot' => 'bg-rose-600'],
    ])->filter(fn ($style, $key) => session()->has($key));
@endphp

@if($flashes->isNotEmpty() || ($showErrors && $errors->any()))
    <div {{ $attributes->class(['space-y-3']) }}>
        @foreach($flashes as $key => $style)
            <div
                x-data="{ open: true }"
                x-show="open"
                x-transition.opacity.duration.150ms
                class="flex items-start gap-3 rounded-xl border px-4 py-3 {{ $style['box'] }}"
                role="{{ $style['role'] }}"
            >
                <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $style['dot'] }}" aria-hidden="true"></span>
                <p class="flex-1 text-sm leading-relaxed">{{ session($key) }}</p>
                <button type="button" @click="open = false" class="shrink-0 -mr-1 p-1 rounded-md opacity-60 hover:opacity-100 hover:bg-black/5 transition" aria-label="Tutup pesan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endforeach

        @if($showErrors && $errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3" role="alert">
                <p class="text-sm font-medium text-rose-900">Ada {{ $errors->count() }} isian yang perlu diperbaiki:</p>
                <ul class="mt-1.5 list-disc list-inside text-xs text-rose-800 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
