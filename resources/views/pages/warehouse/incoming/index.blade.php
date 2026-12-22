@extends('layouts.dashboard')

@section('title', 'Paket Masuk & Inspeksi — GoDonate')
@section('page_title', 'Terima & Inspeksi Paket Donasi')

@section('content')
    <div class="space-y-5">
        <div class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 text-xs text-blue-950 leading-relaxed">
            <span class="font-semibold">Alur 1 Langkah:</span> Klik <span class="font-medium">"Terima &amp; Inspeksi"</span> langsung pada paket yang tiba. Saat hasil pemeriksaan fisik disimpan, sistem otomatis mengonfirmasi paket tiba di hub sekaligus memasukkan barang layak ke stok inventaris.
        </div>

        <div class="gd-card space-y-4">
            <h2 class="text-base font-medium text-slate-900">Daftar Paket Donasi Disetujui</h2>

            <div class="space-y-3">
                @forelse($donations as $donation)
                    @php
                        $notReceivedYet = in_array($donation->shipping_status->value, ['not_shipped', 'waiting_shipment', 'in_transit'], true);
                        $isDone = $donation->shipping_status->value === 'inspected';
                    @endphp
                    <div class="gd-panel flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold text-slate-900">{{ $donation->reference_code }}</span>
                                <x-status-badge :status="$donation->shipping_status" />
                            </div>
                            <p class="text-sm font-medium text-slate-900">{{ $donation->items->pluck('name')->implode(', ') }} · <span class="font-normal text-slate-500">{{ $donation->donor->name }}</span></p>
                            <p class="text-xs text-slate-500">Resi: {{ $donation->courier_name ?? '-' }} {{ $donation->tracking_number ?? '' }} · {{ $donation->warehouse?->name ?? 'Hub Utama' }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            @if($isDone)
                                <a href="{{ route('warehouse.inspections.show', $donation) }}" class="gd-btn-outline text-xs">Lihat Hasil</a>
                            @else
                                <a href="{{ route('warehouse.inspections.show', $donation) }}" class="gd-btn-primary text-xs py-2 px-3.5">
                                    {{ $notReceivedYet ? 'Terima & Inspeksi' : 'Lanjut Inspeksi' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada paket masuk" description="Donasi yang sudah disetujui admin akan otomatis muncul di sini." />
                @endforelse
            </div>
            {{ $donations->links() }}
        </div>
    </div>
@endsection
