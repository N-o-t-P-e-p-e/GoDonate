@extends('layouts.dashboard')

@section('title', 'Kelola Volunteer — GoDonate')
@section('page_title', 'Kelola Volunteer Yayasan')

@section('content')
    <div class="space-y-5">
        <div class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 text-xs text-blue-950 leading-relaxed">
            <span class="font-semibold">Alur Sederhana:</span> Setiap kartu hanya menampilkan aksi yang dibutuhkan saat ini — <span class="font-medium">1) Seleksi pendaftar</span>, lalu <span class="font-medium">2) Validasi kehadiran &amp; langsung terbitkan sertifikat</span> dalam 1 klik setelah kegiatan selesai.
        </div>

        <div class="space-y-4">
            @forelse($applications as $app)
                @php
                    $statusVal = $app->status->value;
                    $isPendingReview = in_array($statusVal, ['applied', 'under_review', 'waitlisted'], true);
                    $isAccepted = $statusVal === 'accepted';
                    $isCompleted = $statusVal === 'completed';
                @endphp

                <div class="gd-card space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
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

                        <div class="text-xs text-slate-500 shrink-0">
                            @if($app->attendance)
                                Jam tercatat: <span class="font-medium text-slate-900">{{ number_format($app->attendance->hours_logged, 1) }} jam</span>
                            @endif
                        </div>
                    </div>

                    {{-- Contextual Single-Step Action Area --}}
                    <div class="pt-3 border-t border-slate-100">
                        @if($app->certificate)
                            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                                <div>
                                    <p class="font-medium text-emerald-900">Sertifikat Resmi Telah Terbit</p>
                                    <p class="font-mono text-emerald-700 mt-0.5">{{ $app->certificate->certificate_number }} · {{ number_format($app->certificate->volunteer_hours, 1) }} jam kontribusi</p>
                                </div>
                                <a href="{{ route('certificates.verify', $app->certificate->certificate_number) }}" target="_blank" class="gd-btn-outline text-xs">Verifikasi Publik</a>
                            </div>
                        @elseif($isPendingReview)
                            <form method="POST" action="{{ route('foundation.volunteers.review', $app) }}" class="gd-panel flex flex-col sm:flex-row sm:items-end gap-3">
                                @csrf
                                <div class="flex-1">
                                    <label class="gd-label">Tahap 1 — Keputusan Seleksi</label>
                                    <select name="status" class="gd-input text-xs">
                                        <option value="accepted">Terima (Accepted)</option>
                                        <option value="waitlisted" @selected($statusVal === 'waitlisted')>Masuk Daftar Tunggu (Waitlist)</option>
                                        <option value="rejected">Tolak</option>
                                    </select>
                                </div>
                                <button type="submit" class="gd-btn-primary text-xs shrink-0">Simpan Seleksi</button>
                            </form>
                        @elseif($isAccepted)
                            <form method="POST" action="{{ route('foundation.volunteers.attendance', $app) }}" class="gd-panel space-y-3">
                                @csrf
                                <p class="text-xs font-semibold text-slate-800">Tahap 2 — Validasi Kehadiran &amp; Terbitkan Sertifikat</p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-end">
                                    <div>
                                        <label class="gd-label">Status Kehadiran</label>
                                        <select name="attendance_status" class="gd-input text-xs">
                                            <option value="verified">Hadir Valid</option>
                                            <option value="absent">Tidak Hadir</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="gd-label">Jumlah Jam Kontribusi</label>
                                        <input type="number" step="0.5" name="hours_logged" value="{{ $app->attendance?->hours_logged ?? 8 }}" class="gd-input text-xs" placeholder="8">
                                    </div>
                                    <button type="submit" class="gd-btn-primary text-xs">Simpan Validasi</button>
                                </div>
                                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="issue_certificate" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>Sekaligus terbitkan sertifikat resmi jika hadir valid</span>
                                </label>
                            </form>
                        @elseif($isCompleted)
                            <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-slate-700">Kehadiran sudah divalidasi ({{ number_format($app->attendance?->hours_logged ?? 0, 1) }} jam) — siap diterbitkan sertifikatnya.</p>
                                <form method="POST" action="{{ route('foundation.volunteers.certificate', $app) }}">
                                    @csrf
                                    <button type="submit" class="gd-btn-primary text-xs shrink-0">Terbitkan Sertifikat</button>
                                </form>
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Tidak ada tindakan lanjutan untuk status {{ $app->status->label() }}.</p>
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada pendaftar volunteer" description="Pendaftar volunteer untuk program yayasan Anda akan muncul di sini." />
            @endforelse
        </div>
        {{ $applications->links() }}
    </div>
@endsection
