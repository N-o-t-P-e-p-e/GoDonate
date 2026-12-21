@extends('layouts.app')

@section('title', 'Masuk — GoDonate')

@section('content')
    @php
        $intended = (string) session('url.intended', '');
        $cameToDonate = str_contains($intended, '/donor/donations/create');
    @endphp
    <section
        class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8"
        x-data="{
            email: @js(old('email', '')),
            password: '',
            showPassword: false,
            submitting: false,
            loginAs(address) {
                this.email = address;
                this.password = 'password';
                this.$nextTick(() => this.$refs.loginForm.requestSubmit());
            },
        }"
    >
        <div class="max-w-[1060px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Left: Form --}}
            <div class="lg:col-span-6 flex flex-col justify-center space-y-6">
                <div class="gd-card p-6 sm:p-9 space-y-6">
                    <div class="space-y-1.5">
                        <h1 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-tight">{{ $cameToDonate ? 'Masuk untuk mulai berdonasi' : 'Selamat datang kembali' }}</h1>
                        <p class="text-sm text-slate-500">
                            @if($cameToDonate)
                                Setelah masuk, Anda langsung diarahkan ke formulir donasi. Akun dibutuhkan agar Anda bisa melacak barang sampai diterima.
                            @else
                                Pantau donasi barang, kegiatan volunteer, atau kelola program yayasan Anda.
                            @endif
                        </p>
                    </div>

                    <form x-ref="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4" @submit="submitting = true">
                        @csrf
                        <div>
                            <label for="email" class="gd-label">Email</label>
                            <input id="email" name="email" type="email" x-model="email" required autofocus autocomplete="email" class="gd-input" placeholder="nama@email.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email') <p id="email-error" class="gd-field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1.5">
                                <label for="password" class="gd-label mb-0">Kata sandi</label>
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lupa kata sandi?</a>
                            </div>
                            <div class="relative">
                                <input id="password" name="password" :type="showPassword ? 'text' : 'password'" type="password" x-model="password" required autocomplete="current-password" class="gd-input pr-20" @error('password') aria-invalid="true" @enderror>
                                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-900 cursor-pointer" :aria-pressed="showPassword.toString()">
                                    <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                                </button>
                            </div>
                            @error('password') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="gd-btn-primary w-full py-2.5" :disabled="submitting">
                            <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                        </button>
                    </form>

                    <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-500">
                        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700">Daftar gratis</a>
                    </div>
                </div>

                {{-- Demo accounts (seeded data, password: password) --}}
                <div class="gd-card p-5 space-y-3">
                    <div>
                        <p class="text-sm font-medium text-slate-900">Coba dengan akun demo</p>
                        <p class="text-xs text-slate-500 mt-0.5">Klik salah satu untuk langsung masuk.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button type="button" @click="loginAs('budi@godonate.id')" class="gd-btn-outline justify-start py-2 px-3" :disabled="submitting">Donatur &amp; volunteer</button>
                        <button type="button" @click="loginAs('yayasan@pelitatimur.org')" class="gd-btn-outline justify-start py-2 px-3" :disabled="submitting">Admin yayasan</button>
                        <button type="button" @click="loginAs('warehouse@godonate.id')" class="gd-btn-outline justify-start py-2 px-3" :disabled="submitting">Petugas hub</button>
                        <button type="button" @click="loginAs('admin@godonate.id')" class="gd-btn-outline justify-start py-2 px-3" :disabled="submitting">Admin platform</button>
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
