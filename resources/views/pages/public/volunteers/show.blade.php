@extends('layouts.app')

@section('title', $opportunity->title.' — Volunteer GoDonate')

@section('content')
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-6">
            <a href="{{ route('volunteers.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Kembali ke Daftar Volunteer</a>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                <div class="lg:col-span-7 gd-card space-y-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="gd-pill">{{ ucfirst($opportunity->category) }}</span>
                        <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">
                            Sisa {{ $opportunity->remainingSlots() }} dari {{ $opportunity->slots }} slot
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-[32px] font-medium text-slate-900 tracking-tight">{{ $opportunity->title }}</h1>

                    <p class="text-sm text-slate-600">
                        Program: <a href="{{ route('events.show', $opportunity->event) }}" class="font-medium text-blue-600 hover:text-blue-700 underline">{{ $opportunity->event->title }}</a>
                        · {{ $opportunity->event->foundation->name }}
                    </p>

                    <div class="space-y-4 pt-4 border-t border-slate-100 text-sm text-slate-600 leading-relaxed">
                        <div>
                            <h2 class="text-base font-medium text-slate-900 mb-1.5">Deskripsi Kegiatan</h2>
                            <p>{{ $opportunity->description }}</p>
                        </div>

                        @if($opportunity->responsibilities)
                            <div>
                                <h2 class="text-base font-medium text-slate-900 mb-1.5">Tanggung Jawab</h2>
                                <p>{{ $opportunity->responsibilities }}</p>
                            </div>
                        @endif

                        @if(!empty($opportunity->required_skills))
                            <div>
                                <h2 class="text-base font-medium text-slate-900 mb-2">Keahlian Dibutuhkan</h2>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($opportunity->required_skills as $skill)
                                        <span class="gd-pill">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100 text-xs">
                        <div class="gd-panel">
                            <p class="text-slate-500">Lokasi</p>
                            <p class="text-sm font-medium text-slate-900 mt-1">{{ $opportunity->location }}</p>
                        </div>
                        <div class="gd-panel">
                            <p class="text-slate-500">Jadwal</p>
                            <p class="text-sm font-medium text-slate-900 mt-1">{{ $opportunity->start_date->format('d M') }} – {{ $opportunity->end_date->format('d M Y') }}</p>
                        </div>
                        <div class="gd-panel">
                            <p class="text-slate-500">Batas Daftar</p>
                            <p class="text-sm font-medium text-slate-900 mt-1">{{ $opportunity->registration_deadline->format('d M Y') }}</p>
                        </div>
                        <div class="gd-panel">
                            <p class="text-slate-500">Fasilitas</p>
                            <p class="text-sm font-medium text-slate-900 mt-1">{{ $opportunity->benefits ?? 'Sertifikat resmi tervalidasi' }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="gd-card space-y-5">
                        <h2 class="text-xl font-medium text-slate-900">Daftar sebagai Volunteer</h2>

                        @guest
                            <p class="text-sm text-slate-600">Masuk atau buat akun terlebih dahulu untuk mengajukan pendaftaran.</p>
                            <div class="flex gap-3">
                                <a href="{{ route('login') }}" class="gd-btn-primary flex-1">Masuk</a>
                                <a href="{{ route('register') }}" class="gd-btn-ghost flex-1">Daftar</a>
                            </div>
                        @else
                            @if($existingApplication)
                                <div class="gd-panel space-y-3">
                                    <p class="text-sm font-medium text-blue-700">Anda sudah terdaftar pada posisi ini.</p>
                                    <div class="flex items-center gap-2 text-xs text-slate-600">
                                        <span>Status:</span>
                                        <x-status-badge :status="$existingApplication->status" />
                                    </div>
                                    <a href="{{ route('volunteer.applications.index') }}" class="gd-btn-outline text-xs">Lihat Lamaran Saya →</a>
                                </div>
                            @elseif(! $opportunity->isRegistrationOpen())
                                <div class="gd-panel text-sm text-slate-600">
                                    Pendaftaran untuk posisi ini sudah ditutup atau kuota penuh.
                                </div>
                            @else
                                <form method="POST" action="{{ route('volunteer.opportunities.apply', $opportunity) }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="phone" class="gd-label">Nomor WhatsApp / HP</label>
                                        <input id="phone" name="phone" type="text" value="{{ old('phone', auth()->user()->phone) }}" required class="gd-input" placeholder="0812xxxx">
                                    </div>
                                    <div>
                                        <label for="motivation" class="gd-label">Motivasi Bergabung</label>
                                        <textarea id="motivation" name="motivation" rows="3" required class="gd-input" placeholder="Ceritakan singkat mengapa Anda ingin bergabung...">{{ old('motivation') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="experience" class="gd-label">Pengalaman Relevan (opsional)</label>
                                        <textarea id="experience" name="experience" rows="2" class="gd-input">{{ old('experience') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="availability" class="gd-label">Ketersediaan Waktu</label>
                                        <input id="availability" name="availability" type="text" value="{{ old('availability') }}" required class="gd-input" placeholder="Misal: Penuh waktu 3 hari">
                                    </div>
                                    <div>
                                        <label for="emergency_contact" class="gd-label">Kontak Darurat</label>
                                        <input id="emergency_contact" name="emergency_contact" type="text" value="{{ old('emergency_contact') }}" required class="gd-input" placeholder="Nama keluarga - 0813xxxx">
                                    </div>
                                    <button type="submit" class="gd-btn-primary w-full py-3">Kirim Lamaran</button>
                                </form>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
