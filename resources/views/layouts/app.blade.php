<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GoDonate — Donasi Barang & Volunteer untuk Daerah 3T')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#f8f9fb] text-slate-900 antialiased">
    @php
        $navLinks = [
            ['route' => 'events.index', 'match' => 'events.*', 'label' => 'Program'],
            ['route' => 'needs.index', 'match' => 'needs.*', 'label' => 'Kebutuhan'],
            ['route' => 'volunteers.index', 'match' => 'volunteers.*', 'label' => 'Volunteer'],
            ['route' => 'foundations.index', 'match' => 'foundations.*', 'label' => 'Yayasan'],
            ['route' => 'stories.index', 'match' => 'stories.*', 'label' => 'Dampak'],
            ['route' => 'about', 'match' => 'about', 'label' => 'Tentang'],
        ];

        $authUser = auth()->user();
        $unreadCount = $authUser?->unreadNotificationCount() ?? 0;
        $dashRoute = match (true) {
            $authUser === null => route('login'),
            $authUser->hasRole('platform_admin') => route('admin.dashboard'),
            $authUser->hasRole('warehouse_operator') => route('warehouse.dashboard'),
            $authUser->activeFoundation() !== null => route('foundation.dashboard'),
            default => route('donor.dashboard'),
        };
    @endphp

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 gd-btn-primary">Lewati ke konten</a>

    {{-- Sticky Frosted White Header --}}
    <header class="gd-nav sticky top-0 z-40" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false">
        <div class="gd-container h-[68px] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 no-underline text-slate-900">
                <span class="w-7 h-7 rounded-[8px] bg-blue-600 text-white inline-flex items-center justify-center font-semibold text-xs" aria-hidden="true">G</span>
                <span class="text-[17px] font-semibold tracking-tight">GoDonate</span>
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                @foreach($navLinks as $link)
                    @php($isActive = request()->routeIs($link['match']))
                    <a href="{{ route($link['route']) }}" class="gd-nav-link {{ $isActive ? 'active' : '' }}" @if($isActive) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
            </nav>

            <div class="hidden md:flex items-center gap-2 shrink-0">
                @auth
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                        <button type="button" @click="open = !open" class="gd-btn-text gap-2 pl-1.5" :aria-expanded="open.toString()" aria-haspopup="menu">
                            <span class="relative w-7 h-7 rounded-full bg-blue-100 text-blue-700 inline-flex items-center justify-center text-xs font-semibold">
                                {{ strtoupper(mb_substr($authUser->name, 0, 1)) }}
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-blue-600 ring-2 ring-white" title="{{ $unreadCount }} notifikasi baru"></span>
                                @endif
                            </span>
                            <span class="max-w-[120px] truncate">{{ \Illuminate\Support\Str::of($authUser->name)->before(' ') }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div
                            x-cloak
                            x-show="open"
                            x-transition.origin.top.right
                            class="absolute right-0 mt-2 w-60 rounded-xl border border-slate-200 bg-white shadow-lg shadow-slate-900/5 p-1.5 text-sm"
                            role="menu"
                        >
                            <div class="px-3 py-2 border-b border-slate-100 mb-1">
                                <p class="font-medium text-slate-900 truncate">{{ $authUser->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $authUser->email }}</p>
                            </div>
                            <a href="{{ $dashRoute }}" class="gd-side-link" role="menuitem">Dashboard</a>
                            <a href="{{ route('donor.donations.index') }}" class="gd-side-link" role="menuitem">Lacak donasi saya</a>
                            <a href="{{ route('notifications.index') }}" class="gd-side-link" role="menuitem">
                                <span>Notifikasi</span>
                                @if($unreadCount > 0)
                                    <span class="text-[11px] px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">{{ $unreadCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('profile.edit') }}" class="gd-side-link" role="menuitem">Profil saya</a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="gd-side-link w-full text-left cursor-pointer" role="menuitem">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="gd-btn-text">Masuk</a>
                @endauth
                <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary">Donasikan Barang</a>
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden gd-btn-text px-2.5 -mr-2.5"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-cloak x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div id="mobile-nav" x-cloak x-show="mobileOpen" x-transition.opacity class="md:hidden bg-white border-b border-slate-200 px-4 py-4 space-y-1 max-h-[calc(100vh-68px)] overflow-y-auto">
            @foreach($navLinks as $link)
                @php($isActive = request()->routeIs($link['match']))
                <a href="{{ route($link['route']) }}" class="flex gd-nav-link {{ $isActive ? 'active' : '' }}" @if($isActive) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
            <div class="pt-3 mt-2 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary w-full py-2.5">Donasikan Barang</a>
                @auth
                    <a href="{{ $dashRoute }}" class="gd-btn-outline w-full py-2.5 text-sm">
                        Buka Dashboard
                        @if($unreadCount > 0)
                            <span class="text-[11px] px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">{{ $unreadCount }} baru</span>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="gd-btn-text w-full">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="gd-btn-outline w-full py-2.5 text-sm">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <x-flash-messages class="gd-container px-4 sm:px-6 lg:px-8 pt-5" />

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    {{-- Clean Light Institutional Footer --}}
    <footer class="mt-20 bg-white border-t border-slate-200/80">
        <div class="gd-container px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="col-span-2 md:col-span-1 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-[8px] bg-blue-600 text-white inline-flex items-center justify-center font-semibold text-xs" aria-hidden="true">G</span>
                        <span class="text-sm font-semibold text-slate-900">GoDonate</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-500 max-w-xs">
                        Donasi barang layak pakai dan kolaborasi volunteer untuk pemerataan akses di daerah 3T Indonesia.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-900 mb-3">Berkontribusi</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li><a href="{{ route('donor.donations.create') }}" class="hover:text-slate-900 transition-colors">Donasikan barang</a></li>
                        <li><a href="{{ route('needs.index') }}" class="hover:text-slate-900 transition-colors">Kebutuhan barang</a></li>
                        <li><a href="{{ route('events.index') }}" class="hover:text-slate-900 transition-colors">Program donasi</a></li>
                        <li><a href="{{ route('volunteers.index') }}" class="hover:text-slate-900 transition-colors">Jadi volunteer</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-900 mb-3">Untuk yayasan</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li><a href="{{ route('foundations.index') }}" class="hover:text-slate-900 transition-colors">Yayasan terverifikasi</a></li>
                        <li><a href="{{ route('foundation.register') }}" class="hover:text-slate-900 transition-colors">Daftarkan yayasan</a></li>
                        <li><a href="{{ route('stories.index') }}" class="hover:text-slate-900 transition-colors">Laporan dampak</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-slate-900 transition-colors">Cara kerja GoDonate</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-900 mb-3">Akun &amp; bantuan</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        @auth
                            <li><a href="{{ $dashRoute }}" class="hover:text-slate-900 transition-colors">Dashboard saya</a></li>
                            <li><a href="{{ route('donor.donations.index') }}" class="hover:text-slate-900 transition-colors">Lacak donasi</a></li>
                            <li><a href="{{ route('complaints.create') }}" class="hover:text-slate-900 transition-colors">Laporkan kendala</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-slate-900 transition-colors">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-slate-900 transition-colors">Buat akun</a></li>                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-100 text-[11px] text-slate-400">
                <p>&copy; {{ date('Y') }} GoDonate. Donasi barang dan volunteer untuk daerah 3T Indonesia.</p>
            </div>
        </div>
    </footer>
</body>
</html>
