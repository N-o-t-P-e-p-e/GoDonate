<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — GoDonate')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8f9fb] text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Crisp White Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0 shrink-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-[68px] px-5 border-b border-slate-100 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline text-slate-900">
                    <span class="text-[16px] font-semibold tracking-tight">GoDonate</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden gd-btn-text px-2">✕</button>
            </div>

            <div class="flex-1 overflow-y-auto px-3 py-5 space-y-6 text-[13px]">
                {{-- Personal Contribution --}}
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Kontribusi Saya</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('donor.dashboard') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('donor.dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Ringkasan Donatur</a>
                        <a href="{{ route('donor.donations.create') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('donor.donations.create') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-blue-600 hover:bg-blue-50/70 font-medium' }}">+ Donasikan Barang</a>
                        <a href="{{ route('donor.donations.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('donor.donations.index', 'donor.donations.show') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Riwayat &amp; Lacak Donasi</a>
                        <a href="{{ route('volunteer.dashboard') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('volunteer.dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Dashboard Volunteer</a>
                        <a href="{{ route('volunteer.applications.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('volunteer.applications.*', 'volunteer.certificates.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Lamaran &amp; Sertifikat</a>
                    </div>
                </div>

                {{-- Foundation Section --}}
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Yayasan</p>
                    <div class="space-y-0.5">
                        @if(auth()->user()->activeFoundation())
                            <a href="{{ route('foundation.dashboard') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Dashboard Yayasan</a>
                            <a href="{{ route('foundation.events.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.events.*', 'foundation.reports.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Program &amp; Laporan</a>
                            <a href="{{ route('foundation.shipments.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.shipments.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Barang Masuk</a>
                            <a href="{{ route('foundation.volunteers.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.volunteers.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Kelola Volunteer</a>
                            <a href="{{ route('foundation.profile') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.profile') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Profil &amp; Legalitas</a>
                        @else
                            <a href="{{ route('foundation.register') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('foundation.register') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Daftarkan Yayasan</a>
                        @endif
                    </div>
                </div>

                {{-- Warehouse Operator --}}
                @if(auth()->user()->hasAnyRole(['warehouse_operator', 'platform_admin']))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Donation Hub</p>
                        <div class="space-y-0.5">
                            <a href="{{ route('warehouse.dashboard') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('warehouse.dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Ringkasan Hub</a>
                            <a href="{{ route('warehouse.incoming.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('warehouse.incoming.*', 'warehouse.inspections.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Paket Masuk &amp; Inspeksi</a>
                            <a href="{{ route('warehouse.inventory.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('warehouse.inventory.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Inventaris Stok</a>
                            <a href="{{ route('warehouse.shipments.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('warehouse.shipments.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Kirim ke Yayasan</a>
                        </div>
                    </div>
                @endif

                {{-- Platform Admin --}}
                @if(auth()->user()->hasRole('platform_admin'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Admin Platform</p>
                        <div class="space-y-0.5">
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Ringkasan Admin</a>
                            <a href="{{ route('admin.verifications.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.verifications.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Pusat Verifikasi</a>
                            <a href="{{ route('admin.allocations.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.allocations.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Alokasi Stok</a>
                            <a href="{{ route('admin.shipments.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.shipments.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Distribusi</a>
                            <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Laporan Dampak</a>
                            <a href="{{ route('admin.governance.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.governance.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Tata Kelola &amp; Audit</a>
                            <a href="{{ route('admin.warehouses.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.warehouses.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Gudang &amp; Drop-off</a>
                            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Pengguna &amp; Peran</a>
                        </div>
                    </div>
                @endif

                {{-- Account --}}
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Pengaturan</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('notifications.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            <span>Notifikasi</span>
                            @if(auth()->user()->unreadNotificationCount() > 0)
                                <span class="text-[11px] px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">{{ auth()->user()->unreadNotificationCount() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('saved.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('saved.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Tersimpan</a>
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Profil Saya</a>
                        <a href="{{ route('complaints.create') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('complaints.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Bantuan &amp; Pengaduan</a>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50/60">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 inline-flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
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
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"></div>

        {{-- Wide, Comfortable Workspace --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="gd-nav sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden gd-btn-text px-2" aria-label="Buka menu">☰</button>
                    <h1 class="text-[17px] font-medium tracking-tight text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('events.index') }}" class="gd-btn-text hidden sm:inline-flex">Jelajahi Program</a>
                    <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary text-xs sm:text-sm py-2 px-4">Donasikan Barang</a>
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-[1440px] w-full mx-auto space-y-6">
                @if(session('success'))
                    <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-emerald-50/70 border-emerald-200" role="status">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                        <span class="text-sm text-emerald-900">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-amber-50/70 border-amber-200" role="alert">
                        <span class="w-2 h-2 rounded-full bg-amber-600 shrink-0"></span>
                        <span class="text-sm text-amber-900">{{ session('warning') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="gd-card py-3.5 px-5 flex items-center gap-3 bg-rose-50/70 border-rose-200" role="alert">
                        <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                        <span class="text-sm text-rose-900">{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="gd-card py-4 px-5 bg-rose-50/70 border-rose-200" role="alert">
                        <p class="text-sm font-medium text-rose-900 mb-1.5">Periksa kembali data yang Anda masukkan:</p>
                        <ul class="list-disc list-inside text-xs text-rose-800 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
