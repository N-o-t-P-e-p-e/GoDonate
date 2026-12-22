@extends('layouts.dashboard')

@section('title', 'Inspeksi '.$donation->reference_code)
@section('page_title', 'Terima & Inspeksi Fisik: '.$donation->reference_code)

@section('content')
    @php
        $needsArrival = in_array($donation->shipping_status->value, ['not_shipped', 'waiting_shipment', 'in_transit'], true);
    @endphp

    <div class="space-y-6">
        <div class="gd-card flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1.5">
                <p class="text-xs text-slate-500">Donatur: <span class="font-medium text-slate-900">{{ $donation->donor->name }}</span> · Resi: <span class="font-mono text-slate-700">{{ $donation->courier_name ?? '-' }} {{ $donation->tracking_number ?? '' }}</span></p>
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$donation->submission_status" />
                    <x-status-badge :status="$donation->shipping_status" />
                    @if($needsArrival)
                        <span class="text-xs text-blue-700">Status penerimaan hub akan otomatis tercatat saat inspeksi disimpan.</span>
                    @endif
                </div>
            </div>
            <a href="{{ route('warehouse.incoming.index') }}" class="gd-btn-outline text-xs">Kembali</a>
        </div>

        @foreach($donation->items as $item)
            <div class="gd-card space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-medium text-slate-900">{{ $item->name }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ $item->category->name }} · Diajukan: <span class="font-medium text-slate-900">{{ $item->quantity_declared }} {{ $item->unit }}</span> · Kondisi: {{ $item->condition->label() }}</p>
                    </div>
                    <x-status-badge :status="$item->inspection_status" />
                </div>

                @if($item->inspection_status->value === 'pending')
                    <form method="POST" action="{{ route('warehouse.inspections.inspect', $item) }}" enctype="multipart/form-data" class="gd-panel space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                            <div>
                                <label class="gd-label">Hasil Inspeksi</label>
                                <select name="inspection_status" required class="gd-input">
                                    <option value="passed">Lolos Penuh</option>
                                    <option value="partial">Lolos Sebagian</option>
                                    <option value="rejected">Tidak Layak</option>
                                </select>
                            </div>
                            <div>
                                <label class="gd-label">Jumlah Aktual Layak</label>
                                <input type="number" name="quantity_actual" value="{{ $item->quantity_declared }}" min="0" required class="gd-input">
                            </div>
                            <div>
                                <label class="gd-label">Kondisi Aktual</label>
                                <select name="condition" class="gd-input">
                                    <option value="new" @selected($item->condition->value === 'new')>Baru</option>
                                    <option value="like_new" @selected($item->condition->value === 'like_new')>Seperti Baru</option>
                                    <option value="good" @selected($item->condition->value === 'good')>Baik</option>
                                    <option value="fair" @selected($item->condition->value === 'fair')>Cukup Baik</option>
                                </select>
                            </div>
                            <div>
                                <label class="gd-label">Hub Penerima</label>
                                <select name="warehouse_id" class="gd-input">
                                    @foreach($warehouses as $wh)
                                        <option value="{{ $wh->id }}" @selected($donation->warehouse_id === $wh->id)>{{ $wh->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="gd-label">Lokasi Rak</label>
                                <select name="warehouse_location_id" class="gd-input">
                                    <option value="">Rak Utama</option>
                                    @foreach($warehouses as $wh)
                                        @foreach($wh->locations as $loc)
                                            <option value="{{ $loc->id }}">{{ $wh->code }} · {{ $loc->code }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="gd-label">Catatan Pemeriksaan</label><input type="text" name="inspection_notes" class="gd-input" placeholder="Kondisi layak distribusi"></div>
                            <div><label class="gd-label">Foto Inspeksi (Privat, opsional)</label><input type="file" name="inspection_photo" accept="image/*" class="gd-input text-xs"></div>
                        </div>

                        <button type="submit" class="gd-btn-primary">
                            {{ $needsArrival ? 'Konfirmasi Tiba & Simpan Inspeksi' : 'Simpan Hasil Inspeksi' }}
                        </button>
                    </form>
                @else
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs space-y-1.5">
                        <p class="text-slate-700">Hasil: <span class="font-medium text-slate-900">{{ $item->inspection_status->label() }}</span> · Aktual layak: <span class="font-medium text-emerald-700">{{ $item->quantity_actual }} {{ $item->unit }}</span></p>
                        @if($item->inspection_notes)<p class="text-slate-600">Catatan: {{ $item->inspection_notes }}</p>@endif
                        @foreach($item->inventoryItems as $inv)
                            <p class="font-mono font-medium text-blue-700">→ Masuk Inventaris: {{ $inv->inventory_code }} (Tersedia: {{ $inv->quantity_available }})</p>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endsection
