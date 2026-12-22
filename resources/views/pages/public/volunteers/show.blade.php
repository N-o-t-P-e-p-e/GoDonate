@extends('layouts.app')

@section('title', $opportunity->title.' — Volunteer GoDonate')

@section('content')
    @php
        $categoryImages = [
            'teaching' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1400&q=80',
            'medical' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1400&q=80',
            'technology' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1400&q=80',
            'logistics' => 'https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=1400&q=80',
            'documentation' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1400&q=80',
            'general' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1400&q=80',
        ];

        $categoryLabels = [
            'teaching' => 'Pengajar',
            'medical' => 'Kesehatan',
            'technology' => 'Teknologi',
            'logistics' => 'Logistik',
            'documentation' => 'Dokumentasi',
            'general' => 'Relawan Umum',
        ];

        $coverRaw = $opportunity->event->cover_image;
        $heroImage = $coverRaw
            ? (str_starts_with($coverRaw, 'http') || str_starts_with($coverRaw, '/images/') ? $coverRaw : asset('storage/'.$coverRaw))
            : ($categoryImages[$opportunity->category] ?? $categoryImages['general']);

        $categoryLabel = $categoryLabels[$opportunity->category] ?? ucfirst($opportunity->category);
        $remaining = $opportunity->remainingSlots();
        $filled = max(0, $opportunity->slots - $remaining);
        $fillPercent = $opportunity->slots > 0 ? min(100, (int) round(($filled / $opportunity->slots) * 100)) : 0;

        $step2HasErrors = $errors->hasAny(['phone', 'emergency_contact']) && ! $errors->hasAny(['motivation', 'experience', 'availability']);
        $initialFormStep = $step2HasErrors ? 2 : 1;
    @endphp

    <section class="py-8 sm:py-10 px-4 sm:px-6 lg:px-8">
        <div class="gd-container space-y-6">
            <div>
                <a href="{{ route('volunteers.index') }}" class="gd-btn-text -ml-3 text-xs sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Daftar Volunteer</span>
                </a>
            </div>

            {{-- Mission Visual Hero Banner --}}
            <div class="gd-card p-0 overflow-hidden">
                <div class="relative h-56 sm:h-72 bg-slate-900">
                    <img src="{{ $heroImage }}" alt="{{ $opportunity->title }}" class="w-full h-full object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/40 to-slate-900/10"></div>

                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 text-white space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm border border-white/25">
                                {{ $categoryLabel }}
                            </span>
                            <span class="text-xs font-medium px-3 py-1 rounded-full {{ $remaining > 0 ? 'bg-emerald-500/90 text-white' : 'bg-rose-500/90 text-white' }}">
                                {{ $remaining > 0 ? "Sisa {$remaining} dari {$opportunity->slots} slot" : 'Kuota penuh' }}
                            </span>
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-blue-600/90 text-white">
                                ✓ {{ $opportunity->event->foundation->name }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight text-white max-w-3xl leading-tight">
                            {{ $opportunity->title }}
                        </h1>

                        <p class="text-xs sm:text-sm text-slate-200">
                            Bagian dari program
                            <a href="{{ route('events.show', $opportunity->event) }}" class="font-medium text-white underline underline-offset-2 hover:text-blue-200">{{ $opportunity->event->title }}</a>
                        </p>
                    </div>
                </div>

                {{-- Compact Key Info Bar --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-slate-100 bg-white text-xs sm:text-sm">
                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Lokasi Misi</p>
                            <p class="font-medium text-slate-900 mt-0.5 truncate">{{ $opportunity->location }}</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Jadwal Kegiatan</p>
                            <p class="font-medium text-slate-900 mt-0.5">{{ $opportunity->start_date->format('d M') }} – {{ $opportunity->end_date->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Batas Pendaftaran</p>
                            <p class="font-medium text-slate-900 mt-0.5">{{ $opportunity->registration_deadline->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-slate-500">Apresiasi</p>
                            <p class="font-medium text-slate-900 mt-0.5 truncate">{{ $opportunity->benefits ?? 'Sertifikat resmi tervalidasi' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main 2-Column Content: Mission Info (7) + Guided Registration Form (5) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Left Column: Mission Details & Process --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="gd-card p-6 sm:p-7 space-y-7">
                        {{-- Section 1: About & Responsibilities --}}
                        <div class="space-y-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">Tentang Misi Relawan Ini</h2>
                                <p class="text-sm text-slate-600 leading-relaxed mt-2">{{ $opportunity->description }}</p>
                            </div>

                            @if($opportunity->responsibilities)
                                <div class="pt-4 border-t border-slate-100 space-y-1.5">
                                    <h3 class="text-sm font-semibold text-slate-900">Tanggung Jawab Utama</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $opportunity->responsibilities }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Section 2: Skills & Requirements --}}
                        <div class="pt-6 border-t border-slate-100 space-y-4">
                            <h2 class="text-base font-semibold text-slate-900">Keahlian &amp; Kualifikasi</h2>

                            @if(!empty($opportunity->required_skills))
                                <div class="flex flex-wrap gap-2">
                                    @foreach($opportunity->required_skills as $skill)
                                        <span class="gd-pill bg-blue-50 text-blue-700 border-blue-200/80">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-600">Terbuka untuk umum — tidak memerlukan keahlian khusus, cukup semangat membantu di lapangan.</p>
                            @endif

                            @if($opportunity->min_age || $opportunity->required_experience)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    @if($opportunity->min_age)
                                        <div class="gd-panel">
                                            <p class="text-slate-500">Usia Minimum</p>
                                            <p class="text-sm font-medium text-slate-900 mt-0.5">{{ $opportunity->min_age }} tahun</p>
                                        </div>
                                    @endif
                                    @if($opportunity->required_experience)
                                        <div class="gd-panel">
                                            <p class="text-slate-500">Pengalaman Disarankan</p>
                                            <p class="text-sm font-medium text-slate-900 mt-0.5">{{ $opportunity->required_experience }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- Slot Progress Bar --}}
                            <div class="pt-2 space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Keterisian kuota relawan</span>
                                    <span class="font-medium text-slate-900">{{ $filled }} / {{ $opportunity->slots }} terisi</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $fillPercent }}%"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: What Happens After You Apply --}}
                        <div class="pt-6 border-t border-slate-100 space-y-4">
                            <h2 class="text-base font-semibold text-slate-900">Alur Setelah Anda Mendaftar</h2>
                            <ol class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <li class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 space-y-1.5">
                                    <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-[11px] font-semibold inline-flex items-center justify-center">1</span>
                                    <p class="text-xs font-semibold text-slate-900">Seleksi Yayasan</p>
                                    <p class="text-xs text-slate-500 leading-relaxed">Pengurus yayasan meninjau motivasi &amp; ketersediaan Anda.</p>
                                </li>
                                <li class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 space-y-1.5">
                                    <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-[11px] font-semibold inline-flex items-center justify-center">2</span>
                                    <p class="text-xs font-semibold text-slate-900">Hadir di Lapangan</p>
                                    <p class="text-xs text-slate-500 leading-relaxed">Ikuti kegiatan sesuai jadwal bersama tim yayasan.</p>
                                </li>
                                <li class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 space-y-1.5">
                                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-[11px] font-semibold inline-flex items-center justify-center">3</span>
                                    <p class="text-xs font-semibold text-slate-900">Sertifikat Resmi</p>
                                    <p class="text-xs text-slate-500 leading-relaxed">Jam kontribusi divalidasi &amp; sertifikat siap diverifikasi.</p>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Sticky Guided Application Card --}}
                <aside class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="gd-card p-6 space-y-5">
                        @guest
                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-1 rounded-full">
                                        Gratis · Sertifikat Resmi
                                    </span>
                                    <h2 class="text-xl font-semibold text-slate-900 pt-1">Daftar sebagai Volunteer</h2>
                                    <p class="text-sm text-slate-500 leading-relaxed">Masuk atau buat akun GoDonate agar Anda bisa memantau status seleksi dan mengunduh sertifikat resmi.</p>
                                </div>

                                <div class="flex gap-3 pt-1">
                                    <a href="{{ route('login') }}" class="gd-btn-primary flex-1 py-2.5">Masuk</a>
                                    <a href="{{ route('register') }}" class="gd-btn-ghost flex-1 py-2.5">Buat Akun</a>
                                </div>
                            </div>
                        @else
                            @if($existingApplication)
                                <div class="space-y-4">
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-blue-700">Lamaran Terkirim</p>
                                        <h2 class="text-lg font-semibold text-slate-900">Anda sudah mendaftar pada misi ini</h2>
                                    </div>
                                    <div class="gd-panel space-y-2.5 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Status saat ini</span>
                                            <x-status-badge :status="$existingApplication->status" />
                                        </div>
                                        <p class="text-slate-600 leading-relaxed">Pantau pembaruan seleksi, jadwal kehadiran, dan sertifikat Anda melalui halaman Lamaran Saya.</p>
                                    </div>
                                    <a href="{{ route('volunteer.applications.index') }}" class="gd-btn-primary w-full py-2.5">Lihat Lamaran Saya</a>
                                </div>
                            @elseif(! $opportunity->isRegistrationOpen())
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-slate-900">Pendaftaran Ditutup</h2>
                                    <div class="gd-panel text-sm text-slate-600 leading-relaxed">
                                        Kuota untuk posisi ini sudah penuh atau batas waktu pendaftaran telah berakhir. Anda masih bisa bergabung pada misi relawan terbuka lainnya.
                                    </div>
                                    <a href="{{ route('volunteers.index') }}" class="gd-btn-outline w-full py-2.5">Cari Peluang Lainnya</a>
                                </div>
                            @else
                                <div
                                    x-data="{
                                        step: {{ $initialFormStep }},
                                        motivation: @js(old('motivation', '')),
                                        experience: @js(old('experience', '')),
                                        availability: @js(old('availability', '')),
                                        phone: @js(old('phone', auth()->user()->phone ?? '')),
                                        emergency: @js(old('emergency_contact', '')),
                                        submitting: false,
                                        nextStep() {
                                            const fields = this.$refs.vStep1.querySelectorAll('input, textarea');
                                            for (const f of fields) {
                                                if (!f.checkValidity()) {
                                                    f.reportValidity();
                                                    return;
                                                }
                                            }
                                            this.step = 2;
                                        },
                                        handleSubmit(e) {
                                            if (this.submitting) { e.preventDefault(); return; }
                                            this.submitting = true;
                                        }
                                    }"
                                    class="space-y-5"
                                >
                                    {{-- Guided 2-Step Header --}}
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <h2 class="text-lg font-semibold text-slate-900">Daftar sebagai Volunteer</h2>
                                            <span class="text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-full">
                                                Tahap <span x-text="step">1</span> / 2
                                            </span>
                                        </div>
                                        <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-blue-600 transition-all duration-300" :style="'width: ' + (step === 1 ? '50%' : '100%')"></div>
                                        </div>
                                    </div>

                                    @if($errors->any())
                                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-900" role="alert">
                                            Mohon periksa kembali isian yang ditandai merah.
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('volunteer.opportunities.apply', $opportunity) }}" @submit="handleSubmit($event)" class="space-y-4">
                                        @csrf

                                        {{-- Step 1: Motivation & Availability --}}
                                        <div x-ref="vStep1" x-show="step === 1" class="space-y-4">
                                            <div>
                                                <div class="flex items-center justify-between mb-1">
                                                    <label for="motivation" class="gd-label mb-0">Motivasi bergabung</label>
                                                    <span class="text-[11px] text-slate-400" x-text="motivation.length + '/2000'"></span>
                                                </div>
                                                <textarea id="motivation" name="motivation" x-model="motivation" rows="3" required maxlength="2000" class="gd-input" placeholder="Ceritakan singkat mengapa Anda ingin berkontribusi di misi ini..." @error('motivation') aria-invalid="true" @enderror></textarea>
                                                @error('motivation') <p class="gd-field-error">{{ $message }}</p> @enderror
                                            </div>

                                            <div>
                                                <label for="availability" class="gd-label">Ketersediaan waktu</label>
                                                <input id="availability" name="availability" type="text" x-model="availability" required maxlength="255" class="gd-input" placeholder="Misal: Penuh waktu selama kegiatan" @error('availability') aria-invalid="true" @enderror>
                                                <div class="flex flex-wrap gap-1.5 mt-2">
                                                    @foreach(['Penuh waktu', 'Akhir pekan (Sabtu–Minggu)', 'Paruh waktu / Fleksibel'] as $preset)
                                                        <button
                                                            type="button"
                                                            @click="availability = '{{ $preset }}'"
                                                            class="text-[11px] px-2.5 py-1 rounded-full border transition-colors cursor-pointer"
                                                            :class="availability === '{{ $preset }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                                                        >{{ $preset }}</button>
                                                    @endforeach
                                                </div>
                                                @error('availability') <p class="gd-field-error">{{ $message }}</p> @enderror
                                            </div>

                                            <div>
                                                <label for="experience" class="gd-label">Pengalaman relevan <span class="gd-optional">(opsional)</span></label>
                                                <textarea id="experience" name="experience" x-model="experience" rows="2" maxlength="2000" class="gd-input" placeholder="Pernah mengajar, aktif organisasi sosial, dokumentasi, dll." @error('experience') aria-invalid="true" @enderror></textarea>
                                                @error('experience') <p class="gd-field-error">{{ $message }}</p> @enderror
                                            </div>

                                            <button type="button" @click="nextStep()" class="gd-btn-primary w-full py-2.5">
                                                <span>Lanjut ke Kontak &amp; Kirim</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </button>
                                        </div>

                                        {{-- Step 2: Contact & Confirm --}}
                                        <div x-cloak x-show="step === 2" class="space-y-4">
                                            <div>
                                                <label for="phone" class="gd-label">Nomor WhatsApp / HP aktif</label>
                                                <input id="phone" name="phone" type="tel" inputmode="tel" x-model="phone" required maxlength="40" class="gd-input" placeholder="0812xxxxxxxx" @error('phone') aria-invalid="true" @enderror>
                                                <p class="gd-hint">Digunakan yayasan untuk koordinasi jadwal &amp; pengarahan.</p>
                                                @error('phone') <p class="gd-field-error">{{ $message }}</p> @enderror
                                            </div>

                                            <div>
                                                <label for="emergency_contact" class="gd-label">Kontak darurat</label>
                                                <input id="emergency_contact" name="emergency_contact" type="text" x-model="emergency" required maxlength="255" class="gd-input" placeholder="Nama keluarga / kerabat — 0813xxxx" @error('emergency_contact') aria-invalid="true" @enderror>
                                                @error('emergency_contact') <p class="gd-field-error">{{ $message }}</p> @enderror
                                            </div>

                                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs space-y-1.5">
                                                <p class="font-semibold text-slate-900">Ringkasan Pendaftaran</p>
                                                <p class="text-slate-600">Misi: <span class="font-medium text-slate-900">{{ $opportunity->title }}</span></p>
                                                <p class="text-slate-600">Ketersediaan: <span class="font-medium text-slate-900" x-text="availability || '-'"></span></p>
                                            </div>

                                            <div class="flex items-center gap-2.5 pt-1">
                                                <button type="button" @click="step = 1" class="gd-btn-outline py-2.5 px-4" :disabled="submitting">Kembali</button>
                                                <button type="submit" class="gd-btn-primary flex-1 py-2.5" :disabled="submitting">
                                                    <svg x-cloak x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                    <span x-text="submitting ? 'Mengirim lamaran...' : 'Kirim Lamaran'">Kirim Lamaran</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @endguest
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
