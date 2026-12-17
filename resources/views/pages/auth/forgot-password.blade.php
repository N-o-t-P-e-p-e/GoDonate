@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — GoDonate')

@section('content')
    <section class="py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mx-auto">
            <div class="gd-card p-7 space-y-5">
                <div class="space-y-1">
                    <h1 class="text-2xl font-medium text-slate-900">Atur Ulang Kata Sandi</h1>
                    <p class="text-sm text-slate-500">Masukkan email terdaftar untuk menerima tautan pemulihan.</p>
                </div>
                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="gd-label">Alamat Email</label>
                        <input id="email" name="email" type="email" required class="gd-input" placeholder="nama@email.com">
                    </div>
                    <button type="submit" class="gd-btn-primary w-full">Kirim Tautan Pemulihan</button>
                </form>
                <div class="pt-3 border-t border-slate-100 text-center text-xs">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700">← Kembali ke halaman masuk</a>
                </div>
            </div>
        </div>
    </section>
@endsection
