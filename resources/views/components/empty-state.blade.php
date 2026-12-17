@props(['title', 'description', 'actionUrl' => null, 'actionLabel' => null])

<div class="gd-card text-center py-12 px-6 space-y-3">
    <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 mx-auto flex items-center justify-center text-base font-medium">○</div>
    <h3 class="text-lg font-medium text-slate-900">{{ $title }}</h3>
    <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">{{ $description }}</p>
    @if($actionUrl && $actionLabel)
        <div class="pt-2">
            <a href="{{ $actionUrl }}" class="gd-btn-primary">{{ $actionLabel }}</a>
        </div>
    @endif
</div>
