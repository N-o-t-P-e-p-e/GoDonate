@extends('layouts.dashboard')

@section('title', 'Edit Program — GoDonate')
@section('page_title', $event->title)

@section('content')
    <div class="max-w-3xl mx-auto gd-card p-6 sm:p-8 space-y-5">
        <div class="flex items-center justify-between gap-2">
            <x-status-badge :status="$event->status" />
            <a href="{{ route('events.show', $event) }}" class="gd-btn-outline text-xs">Lihat Halaman Publik →</a>
        </div>

        @if($event->review_notes)
            <div class="gd-panel text-xs text-slate-700">Catatan Admin: {{ $event->review_notes }}</div>
        @endif

        <form method="POST" action="{{ route('foundation.events.update', $event) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div><label class="gd-label">Judul Program</label><input type="text" name="title" value="{{ old('title', $event->title) }}" required class="gd-input"></div>
            <div><label class="gd-label">Tujuan Utama</label><textarea name="objectives" rows="2" required class="gd-input">{{ old('objectives', $event->objectives) }}</textarea></div>
            <div><label class="gd-label">Deskripsi</label><textarea name="description" rows="4" required class="gd-input">{{ old('description', $event->description) }}</textarea></div>
            <div><label class="gd-label">Target Penerima Manfaat</label><input type="number" name="beneficiary_count" value="{{ old('beneficiary_count', $event->beneficiary_count) }}" required class="gd-input"></div>
            <button type="submit" class="gd-btn-primary">Simpan Perubahan</button>
        </form>
    </div>
@endsection
