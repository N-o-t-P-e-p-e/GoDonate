@extends('layouts.dashboard')

@section('title', 'Laporan Dampak — GoDonate')
@section('page_title', 'Audit & Verifikasi Laporan Dampak')

@section('content')
    <div class="space-y-4">
        @forelse($reports as $report)
            <div class="gd-card space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$report->status" />
                        <span class="text-xs font-medium text-blue-600">{{ $report->foundation->name }}</span>
                    </div>
                    <h2 class="text-lg font-medium text-slate-900">{{ $report->event->title }}</h2>
                    <p class="text-xs text-slate-500">Penerima: <span class="font-medium text-slate-900">{{ $report->beneficiaries_reached }}</span> · Disalurkan: <span class="font-medium text-slate-900">{{ $report->items_distributed }}</span></p>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed">{{ $report->report_summary }}</p>

                <form method="POST" action="{{ route('admin.reports.review', $report) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center pt-4 border-t border-slate-100">
                    @csrf
                    <select name="status" class="gd-input text-xs">
                        <option value="approved" @selected($report->status->value === 'approved')>Sahkan (Approved)</option>
                        <option value="under_review" @selected($report->status->value === 'under_review')>Sedang Ditinjau</option>
                        <option value="revision_required" @selected($report->status->value === 'revision_required')>Minta Revisi</option>
                        <option value="rejected" @selected($report->status->value === 'rejected')>Tolak</option>
                    </select>
                    <input type="text" name="notes" value="{{ $report->review_notes }}" placeholder="Catatan audit..." class="gd-input text-xs sm:col-span-2">
                    <button type="submit" class="gd-btn-primary text-xs">Simpan</button>
                </form>
            </div>
        @empty
            <x-empty-state title="Belum ada laporan dampak" description="Laporan dampak yang dikirim yayasan akan tampil di sini." />
        @endforelse
        {{ $reports->links() }}
    </div>
@endsection
