@extends('layouts.dashboard')

@section('title', 'Bantuan & Pengaduan — GoDonate')
@section('page_title', 'Laporkan Kendala atau Pengaduan')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Kirim Laporan</h2>
            <p class="text-sm text-slate-600">Sampaikan kendala pengiriman, ketidaksesuaian program, atau laporan tata kelola.</p>

            <form method="POST" action="{{ route('complaints.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="gd-label">Terkait</label>
                        <select name="entity_type" class="gd-input">
                            <option value="Event">Program</option>
                            <option value="Foundation">Yayasan</option>
                            <option value="Donation">Donasi / Pengiriman</option>
                            <option value="Volunteer">Volunteer</option>
                            <option value="Platform">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="gd-label">Kategori</label>
                        <input type="text" name="category" required class="gd-input" placeholder="Misal: Kendala pengiriman">
                    </div>
                </div>
                <div>
                    <label class="gd-label">Subjek</label>
                    <input type="text" name="subject" required class="gd-input">
                </div>
                <div>
                    <label class="gd-label">Penjelasan Singkat</label>
                    <textarea name="description" rows="4" required class="gd-input"></textarea>
                </div>
                <button type="submit" class="gd-btn-primary">Kirim Laporan</button>
            </form>
        </div>

        <div class="lg:col-span-6 gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Riwayat Laporan Saya</h2>
            @forelse($myComplaints as $complaint)
                <div class="gd-panel space-y-1.5">
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-sm font-medium text-slate-900">{{ $complaint->subject }}</span>
                        <span class="gd-pill">{{ strtoupper($complaint->status) }}</span>
                    </div>
                    <p class="text-xs text-slate-600">{{ $complaint->description }}</p>
                    @if($complaint->resolution_notes)
                        <p class="text-xs font-medium text-blue-600 pt-1">Tindak lanjut: {{ $complaint->resolution_notes }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada pengaduan yang Anda kirim.</p>
            @endforelse
        </div>
    </div>
@endsection
