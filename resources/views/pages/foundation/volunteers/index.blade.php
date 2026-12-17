@extends('layouts.dashboard')

@section('title', 'Kelola Volunteer — GoDonate')
@section('page_title', 'Seleksi, Kehadiran & Sertifikat Volunteer')

@section('content')
    <div class="space-y-4">
        @forelse($applications as $app)
            <div class="gd-card space-y-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$app->status" />
                        <span class="text-xs text-slate-500">{{ $app->opportunity->title }} · {{ $app->opportunity->event->title }}</span>
                    </div>
                    <h3 class="text-base font-medium text-slate-900">{{ $app->user->name }} <span class="text-xs font-normal text-slate-500">({{ $app->user->email }})</span></h3>
                    <p class="text-xs text-slate-600">Motivasi: {{ $app->motivation }}</p>
                    @if($app->user->profile?->skills)
                        <p class="text-xs font-medium text-blue-600">Keahlian: {{ implode(', ', $app->user->profile->skills) }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
                    <form method="POST" action="{{ route('foundation.volunteers.review', $app) }}" class="gd-panel space-y-2.5">
                        @csrf
                        <p class="text-xs font-medium text-slate-700">1. Seleksi</p>
                        <select name="status" class="gd-input text-xs">
                            <option value="accepted" @selected($app->status->value === 'accepted')>Terima (Accepted)</option>
                            <option value="waitlisted" @selected($app->status->value === 'waitlisted')>Waitlist</option>
                            <option value="rejected" @selected($app->status->value === 'rejected')>Tolak</option>
                        </select>
                        <button type="submit" class="gd-btn-outline w-full text-xs">Simpan</button>
                    </form>

                    <form method="POST" action="{{ route('foundation.volunteers.attendance', $app) }}" class="gd-panel space-y-2.5">
                        @csrf
                        <p class="text-xs font-medium text-slate-700">2. Kehadiran</p>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="attendance_status" class="gd-input text-xs">
                                <option value="verified">Hadir Valid</option>
                                <option value="absent">Tidak Hadir</option>
                            </select>
                            <input type="number" step="0.5" name="hours_logged" value="{{ $app->attendance?->hours_logged ?? 8 }}" class="gd-input text-xs" placeholder="Jam">
                        </div>
                        <button type="submit" class="gd-btn-ghost w-full text-xs">Validasi</button>
                    </form>

                    <div class="gd-panel flex flex-col justify-between space-y-2.5">
                        <p class="text-xs font-medium text-slate-700">3. Sertifikat</p>
                        @if($app->certificate)
                            <div class="text-xs space-y-1">
                                <p class="font-mono font-medium text-emerald-700">{{ $app->certificate->certificate_number }}</p>
                                <a href="{{ route('certificates.verify', $app->certificate->certificate_number) }}" target="_blank" class="text-blue-600 hover:underline">Verifikasi Publik →</a>
                            </div>
                        @else
                            <form method="POST" action="{{ route('foundation.volunteers.certificate', $app) }}">
                                @csrf
                                <button type="submit" class="gd-btn-primary w-full text-xs">Terbitkan Sertifikat</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada pendaftar volunteer" description="Pendaftar volunteer untuk program yayasan Anda akan muncul di sini." />
        @endforelse
        {{ $applications->links() }}
    </div>
@endsection
