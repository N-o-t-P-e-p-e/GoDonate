@extends('layouts.app')

@section('title', 'Daftar Akun — GoDonate')

@section('content')
    <section class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1060px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Left: Registration Card --}}
            <div class="lg:col-span-6 gd-card p-6 sm:p-9 space-y-6">
                <div class="space-y-1.5">
                    <span class="gd-pill bg-blue-50 text-blue-700 border-blue-200">Bergabung Bersama Kami</span>
                    <h1 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-tight pt-1">Buat Akun GoDonate</h1>
                    <p class="text-sm text-slate-500">Satu akun untuk berdonasi barang, bergabung sebagai volunteer, atau mendaftarkan yayasan.</p>
                </div>

                @if($errors->any())
                    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="gd-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="gd-input" placeholder="Nama lengkap Anda">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="gd-label">Alamat Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="gd-input" placeholder="nama@email.com">
                        </div>
                        <div>
                            <label for="phone" class="gd-label">No. WhatsApp / Telepon</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="gd-input" placeholder="0812xxxx">
                        </div>
                    </div>

                    <div>
                        <label for="primary_intent" class="gd-label">Tujuan Utama Bergabung</label>
                        <select id="primary_intent" name="primary_intent" class="gd-input">
                            <option value="donor">Berdonasi Barang Layak Pakai</option>
                            <option value="volunteer">Bergabung sebagai Volunteer</option>
                            <option value="foundation">Mendaftarkan Yayasan / Lembaga Sosial</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="gd-label">Kata Sandi</label>
                            <input id="password" name="password" type="password" required class="gd-input" placeholder="Min. 8 karakter">
                        </div>
                        <div>
                            <label for="password_confirmation" class="gd-label">Konfirmasi Kata Sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="gd-input" placeholder="Ulangi kata sandi">
                        </div>
                    </div>

                    <button type="submit" class="gd-btn-primary w-full py-2.5">Buat Akun Sekarang</button>
                </form>

                <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Masuk di sini</a>
                </div>
            </div>

            {{-- Right: Editorial Unsplash Volunteer Packing Photo --}}
            <div class="hidden lg:block lg:col-span-6 relative rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm min-h-[540px]">
                <img
                    src="https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=1200&q=80"
                    alt="Relawan menyiapkan kotak bantuan donasi"
                    onerror="this.onerror=null;this.src='/images/demo/story-impact.svg';"
                    class="w-full h-full object-cover"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/40 to-transparent p-8 text-white space-y-3">
                    <span class="gd-pill bg-white/15 backdrop-blur-md text-white border-white/25">Kolaborasi Sosial 3T</span>
                    <h2 class="text-2xl font-medium text-white leading-snug">
                        Mulai dari barang di sekitar Anda atau waktu luang sebagai relawan.
                    </h2>
                    <p class="text-sm text-slate-200 leading-relaxed">
                        Terhubung langsung dengan yayasan terverifikasi di Nusa Tenggara Timur, Papua Selatan, dan wilayah 3T lainnya.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
