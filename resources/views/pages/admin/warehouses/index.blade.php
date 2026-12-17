@extends('layouts.dashboard')

@section('title', 'Gudang & Drop-off — GoDonate')
@section('page_title', 'Manajemen Donation Hub & Drop-off')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Lokasi Aktif</h2>
            <div class="space-y-3">
                @foreach($warehouses as $wh)
                    <div class="gd-panel flex justify-between items-start gap-3">
                        <div class="space-y-1">
                            <span class="gd-pill bg-white">{{ $wh->code }} · {{ strtoupper($wh->type) }}</span>
                            <h3 class="text-sm font-medium text-slate-900 pt-1">{{ $wh->name }}</h3>
                            <p class="text-xs text-slate-600">{{ $wh->address }}, {{ $wh->city }}, {{ $wh->province }}</p>
                            <p class="text-xs text-slate-500">Rak: {{ $wh->locations->pluck('code')->implode(', ') }}</p>
                        </div>
                        <span class="text-xs font-medium text-emerald-700 shrink-0">{{ $wh->inventoryItems->sum('quantity_available') }} stok</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 gd-card h-fit space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Tambah Lokasi Baru</h2>
            <form method="POST" action="{{ route('admin.warehouses.store') }}" class="space-y-3">
                @csrf
                <div><label class="gd-label">Kode</label><input type="text" name="code" required class="gd-input" placeholder="DROP-BDG-01"></div>
                <div><label class="gd-label">Nama Lokasi</label><input type="text" name="name" required class="gd-input"></div>
                <div>
                    <label class="gd-label">Tipe</label>
                    <select name="type" class="gd-input">
                        <option value="hub">Donation Hub</option>
                        <option value="drop_off">Drop-off Point Mitra</option>
                    </select>
                </div>
                <div><label class="gd-label">Alamat</label><input type="text" name="address" required class="gd-input"></div>
                <div class="grid grid-cols-2 gap-2">
                    <div><label class="gd-label">Kota</label><input type="text" name="city" required class="gd-input"></div>
                    <div><label class="gd-label">Provinsi</label><input type="text" name="province" required class="gd-input"></div>
                </div>
                <button type="submit" class="gd-btn-primary w-full">Simpan Lokasi</button>
            </form>
        </div>
    </div>
@endsection
