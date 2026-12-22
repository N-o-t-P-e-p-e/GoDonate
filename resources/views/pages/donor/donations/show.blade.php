@extends('layouts.dashboard')

@section('title', 'Lacak donasi '.$donation->reference_code.' — GoDonate')
@section('page_title', 'Lacak Donasi')

@section('content')
    @php
        $submission = $donation->submission_status->value;
        $shipping = $donation->shipping_status->value;
        $isDropOff = $donation->shipping_method?->value === 'drop_off';
        $needsTracking = $submission === 'approved'
            && in_array($shipping, ['not_shipped', 'waiting_shipment'], true)
            && blank($donation->tracking_number);

        // Collapse 12 internal stages into 5 clear donor-facing milestones
        $stageMap = collect($stages)->keyBy('key');
        $milestones = [
            [
                'label' => 'Verifikasi',
                'sub' => $stageMap->get('approved')['done'] ? 'Disetujui' : $donation->submission_status->label(),
                'done' => (bool) ($stageMap->get('approved')['done'] ?? false),
            ],
            [
                'label' => 'Kirim ke Hub',
                'sub' => $donation->tracking_number ? $donation->courier_name : ($needsTracking ? 'Isi resi' : 'Menunggu'),
                'done' => (bool) ($stageMap->get('in_transit')['done'] ?? false),
            ],
            [
                'label' => 'Inspeksi Hub',
                'sub' => ($stageMap->get('inspected')['done'] ?? false) ? 'Lolos periksa' : (($stageMap->get('received')['done'] ?? false) ? 'Diperiksa' : 'Menunggu'),
                'done' => (bool) ($stageMap->get('inspected')['done'] ?? false),
            ],
            [
                'label' => 'Penyaluran',
                'sub' => ($stageMap->get('shipped_foundation')['done'] ?? false) ? 'Dikirim ke yayasan' : (($stageMap->get('allocated')['done'] ?? false) ? 'Dialokasikan' : 'Menunggu'),
                'done' => (bool) ($stageMap->get('shipped_foundation')['done'] ?? false),
            ],
            [
                'label' => 'Diterima',
                'sub' => ($stageMap->get('completed')['done'] ?? false) ? 'Terkonfirmasi' : 'Menunggu',
                'done' => (bool) ($stageMap->get('completed')['done'] ?? false),
            ],
        ];

        $activeMilestoneIndex = collect($milestones)->search(fn ($m) => ! $m['done']);
        $doneMilestones = collect($milestones)->where('done', true)->count();
        $milestonePercent = (int) round(($doneMilestones / count($milestones)) * 100);

        // Only show meaningful activity entries (completed stages + the 1 current stage)
        $firstPendingIdx = collect($stages)->search(fn ($s) => ! $s['done']);
        $visibleLogs = collect($stages)->filter(function ($s, $idx) use ($firstPendingIdx) {
            return $s['done'] || $idx === $firstPendingIdx;
        })->reverse()->values();

        $nextStep = match (true) {
            in_array($submission, ['draft', 'pending_review', 'under_review'], true) => [
                'tone' => 'blue',
                'title' => 'Pengajuan sedang ditinjau admin',
                'body' => 'Belum perlu mengirim barang. Anda akan mendapat notifikasi begitu pengajuan disetujui.',
            ],
            $submission === 'revision_required' => [
                'tone' => 'amber',
                'title' => 'Admin meminta perbaikan data',
                'body' => $donation->review_notes ?: 'Periksa catatan admin atau hubungi kami lewat halaman Bantuan.',
                'action' => ['url' => route('complaints.create'), 'label' => 'Hubungi Bantuan'],
            ],
            in_array($submission, ['rejected', 'cancelled'], true) => [
                'tone' => 'rose',
                'title' => 'Pengajuan ini tidak dilanjutkan',
                'body' => $donation->review_notes ?: 'Anda tetap dapat mendaftarkan barang layak pakai lainnya.',
                'action' => ['url' => route('donor.donations.create'), 'label' => 'Donasikan Barang Lain'],
            ],
            $needsTracking => [
                'tone' => 'emerald',
                'title' => $isDropOff ? 'Disetujui — silakan antar barang Anda' : 'Disetujui — silakan kirim paket Anda',
                'body' => $isDropOff
                    ? 'Antar barang ke titik drop-off tujuan, lalu isi formulir penyerahan di samping kanan.'
                    : 'Kirim paket ke alamat Donation Hub di kanan, lalu simpan nama kurir & nomor resi agar paket dapat dipantau.',
            ],
            $shipping === 'in_transit' => [
                'tone' => 'blue',
                'title' => 'Paket sedang menuju Donation Hub',
                'body' => 'Petugas hub akan mengonfirmasi kedatangan dan melakukan pemeriksaan fisik begitu paket tiba.',
            ],
            $shipping === 'received_at_hub' => [
                'tone' => 'blue',
                'title' => 'Paket sudah tiba di Donation Hub',
                'body' => 'Barang sedang antre pemeriksaan fisik oleh petugas gudang.',
            ],
            ($stageMap->get('completed')['done'] ?? false) => [
                'tone' => 'emerald',
                'title' => 'Donasi telah diterima oleh yayasan!',
                'body' => 'Terima kasih atas kontribusi Anda. Seluruh proses penyaluran telah selesai dan terkonfirmasi.',
            ],
            $shipping === 'inspected' => [
                'tone' => 'emerald',
                'title' => 'Pemeriksaan fisik selesai',
                'body' => 'Barang yang lolos tercatat di inventaris hub dan diproses untuk penyaluran ke program sosial.',
            ],
            default => null,
        };

        $toneClasses = [
            'blue' => 'bg-blue-50/80 border-blue-200 text-blue-950',
            'amber' => 'bg-amber-50/80 border-amber-200 text-amber-950',
            'rose' => 'bg-rose-50/80 border-rose-200 text-rose-950',
            'emerald' => 'bg-emerald-50/80 border-emerald-200 text-emerald-950',
        ];
    @endphp

    <div class="space-y-6">
        {{-- Back link --}}
        <div>
            <a href="{{ route('donor.donations.index') }}" class="gd-btn-text -ml-3 text-xs sm:text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>Semua Donasi Saya</span>
            </a>
        </div>

        {{-- Top Unified Status & 5-Milestone Horizontal Tracker --}}
        <section class="gd-card p-5 sm:p-7 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="space-y-1" x-data="{ copied: false }">
                    <p class="text-xs text-slate-500">Kode Referensi Donasi</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-mono text-xl sm:text-2xl font-semibold text-slate-900 tracking-wider">{{ $donation->reference_code }}</h2>
                        <button
                            type="button"
                            class="gd-btn-outline text-xs py-1 px-2.5"
                            @click="navigator.clipboard?.writeText(@js($donation->reference_code)); copied = true; setTimeout(() => copied = false, 1800)"
                        >
                            <span x-text="copied ? 'Tersalin ✓' : 'Salin'">Salin</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$donation->submission_status" />
                    <x-status-badge :status="$donation->shipping_status" />
                </div>
            </div>

            {{-- 5-Milestone Visual Progress --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-medium text-slate-700">Perjalanan Donasi</span>
                    <span class="font-semibold text-slate-900">{{ $doneMilestones }} / {{ count($milestones) }} tahap selesai</span>
                </div>

                <div class="h-2 rounded-full bg-slate-100 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $milestonePercent }}">
                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: {{ max(8, $milestonePercent) }}%"></div>
                </div>

                <ol class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                    @foreach($milestones as $idx => $m)
                        @php $isCurrent = $activeMilestoneIndex === $idx; @endphp
                        <li class="rounded-xl border p-3 transition-colors {{ $m['done'] ? 'bg-emerald-50/50 border-emerald-200/80' : ($isCurrent ? 'bg-blue-50/70 border-blue-200' : 'bg-slate-50/60 border-slate-200/70') }}">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full inline-flex items-center justify-center text-[11px] font-semibold shrink-0 {{ $m['done'] ? 'bg-emerald-600 text-white' : ($isCurrent ? 'bg-blue-600 text-white' : 'bg-white text-slate-400 border border-slate-200') }}">
                                    @if($m['done'])
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </span>
                                <span class="text-xs font-semibold {{ $m['done'] || $isCurrent ? 'text-slate-900' : 'text-slate-500' }} truncate">{{ $m['label'] }}</span>
                            </div>
                            <p class="text-[11px] {{ $m['done'] ? 'text-emerald-700' : ($isCurrent ? 'text-blue-700' : 'text-slate-400') }} mt-1.5 truncate">{{ $m['sub'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Contextual Next Step Banner --}}
            @if($nextStep)
                <div class="rounded-xl border p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $toneClasses[$nextStep['tone']] }}" role="status">
                    <div class="space-y-0.5">
                        <p class="text-sm font-semibold">{{ $nextStep['title'] }}</p>
                        <p class="text-xs sm:text-sm opacity-90 leading-relaxed">{{ $nextStep['body'] }}</p>
                    </div>
                    @isset($nextStep['action'])
                        <a href="{{ $nextStep['action']['url'] }}" class="gd-btn-outline text-xs shrink-0">{{ $nextStep['action']['label'] }}</a>
                    @endisset
                </div>
            @endif
        </section>

        {{-- 2-Column Clean Details --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left (7): Items + Compact Activity Log --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="gd-card p-6 space-y-4">
                    <h3 class="text-base font-semibold text-slate-900">Barang yang Didonasikan</h3>
                    <div class="space-y-3">
                        @foreach($donation->items as $item)
                            <div class="gd-panel space-y-3">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->category?->name ?? 'Umum' }} · Kondisi {{ $item->condition->label() }}</p>
                                    </div>
                                    <x-status-badge :status="$item->inspection_status" />
                                </div>

                                <div class="flex flex-wrap gap-3 text-xs">
                                    <span class="bg-white border border-slate-200 rounded-lg px-2.5 py-1 text-slate-700">
                                        Diajukan: <strong class="text-slate-900">{{ $item->quantity_declared }} {{ $item->unit }}</strong>
                                    </span>
                                    @if($item->quantity_actual !== null)
                                        <span class="bg-emerald-50 border border-emerald-200 rounded-lg px-2.5 py-1 text-emerald-800">
                                            Lolos Inspeksi: <strong>{{ $item->quantity_actual }} {{ $item->unit }}</strong>
                                        </span>
                                    @endif
                                </div>

                                @if($item->description)
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $item->description }}</p>
                                @endif

                                @if($item->images->where('is_inspection_photo', false)->isNotEmpty())
                                    <div class="flex flex-wrap gap-2 pt-1">
                                        @foreach($item->images->where('is_inspection_photo', false) as $img)
                                            @php
                                                $imgSrc = str_starts_with($img->image_path, 'http') || str_starts_with($img->image_path, '/images/')
                                                    ? $img->image_path
                                                    : asset('storage/'.$img->image_path);
                                            @endphp
                                            <a href="{{ $imgSrc }}" target="_blank" rel="noopener">
                                                <img src="{{ $imgSrc }}" alt="Foto {{ $item->name }}" loading="lazy" class="w-16 h-16 rounded-lg object-cover border border-slate-200 hover:opacity-90 transition-opacity">
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Compact Activity Log (only recorded & current steps — no clutter) --}}
                <div class="gd-card p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-slate-900">Riwayat Aktivitas Terbaru</h3>
                        <span class="text-xs text-slate-500">Terbaru di atas</span>
                    </div>

                    <ol class="relative space-y-4">
                        @foreach($visibleLogs as $log)
                            <li class="flex items-start gap-3 text-sm">
                                <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $log['done'] ? 'bg-emerald-500' : 'bg-blue-600 ring-4 ring-blue-100' }}" aria-hidden="true"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium {{ $log['done'] ? 'text-slate-900' : 'text-blue-800' }}">
                                        {{ $log['label'] }}
                                        @unless($log['done'])
                                            <span class="ml-1.5 text-[11px] font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-full px-2 py-0.5">Sedang berlangsung</span>
                                        @endunless
                                    </p>
                                    @if(!empty($log['detail']))
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $log['detail'] }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            {{-- Right (5): Tracking Form (when allowed) + Hub & Program Info --}}
            <aside class="lg:col-span-5 space-y-6">
                @can('submitTracking', $donation)
                    <div class="gd-card p-6 space-y-4 border-blue-200/80" id="pengiriman">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">{{ $isDropOff ? 'Konfirmasi Antar ke Drop-off' : 'Input Pengiriman ke Hub' }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Tulis kode <span class="font-mono font-semibold text-slate-900">{{ $donation->reference_code }}</span> di bagian luar paket Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('donor.donations.tracking', $donation) }}" class="space-y-3.5" x-data="{ sending: false }" @submit="sending = true">
                            @csrf
                            <div>
                                <label for="courier_name" class="gd-label">Kurir / ekspedisi</label>
                                <input id="courier_name" type="text" name="courier_name" value="{{ old('courier_name', $donation->courier_name ?? ($isDropOff ? 'Antar langsung' : '')) }}" required list="courier-options" class="gd-input" placeholder="JNE, SiCepat, atau Antar langsung" @error('courier_name') aria-invalid="true" @enderror>
                                <datalist id="courier-options">
                                    <option value="Antar langsung"></option>
                                    <option value="JNE"></option>
                                    <option value="J&amp;T Express"></option>
                                    <option value="SiCepat"></option>
                                    <option value="Pos Indonesia"></option>
                                    <option value="AnterAja"></option>
                                </datalist>
                                @error('courier_name') <p class="gd-field-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="tracking_number" class="gd-label">Nomor resi</label>
                                <input id="tracking_number" type="text" name="tracking_number" value="{{ old('tracking_number', $donation->tracking_number) }}" required class="gd-input font-mono" placeholder="{{ $isDropOff ? 'Isi tanggal antar, misal 22-12-2026' : 'Contoh: JP1234567890' }}" @error('tracking_number') aria-invalid="true" @enderror>
                                @error('tracking_number') <p class="gd-field-error">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="gd-btn-primary w-full py-2.5" :disabled="sending">
                                <span x-text="sending ? 'Menyimpan...' : '{{ $donation->tracking_number ? 'Perbarui Data Pengiriman' : 'Simpan Data Pengiriman' }}'">{{ $donation->tracking_number ? 'Perbarui Data Pengiriman' : 'Simpan Data Pengiriman' }}</span>
                            </button>
                        </form>
                    </div>
                @endcan

                {{-- Destination Hub & Target Program Card --}}
                <div class="gd-card p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-slate-900">Ringkasan Tujuan &amp; Pengiriman</h3>
                    <dl class="divide-y divide-slate-100 text-xs">
                        @if($donation->warehouse)
                            <div class="py-2.5 space-y-0.5">
                                <dt class="text-slate-500">Donation Hub / Drop-off</dt>
                                <dd class="font-medium text-slate-900">{{ $donation->warehouse->name }}</dd>
                                <dd class="text-slate-600">{{ $donation->warehouse->address }}, {{ $donation->warehouse->city }}</dd>
                            </div>
                        @endif
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Program Tujuan</dt>
                            <dd class="font-medium text-slate-900 text-right">{{ $donation->event?->title ?? 'Pool Kebutuhan Mendesak' }}</dd>
                        </div>
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Metode Penyerahan</dt>
                            <dd class="font-medium text-slate-900 text-right">{{ $donation->shipping_method?->label() ?? '-' }}</dd>
                        </div>
                        @if($donation->tracking_number)
                            <div class="py-2.5 flex justify-between gap-3">
                                <dt class="text-slate-500">Kurir &amp; Resi</dt>
                                <dd class="font-mono text-slate-900 text-right">{{ $donation->courier_name }} · {{ $donation->tracking_number }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if($donation->review_notes && ! in_array($submission, ['revision_required', 'rejected', 'cancelled'], true))
                    <div class="gd-card p-5 space-y-1.5">
                        <h3 class="text-sm font-semibold text-slate-900">Catatan Admin</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $donation->review_notes }}</p>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
