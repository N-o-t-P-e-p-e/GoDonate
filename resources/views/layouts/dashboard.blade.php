<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — GoDonate')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/godonate-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $authUser = auth()->user();
    $unreadCount = $authUser->unreadNotificationCount();
    $foundation = $authUser->activeFoundation();
    $isHubStaff = $authUser->hasAnyRole(['warehouse_operator', 'platform_admin']);
    $isAdmin = $authUser->hasRole('platform_admin');

    // Determine active workspace from current route, or fallback to user's primary operational role
    $activeWorkspace = match (true) {
        request()->routeIs('admin.*') => 'admin',
        request()->routeIs('warehouse.*') => 'warehouse',
        request()->routeIs('foundation.*') => 'foundation',
        request()->routeIs('volunteer.*') => 'volunteer',
        request()->routeIs('donor.*') => 'donor',
        $isAdmin => 'admin',
        $isHubStaff => 'warehouse',
        $foundation !== null => 'foundation',
        $authUser->hasRole('volunteer') && ! $authUser->hasRole('donor') => 'volunteer',
        default => 'donor',
    };

    $workspaces = [
        ['key' => 'donor', 'label' => 'Donatur', 'route' => route('donor.dashboard')],
        ['key' => 'volunteer', 'label' => 'Volunteer', 'route' => route('volunteer.dashboard')],
    ];
    if ($foundation) {
        $workspaces[] = ['key' => 'foundation', 'label' => 'Yayasan', 'route' => route('foundation.dashboard')];
    }
    if ($isHubStaff) {
        $workspaces[] = ['key' => 'warehouse', 'label' => 'Hub', 'route' => route('warehouse.dashboard')];
    }
    if ($isAdmin) {
        $workspaces[] = ['key' => 'admin', 'label' => 'Admin', 'route' => route('admin.dashboard')];
    }

    $headerCta = match ($activeWorkspace) {
        'volunteer' => ['url' => route('volunteers.index'), 'label' => 'Cari Peluang', 'short' => 'Peluang'],
        'foundation' => $foundation && $foundation->isApproved()
            ? ['url' => route('foundation.events.create'), 'label' => '+ Buat Program', 'short' => '+ Program']
            : ['url' => route('foundation.profile'), 'label' => 'Profil Yayasan', 'short' => 'Yayasan'],
        'warehouse' => ['url' => route('warehouse.incoming.index'), 'label' => 'Paket Masuk', 'short' => 'Paket'],
        'admin' => ['url' => route('admin.verifications.index'), 'label' => 'Pusat Verifikasi', 'short' => 'Verifikasi'],
        default => request()->routeIs('donor.donations.create')
            ? null
            : ['url' => route('donor.donations.create'), 'label' => 'Donasikan Barang', 'short' => '+ Donasi'],
    };
