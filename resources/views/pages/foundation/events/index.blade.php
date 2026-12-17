@extends('layouts.dashboard')

@section('title', 'Program Yayasan — GoDonate')
@section('page_title', 'Program & Laporan Dampak')

@section('content')
    <div class="gd-card space-y-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-medium text-slate-900">Daftar Program</h2>
            @if($foundation->isApproved())
                <a href="{{ route('foundation.events.create') }}" class="gd-btn-primary text-xs py-2 px-3.5">+ Buat Program</a>
            @endif
        </div>

        @if($events->isEmpty())
            <x-empty-state title="Belum ada program" description="Ajukan program donasi barang dan rekrutmen volunteer pertama Anda." />
        @else
            <div class="space-y-3">
                @foreach($events as $event)
                    <div class="gd-panel flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$event->status" />
                                <span class="text-xs text-slate-500">{{ $event->location?->regency }}, {{ $event->location?->province }}</span>
                            </div>
                            <h3 class="text-base font-medium text-slate-900">{{ $event->title }}</h3>
                            <p class="text-xs text-slate-600">{{ $event->requirements->count() }} kebutuhan · {{ $event->volunteerOpportunities->count() }} posisi volunteer</p>
                        </div>
                        <div class="flex flex-wrap gap-2 shrink-0">
                            <a href="{{ route('foundation.events.edit', $event) }}" class="gd-btn-outline text-xs">Edit</a>
                            @if(in_array($event->status->value, ['draft', 'revision_required'], true))
                                <form method="POST" action="{{ route('foundation.events.submit', $event) }}">
                                    @csrf
                                    <button type="submit" class="gd-btn-primary text-xs py-2 px-3.5">Ajukan Verifikasi</button>
                                </form>
                            @endif
                            @if(in_array($event->status->value, ['published', 'completed'], true))
                                <a href="{{ route('foundation.reports.create', $event) }}" class="gd-btn-ghost text-xs py-2 px-3.5">
                                    {{ $event->impactReport ? 'Laporan Dampak' : 'Buat Laporan' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $events->links() }}
        @endif
    </div>
@endsection
