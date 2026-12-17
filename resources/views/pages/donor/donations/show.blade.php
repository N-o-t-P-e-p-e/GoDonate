@extends('layouts.dashboard')

@section('title', 'Tracking '.$donation->reference_code)
@section('page_title', 'Lacak Donasi '.$donation->reference_code)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 space-y-6">
            <div class="gd-card space-y-3">
                <span class="text-xs text-slate-500">Reference Code</span>
                <p class="font-mono text-2xl font-semibold text-slate-900 tracking-wider">{{ $donation->reference_code }}</p>
                <div class="flex flex-wrap gap-2">
                    <x-status-badge :status="$donation->submission_status" />
                    <x-status-badge :status="$donation->shipping_status" />
                </div>
                @if($donation->review_notes)
                    <p class="text-xs gd-panel text-slate-700">Catatan Admin: {{ $donation->review_notes }}</p>
                @endif
            </div>

            <div class="gd-card space-y-3">
                <h2 class="text-base font-medium text-slate-900">Barang Didaftarkan</h2>
                @foreach($donation->items as $item)
                    <div class="gd-panel space-y-2 text-sm">
                        <div class="flex justify-between items-start gap-2">
                            <span class="font-medium text-slate-900">{{ $item->name }}</span>
                            <x-status-badge :status="$item->inspection_status" />
                        </div>
                        <p class="text-xs text-slate-600">{{ $item->description }}</p>
                        <p class="text-xs text-slate-500">
                            Diajukan: <span class="font-medium text-slate-900">{{ $item->quantity_declared }} {{ $item->unit }}</span>
                            @if($item->quantity_actual !== null)
                                · Lolos Inspeksi: <span class="font-medium text-emerald-700">{{ $item->quantity_actual }} {{ $item->unit }}</span>
                            @endif
                        </p>
                        @if($item->images->where('is_inspection_photo', false)->isNotEmpty())
                            <div class="flex gap-2 pt-1">
                                @foreach($item->images->where('is_inspection_photo', false) as $img)
                                    @php
                                        $imgSrc = str_starts_with($img->image_path, 'http') || str_starts_with($img->image_path, '/images/')
                                            ? $img->image_path
                                            : asset('storage/'.$img->image_path);
                                    @endphp
                                    <img src="{{ $imgSrc }}" alt="{{ $item->name }}" class="w-16 h-16 rounded-lg object-cover border border-slate-200">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($donation->submission_status->value === 'approved')
                <div class="gd-card space-y-4">
                    <h2 class="text-base font-medium text-slate-900">Kirim ke Donation Hub</h2>
                    @if($donation->warehouse)
                        <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-xs space-y-1">
                            <p class="font-medium text-blue-700">{{ $donation->warehouse->name }}</p>
                            <p class="text-slate-700">{{ $donation->warehouse->address }}, {{ $donation->warehouse->city }}</p>
                            <p class="text-slate-500 pt-1">Tulis kode <span class="text-slate-900 font-semibold font-mono">{{ $donation->reference_code }}</span> di paket Anda.</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('donor.donations.tracking', $donation) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="gd-label">Kurir / Ekspedisi</label>
                            <input type="text" name="courier_name" value="{{ old('courier_name', $donation->courier_name) }}" required class="gd-input" placeholder="JNE / SiCepat / Antar Langsung">
                        </div>
                        <div>
                            <label class="gd-label">Nomor Resi</label>
                            <input type="text" name="tracking_number" value="{{ old('tracking_number', $donation->tracking_number) }}" required class="gd-input">
                        </div>
                        <button type="submit" class="gd-btn-primary w-full">Simpan Nomor Resi</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 gd-card space-y-5">
            <div>
                <h2 class="text-xl font-medium text-slate-900">Perjalanan Donasi (12 Tahap)</h2>
                <p class="text-xs text-slate-500 mt-1">Setiap perpindahan tercatat transparan dari pendaftaran hingga konfirmasi penerima.</p>
            </div>

            <ol class="space-y-2.5">
                @foreach($stages as $index => $stage)
                    <li class="flex items-start gap-3.5 p-3.5 rounded-xl border {{ $stage['done'] ? 'bg-blue-50/50 border-blue-200' : 'bg-slate-50/70 border-slate-200/70 opacity-70' }}">
                        <span class="w-6 h-6 rounded-full shrink-0 inline-flex items-center justify-center text-[11px] font-medium {{ $stage['done'] ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                            {{ $stage['done'] ? '✓' : ($index + 1) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900">{{ $stage['label'] }}</p>
                            @if(!empty($stage['detail']))
                                <p class="text-xs text-slate-600 mt-0.5">{{ $stage['detail'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
@endsection
