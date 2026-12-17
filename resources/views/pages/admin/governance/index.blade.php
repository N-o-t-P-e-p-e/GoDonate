@extends('layouts.dashboard')

@section('title', 'Tata Kelola & Audit — GoDonate')
@section('page_title', 'Pengaduan, Cerita & Audit Log')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            <div class="gd-card space-y-4">
                <h2 class="text-lg font-medium text-slate-900">Pengaduan &amp; Selisih Pengiriman</h2>
                @forelse($complaints as $complaint)
                    <div class="gd-panel space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-medium text-slate-900">{{ $complaint->subject }} ({{ $complaint->entity_type }})</span>
                            <span class="gd-pill bg-white">{{ strtoupper($complaint->status) }}</span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $complaint->description }}</p>
                        <form method="POST" action="{{ route('admin.governance.complaints.resolve', $complaint) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                            @csrf
                            <select name="status" class="gd-input text-xs">
                                <option value="in_progress" @selected($complaint->status === 'in_progress')>Proses</option>
                                <option value="resolved" @selected($complaint->status === 'resolved')>Selesai</option>
                                <option value="dismissed" @selected($complaint->status === 'dismissed')>Ditutup</option>
                            </select>
                            <input type="text" name="resolution_notes" value="{{ $complaint->resolution_notes }}" required placeholder="Catatan..." class="gd-input text-xs sm:col-span-2">
                            <button type="submit" class="gd-btn-primary text-xs">Update</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Tidak ada pengaduan aktif.</p>
                @endforelse
            </div>

            <div class="gd-card space-y-3">
                <h2 class="text-lg font-medium text-slate-900">Audit Log Sistem</h2>
                <div class="space-y-2 max-h-96 overflow-y-auto text-xs">
                    @foreach($auditLogs as $log)
                        <div class="gd-panel py-2.5 px-3 flex justify-between gap-2">
                            <span class="text-slate-700">
                                <span class="font-mono font-medium text-blue-700">{{ $log->action }}</span> · {{ $log->entity_type }}
                                <span class="text-slate-500">oleh {{ $log->user?->name ?? 'System' }}</span>
                            </span>
                            <span class="text-slate-400 shrink-0">{{ $log->created_at->format('d M H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 gd-card h-fit space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Publikasikan Cerita</h2>
            <form method="POST" action="{{ route('admin.governance.stories.store') }}" class="space-y-3">
                @csrf
                <div><label class="gd-label">Judul Cerita</label><input type="text" name="title" required class="gd-input"></div>
                <div>
                    <label class="gd-label">Kategori</label>
                    <select name="category" class="gd-input">
                        <option value="impact">Kisah Dampak</option>
                        <option value="volunteer">Cerita Volunteer</option>
                        <option value="education">Edukasi Sosial</option>
                    </select>
                </div>
                <div><label class="gd-label">Ringkasan</label><textarea name="excerpt" rows="2" required class="gd-input"></textarea></div>
                <div><label class="gd-label">Isi Cerita</label><textarea name="body" rows="5" required class="gd-input"></textarea></div>
                <button type="submit" class="gd-btn-primary w-full">Publikasikan</button>
            </form>
        </div>
    </div>
@endsection
