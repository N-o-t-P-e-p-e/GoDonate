@extends('layouts.dashboard')

@section('title', 'Lamaran Volunteer — GoDonate')
@section('page_title', 'Lamaran & Sertifikat Volunteer')

@section('content')
    <div class="gd-card space-y-5">
        @if($applications->isEmpty())
            <x-empty-state title="Belum ada lamaran volunteer" description="Eksplorasi kesempatan volunteer di daerah 3T sekarang." :actionUrl="route('volunteers.index')" actionLabel="Lihat Peluang" />
        @else
            <div class="space-y-3">
                @foreach($applications as $app)
                    <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$app->status" />
                                @if($app->attendance)
                                    <span class="gd-pill bg-white">{{ $app->attendance->attendance_status->label() }} ({{ $app->attendance->hours_logged }} jam)</span>
                                @endif
                            </div>
                            <h3 class="text-base font-medium text-slate-900">{{ $app->opportunity->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $app->opportunity->event->foundation->name }} · {{ $app->opportunity->location }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if($app->certificate)
                                <a href="{{ route('volunteer.certificates.show', $app->certificate) }}" class="gd-btn-primary text-xs py-2 px-3.5">Sertifikat</a>
                            @endif
                            @if(in_array($app->status->value, ['applied', 'under_review'], true))
                                <form method="POST" action="{{ route('volunteer.applications.withdraw', $app) }}">
                                    @csrf
                                    <button type="submit" class="gd-btn-outline text-xs">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $applications->links() }}
        @endif
    </div>
@endsection
