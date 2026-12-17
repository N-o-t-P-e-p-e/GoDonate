@extends('layouts.app')

@section('title', 'Program Donasi — GoDonate')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-8">
            <div class="max-w-2xl space-y-2">
                <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Program Donasi</p>
                <h1 class="text-3xl sm:text-[38px] gd-section-title">Pilih Program yang Ingin Anda Bantu</h1>
                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Seluruh program diselenggarakan oleh yayasan terverifikasi dengan kebutuhan barang yang jelas.
                </p>
            </div>

            <form method="GET" action="{{ route('events.index') }}" class="gd-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama program..." class="gd-input lg:col-span-2">

                <select name="category" class="gd-input">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select name="province" class="gd-input">
                    <option value="">Semua Provinsi</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>

                <button type="submit" class="gd-btn-primary w-full">Terapkan</button>
            </form>

            @if($events->isEmpty())
                <x-empty-state
                    title="Belum ada program yang sesuai"
                    description="Coba ubah kata kunci atau reset filter untuk melihat seluruh program aktif."
                    :actionUrl="route('events.index')"
                    actionLabel="Tampilkan Semua"
                />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>

                <div>{{ $events->links() }}</div>
            @endif
        </div>
    </section>
@endsection
