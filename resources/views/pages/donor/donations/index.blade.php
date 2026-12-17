@extends('layouts.dashboard')

@section('title', 'Donasi Saya — GoDonate')
@section('page_title', 'Riwayat & Pelacakan Donasi')

@section('content')
    <div class="gd-card space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form method="GET" action="{{ route('donor.donations.index') }}" class="flex flex-wrap gap-2 flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama barang..." class="gd-input max-w-xs">
                <select name="status" class="gd-input max-w-[190px]">
                    <option value="">Semua Status</option>
                    <option value="pending_review" @selected(request('status') === 'pending_review')>Menunggu Verifikasi</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                    <option value="revision_required" @selected(request('status') === 'revision_required')>Perlu Revisi</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>
                <button type="submit" class="gd-btn-ghost">Filter</button>
            </form>
            <a href="{{ route('donor.donations.create') }}" class="gd-btn-primary shrink-0">+ Donasikan Barang</a>
        </div>

        @if($donations->isEmpty())
            <x-empty-state
                title="Belum ada riwayat donasi"
                description="Mulai daftarkan barang layak pakai Anda sekarang."
                :actionUrl="route('donor.donations.create')"
                actionLabel="Daftarkan Donasi"
            />
        @else
            <div class="overflow-x-auto">
                <table class="gd-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Barang</th>
                            <th>Tujuan</th>
                            <th>Verifikasi</th>
                            <th>Pengiriman Hub</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donations as $donation)
                            <tr>
                                <td class="font-mono text-xs font-medium text-slate-900">{{ $donation->reference_code }}</td>
                                <td>
                                    @foreach($donation->items as $item)
                                        <p class="font-medium text-slate-900">{{ $item->name }} <span class="font-normal text-slate-500">({{ $item->quantity_declared }} {{ $item->unit }})</span></p>
                                    @endforeach
                                </td>
                                <td class="text-xs text-slate-600">{{ $donation->event?->title ?? 'Pool Umum Hub' }}</td>
                                <td><x-status-badge :status="$donation->submission_status" /></td>
                                <td><x-status-badge :status="$donation->shipping_status" /></td>
                                <td class="text-right">
                                    <a href="{{ route('donor.donations.show', $donation) }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lacak →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $donations->links() }}
        @endif
    </div>
@endsection
