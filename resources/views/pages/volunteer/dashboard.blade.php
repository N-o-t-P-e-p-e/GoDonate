@extends('layouts.dashboard')

@section('title', 'Dashboard Volunteer — GoDonate')
@section('page_title', 'Ringkasan Volunteer')

@section('content')
    @php
        $volunteerSteps = [
            [
                'title' => 'Lengkapi Keahlian',
                'hint' => 'Tambahkan keahlian di profil agar rekomendasi misi lebih akurat.',
                'href' => route('profile.edit'),
                'count' => $hasSkills ? 'Lengkap' : 'Opsional',
                'state' => $hasSkills ? 'done' : 'active',
            ],
            [
                'title' => 'Pilih & Lamar Misi',
                'hint' => 'Pilih posisi relawan terbuka dan kirim formulir motivasi singkat.',
                'href' => route('volunteers.index'),
                'count' => $stats['total_applications'] > 0 ? $stats['total_applications'].' lamaran' : 'Cari misi',
                'state' => $stats['pending_applications'] > 0 ? 'active' : ($stats['total_applications'] > 0 ? 'done' : 'active'),
            ],
            [
                'title' => 'Hadir di Lapangan',
                'hint' => 'Setelah diterima yayasan, hadir sesuai jadwal untuk validasi jam.',
                'href' => route('volunteer.applications.index'),
                'count' => $stats['upcoming_missions'] > 0 ? $stats['upcoming_missions'].' aktif' : number_format($stats['verified_hours'], 1).' jam',
                'state' => $stats['upcoming_missions'] > 0 ? 'warning' : ($stats['verified_hours'] > 0 ? 'done' : 'idle'),
            ],
            [
                'title' => 'Unduh Sertifikat',
                'hint' => 'Sertifikat resmi terbit otomatis setelah kehadiran divalidasi yayasan.',
                'href' => $certificates->isNotEmpty() ? route('volunteer.certificates.show', $certificates->first()) : route('volunteer.applications.index'),
                'count' => $stats['certificates_count'].' sertifikat',
                'state' => $stats['certificates_count'] > 0 ? 'done' : 'idle',
            ],
        ];
    @endphp

    {{-- 1. Visual Volunteer Journey --}}
    <x-workflow-steps
        title="Alur Menjadi Volunteer"
        subtitle="Dari melamar misi hingga mendapatkan sertifikat kontribusi resmi."
        :steps="$volunteerSteps"
    />

    {{-- 2. Contextual Next Action Card --}}
    @if($acceptedApps->isNotEmpty())
        <section class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 space-y-3" aria-label="Misi aktif Anda">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Misi Anda yang Diterima</p>
                <p class="text-sm text-emerald-950 mt-0.5">Siapkan kehadiran sesuai jadwal. Yayasan akan memvalidasi kehadiran &amp; menerbitkan sertifikat setelah kegiatan.</p>
            </div>
            <div class="space-y-2.5">
                @foreach($acceptedApps as $app)
                    <div class="bg-white rounded-xl border border-emerald-200/80 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900">{{ $app->opportunity->title }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ $app->opportunity->event->foundation->name }} · {{ $app->opportunity->location }}
                                @if($app->opportunity->start_date)
                                    · {{ $app->opportunity->start_date->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('volunteer.applications.index') }}" class="gd-btn-outline text-xs shrink-0">Detail Misi</a>
                    </div>
                @endforeach
            </div>
        </section>
    @elseif(! $hasSkills)
        <section class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-blue-950">Lengkapi keahlian Anda di profil</p>
                <p class="text-xs text-blue-800 mt-0.5">Memudahkan yayasan menilai kecocokan Anda dan menampilkan rekomendasi misi terbaik.</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="gd-btn-primary text-xs py-2 px-3.5 shrink-0">Isi Profil Sekarang</a>
        </section>
    @endif

    {{-- 3. Compact Summary + Applications & Recommendations --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            <div class="grid grid-cols-3 gap-3 sm:gap-4">
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Total Lamaran</p>
                    <p class="text-2xl font-medium text-slate-900 mt-1">{{ $stats['total_applications'] }}</p>
                </div>
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Jam Tervalidasi</p>
                    <p class="text-2xl font-medium text-blue-600 mt-1">{{ number_format($stats['verified_hours'], 1) }}</p>
                </div>
                <div class="gd-card p-4 sm:p-5">
                    <p class="text-xs text-slate-500">Sertifikat Resmi</p>
                    <p class="text-2xl font-medium text-emerald-600 mt-1">{{ $stats['certificates_count'] }}</p>
                </div>
            </div>

            <div class="gd-card space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-medium text-slate-900">Status Lamaran &amp; Sertifikat</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pantau status seleksi dan unduh sertifikat dari kegiatan selesai.</p>
                    </div>
                    <a href="{{ route('volunteer.applications.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua</a>
                </div>

                @forelse($applications->take(5) as $app)
                    @php
                        $nextHint = match ($app->status->value) {
                            'applied', 'under_review' => 'Menunggu peninjauan dari pengurus yayasan.',
                            'accepted' => 'Anda diterima — bersiap hadir sesuai jadwal kegiatan.',
                            'waitlisted' => 'Masuk daftar tunggu bila ada kuota kosong.',
                            'completed' => $app->certificate ? 'Selesai — sertifikat resmi siap dilihat/diunduh.' : 'Kehadiran tervalidasi — menunggu penerbitan sertifikat.',
                            default => 'Lihat detail di halaman lamaran.',
                        };
                    @endphp
                    <div class="gd-panel flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$app->status" />
                                <span class="text-xs text-slate-500 truncate">{{ $app->opportunity->event->foundation->name }}</span>
                            </div>
                            <p class="text-sm font-medium text-slate-900">{{ $app->opportunity->title }}</p>
                            <p class="text-xs text-slate-500">{{ $nextHint }}</p>
                        </div>
                        @if($app->certificate)
                            <a href="{{ route('volunteer.certificates.show', $app->certificate) }}" class="gd-btn-ghost text-xs py-1.5 px-3 shrink-0">Lihat Sertifikat</a>
                        @else
                            <a href="{{ route('volunteer.applications.index') }}" class="gd-btn-outline text-xs shrink-0">Detail</a>
                        @endif
                    </div>
                @empty
                    <x-empty-state
                        title="Belum ada aktivitas volunteer"
                        description="Temukan posisi volunteer yang cocok dengan keahlian dan jadwal Anda."
                        :actionUrl="route('volunteers.index')"
                        actionLabel="Jelajahi Peluang"
                    />
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 gd-card space-y-4 self-start">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-medium text-slate-900">Peluang Terbuka Untuk Anda</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik untuk membaca detail &amp; mendaftar langsung.</p>
                </div>
                <a href="{{ route('volunteers.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Semua</a>
            </div>
            @forelse($recommended as $opp)
                <a href="{{ route('volunteers.show', $opp) }}" class="block gd-panel hover:border-slate-300 transition-colors space-y-1.5 no-underline">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-medium text-slate-900">{{ $opp->title }}</p>
                        <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full shrink-0">{{ $opp->remainingSlots() }} slot</span>
                    </div>
                    <p class="text-xs text-slate-500">{{ $opp->event->foundation->name }} · {{ $opp->location }}</p>
                    <p class="text-[11px] font-medium text-blue-600 pt-0.5">Lihat &amp; daftar →</p>
                </a>
            @empty
                <p class="text-xs text-slate-500">Belum ada lowongan baru saat ini. Cek berkala di halaman Peluang Relawan.</p>
            @endforelse
        </div>
    </div>
@endsection