@endphp
<body class="min-h-screen bg-[#f8f9fb] text-slate-900 antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

    <div class="min-h-screen lg:flex">
        {{-- Sidebar: off-canvas on mobile, sticky on desktop --}}
        <aside
            id="dashboard-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col -translate-x-full data-[open=true]:translate-x-0 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 shrink-0"
            :data-open="sidebarOpen.toString()"
            aria-label="Menu dashboard"
        >
            <div class="h-[68px] px-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline text-slate-900">
                    <img src="{{ asset('images/godonate-logo.png') }}" alt="GoDonate" class="w-8 h-8 rounded-[8px] object-contain shrink-0">
                    <span class="text-[16px] font-semibold tracking-tight">GoDonate</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden gd-btn-text px-2 -mr-2" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Workspace Switcher: keeps sidebar calm & focused on one role at a time --}}
            <div class="px-3 pt-4 pb-3 border-b border-slate-100 shrink-0">
                <p class="px-1.5 mb-2 text-[11px] font-medium text-slate-400">Ruang Kerja</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($workspaces as $ws)
                        <a
                            href="{{ $ws['route'] }}"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-medium transition-colors no-underline {{ $activeWorkspace === $ws['key'] ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900' }}"
                        >
                            {{ $ws['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-[13px]">
                @if($activeWorkspace === 'donor')
                    <div>
                        <p class="gd-side-heading">Alur Donatur</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('donor.dashboard')" :active="['donor.dashboard']">Ringkasan &amp; Alur</x-side-link>
                            <x-side-link :href="route('donor.donations.create')" :active="['donor.donations.create']">1. Donasikan Barang</x-side-link>
                            <x-side-link :href="route('donor.donations.index')" :active="['donor.donations.index', 'donor.donations.show']">2. Lacak &amp; Isi Resi</x-side-link>
                            <x-side-link :href="route('needs.index')" :active="['needs.*']">Lihat Kebutuhan Event</x-side-link>
                        </div>
                    </div>
                @elseif($activeWorkspace === 'volunteer')
                    <div>
                        <p class="gd-side-heading">Alur Volunteer</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('volunteer.dashboard')" :active="['volunteer.dashboard']">Ringkasan &amp; Alur</x-side-link>
                            <x-side-link :href="route('volunteers.index')" :active="['volunteers.*']">1. Cari Peluang Relawan</x-side-link>
                            <x-side-link :href="route('volunteer.applications.index')" :active="['volunteer.applications.*', 'volunteer.certificates.*']">2. Lamaran &amp; Sertifikat</x-side-link>
                            <x-side-link :href="route('profile.edit')" :active="['profile.*']">Lengkapi Keahlian</x-side-link>
                        </div>
                    </div>
                @elseif($activeWorkspace === 'foundation' && $foundation)
                    <div>
                        <p class="gd-side-heading truncate" title="{{ $foundation->name }}">{{ $foundation->name }}</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('foundation.dashboard')" :active="['foundation.dashboard']">Ringkasan &amp; Alur</x-side-link>
                            <x-side-link :href="route('foundation.events.index')" :active="['foundation.events.*', 'foundation.reports.*']">1. Program &amp; Laporan</x-side-link>
                            <x-side-link :href="route('foundation.shipments.index')" :active="['foundation.shipments.*']">2. Konfirmasi Barang</x-side-link>
                            <x-side-link :href="route('foundation.volunteers.index')" :active="['foundation.volunteers.*']">3. Kelola Volunteer</x-side-link>
                            <x-side-link :href="route('foundation.profile')" :active="['foundation.profile']">Profil &amp; Legalitas</x-side-link>
                        </div>
                    </div>
                @elseif($activeWorkspace === 'warehouse' && $isHubStaff)
                    <div>
                        <p class="gd-side-heading">Alur Donation Hub</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('warehouse.dashboard')" :active="['warehouse.dashboard']">Ringkasan &amp; Alur</x-side-link>
                            <x-side-link :href="route('warehouse.incoming.index')" :active="['warehouse.incoming.*', 'warehouse.inspections.*']">1. Terima &amp; Inspeksi</x-side-link>
                            <x-side-link :href="route('warehouse.inventory.index')" :active="['warehouse.inventory.*']">2. Inventaris Stok</x-side-link>
                            <x-side-link :href="route('warehouse.shipments.index')" :active="['warehouse.shipments.*']">3. Kirim ke Yayasan</x-side-link>
                        </div>
                    </div>
                @elseif($activeWorkspace === 'admin' && $isAdmin)
                    <div>
                        <p class="gd-side-heading">Alur Operasional Admin</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('admin.dashboard')" :active="['admin.dashboard']">Ringkasan &amp; Alur</x-side-link>
                            <x-side-link :href="route('admin.verifications.index')" :active="['admin.verifications.*']">1. Pusat Verifikasi</x-side-link>
                            <x-side-link :href="route('admin.allocations.index')" :active="['admin.allocations.*']">2. Alokasi &amp; Kirim</x-side-link>
                            <x-side-link :href="route('admin.shipments.index')" :active="['admin.shipments.*']">3. Pantau Distribusi</x-side-link>
                            <x-side-link :href="route('admin.reports.index')" :active="['admin.reports.*']">4. Audit Laporan Dampak</x-side-link>
                        </div>
                    </div>

                    <div>
                        <p class="gd-side-heading">Pengaturan Platform</p>
                        <div class="space-y-0.5">
                            <x-side-link :href="route('admin.governance.index')" :active="['admin.governance.*']">Pengaduan &amp; Audit</x-side-link>
                            <x-side-link :href="route('admin.warehouses.index')" :active="['admin.warehouses.*']">Gudang &amp; Drop-off</x-side-link>
                            <x-side-link :href="route('admin.users.index')" :active="['admin.users.*']">Pengguna &amp; Peran</x-side-link>
                        </div>
                    </div>
                @endif

                <div>
                    <p class="gd-side-heading">Akun</p>
                    <div class="space-y-0.5">
                        <x-side-link :href="route('notifications.index')" :active="['notifications.*']">
                            <span>Notifikasi</span>
                            @if($unreadCount > 0)
                                <span class="text-[11px] px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">{{ $unreadCount }}</span>
                            @endif
                        </x-side-link>
                        <x-side-link :href="route('saved.index')" :active="['saved.*']">Tersimpan</x-side-link>
                        <x-side-link :href="route('profile.edit')" :active="['profile.*']">Profil saya</x-side-link>
                        <x-side-link :href="route('complaints.create')" :active="['complaints.*']">Bantuan &amp; pengaduan</x-side-link>
                        @unless($foundation)
                            <x-side-link :href="route('foundation.register')" :active="['foundation.register']">Daftarkan yayasan</x-side-link>
                        @endunless
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-100 bg-slate-50/60 shrink-0">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 inline-flex items-center justify-center text-xs font-semibold shrink-0" aria-hidden="true">
                            {{ strtoupper(mb_substr($authUser->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-900 truncate">{{ $authUser->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $authUser->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="gd-btn-outline text-xs py-1.5 px-2.5">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile Backdrop --}}
        <div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden" aria-hidden="true"></div>

        {{-- Workspace --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="gd-nav sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden gd-btn-text px-2 -ml-2" aria-label="Buka menu" aria-controls="dashboard-sidebar" :aria-expanded="sidebarOpen.toString()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <h1 class="text-[16px] sm:text-[17px] font-medium tracking-tight text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <a href="{{ route('home') }}" class="gd-btn-text hidden md:inline-flex">Lihat situs</a>
                    <a href="{{ route('notifications.index') }}" class="gd-btn-text relative px-2.5" aria-label="Notifikasi{{ $unreadCount > 0 ? ', '.$unreadCount.' belum dibaca' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-blue-600 text-white text-[10px] font-semibold inline-flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>
                    @if($headerCta)
                        <a href="{{ $headerCta['url'] }}" class="gd-btn-primary text-xs sm:text-sm py-2 px-3 sm:px-4">
                            <span class="sm:hidden">{{ $headerCta['short'] }}</span>
                            <span class="hidden sm:inline">{{ $headerCta['label'] }}</span>
                        </a>
                    @endif
                </div>
            </header>

            <main id="konten" class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-[1440px] w-full mx-auto space-y-6">
                <x-flash-messages :show-errors="! request()->routeIs('donor.donations.create')" />

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
