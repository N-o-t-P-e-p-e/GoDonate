@extends('layouts.dashboard')

@section('title', 'Dashboard Volunteer — GoDonate')
@section('page_title', 'Ringkasan Volunteer')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Total Lamaran</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['total_applications'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Diterima / Selesai</p>
            <p class="text-3xl font-medium text-emerald-600 mt-1.5">{{ $stats['accepted_or_completed'] }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Jam Tervalidasi</p>
            <p class="text-3xl font-medium text-blue-600 mt-1.5">{{ number_format($stats['verified_hours'], 1) }}</p>
        </div>
        <div class="gd-card p-5">
            <p class="text-xs text-slate-500">Sertifikat Resmi</p>
            <p class="text-3xl font-medium text-slate-900 mt-1.5">{{ $stats['certificates_count'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-slate-900">Lamaran Terbaru</h2>
                <a href="{{ route('volunteer.applications.index') }}" class="text-xs font-medium text-blue-600">Semua →</a>
            </div>
            @forelse($applications->take(5) as $app)
                <div class="gd-panel space-y-2">
                    <p class="text-sm font-medium text-slate-900">{{ $app->opportunity->title }}</p>
                    <p class="text-xs text-slate-500">{{ $app->opportunity->event->foundation->name }} · {{ $app->opportunity->event->title }}</p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <x-status-badge :status="$app->status" />
                        @if($app->certificate)
                            <a href="{{ route('volunteer.certificates.show', $app->certificate) }}" class="text-xs font-medium text-emerald-700 hover:underline">Lihat Sertifikat →</a>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada aktivitas volunteer" description="Temukan posisi volunteer yang cocok dengan keahlian Anda." :actionUrl="route('volunteers.index')" actionLabel="Jelajahi Peluang" />
            @endforelse
        </div>

        <div class="lg:col-span-5 gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Rekomendasi Untuk Anda</h2>
            @forelse($recommended as $opp)
                <a href="{{ route('volunteers.show', $opp) }}" class="block gd-panel hover:border-slate-300 transition-colors space-y-1">
                    <p class="text-sm font-medium text-slate-900">{{ $opp->title }}</p>
                    <p class="text-xs text-slate-500">{{ $opp->event->foundation->name }} · {{ $opp->location }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-500">Tambahkan keahlian Anda di halaman Profil untuk rekomendasi lebih tepat.</p>
            @endforelse
        </div>
    </div>
@endsection
