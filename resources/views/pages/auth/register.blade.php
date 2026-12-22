@extends('layouts.app')

@section('title', 'Daftar Akun — GoDonate')

@section('content')
    <section class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1060px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- Left: Registration Card --}}
            <div class="lg:col-span-6 gd-card p-6 sm:p-9 space-y-6" x-data="{ showPassword: false, submitting: false }">
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-medium text-slate-900 tracking-tight">Buat akun GoDonate</h1>
                    <p class="text-sm text-slate-500">Satu akun untuk berdonasi barang, ikut volunteer, atau mendaftarkan yayasan.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4" @submit="submitting = true">
                    @csrf
                    <div>
                        <label for="name" class="gd-label">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="gd-input" @error('name') aria-invalid="true" @enderror>
                        @error('name') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="gd-label">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="gd-input" placeholder="nama@email.com" @error('email') aria-invalid="true" @enderror>
                            @error('email') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="gd-label">No. WhatsApp <span class="gd-optional">(opsional)</span></label>
                            <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" class="gd-input" placeholder="0812xxxxxxxx" @error('phone') aria-invalid="true" @enderror>
                            @error('phone') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <fieldset>
                        <legend class="gd-label">Apa yang ingin Anda lakukan pertama kali?</legend>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            @foreach([
                                'donor' => ['Donasi barang', 'Kirim barang layak pakai'],
                                'volunteer' => ['Jadi volunteer', 'Ikut kegiatan lapangan'],
                                'foundation' => ['Daftarkan yayasan', 'Buka program bantuan'],
                            ] as $value => [$title, $hint])
                                <label class="gd-choice py-3">
                                    <input type="radio" name="primary_intent" value="{{ $value }}" class="sr-only" @checked(old('primary_intent', 'donor') === $value)>
                                    <span class="block text-sm font-medium text-slate-900">{{ $title }}</span>
                                    <span class="block text-xs text-slate-500 mt-0.5">{{ $hint }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="gd-hint">Pilihan ini menentukan halaman pertama Anda setelah mendaftar.</p>
                        @error('primary_intent') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </fieldset>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="gd-label">Kata sandi</label>
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'" type="password" required autocomplete="new-password" class="gd-input" placeholder="Minimal 8 karakter" @error('password') aria-invalid="true" @enderror>
                            @error('password') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="gd-label">Ulangi kata sandi</label>
                            <input id="password_confirmation" name="password_confirmation" :type="showPassword ? 'text' : 'password'" type="password" required autocomplete="new-password" class="gd-input">
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" x-model="showPassword" class="rounded border-slate-300 text-blue-600">
                        <span>Tampilkan kata sandi</span>
                    </label>

                    <button type="submit" class="gd-btn-primary w-full py-2.5" :disabled="submitting">
                        <span x-text="submitting ? 'Membuat akun...' : 'Buat akun'">Buat akun</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-500">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Masuk</a>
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
