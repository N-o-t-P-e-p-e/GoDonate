@extends('layouts.app')

@section('title', 'Papan Kebutuhan Barang — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            <div class="max-w-2xl space-y-2">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Papan Kebutuhan</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Barang yang Sedang Dibutuhkan</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Temukan barang spesifik yang dibutuhkan sekolah, posyandu, dan komunitas di daerah 3T.
                </p>
            </div>

            <form method="GET" action="{{ route('needs.index') }}" class="gd-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <select name="category" class="gd-input">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="priority" class="gd-input">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" @selected(request('priority') === 'urgent')>Urgent</option>
                    <option value="high" @selected(request('priority') === 'high')>High</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
                </select>
                <select name="province" class="gd-input">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>
                <button type="submit" class="gd-btn-primary">Filter</button>
            </form>

            @if($needs->isEmpty())
                <x-empty-state title="Tidak ada kebutuhan yang cocok" description="Coba ubah filter untuk melihat seluruh kebutuhan aktif." :actionUrl="route('needs.index')" actionLabel="Lihat Semua" />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($needs as $need)
                        <div class="gd-card gd-card-hover flex flex-col justify-between gap-5">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="gd-pill" style="{{ $need->priority === 'urgent' ? 'background-color: #fef2f2; color: #b91c1c; border-color: #fecaca;' : '' }}">
                                        {{ strtoupper($need->priority) }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $need->category?->name }}</span>
                                </div>
                                <h2 class="text-lg font-medium text-slate-900">{{ $need->item_name }}</h2>
                                <p class="text-xs font-medium text-blue-600">✓ {{ $need->event->foundation->name }}</p>
                                <p class="text-xs text-slate-500">
                                    <a href="{{ route('events.show', $need->event) }}" class="hover:text-slate-900 underline">{{ $need->event->title }}</a> · {{ $need->event->location?->province }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 space-y-3">
                                <div class="flex justify-between text-xs text-slate-500">
                                    <span>{{ $need->quantity_allocated }} / {{ $need->quantity_target }} {{ $need->unit }}</span>
                                    <span class="font-medium text-slate-900">Sisa {{ $need->remainingQuantity() }}</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ $need->progressPercent() }}%"></div>
                                </div>
                                <a href="{{ route('donor.donations.create', ['event' => $need->event_id]) }}" class="gd-btn-ghost w-full text-xs">
                                    Donasikan Barang Ini
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div>{{ $needs->links() }}</div>
            @endif
        </div>
    </section>
@endsection
