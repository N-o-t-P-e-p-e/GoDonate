@extends('layouts.dashboard')

@section('title', 'Admin Dashboard — GoDonate')
@section('page_title', 'Ringkasan Platform Admin')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Verifikasi Yayasan</p><p class="text-3xl font-medium text-amber-600 mt-1.5">{{ $stats['pending_foundations'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Verifikasi Program</p><p class="text-3xl font-medium text-amber-600 mt-1.5">{{ $stats['pending_events'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Review Donasi</p><p class="text-3xl font-medium text-blue-600 mt-1.5">{{ $stats['pending_donations'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Stok Tersedia di Hub</p><p class="text-3xl font-medium text-emerald-600 mt-1.5">{{ number_format($stats['available_stock']) }}</p></div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Total Pengguna</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ $stats['users'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Barang Disalurkan</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ number_format($stats['dispatched_stock']) }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Laporan Menunggu Audit</p><p class="text-2xl font-medium text-slate-900 mt-1.5">{{ $stats['pending_reports'] }}</p></div>
        <div class="gd-card p-5"><p class="text-xs text-slate-500">Pengaduan Terbuka</p><p class="text-2xl font-medium text-rose-600 mt-1.5">{{ $stats['open_complaints'] }}</p></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="gd-card space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-medium text-slate-900">Yayasan Menunggu Verifikasi</h2>
                <a href="{{ route('admin.verifications.index') }}" class="text-xs font-medium text-blue-600">Pusat Verifikasi →</a>
            </div>
            @forelse($pendingFoundations as $f)
                <div class="gd-panel flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium text-slate-900">{{ $f->name }}</p>
                        <p class="text-xs text-slate-500">{{ $f->city }}, {{ $f->province }}</p>
                    </div>
                    <x-status-badge :status="$f->verification_status" />
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada antrean yayasan.</p>
            @endforelse
        </div>

        <div class="gd-card space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-medium text-slate-900">Program Menunggu Persetujuan</h2>
                <a href="{{ route('admin.verifications.index') }}" class="text-xs font-medium text-blue-600">Tinjau →</a>
            </div>
            @forelse($pendingEvents as $e)
                <div class="gd-panel flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium text-slate-900">{{ $e->title }}</p>
                        <p class="text-xs text-slate-500">{{ $e->foundation->name }}</p>
                    </div>
                    <x-status-badge :status="$e->status" />
                </div>
            @empty
                <p class="text-sm text-slate-500">Tidak ada antrean program.</p>
            @endforelse
        </div>
    </div>
@endsection
