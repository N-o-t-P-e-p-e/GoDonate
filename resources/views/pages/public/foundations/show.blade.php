@extends('layouts.app')

@section('title', $foundation->name.' — GoDonate')

@section('content')
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            <a href="{{ route('foundations.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Kembali ke Daftar Yayasan</a>

            <div class="gd-card grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">● Yayasan Terverifikasi</span>
                        @if($foundation->category)
                            <span class="gd-pill">{{ $foundation->category }}</span>
                        @endif
                    </div>
                    <h1 class="text-3xl sm:text-[34px] font-medium text-slate-900 tracking-tight">{{ $foundation->name }}</h1>
                    <p class="text-[15px] text-slate-600 leading-relaxed">{{ $foundation->description }}</p>
                </div>

                <div class="lg:col-span-4 gd-panel space-y-2.5 text-xs">
                    <p class="text-sm font-medium text-slate-900 mb-2">Ringkasan Transparansi</p>
                    <div class="flex justify-between py-1.5 border-b border-slate-200/70"><span class="text-slate-500">Lokasi</span><span class="text-slate-800 font-medium">{{ $foundation->city }}, {{ $foundation->province }}</span></div>
                    <div class="flex justify-between py-1.5 border-b border-slate-200/70"><span class="text-slate-500">Berdiri</span><span class="text-slate-800 font-medium">{{ $foundation->established_year ?? '-' }}</span></div>
                    <div class="flex justify-between py-1.5 border-b border-slate-200/70"><span class="text-slate-500">Wilayah Kerja</span><span class="text-slate-800 text-right">{{ $foundation->operational_area ?? '-' }}</span></div>
                    <div class="flex justify-between py-1.5 border-b border-slate-200/70"><span class="text-slate-500">Program Aktif/Selesai</span><span class="text-slate-900 font-semibold">{{ $foundation->events->count() }}</span></div>
                    <div class="flex justify-between py-1.5"><span class="text-slate-500">Laporan Tervalidasi</span><span class="text-emerald-700 font-semibold">{{ $foundation->impactReports->count() }}</span></div>
                </div>
            </div>

            <div class="space-y-5">
                <h2 class="text-2xl font-medium text-slate-900">Program Sosial Yayasan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($foundation->events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
