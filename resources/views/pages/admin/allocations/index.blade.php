@extends('layouts.dashboard')

@section('title', 'Alokasi & Kirim Stok — GoDonate')
@section('page_title', 'Alokasi Inventaris Hub ke Program')

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 text-xs text-blue-950 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <p class="leading-relaxed">
                <span class="font-semibold">Proses 1 Langkah:</span> Saat Anda mengalokasikan stok dengan opsi <span class="font-medium">"Langsung buat instruksi pengiriman"</span> aktif, pesanan otomatis masuk ke antrean kemas petugas Donation Hub tanpa perlu membuat pengiriman terpisah.
            </p>
            <a href="{{ route('admin.shipments.index') }}" class="gd-btn-outline text-xs shrink-0">Pantau Pengiriman</a>
        </div>

        @foreach($events as $event)
            <div class="gd-card space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-medium text-blue-600">{{ $event->foundation->name }}</span>
                        <h2 class="text-lg font-medium text-slate-900 mt-0.5">{{ $event->title }}</h2>
                        <p class="text-xs text-slate-500">{{ $event->location?->regency }}, {{ $event->location?->province }}</p>
                    </div>
                    <span class="gd-pill">{{ $event->fulfillmentPercentage() }}% terpenuhi</span>
                </div>

                <div class="space-y-3">
                    @foreach($event->requirements as $req)
                        @php $recs = $recommendations[$req->id] ?? collect(); @endphp
                        <div class="gd-panel space-y-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $req->item_name }} <span class="font-normal text-slate-500">({{ $req->category?->name }})</span></p>
                                <p class="text-xs text-slate-600 mt-0.5">
                                    Dialokasikan: {{ $req->quantity_allocated }} / {{ $req->quantity_target }} {{ $req->unit }} · Sisa: <span class="font-medium text-slate-900">{{ $req->remainingQuantity() }}</span> · Min: {{ $req->minimum_condition->label() }}
                                </p>
                            </div>

                            @if($req->remainingQuantity() > 0)
                                @if($recs->isEmpty())
                                    <p class="text-xs text-slate-500">Belum ada stok tersedia yang cocok untuk kebutuhan ini.</p>
                                @else
                                    <form method="POST" action="{{ route('admin.allocations.store') }}" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                                        <input type="hidden" name="event_requirement_id" value="{{ $req->id }}">
                                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-end">
                                            <div class="sm:col-span-2">
                                                <label class="gd-label">Stok Rekomendasi</label>
                                                <select name="inventory_item_id" required class="gd-input text-xs">
                                                    @foreach($recs as $inv)
                                                        <option value="{{ $inv->id }}">
                                                            {{ $inv->inventory_code }} — {{ $inv->item_name }} (Tersedia: {{ $inv->quantity_available }} {{ $inv->unit }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="gd-label">Jumlah</label>
                                                <input type="number" name="quantity" min="1" max="{{ $req->remainingQuantity() }}" value="{{ min($req->remainingQuantity(), $recs->first()->quantity_available) }}" required class="gd-input text-xs">
                                            </div>
                                            <button type="submit" class="gd-btn-primary text-xs">Alokasikan</button>
                                        </div>
                                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                                            <input type="checkbox" name="auto_create_shipment" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span>Langsung buat instruksi pengiriman ke Donation Hub (alamat otomatis dari lokasi event)</span>
                                        </label>
                                    </form>
                                @endif
                            @else
                                <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">● Kebutuhan Terpenuhi</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="gd-card space-y-3">
            <h2 class="text-base font-medium text-slate-900">Riwayat Alokasi Terbaru</h2>
            @forelse($allocations as $alloc)
                <div class="gd-panel flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="text-slate-700">
                        <span class="font-mono font-semibold text-slate-900">{{ $alloc->allocation_code }}</span> ·
                        {{ $alloc->event->title }} ·
                        <span class="text-slate-500">{{ $alloc->items->sum('quantity') }} unit</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$alloc->status" />
                        @if($alloc->shipments->isEmpty())
                            <a href="{{ route('admin.shipments.index') }}" class="font-medium text-blue-600 hover:underline">Buat Pengiriman</a>
                        @else
                            <span class="font-mono text-[11px] text-emerald-700">{{ $alloc->shipments->first()->shipment_code }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada riwayat alokasi.</p>
            @endforelse
        </div>
    </div>
@endsection
