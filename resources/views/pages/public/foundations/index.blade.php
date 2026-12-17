@extends('layouts.app')

@section('title', 'Yayasan Terverifikasi — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            <div class="max-w-2xl space-y-2">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Organisasi Mitra</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Yayasan Terverifikasi</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Seluruh lembaga telah melewati pemeriksaan legalitas dan rekam jejak program sosial.
                </p>
            </div>

            <form method="GET" action="{{ route('foundations.index') }}" class="gd-card p-4 sm:p-5 flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama yayasan..." class="gd-input">
                <button type="submit" class="gd-btn-primary shrink-0">Cari Yayasan</button>
            </form>

            @if($foundations->isEmpty())
                <x-empty-state title="Belum ada yayasan ditemukan" description="Coba ubah kata kunci pencarian Anda." />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($foundations as $foundation)
                        <article class="gd-card gd-card-hover flex flex-col justify-between gap-5">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">● Terverifikasi</span>
                                    <span class="text-xs text-slate-400">{{ $foundation->province }}</span>
                                </div>
                                <h2 class="text-lg font-medium text-slate-900">
                                    <a href="{{ route('foundations.show', $foundation) }}" class="hover:text-blue-600 transition-colors">{{ $foundation->name }}</a>
                                </h2>
                                <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $foundation->description }}</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ $foundation->events_count }} program</span>
                                <a href="{{ route('foundations.show', $foundation) }}" class="font-medium text-blue-600 hover:text-blue-700">Profil Yayasan →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div>{{ $foundations->links() }}</div>
            @endif
        </div>
    </section>
@endsection
