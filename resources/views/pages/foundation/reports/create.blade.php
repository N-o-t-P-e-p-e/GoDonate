@extends('layouts.dashboard')

@section('title', 'Laporan Dampak — GoDonate')
@section('page_title', 'Laporan Dampak: '.$event->title)

@section('content')
    <div class="max-w-3xl mx-auto gd-card p-6 sm:p-8 space-y-5">
        @if($event->impactReport)
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <span class="text-xs text-slate-500">Status Laporan:</span>
                <x-status-badge :status="$event->impactReport->status" />
            </div>
        @endif

        <form method="POST" action="{{ route('foundation.reports.store', $event) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div><label class="gd-label">Tanggal Pelaksanaan</label><input type="date" name="execution_date" value="{{ old('execution_date', $event->impactReport?->execution_date?->toDateString() ?? now()->toDateString()) }}" required class="gd-input"></div>
                <div><label class="gd-label">Penerima Manfaat</label><input type="number" name="beneficiaries_reached" value="{{ old('beneficiaries_reached', $event->impactReport?->beneficiaries_reached ?? $event->beneficiary_count) }}" required class="gd-input"></div>
                <div><label class="gd-label">Barang Disalurkan</label><input type="number" name="items_distributed" value="{{ old('items_distributed', $event->impactReport?->items_distributed ?? 0) }}" required class="gd-input"></div>
            </div>
            <div><label class="gd-label">Ringkasan Kegiatan</label><textarea name="report_summary" rows="4" required class="gd-input">{{ old('report_summary', $event->impactReport?->report_summary) }}</textarea></div>
            <div><label class="gd-label">Hasil &amp; Dampak</label><textarea name="outcome" rows="3" required class="gd-input">{{ old('outcome', $event->impactReport?->outcome) }}</textarea></div>
            <div><label class="gd-label">Kendala &amp; Evaluasi (opsional)</label><textarea name="challenges" rows="2" class="gd-input">{{ old('challenges', $event->impactReport?->challenges) }}</textarea></div>
            <div><label class="gd-label">Testimoni (opsional)</label><textarea name="testimonial" rows="2" class="gd-input">{{ old('testimonial', $event->impactReport?->testimonial) }}</textarea></div>
            <div><label class="gd-label">Foto Dokumentasi</label><input type="file" name="media_files[]" multiple accept="image/*" class="gd-input text-xs"></div>
            <button type="submit" class="gd-btn-primary px-6 py-2.5">Kirim Laporan Dampak</button>
        </form>
    </div>
@endsection
