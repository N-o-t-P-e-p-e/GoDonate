@extends('layouts.app')

@section('title', 'Verifikasi Email — GoDonate')

@section('content')
    <section class="py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mx-auto">
            <div class="gd-card p-7 space-y-4">
                <h1 class="text-2xl font-medium text-slate-900">Verifikasi Email</h1>
                <p class="text-sm text-slate-600">Silakan periksa kotak masuk Anda untuk menyelesaikan verifikasi alamat email.</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="gd-btn-primary w-full">Kirim Ulang Verifikasi</button>
                </form>
            </div>
        </div>
    </section>
@endsection
