@extends('layouts.dashboard')

@section('title', 'Notifikasi — GoDonate')
@section('page_title', 'Notifikasi')

@section('content')
    <div class="gd-card space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-medium text-slate-900">Pembaruan Aktivitas</h2>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="gd-btn-outline text-xs">Tandai Semua Dibaca</button>
            </form>
        </div>

        @if($notifications->isEmpty())
            <x-empty-state title="Belum ada notifikasi" description="Pembaruan status verifikasi, pengiriman, dan kegiatan volunteer akan tampil di sini." />
        @else
            <div class="space-y-2.5">
                @foreach($notifications as $notif)
                    <div class="gd-panel flex items-start justify-between gap-4 {{ ! $notif->read_at ? 'bg-blue-50/70 border-blue-200' : '' }}">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-900">{{ $notif->title }}</p>
                            <p class="text-xs text-slate-600">{{ $notif->message }}</p>
                            <p class="text-[11px] text-slate-400">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                        @if(! $notif->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                @csrf
                                <button type="submit" class="gd-btn-ghost text-xs py-1.5 px-3 shrink-0">Dibaca</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
            {{ $notifications->links() }}
        @endif
    </div>
@endsection
