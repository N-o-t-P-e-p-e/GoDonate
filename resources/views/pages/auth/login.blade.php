@extends('layouts.app')

@section('title', 'Masuk — GoDonate')

@section('content')
    <section class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8" x-data="{ email: '{{ old('email') }}', password: '' }">
        <div class="max-w-[1060px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Left: Clean Form Card --}}
            <div class="lg:col-span-6 flex flex-col justify-center space-y-6">
                <div class="gd-card p-6 sm:p-9 space-y-6">
                    <div class="space-y-1.5">
                        <span class="gd-pill bg-blue-50 text-blue-700 border-blue-200">Masuk ke Ekosistem</span>
                        <h1 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-tight pt-1">Selamat datang kembali</h1>
                        <p class="text-sm text-slate-500">Pantau perjalanan donasi barang, aktivitas volunteer, atau kelola program yayasan Anda.</p>
                    </div>

                    @if($errors->any())
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="gd-label">Alamat Email</label>
                            <input id="email" name="email" type="email" x-model="email" required autofocus class="gd-input" placeholder="nama@email.com">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1.5">
                                <label for="password" class="gd-label mb-0">Kata Sandi</label>
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lupa kata sandi?</a>
                            </div>
                            <input id="password" name="password" type="password" x-model="password" required class="gd-input" placeholder="••••••••">
                        </div>

                        <label class="flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
                            <span>Ingat sesi saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="gd-btn-primary w-full py-2.5">Masuk</button>
                    </form>

                    <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                        Belum memiliki akun? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700">Daftar Sekarang</a>
                    </div>
                </div>

                {{-- Quick Demo Switcher --}}
                <div class="gd-card p-5 space-y-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Akun Demo Cepat (Password: password)</p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button type="button" @click="email='budi@godonate.id'; password='password'" class="gd-btn-outline justify-start py-2 px-3">Donatur &amp; Volunteer</button>
                        <button type="button" @click="email='yayasan@pelitatimur.org'; password='password'" class="gd-btn-outline justify-start py-2 px-3">Admin Yayasan</button>
                        <button type="button" @click="email='warehouse@godonate.id'; password='password'" class="gd-btn-outline justify-start py-2 px-3">Petugas Hub</button>
                        <button type="button" @click="email='admin@godonate.id'; password='password'" class="gd-btn-outline justify-start py-2 px-3">Platform Admin</button>
                    </div>
                </div>
            </div>

            {{-- Right: Editorial Unsplash Charity Photo --}}
            <div class="hidden lg:block lg:col-span-6 relative rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm min-h-[540px]">
                <img
                    src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1200&q=80"
                    alt="Relawan komunitas saling membantu menyalurkan bantuan"
                    onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                    class="w-full h-full object-cover"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/40 to-transparent p-8 text-white space-y-3">
                    <span class="gd-pill bg-white/15 backdrop-blur-md text-white border-white/25">Transparansi Penuh</span>
                    <h2 class="text-2xl font-medium text-white leading-snug">
                        Setiap barang diperiksa di Donation Hub sebelum diberangkatkan ke daerah 3T.
                    </h2>
                    <p class="text-sm text-slate-200 leading-relaxed">
                        Pantau status donasi Anda melalui 12 tahapan yang jelas hingga konfirmasi penerimaan resmi oleh yayasan.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
