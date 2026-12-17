@extends('layouts.app')

@section('title', 'Kata Sandi Baru — GoDonate')

@section('content')
    <section class="py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mx-auto">
            <div class="gd-card p-7 space-y-5">
                <h1 class="text-2xl font-medium text-slate-900">Buat Kata Sandi Baru</h1>
                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label for="email" class="gd-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required class="gd-input">
                    </div>
                    <div>
                        <label for="password" class="gd-label">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" required class="gd-input">
                    </div>
                    <div>
                        <label for="password_confirmation" class="gd-label">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="gd-input">
                    </div>
                    <button type="submit" class="gd-btn-primary w-full">Simpan Kata Sandi</button>
                </form>
            </div>
        </div>
    </section>
@endsection
