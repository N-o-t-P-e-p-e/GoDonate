@extends('layouts.dashboard')

@section('title', 'Lacak donasi '.$donation->reference_code.' — GoDonate')
@section('page_title', 'Lacak donasi')

@section('content')
    @php
        $submission = $donation->submission_status->value;
        $shipping = $donation->shipping_status->value;
        $isDropOff = $donation->shipping_method?->value === 'drop_off';
        $needsTracking = $submission === 'approved'
            && in_array($shipping, ['not_shipped', 'waiting_shipment'], true)
            && blank($donation->tracking_number);

        $nextStep = match (true) {
            in_array($submission, ['draft', 'pending_review', 'under_review'], true) => [
                'tone' => 'blue',
                'title' => 'Pengajuan sedang ditinjau admin',
                'body' => 'Belum perlu mengirim barang. Anda akan mendapat notifikasi setelah pengajuan disetujui.',
            ],
            $submission === 'revision_required' => [
                'tone' => 'amber',
                'title' => 'Admin meminta perbaikan data',
                'body' => 'Baca catatan admin di bawah. Jika ada yang kurang jelas, hubungi kami lewat halaman Bantuan.',
                'action' => ['url' => route('complaints.create'), 'label' => 'Hubungi bantuan'],
            ],
            in_array($submission, ['rejected', 'cancelled'], true) => [
                'tone' => 'rose',
                'title' => 'Pengajuan ini tidak dilanjutkan',
                'body' => 'Alasannya ada di catatan admin di bawah. Anda tetap bisa mendaftarkan barang lain.',
                'action' => ['url' => route('donor.donations.create'), 'label' => 'Donasikan barang lain'],
            ],
            $needsTracking => [
                'tone' => 'emerald',
                'title' => $isDropOff ? 'Disetujui. Silakan antar barang Anda' : 'Disetujui. Silakan kirim paket Anda',
                'body' => $isDropOff
                    ? 'Antar barang ke alamat di bawah, lalu isi formulir pengiriman dengan "Antar langsung" sebagai kurir.'
                    : 'Kirim paket ke alamat di bawah, lalu isi nama kurir dan nomor resi supaya petugas bisa memantau kedatangannya.',
            ],
            $shipping === 'in_transit' || ($submission === 'approved' && filled($donation->tracking_number) && $shipping !== 'received_at_hub' && $shipping !== 'inspected') => [
                'tone' => 'blue',
                'title' => 'Paket dalam perjalanan ke hub',
                'body' => 'Petugas akan mengonfirmasi saat paket diterima. Tidak ada yang perlu Anda lakukan.',
            ],
            $shipping === 'received_at_hub' => [
                'tone' => 'blue',
                'title' => 'Paket sudah diterima di hub',
                'body' => 'Barang sedang menunggu pemeriksaan fisik oleh petugas.',
            ],
            $shipping === 'inspected' => [
                'tone' => 'emerald',
                'title' => 'Pemeriksaan selesai',
                'body' => 'Hasil pemeriksaan tiap barang terlihat di bawah. Barang yang lolos akan disalurkan ke yayasan.',
            ],
            default => null,
        };

        $toneClasses = [
            'blue' => 'bg-blue-50 border-blue-200 text-blue-950',
            'amber' => 'bg-amber-50 border-amber-200 text-amber-950',
            'rose' => 'bg-rose-50 border-rose-200 text-rose-950',
            'emerald' => 'bg-emerald-50 border-emerald-200 text-emerald-950',
        ];

        $currentIndex = collect($stages)->search(fn ($stage) => ! $stage['done']);
        $doneCount = collect($stages)->where('done', true)->count();
        $totalStages = count($stages);
    @endphp

    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
        <a href="{{ route('donor.donations.index') }}" class="gd-btn-text -ml-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Semua donasi
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 space-y-6">
            <div class="gd-card space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div x-data="{ copied: false }">
                        <p class="text-xs text-slate-500">Kode referensi</p>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="font-mono text-xl sm:text-2xl font-semibold text-slate-900 tracking-wider">{{ $donation->reference_code }}</p>
                            <button
                                type="button"
                                class="gd-btn-text px-2 py-1 text-xs"
                                @click="navigator.clipboard?.writeText(@js($donation->reference_code)); copied = true; setTimeout(() => copied = false, 1800)"
                                :aria-label="copied ? 'Kode tersalin' : 'Salin kode referensi'"
                            >
                                <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-status-badge :status="$donation->submission_status" />
                    <x-status-badge :status="$donation->shipping_status" />
                </div>
            </div>

            @if($nextStep)
                <div class="rounded-2xl border p-5 space-y-2 {{ $toneClasses[$nextStep['tone']] }}" role="status">
                    <p class="text-xs font-medium opacity-70">Langkah berikutnya</p>
                    <h2 class="text-base font-semibold">{{ $nextStep['title'] }}</h2>
                    <p class="text-sm leading-relaxed opacity-90">{{ $nextStep['body'] }}</p>
                    @isset($nextStep['action'])
                        <div class="pt-1">
                            <a href="{{ $nextStep['action']['url'] }}" class="gd-btn-outline">{{ $nextStep['action']['label'] }}</a>
                        </div>
                    @endisset
                </div>
            @endif

            @if($donation->review_notes)
                <div class="gd-card space-y-1.5">
                    <h2 class="text-sm font-medium text-slate-900">Catatan admin</h2>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $donation->review_notes }}</p>
                </div>
            @endif

            @can('submitTracking', $donation)
                <div class="gd-card space-y-4" id="pengiriman">
                    <h2 class="text-base font-medium text-slate-900">{{ $isDropOff ? 'Antar ke titik drop-off' : 'Kirim ke Donation Hub' }}</h2>
                    @if($donation->warehouse)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm space-y-1">
                            <p class="font-medium text-slate-900">{{ $donation->warehouse->name }}</p>
                            <p class="text-slate-600">{{ $donation->warehouse->address }}, {{ $donation->warehouse->city }}</p>
                            <p class="text-slate-500 text-xs pt-1.5">Tulis kode <span class="text-slate-900 font-semibold font-mono">{{ $donation->reference_code }}</span> di luar paket.</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('donor.donations.tracking', $donation) }}" class="space-y-3" x-data="{ sending: false }" @submit="sending = true">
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
                        <button type="submit" class="gd-btn-primary w-full" :disabled="sending">
                            <span x-text="sending ? 'Menyimpan...' : '{{ $donation->tracking_number ? 'Perbarui data pengiriman' : 'Simpan data pengiriman' }}'">{{ $donation->tracking_number ? 'Perbarui data pengiriman' : 'Simpan data pengiriman' }}</span>
                        </button>
                    </form>
                </div>
            @endcan

            <div class="gd-card space-y-3">
                <h2 class="text-base font-medium text-slate-900">Barang yang didaftarkan</h2>
                @foreach($donation->items as $item)
                    <div class="gd-panel space-y-2 text-sm">
                        <div class="flex justify-between items-start gap-2">
                            <span class="font-medium text-slate-900">{{ $item->name }}</span>
                            <x-status-badge :status="$item->inspection_status" />
                        </div>
                        @if($item->description)
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $item->description }}</p>
                        @endif
                        <p class="text-xs text-slate-500">
                            Diajukan <span class="font-medium text-slate-900">{{ $item->quantity_declared }} {{ $item->unit }}</span>
                            @if($item->quantity_actual !== null)
                                <span class="mx-1 text-slate-300">|</span> Lolos pemeriksaan <span class="font-medium text-emerald-700">{{ $item->quantity_actual }} {{ $item->unit }}</span>
                            @endif
                        </p>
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

        <div class="lg:col-span-7 gd-card space-y-5 self-start">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-medium text-slate-900">Perjalanan donasi</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Setiap perpindahan tercatat dari pendaftaran hingga diterima penerima.</p>
                </div>
                <p class="text-sm text-slate-600"><span class="font-semibold text-slate-900">{{ $doneCount }}</span> dari {{ $totalStages }} tahap</p>
            </div>

            <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $totalStages }}" aria-valuenow="{{ $doneCount }}" aria-label="Progres donasi">
                <div class="h-full rounded-full bg-emerald-600" style="width: {{ $totalStages ? round($doneCount / $totalStages * 100) : 0 }}%"></div>
            </div>

            <ol class="relative">
                @foreach($stages as $index => $stage)
                    @php
                        $isCurrent = $currentIndex === $index;
                        $isLast = $loop->last;
                    @endphp
                    <li class="relative flex gap-4 {{ $isLast ? '' : 'pb-5' }}" @if($isCurrent) aria-current="step" @endif>
                        @unless($isLast)
                            <span class="absolute left-[13px] top-7 bottom-0 w-px {{ $stage['done'] ? 'bg-emerald-300' : 'bg-slate-200' }}" aria-hidden="true"></span>
                        @endunless
                        <span class="relative z-10 w-7 h-7 rounded-full shrink-0 inline-flex items-center justify-center text-[11px] font-semibold
                            {{ $stage['done'] ? 'bg-emerald-600 text-white' : ($isCurrent ? 'bg-white text-blue-700 ring-2 ring-blue-600' : 'bg-slate-100 text-slate-400') }}">
                            @if($stage['done'])
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                <span class="sr-only">Selesai:</span>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </span>
                        <div class="min-w-0 pt-0.5 {{ $isCurrent ? 'rounded-xl bg-blue-50/70 border border-blue-200 px-3.5 py-2.5 -mt-1.5 flex-1' : '' }}">
                            <p class="text-sm {{ $stage['done'] || $isCurrent ? 'font-medium text-slate-900' : 'text-slate-500' }}">
                                {{ $stage['label'] }}
                                @if($isCurrent)
                                    <span class="ml-1.5 text-[11px] font-medium text-blue-700 bg-white border border-blue-200 rounded-full px-2 py-0.5 align-middle">Saat ini</span>
                                @endif
                            </p>
                            @if(!empty($stage['detail']))
                                <p class="text-xs {{ $stage['done'] || $isCurrent ? 'text-slate-600' : 'text-slate-400' }} mt-0.5">{{ $stage['detail'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
@endsection
