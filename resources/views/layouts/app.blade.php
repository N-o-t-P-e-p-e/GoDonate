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
    {{-- Sticky Frosted White Header (68px) --}}
    <header class="gd-nav sticky top-0 z-40" x-data="{ mobileOpen: false }">
        <div class="gd-container h-[68px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 no-underline text-slate-900">
                <span class="text-[17px] font-semibold tracking-tight">GoDonate</span>
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Utama">
                <a href="{{ route('events.index') }}" class="gd-nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">Program</a>
                <a href="{{ route('needs.index') }}" class="gd-nav-link {{ request()->routeIs('needs.*') ? 'active' : '' }}">Kebutuhan</a>
                <a href="{{ route('volunteers.index') }}" class="gd-nav-link {{ request()->routeIs('volunteers.*') ? 'active' : '' }}">Volunteer</a>
                <a href="{{ route('foundations.index') }}" class="gd-nav-link {{ request()->routeIs('foundations.*') ? 'active' : '' }}">Yayasan</a>
                <a href="{{ route('stories.index') }}" class="gd-nav-link {{ request()->routeIs('stories.*') ? 'active' : '' }}">Dampak</a>
                <a href="{{ route('about') }}" class="gd-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            </nav>

            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                @auth
                    @php
                        $unreadCount = auth()->user()->unreadNotificationCount();
                        $dashRoute = match(true) {
                            auth()->user()->hasRole('platform_admin') => route('admin.dashboard'),
                            auth()->user()->hasRole('warehouse_operator') => route('warehouse.dashboard'),
                            auth()->user()->activeFoundation() !== null => route('foundation.dashboard'),
                            default => route('donor.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="gd-btn-text relative">
                        <span>Dashboard</span>
                        @if($unreadCount > 0)
                            <span class="w-2 h-2 rounded-full bg-blue-600" title="{{ $unreadCount }} notifikasi baru"></span>
                        @endif
                    </a>
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary">Donasikan Barang</a>
                @else
                    <a href="{{ route('login') }}" class="gd-btn-text">Masuk</a>
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary">Donasikan Barang</a>
                @endauth
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden gd-btn-text px-2.5"
                aria-label="Menu navigasi"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div x-show="mobileOpen" x-transition class="md:hidden bg-white border-b border-slate-200 px-4 py-4 space-y-1.5">
            <a href="{{ route('events.index') }}" class="block gd-nav-link">Program Donasi</a>
            <a href="{{ route('needs.index') }}" class="block gd-nav-link">Kebutuhan Barang</a>
            <a href="{{ route('volunteers.index') }}" class="block gd-nav-link">Kesempatan Volunteer</a>
            <a href="{{ route('foundations.index') }}" class="block gd-nav-link">Yayasan Terverifikasi</a>
            <a href="{{ route('stories.index') }}" class="block gd-nav-link">Laporan Dampak</a>
            <a href="{{ route('about') }}" class="block gd-nav-link">Tentang Kami</a>
            <div class="pt-3 mt-2 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('donor.dashboard') }}" class="gd-btn-ghost w-full">Buka Dashboard</a>
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary w-full">Donasikan Barang</a>
                @else
                    <a href="{{ route('login') }}" class="gd-btn-ghost w-full">Masuk Akun</a>
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary w-full">Donasikan Barang</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Global Flash Feedback --}}
    @if(session('success') || session('error') || session('warning') || session('status'))
        <div class="gd-container px-4 sm:px-6 lg:px-8 pt-5">
            @if(session('success'))
                <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-emerald-50/70 border-emerald-200" role="status">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <p class="text-sm text-emerald-900">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('status'))
                <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-blue-50/70 border-blue-200" role="status">
                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                    <p class="text-sm text-blue-900">{{ session('status') }}</p>
                </div>
            @endif
            @if(session('warning'))
                <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-amber-50/70 border-amber-200" role="alert">
                    <span class="w-2 h-2 rounded-full bg-amber-600 shrink-0"></span>
                    <p class="text-sm text-amber-900">{{ session('warning') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-rose-50/70 border-rose-200" role="alert">
                    <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                    <p class="text-sm text-rose-900">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Clean Light Institutional Footer --}}
    <footer class="mt-20 bg-white border-t border-slate-200/80">
        <div class="gd-container px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="col-span-2 md:col-span-1 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-[8px] bg-blue-600 text-white inline-flex items-center justify-center font-semibold text-xs">G</span>
                        <span class="text-sm font-semibold text-slate-900">GoDonate</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-500">
                        Ekosistem donasi barang layak pakai &amp; kolaborasi volunteer untuk pemerataan akses di daerah 3T Indonesia.
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Kontribusi</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li><a href="{{ route('events.index') }}" class="hover:text-slate-900 transition-colors">Program Donasi</a></li>
                        <li><a href="{{ route('needs.index') }}" class="hover:text-slate-900 transition-colors">Kebutuhan Barang</a></li>
                        <li><a href="{{ route('volunteers.index') }}" class="hover:text-slate-900 transition-colors">Jadi Volunteer</a></li>
                        <li><a href="{{ route('donor.donations.create') }}" class="hover:text-slate-900 transition-colors">Kirim Barang</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Ekosistem</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li><a href="{{ route('foundations.index') }}" class="hover:text-slate-900 transition-colors">Yayasan Terverifikasi</a></li>
                        <li><a href="{{ route('foundation.register') }}" class="hover:text-slate-900 transition-colors">Daftarkan Yayasan</a></li>
                        <li><a href="{{ route('stories.index') }}" class="hover:text-slate-900 transition-colors">Laporan Dampak</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-slate-900 transition-colors">Cara Kerja Hub</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Akun &amp; Bantuan</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        @auth
                            <li><a href="{{ route('donor.dashboard') }}" class="hover:text-slate-900 transition-colors">Dashboard Saya</a></li>
                            <li><a href="{{ route('complaints.create') }}" class="hover:text-slate-900 transition-colors">Laporkan Kendala</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-slate-900 transition-colors">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-slate-900 transition-colors">Buat Akun Baru</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 text-[11px] text-slate-400">
                <p>&copy; {{ date('Y') }} GoDonate — Social Impact &amp; Donation Hub Indonesia.</p>
                <p>Transparan · Terverifikasi · Tepat Sasaran</p>
            </div>
        </div>
    </footer>
</body>
</html>
