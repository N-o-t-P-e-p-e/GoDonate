@extends('layouts.dashboard')

@section('title', 'Donasikan Barang — GoDonate')
@section('page_title', 'Donasikan Barang')

@section('content')
    @php
        $conditionHints = [
            'new' => ['hint' => 'Belum pernah dipakai, masih tersegel/baru', 'dot' => 'bg-emerald-500'],
            'like_new' => ['hint' => 'Pernah dipakai sebentar, mulus tanpa cacat', 'dot' => 'bg-blue-500'],
            'good' => ['hint' => 'Ada bekas pakai wajar, berfungsi normal', 'dot' => 'bg-sky-500'],
            'fair' => ['hint' => 'Ada cacat kecil, tetap layak & berfungsi', 'dot' => 'bg-amber-500'],
        ];

        $methodHints = [
            'ship_to_hub' => 'Kirim lewat ekspedisi setelah pengajuan disetujui.',
            'drop_off' => 'Antar langsung ke titik drop-off mitra terdekat.',
            'scheduled_pickup' => 'Khusus barang berukuran besar atau jumlah banyak.',
        ];

        $categoryIcons = [
            'education' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'clothing' => 'M6.5 4.5L9 3h6l2.5 1.5L21 8l-2.5 3.5L17 10.5V20H7v-9.5l-1.5 1L3 8l3.5-3.5z',
            'health' => 'M4.5 12.75l6 6 9-13.5M12 4.5v15m7.5-7.5h-15',
            'electronics' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'household' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            'infrastructure' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ];

        $step1Fields = ['category_id', 'event_id', 'item_name', 'description', 'brand_model', 'quantity_declared', 'unit', 'condition', 'weight', 'dimensions'];
        $step2Fields = ['shipping_method', 'warehouse_id', 'donor_city', 'donor_province', 'shipping_notes', 'photos'];
        $hasErrorIn = fn (array $fields) => collect($errors->keys())->contains(
            fn ($key) => in_array(\Illuminate\Support\Str::before($key, '.'), $fields, true)
        );
        $initialStep = $hasErrorIn($step1Fields) ? 1 : ($hasErrorIn($step2Fields) ? 2 : 1);
        $hasOptionalErrors = $errors->hasAny(['brand_model', 'weight', 'dimensions']);

        $formConfig = [
            'started' => $errors->any(),
            'step' => $initialStep,
            'maxStep' => $errors->any() ? 3 : 1,
            'categoryId' => (string) old('category_id', $selectedEvent?->category_id ?? $categories->first()?->id),
            'eventId' => (string) old('event_id', $selectedEvent?->id ?? ''),
            'itemName' => (string) old('item_name', ''),
            'description' => (string) old('description', ''),
            'quantity' => (int) old('quantity_declared', 1),
            'unit' => (string) old('unit', 'pcs'),
            'condition' => (string) old('condition', 'good'),
            'shippingMethod' => (string) old('shipping_method', 'ship_to_hub'),
            'warehouseId' => (string) old('warehouse_id', ''),
            'donorCity' => (string) old('donor_city', auth()->user()->profile?->city ?? ''),
            'donorProvince' => (string) old('donor_province', auth()->user()->profile?->province ?? ''),
            'events' => $events->map(fn ($e) => [
                'id' => (string) $e->id,
                'title' => $e->title,
                'category_id' => (string) $e->category_id,
                'foundation' => $e->foundation?->name,
                'province' => $e->location?->province,
            ])->values(),
            'categories' => $categories->mapWithKeys(fn ($c) => [(string) $c->id => $c->name]),
            'warehouses' => $warehouses->map(fn ($w) => [
                'id' => (string) $w->id,
                'name' => $w->name,
                'city' => $w->city,
                'address' => $w->address,
                'type' => $w->type,
            ])->values(),
            'conditions' => collect(\App\Enums\ItemCondition::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]),
            'methods' => collect(\App\Enums\ShippingMethod::cases())->mapWithKeys(fn ($m) => [$m->value => $m->label()]),
        ];
    @endphp

    <script>
        window.donationForm = function (config) {
            return {
                ...config,
                storedFiles: [],
                photos: [],
                photoError: '',
                dragging: false,
                showAllPrograms: false,
                submitting: false,

                get matchedEvents() {
                    return this.events.filter(e => e.category_id === this.categoryId).slice(0, 3);
                },
                get otherEvents() {
                    const matchedIds = new Set(this.matchedEvents.map(e => e.id));
                    return this.events.filter(e => !matchedIds.has(e.id));
                },
                get visibleOtherEvents() {
                    return this.showAllPrograms ? this.otherEvents : [];
                },
                get selectedEvent() {
                    return this.events.find(e => e.id === this.eventId) || null;
                },
                get availableWarehouses() {
                    const wantedType = this.shippingMethod === 'drop_off' ? 'drop_off' : 'hub';
                    const filtered = this.warehouses.filter(w => w.type === wantedType);
                    return filtered.length ? filtered : this.warehouses;
                },
                get selectedWarehouse() {
                    return this.warehouses.find(w => w.id === this.warehouseId) || null;
                },
                get progressPercent() {
                    return this.step === 1 ? 34 : (this.step === 2 ? 68 : 100);
                },

                init() {
                    this.syncWarehouse();
                    this.$watch('shippingMethod', () => this.syncWarehouse());
                },
                syncWarehouse() {
                    const options = this.availableWarehouses;
                    if (!options.some(w => w.id === this.warehouseId)) {
                        this.warehouseId = options.length ? options[0].id : '';
                    }
                },
                adjustQuantity(delta) {
                    const current = parseInt(this.quantity, 10) || 1;
                    this.quantity = Math.max(1, Math.min(100000, current + delta));
                },

                startForm() {
                    this.started = true;
                    this.scrollToForm();
                },
                goTo(target) {
                    if (target <= this.maxStep) {
                        this.step = target;
                        this.scrollToForm();
                    }
                },
                next() {
                    const panel = this.$refs['step' + this.step];
                    const fields = panel.querySelectorAll('input, select, textarea');
                    for (const field of fields) {
                        if (!field.checkValidity()) {
                            const details = field.closest('details');
                            if (details) details.open = true;
                            field.reportValidity();
                            return;
                        }
                    }
                    if (this.step === 2 && this.photoError) {
                        this.$refs.photoInput.focus();
                        return;
                    }
                    this.step++;
                    this.maxStep = Math.max(this.maxStep, this.step);
                    this.scrollToForm();
                },
                back() {
                    this.step = Math.max(1, this.step - 1);
                    this.scrollToForm();
                },
                scrollToForm() {
                    this.$nextTick(() => {
                        this.$refs.formTop.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        const heading = this.$refs['step' + this.step]?.querySelector('h2');
                        heading?.focus({ preventScroll: true });
                    });
                },

                handleDrop(event) {
                    this.dragging = false;
                    const dropped = Array.from(event.dataTransfer?.files || []).filter(f => f.type.startsWith('image/'));
                    if (!dropped.length) return;
                    this.addFiles(dropped);
                },
                handlePhotos(event) {
                    const files = Array.from(event.target.files || []);
                    event.target.value = '';
                    if (!files.length) return;
                    this.addFiles(files);
                },
                addFiles(newFiles) {
                    this.photoError = '';
                    const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                    const invalidType = newFiles.some(f => !validTypes.includes(f.type));
                    if (invalidType) {
                        this.photoError = 'Hanya format JPG, PNG, atau WEBP yang didukung.';
                        return;
                    }
                    if (newFiles.some(f => f.size > 5 * 1024 * 1024)) {
                        this.photoError = 'Ada foto yang lebih dari 5 MB. Kecilkan ukurannya lalu coba lagi.';
                        return;
                    }
                    if (this.storedFiles.length + newFiles.length > 5) {
                        this.photoError = 'Maksimal 5 foto. Anda masih bisa menambah ' + Math.max(0, 5 - this.storedFiles.length) + ' foto lagi.';
                        return;
                    }
                    this.storedFiles = [...this.storedFiles, ...newFiles];
                    this.syncInputAndPreviews();
                },
                removePhoto(index) {
                    this.photoError = '';
                    this.storedFiles = this.storedFiles.filter((_, i) => i !== index);
                    this.syncInputAndPreviews();
                },
                syncInputAndPreviews() {
                    if (typeof DataTransfer !== 'undefined') {
                        const transfer = new DataTransfer();
                        this.storedFiles.forEach(file => transfer.items.add(file));
                        this.$refs.photoInput.files = transfer.files;
                    }
                    this.photos.forEach(p => URL.revokeObjectURL(p.url));
                    this.photos = this.storedFiles.map(file => ({
                        name: file.name,
                        sizeLabel: (file.size / 1024 / 1024).toFixed(1) + ' MB',
                        url: URL.createObjectURL(file),
                    }));
                },

                submit(event) {
                    if (this.submitting) {
                        event.preventDefault();
                        return;
                    }
                    for (const target of [1, 2]) {
                        const fields = this.$refs['step' + target].querySelectorAll('input, select, textarea');
                        const invalid = Array.from(fields).find(field => !field.checkValidity());
                        if (invalid) {
                            event.preventDefault();
                            this.step = target;
                            this.$nextTick(() => {
                                const details = invalid.closest('details');
                                if (details) details.open = true;
                                invalid.reportValidity();
                            });
                            return;
                        }
                    }
                    this.submitting = true;
                },
            };
        };
    </script>

    <div class="space-y-6" x-data="donationForm(@js($formConfig))" x-ref="formTop">
        {{-- Intro Screen: Minimal & Centered --}}
        <section
            x-show="!started"
            class="min-h-[calc(100vh-11rem)] flex items-center justify-center py-8"
            aria-labelledby="donation-intro-title"
        >
            <div class="w-full max-w-lg mx-auto text-center space-y-6">
                <div class="space-y-3.5">
                    <h2 id="donation-intro-title" class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-tight leading-snug">
                        Donasikan barang Anda hanya dalam 3 langkah!
                    </h2>
                    <!-- <p class="text-sm text-slate-500">
                        Isi detail barang, unggah foto &amp; cara penyerahan, lalu kirim untuk ditinjau.
                    </p> -->
                </div>

                @if($selectedEvent)
                    <p class="inline-flex items-center gap-1.5 text-xs text-blue-700 bg-blue-50 border border-blue-200/80 rounded-full px-3.5 py-1.5">
                        <span class="font-medium">Program:</span>
                        <span>{{ $selectedEvent->title }}</span>
                    </p>
                @endif

                <!-- <ol class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs font-medium text-slate-600">
                    <li class="inline-flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-slate-900 text-white text-[11px] inline-flex items-center justify-center">1</span>
                        <span>Detail barang</span>
                    </li>
                    <li class="inline-flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-slate-900 text-white text-[11px] inline-flex items-center justify-center">2</span>
                        <span>Foto &amp; pengiriman</span>
                    </li>
                    <li class="inline-flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-slate-900 text-white text-[11px] inline-flex items-center justify-center">3</span>
                        <span>Tinjau &amp; kirim</span>
                    </li>
                </ol> -->

                <div class="pt-1">
                    <button type="button" @click="startForm()" class="gd-btn-primary px-7 py-3 text-sm">
                        <span>Mulai Donasi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </div>
            </div>
        </section>

        {{-- Main 3-Step Wizard --}}
        <div x-cloak x-show="started" class="space-y-6">
        {{-- Top Visual Banner + Progress Stepper --}}
        <div class="gd-card p-5 sm:p-6 bg-gradient-to-r from-white via-white to-blue-50/60 space-y-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <!-- <div class="inline-flex items-center gap-2 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        <span>Tahap <span x-text="step">1</span> dari 3</span>
                    </div> -->
                    <h2 class="text-lg sm:text-xl font-semibold text-slate-900 tracking-tight pt-1">Kirim barang layak pakai untuk program terverifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Hanya butuh ±2 menit. Setiap perpindahan barang Anda dapat dilacak transparan hingga diterima masyarakat.</p>
                </div>

                {{-- Compact Stepper Pills --}}
                <nav aria-label="Langkah pengisian" class="shrink-0">
                    <ol class="flex items-center gap-1.5 text-xs">
                        @foreach([1 => 'Barang', 2 => 'Foto & pengiriman', 3 => 'Tinjau & kirim'] as $num => $label)
                            <li>
                                <button
                                    type="button"
                                    @click="goTo({{ $num }})"
                                    :disabled="{{ $num }} > maxStep"
                                    :aria-current="step === {{ $num }} ? 'step' : null"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-xl font-medium transition-all disabled:cursor-not-allowed"
                                    :class="step === {{ $num }}
                                        ? 'bg-slate-900 text-white shadow-sm'
                                        : ({{ $num }} <= maxStep ? 'bg-white text-slate-700 border border-slate-200 hover:border-slate-300 cursor-pointer' : 'bg-slate-100/80 text-slate-400')"
                                >
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] font-semibold shrink-0"
                                        :class="step === {{ $num }} ? 'bg-white text-slate-900' : ({{ $num }} < step ? 'bg-emerald-600 text-white' : 'bg-slate-200/80 text-slate-500')"
                                    >
                                        <span x-show="!({{ $num }} < step)">{{ $num }}</span>
                                        <svg x-cloak x-show="{{ $num }} < step" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span class="hidden sm:inline">{{ $label }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            </div>

            {{-- Progress Bar --}}
            <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden" role="progressbar" :aria-valuenow="progressPercent" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-blue-600 transition-all duration-300" :style="'width: ' + progressPercent + '%'"></div>
            </div>
        </div>

        {{-- Main 2-Column Workspace: Interactive Form (8) + Sticky Live Preview (4) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <form
                method="POST"
                action="{{ route('donor.donations.store') }}"
                enctype="multipart/form-data"
                class="lg:col-span-8 gd-card p-5 sm:p-7"
                @submit="submit($event)"
                novalidate
            >
                @csrf

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                        Ada {{ $errors->count() }} isian yang perlu diperbaiki. Kolom yang bermasalah ditandai merah.
                        @if($errors->has('photos') || $errors->has('photos.*') || old('item_name'))
                            <span class="block text-xs text-rose-800 mt-1">Foto perlu dipilih ulang karena browser tidak menyimpannya setelah form dimuat ulang.</span>
                        @endif
                    </div>
                @endif

                {{-- STEP 1: Barang --}}
                <section x-ref="step1" x-show="step === 1" class="space-y-8" aria-labelledby="step1-title">
                    <div class="pb-4 border-b border-slate-100">
                        <h2 id="step1-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Barang apa yang ingin Anda donasikan?</h2>
                        <p class="text-sm text-slate-500 mt-1">Pilih kategori dan ceritakan kondisi sebenarnya agar pemeriksaan di hub berjalan cepat.</p>
                    </div>

                    {{-- KELOMPOK 1: Kategori & Tujuan Penyaluran --}}
                    <div class="space-y-6">
                        <fieldset>
                            <legend class="gd-label mb-2.5">Kategori barang</legend>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @foreach($categories as $cat)
                                    @php
                                        $iconPath = $categoryIcons[$cat->slug] ?? 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4';
                                    @endphp
                                    <label class="gd-choice p-3.5 flex items-center gap-3">
                                        <input type="radio" name="category_id" value="{{ $cat->id }}" x-model="categoryId" required class="sr-only">
                                        <span
                                            class="w-9 h-9 rounded-xl inline-flex items-center justify-center shrink-0 transition-colors"
                                            :class="categoryId === '{{ $cat->id }}' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'"
                                            aria-hidden="true"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconPath }}"/></svg>
                                        </span>
                                        <span class="text-xs sm:text-[13px] font-medium text-slate-900 leading-snug">{{ $cat->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('category_id') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </fieldset>

                        {{-- Unified Card-Based Program Selector (no redundant dropdown) --}}
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="gd-label mb-0">Salurkan ke program <span class="gd-optional">(opsional)</span></span>
                                    <p class="text-xs text-slate-500 mt-0.5">Pilih program spesifik atau serahkan ke Admin Hub untuk kebutuhan paling mendesak.</p>
                                </div>
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="otherEvents.length > 0"
                                    @click="showAllPrograms = !showAllPrograms"
                                    class="text-xs font-medium text-blue-600 hover:text-blue-700 cursor-pointer shrink-0"
                                    x-text="showAllPrograms ? 'Sembunyikan program lain' : 'Lihat ' + otherEvents.length + ' program lainnya'"
                                ></button>
                            </div>

                            <input type="hidden" name="event_id" :value="eventId">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                {{-- Default Option: Pool Urgent --}}
                                <button
                                    type="button"
                                    @click="eventId = ''"
                                    class="text-left rounded-xl border p-3.5 transition-all cursor-pointer flex items-start justify-between gap-3"
                                    :class="eventId === ''
                                        ? 'border-blue-600 bg-blue-50/70 ring-1 ring-blue-600'
                                        : 'border-slate-200 bg-white hover:border-slate-300'"
                                    :aria-pressed="(eventId === '').toString()"
                                >
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs sm:text-[13px] font-semibold text-slate-900">Kebutuhan Paling Mendesak</span>
                                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Disarankan</span>
                                        </div>
                                        <p class="text-xs text-slate-500 leading-relaxed">Admin Hub memilihkan program terverifikasi yang paling membutuhkan.</p>
                                    </div>
                                    <span
                                        class="w-5 h-5 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5 border transition-colors"
                                        :class="eventId === '' ? 'bg-blue-600 border-blue-600 text-white' : 'border-slate-300 bg-white'"
                                        aria-hidden="true"
                                    >
                                        <svg x-show="eventId === ''" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </button>

                                {{-- Matched Category Programs --}}
                                <template x-for="ev in matchedEvents" :key="ev.id">
                                    <button
                                        type="button"
                                        @click="eventId = (eventId === ev.id ? '' : ev.id)"
                                        class="text-left rounded-xl border p-3.5 transition-all cursor-pointer flex items-start justify-between gap-3"
                                        :class="eventId === ev.id
                                            ? 'border-blue-600 bg-blue-50/70 ring-1 ring-blue-600'
                                            : 'border-slate-200 bg-white hover:border-slate-300'"
                                        :aria-pressed="(eventId === ev.id).toString()"
                                    >
                                        <div class="min-w-0 space-y-1">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-[10px] font-medium px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-700">Cocok kategori</span>
                                            </div>
                                            <p class="text-xs sm:text-[13px] font-semibold text-slate-900 leading-snug line-clamp-2" x-text="ev.title"></p>
                                            <p class="text-xs text-slate-500 truncate" x-text="[ev.foundation, ev.province].filter(Boolean).join(' · ')"></p>
                                        </div>
                                        <span
                                            class="w-5 h-5 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5 border transition-colors"
                                            :class="eventId === ev.id ? 'bg-blue-600 border-blue-600 text-white' : 'border-slate-300 bg-white'"
                                            aria-hidden="true"
                                        >
                                            <svg x-show="eventId === ev.id" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                    </button>
                                </template>

                                {{-- Other Programs (Expanded on Demand) --}}
                                <template x-for="ev in visibleOtherEvents" :key="ev.id">
                                    <button
                                        type="button"
                                        @click="eventId = (eventId === ev.id ? '' : ev.id)"
                                        class="text-left rounded-xl border p-3.5 transition-all cursor-pointer flex items-start justify-between gap-3"
                                        :class="eventId === ev.id
                                            ? 'border-blue-600 bg-blue-50/70 ring-1 ring-blue-600'
                                            : 'border-slate-200 bg-white hover:border-slate-300'"
                                        :aria-pressed="(eventId === ev.id).toString()"
                                    >
                                        <div class="min-w-0 space-y-1">
                                            <p class="text-xs sm:text-[13px] font-semibold text-slate-900 leading-snug line-clamp-2" x-text="ev.title"></p>
                                            <p class="text-xs text-slate-500 truncate" x-text="[ev.foundation, ev.province].filter(Boolean).join(' · ')"></p>
                                        </div>
                                        <span
                                            class="w-5 h-5 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5 border transition-colors"
                                            :class="eventId === ev.id ? 'bg-blue-600 border-blue-600 text-white' : 'border-slate-300 bg-white'"
                                            aria-hidden="true"
                                        >
                                            <svg x-show="eventId === ev.id" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                            @error('event_id') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- KELOMPOK 2: Identitas & Jumlah Barang --}}
                    <div class="pt-7 border-t border-slate-100 space-y-5">
                        <div>
                            <label for="item_name" class="gd-label">Nama barang</label>
                            <input id="item_name" type="text" name="item_name" x-model="itemName" required maxlength="255" class="gd-input" placeholder="Contoh: Paket Buku Pelajaran SD Kelas 4–6" @error('item_name') aria-invalid="true" @enderror>
                            @error('item_name') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quantity_declared" class="gd-label">Jumlah barang</label>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="adjustQuantity(-1)" class="w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold cursor-pointer shrink-0" aria-label="Kurangi jumlah">−</button>
                                    <input id="quantity_declared" type="number" inputmode="numeric" name="quantity_declared" x-model.number="quantity" min="1" max="100000" required class="gd-input text-center font-medium" @error('quantity_declared') aria-invalid="true" @enderror>
                                    <button type="button" @click="adjustQuantity(1)" class="w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold cursor-pointer shrink-0" aria-label="Tambah jumlah">+</button>
                                </div>
                                @error('quantity_declared') <p class="gd-field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="unit" class="gd-label">Satuan</label>
                                <input id="unit" type="text" name="unit" x-model="unit" required maxlength="40" class="gd-input" placeholder="pcs" @error('unit') aria-invalid="true" @enderror>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    @foreach(['pcs', 'paket', 'dus', 'set', 'kg'] as $quickUnit)
                                        <button
                                            type="button"
                                            @click="unit = '{{ $quickUnit }}'"
                                            class="text-[11px] px-2.5 py-1 rounded-full border transition-colors cursor-pointer"
                                            :class="unit === '{{ $quickUnit }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                                        >{{ $quickUnit }}</button>
                                    @endforeach
                                </div>
                                @error('unit') <p class="gd-field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- KELOMPOK 3: Kondisi & Deskripsi --}}
                    <div class="pt-7 border-t border-slate-100 space-y-5">
                        <fieldset>
                            <legend class="gd-label mb-2">Kondisi barang</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach(\App\Enums\ItemCondition::cases() as $cond)
                                    @php $meta = $conditionHints[$cond->value] ?? ['hint' => '', 'dot' => 'bg-slate-400']; @endphp
                                    <label class="gd-choice py-3.5 px-4 flex items-start gap-3">
                                        <input type="radio" name="condition" value="{{ $cond->value }}" x-model="condition" required class="sr-only">
                                        <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $meta['dot'] }}" aria-hidden="true"></span>
                                        <span>
                                            <span class="block text-sm font-medium text-slate-900">{{ $cond->label() }}</span>
                                            <span class="block text-xs text-slate-500 mt-0.5">{{ $meta['hint'] }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('condition') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </fieldset>

                        <div>
                            <label for="description" class="gd-label">Deskripsi singkat</label>
                            <textarea id="description" name="description" x-model="description" rows="3" required maxlength="2000" class="gd-input" placeholder="Ceritakan isi paket, kelengkapan, dan catatan kondisi. Contoh: 20 buku pelajaran lengkap, sampul rapi." @error('description') aria-invalid="true" @enderror></textarea>
                            @error('description') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>

                        <details class="group rounded-xl border border-slate-200 px-4 py-3 bg-slate-50/50" @if($hasOptionalErrors) open @endif>
                            <summary class="cursor-pointer list-none flex items-center justify-between text-xs sm:text-sm font-medium text-slate-700">
                                <span>Detail tambahan: merek, berat &amp; dimensi <span class="font-normal text-slate-400">(opsional)</span></span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </summary>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                                <div>
                                    <label for="brand_model" class="gd-label">Merek / model</label>
                                    <input id="brand_model" type="text" name="brand_model" value="{{ old('brand_model') }}" maxlength="255" class="gd-input" @error('brand_model') aria-invalid="true" @enderror>
                                    @error('brand_model') <p class="gd-field-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="weight" class="gd-label">Berat (kg)</label>
                                    <input id="weight" type="number" inputmode="decimal" step="0.1" min="0" max="10000" name="weight" value="{{ old('weight') }}" class="gd-input" @error('weight') aria-invalid="true" @enderror>
                                    @error('weight') <p class="gd-field-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="dimensions" class="gd-label">Dimensi</label>
                                    <input id="dimensions" type="text" name="dimensions" value="{{ old('dimensions') }}" maxlength="100" class="gd-input" placeholder="40 x 30 x 25 cm" @error('dimensions') aria-invalid="true" @enderror>
                                    @error('dimensions') <p class="gd-field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </details>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="button" @click="next()" class="gd-btn-primary px-6">
                            <span>Lanjut ke Foto &amp; Pengiriman</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </section>

                {{-- STEP 2: Foto & pengiriman --}}
                <section x-ref="step2" x-cloak x-show="step === 2" class="space-y-8" aria-labelledby="step2-title">
                    <div class="pb-4 border-b border-slate-100">
                        <h2 id="step2-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Foto dan cara penyerahan</h2>
                        <p class="text-sm text-slate-500 mt-1">Unggah foto kondisi barang dan pilih cara penyerahan yang paling nyaman untuk Anda.</p>
                    </div>

                    {{-- Drag & Drop Photo Zone (Empty) / Compact Grid with + Add Tile (When Photos Exist) --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="gd-label mb-0">Foto barang <span class="gd-optional">(opsional, maks. 5 foto)</span></span>
                            <span x-show="photos.length > 0" class="text-xs font-medium text-blue-700" x-text="photos.length + ' / 5 foto dipilih'"></span>
                        </div>

                        {{-- Hidden real form input synced via DataTransfer --}}
                        <input x-ref="photoInput" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1">
                        {{-- Picker input that appends newly selected photos --}}
                        <input id="photos" x-ref="photoPicker" type="file" multiple accept="image/jpeg,image/png,image/webp" class="peer sr-only" @change="handlePhotos($event)">

                        {{-- Empty state: full drag-and-drop area --}}
                        <label
                            x-show="photos.length === 0"
                            for="photos"
                            @dragover.prevent="dragging = true"
                            @dragleave.prevent="dragging = false"
                            @drop.prevent="handleDrop($event)"
                            class="flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed px-5 py-8 text-center cursor-pointer transition-all peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-500"
                            :class="photoError
                                ? 'border-rose-300 bg-rose-50/60'
                                : (dragging ? 'border-blue-500 bg-blue-50/80 scale-[1.01]' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400 hover:bg-blue-50/40')"
                        >
                            <span class="w-11 h-11 rounded-2xl bg-white border border-slate-200 shadow-xs inline-flex items-center justify-center text-blue-600" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="text-sm font-medium text-slate-800">Klik untuk pilih foto atau seret ke sini</span>
                            <span class="text-xs text-slate-500">Format JPG, PNG, WEBP · Maksimal 5 MB per foto</span>
                        </label>

                        {{-- Populated state: thumbnail grid + "+" drag-and-drop tile on the right --}}
                        <ul
                            x-cloak
                            x-show="photos.length > 0"
                            @dragover.prevent="dragging = true"
                            @dragleave.prevent="dragging = false"
                            @drop.prevent="handleDrop($event)"
                            class="grid grid-cols-3 sm:grid-cols-5 gap-2.5"
                        >
                            <template x-for="(photo, index) in photos" :key="photo.url">
                                <li class="group relative aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-50 shadow-xs">
                                    <img :src="photo.url" :alt="photo.name" class="w-full h-full object-cover">
                                    <button
                                        type="button"
                                        @click="removePhoto(index)"
                                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-white/95 border border-slate-200 text-slate-700 inline-flex items-center justify-center hover:bg-rose-50 hover:text-rose-600 cursor-pointer shadow-xs"
                                        :aria-label="'Hapus foto ' + photo.name"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </li>
                            </template>

                            <li x-show="photos.length < 5" class="aspect-square">
                                <label
                                    for="photos"
                                    class="w-full h-full rounded-xl border-2 border-dashed flex flex-col items-center justify-center gap-1 cursor-pointer transition-all text-center px-2"
                                    :class="dragging
                                        ? 'border-blue-500 bg-blue-50/80 text-blue-700 scale-[1.02]'
                                        : 'border-slate-300 bg-slate-50/60 text-slate-500 hover:border-blue-400 hover:bg-blue-50/40 hover:text-blue-600'"
                                    title="Tambah foto (klik atau seret foto ke sini)"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span class="text-[11px] font-medium leading-tight">Tambah</span>
                                </label>
                            </li>
                        </ul>

                        <!-- <p x-cloak x-show="photos.length > 0 && photos.length < 5" class="gd-hint">Klik tombol + atau seret foto baru ke kotak di atas untuk menambah (maks. 5 foto, 5 MB/foto).</p> -->
                        <p x-cloak x-show="photoError" x-text="photoError" class="gd-field-error" role="alert"></p>
                        @error('photos') <p class="gd-field-error">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- KELOMPOK 2: Metode Penyerahan & Lokasi Asal --}}
                    <div class="pt-7 border-t border-slate-100 space-y-6">
                        <fieldset>
                            <legend class="gd-label mb-2">Cara menyerahkan barang</legend>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(\App\Enums\ShippingMethod::cases() as $method)
                                @php
                                    $mIcon = match ($method->value) {
                                        'drop_off' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                                        'scheduled_pickup' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                                        default => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
                                    };
                                @endphp
                                <label class="gd-choice p-4 space-y-2">
                                    <input type="radio" name="shipping_method" value="{{ $method->value }}" x-model="shippingMethod" required class="sr-only">
                                    <span
                                        class="w-9 h-9 rounded-xl inline-flex items-center justify-center transition-colors"
                                        :class="shippingMethod === '{{ $method->value }}' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'"
                                        aria-hidden="true"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $mIcon }}"/></svg>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-medium text-slate-900">{{ $method->label() }}</span>
                                        <span class="block text-xs text-slate-500 mt-1 leading-relaxed">{{ $methodHints[$method->value] ?? '' }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('shipping_method') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </fieldset>

                    <div x-show="warehouses.length > 0" class="space-y-2">
                        <label for="warehouse_id" class="gd-label" x-text="shippingMethod === 'drop_off' ? 'Titik drop-off tujuan' : 'Donation Hub tujuan'"></label>
                        <select id="warehouse_id" name="warehouse_id" x-model="warehouseId" class="gd-input" @error('warehouse_id') aria-invalid="true" @enderror>
                            <template x-for="wh in availableWarehouses" :key="wh.id">
                                <option :value="wh.id" x-text="wh.name + ' (' + wh.city + ')'" :selected="wh.id === warehouseId"></option>
                            </template>
                        </select>
                        <p x-show="selectedWarehouse && selectedWarehouse.address" class="text-xs text-slate-500 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span x-text="selectedWarehouse?.address + ', ' + selectedWarehouse?.city"></span>
                        </p>
                        @error('warehouse_id') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="donor_city" class="gd-label">Kota asal barang</label>
                            <input id="donor_city" type="text" name="donor_city" x-model="donorCity" required maxlength="120" autocomplete="address-level2" class="gd-input" placeholder="Contoh: Jakarta Selatan" @error('donor_city') aria-invalid="true" @enderror>
                            @error('donor_city') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="donor_province" class="gd-label">Provinsi</label>
                            <input id="donor_province" type="text" name="donor_province" x-model="donorProvince" required maxlength="120" autocomplete="address-level1" class="gd-input" placeholder="Contoh: DKI Jakarta" @error('donor_province') aria-invalid="true" @enderror>
                            @error('donor_province') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                        <div>
                            <label for="shipping_notes" class="gd-label">Catatan untuk petugas <span class="gd-optional">(opsional)</span></label>
                            <input id="shipping_notes" type="text" name="shipping_notes" value="{{ old('shipping_notes') }}" maxlength="1000" class="gd-input" placeholder="Contoh: dikemas dalam 2 kardus terpisah" @error('shipping_notes') aria-invalid="true" @enderror>
                            @error('shipping_notes') <p class="gd-field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 pt-2">
                        <button type="button" @click="back()" class="gd-btn-outline">Kembali</button>
                        <button type="button" @click="next()" class="gd-btn-primary px-6">
                            <span>Tinjau donasi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </section>

                {{-- STEP 3: Tinjau --}}
                <section x-ref="step3" x-cloak x-show="step === 3" class="space-y-6" aria-labelledby="step3-title">
                    <div class="pb-3 border-b border-slate-100">
                        <h2 id="step3-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Periksa sebelum mengirim</h2>
                        <p class="text-sm text-slate-500 mt-1">Pastikan semua detail sudah benar. Anda masih bisa kembali untuk mengubah.</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
                        <div class="p-4 sm:p-5 bg-white">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <h3 class="text-sm font-semibold text-slate-900">1. Detail Barang</h3>
                                <button type="button" @click="goTo(1)" class="text-xs font-medium text-blue-600 hover:text-blue-700 cursor-pointer">Ubah</button>
                            </div>
                            <dl class="grid grid-cols-1 sm:grid-cols-[140px_1fr] gap-x-4 gap-y-2 text-sm">
                                <dt class="text-slate-500">Nama barang</dt>
                                <dd class="font-medium text-slate-900 break-words" x-text="itemName || '-'"></dd>
                                <dt class="text-slate-500">Kategori</dt>
                                <dd class="text-slate-900" x-text="categories[categoryId] || '-'"></dd>
                                <dt class="text-slate-500">Jumlah</dt>
                                <dd class="text-slate-900" x-text="quantity + ' ' + unit"></dd>
                                <dt class="text-slate-500">Kondisi</dt>
                                <dd class="text-slate-900" x-text="conditions[condition] || condition"></dd>
                                <dt class="text-slate-500">Disalurkan ke</dt>
                                <dd class="text-slate-900" x-text="selectedEvent ? selectedEvent.title : 'Kebutuhan paling mendesak (dipilih admin)'"></dd>
                            </dl>
                        </div>
                        <div class="p-4 sm:p-5 bg-white">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <h3 class="text-sm font-semibold text-slate-900">2. Foto &amp; Pengiriman</h3>
                                <button type="button" @click="goTo(2)" class="text-xs font-medium text-blue-600 hover:text-blue-700 cursor-pointer">Ubah</button>
                            </div>
                            <dl class="grid grid-cols-1 sm:grid-cols-[140px_1fr] gap-x-4 gap-y-2 text-sm">
                                <dt class="text-slate-500">Cara penyerahan</dt>
                                <dd class="text-slate-900" x-text="methods[shippingMethod] || shippingMethod"></dd>
                                <template x-if="selectedWarehouse">
                                    <dt class="text-slate-500">Tujuan</dt>
                                </template>
                                <template x-if="selectedWarehouse">
                                    <dd class="text-slate-900" x-text="selectedWarehouse.name + ', ' + selectedWarehouse.city"></dd>
                                </template>
                                <dt class="text-slate-500">Asal barang</dt>
                                <dd class="text-slate-900" x-text="[donorCity, donorProvince].filter(Boolean).join(', ') || '-'"></dd>
                                <dt class="text-slate-500">Foto</dt>
                                <dd class="text-slate-900" x-text="photos.length ? photos.length + ' foto terlampir' : 'Tanpa foto'"></dd>
                            </dl>
                            <div x-show="photos.length > 0" class="flex flex-wrap gap-2 mt-3">
                                <template x-for="photo in photos" :key="photo.url">
                                    <img :src="photo.url" :alt="photo.name" class="w-14 h-14 rounded-lg object-cover border border-slate-200">
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200/80 p-4 text-xs sm:text-sm text-emerald-950 leading-relaxed">
                        <p class="font-semibold">Apa yang terjadi setelah Anda klik Kirim?</p>
                        <p class="mt-1 opacity-90">Pengajuan Anda langsung ditinjau admin. Setelah disetujui, Anda akan menerima kode referensi untuk ditulis di luar paket dan bisa memasukkan nomor resi di halaman <span class="font-semibold">Lacak donasi</span>.</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 pt-2">
                        <button type="button" @click="back()" class="gd-btn-outline" :disabled="submitting">Kembali</button>
                        <button type="submit" class="gd-btn-primary px-6" :disabled="submitting">
                            <svg x-cloak x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            <span x-text="submitting ? 'Mengirim donasi...' : 'Kirim donasi'">Kirim donasi</span>
                        </button>
                    </div>
                </section>
            </form>

            {{-- Right Column: Sticky Live Preview Card + Quick Tips --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="gd-card p-0 overflow-hidden">
                    <div class="relative h-36 bg-slate-100 overflow-hidden">
                        <template x-if="photos.length > 0">
                            <img :src="photos[0].url" alt="Pratinjau foto barang" class="w-full h-full object-cover">
                        </template>
                        <template x-if="photos.length === 0">
                            <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80" alt="Ilustrasi donasi barang sosial" class="w-full h-full object-cover">
                        </template>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent"></div>
                        <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between gap-2 text-white">
                            <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-sm border border-white/25" x-text="categories[categoryId] || 'Kategori'"></span>
                            <span class="text-[11px] font-medium opacity-90" x-text="conditions[condition] || 'Baik'"></span>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Pratinjau Donasi Anda</p>
                            <h3 class="text-base font-semibold text-slate-900 mt-1 break-words" x-text="itemName || 'Nama barang akan muncul di sini'"></h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2" x-text="description || 'Isi deskripsi singkat agar petugas hub mudah memverifikasi barang Anda.'"></p>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                                <p class="text-slate-500">Jumlah</p>
                                <p class="font-semibold text-slate-900 mt-0.5" x-text="(quantity || 1) + ' ' + (unit || 'pcs')"></p>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                                <p class="text-slate-500">Penyerahan</p>
                                <p class="font-semibold text-slate-900 mt-0.5 truncate" x-text="methods[shippingMethod] || '-'"></p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-slate-500 shrink-0">Program</span>
                                <span class="font-medium text-slate-800 text-right" x-text="selectedEvent ? selectedEvent.title : 'Pool Kebutuhan Mendesak'"></span>
                            </div>
                            <div class="flex items-start justify-between gap-2" x-show="selectedWarehouse">
                                <span class="text-slate-500 shrink-0">Tujuan Hub</span>
                                <span class="font-medium text-slate-800 text-right" x-text="selectedWarehouse?.name"></span>
                            </div>
                            <div class="flex items-start justify-between gap-2" x-show="donorCity || donorProvince">
                                <span class="text-slate-500 shrink-0">Asal</span>
                                <span class="font-medium text-slate-800 text-right" x-text="[donorCity, donorProvince].filter(Boolean).join(', ')"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="gd-card p-5 space-y-3">
                    <h3 class="text-sm font-semibold text-slate-900">Tips agar cepat disetujui</h3>
                    <ul class="space-y-2.5 text-xs text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 inline-flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5">1</span>
                            <span>Pastikan barang bersih, lengkap, dan langsung layak digunakan penerima manfaat.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 inline-flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5">2</span>
                            <span>Lampirkan 1–2 foto dengan cahaya cukup agar verifikasi admin lebih cepat.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-700 inline-flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5">3</span>
                            <span>Kirim paket hanya setelah status pengajuan disetujui dan kode referensi terbit.</span>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
        </div>
    </div>
@endsection
