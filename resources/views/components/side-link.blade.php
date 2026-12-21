@props(['href', 'active' => []])

@php
    $isActive = request()->routeIs(...(array) $active);
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->class(['gd-side-link', 'is-active' => $isActive]) }}
    @if($isActive) aria-current="page" @endif
>
    {{ $slot }}
</a>
