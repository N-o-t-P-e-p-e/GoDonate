@extends('layouts.dashboard')

@section('title', 'Donasikan Barang — GoDonate')
@section('page_title', 'Donasikan Barang')

@section('content')
    @php
        $conditionHints = [
            'new' => 'Belum pernah dipakai',
            'like_new' => 'Pernah dipakai sebentar, tanpa cacat',
            'good' => 'Ada bekas pakai, berfungsi normal',
            'fair' => 'Ada cacat kecil, masih berfungsi',
        ];

        $methodHints = [
            'ship_to_hub' => 'Kirim lewat ekspedisi setelah donasi disetujui.',
            'drop_off' => 'Antar langsung ke titik drop-off mitra.',
            'scheduled_pickup' => 'Khusus barang berukuran besar atau jumlah banyak.',
        ];

        $step1Fields = ['category_id', 'event_id', 'item_name', 'description', 'brand_model', 'quantity_declared', 'unit', 'condition', 'weight', 'dimensions'];
        $step2Fields = ['shipping_method', 'warehouse_id', 'donor_city', 'donor_province', 'shipping_notes', 'photos'];
        $hasErrorIn = fn (array $fields) => collect($errors->keys())->contains(
            fn ($key) => in_array(\Illuminate\Support\Str::before($key, '.'), $fields, true)
        );
        $initialStep = $hasErrorIn($step1Fields) ? 1 : ($hasErrorIn($step2Fields) ? 2 : 1);
        $hasOptionalErrors = $errors->hasAny(['brand_model', 'weight', 'dimensions']);

        $formConfig = [
            'step' => $initialStep,
            'maxStep' => $errors->any() ? 3 : 1,
            'categoryId' => (string) old('category_id', $selectedEvent?->category_id ?? $categories->first()?->id),
            'eventId' => (string) old('event_id', $selectedEvent?->id ?? ''),
            'itemName' => (string) old('item_name', ''),
            'description' => (string) old('description', ''),
            'quantity' => (string) old('quantity_declared', 1),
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
                photos: [],
                photoError: '',
                submitting: false,

                get matchedEvents() {
                    return this.events.filter(e => e.category_id === this.categoryId).slice(0, 3);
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

                handlePhotos(event) {
                    const files = Array.from(event.target.files || []);
                    this.photoError = '';
                    if (files.length > 5) {
                        this.photoError = 'Maksimal 5 foto. Pilih ulang foto Anda.';
                    } else if (files.some(f => f.size > 5 * 1024 * 1024)) {
                        this.photoError = 'Ada foto yang lebih dari 5 MB. Kecilkan ukurannya lalu pilih ulang.';
                    }
                    if (this.photoError) {
                        event.target.value = '';
                    }
                    this.renderPreviews();
                },
                removePhoto(index) {
                    const input = this.$refs.photoInput;
                    if (typeof DataTransfer === 'undefined') {
                        // Very old browsers cannot edit a FileList: clear and let the user pick again.
                        input.value = '';
                        this.renderPreviews();
                        return;
                    }
                    const transfer = new DataTransfer();
                    Array.from(input.files).forEach((file, i) => {
                        if (i !== index) transfer.items.add(file);
                    });
                    input.files = transfer.files;
                    this.renderPreviews();
                },
                renderPreviews() {
                    this.photos.forEach(p => URL.revokeObjectURL(p.url));
                    this.photos = Array.from(this.$refs.photoInput.files || []).map(file => ({
                        name: file.name,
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

    <div class="max-w-3xl mx-auto space-y-5" x-data="donationForm(@js($formConfig))" x-ref="formTop">
        {{-- Stepper --}}
        <nav aria-label="Langkah pengisian" class="gd-card p-2 sm:p-2.5">
            <ol class="grid grid-cols-3 gap-1.5 text-xs sm:text-sm">
                @foreach([1 => 'Barang', 2 => 'Foto & pengiriman', 3 => 'Tinjau & kirim'] as $num => $label)
                    <li>
                        <button
                            type="button"
                            @click="goTo({{ $num }})"
                            :disabled="{{ $num }} > maxStep"
                            :aria-current="step === {{ $num }} ? 'step' : null"
                            class="w-full flex items-center justify-center sm:justify-start gap-2 px-2 sm:px-3 py-2 rounded-lg font-medium transition-colors disabled:cursor-not-allowed"
                            :class="step === {{ $num }}
                                ? 'bg-slate-900 text-white'
                                : ({{ $num }} <= maxStep ? 'text-slate-700 hover:bg-slate-50 cursor-pointer' : 'text-slate-400')"
                        >
                            <span
                                class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px] shrink-0"
                                :class="step === {{ $num }} ? 'bg-white text-slate-900' : ({{ $num }} < step ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500')"
                            >
                                <span x-show="!({{ $num }} < step)">{{ $num }}</span>
                                <svg x-cloak x-show="{{ $num }} < step" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="hidden sm:inline truncate">{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </nav>

        <form
            method="POST"
            action="{{ route('donor.donations.store') }}"
            enctype="multipart/form-data"
            class="gd-card p-5 sm:p-8"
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
            <section x-ref="step1" x-show="step === 1" class="space-y-5" aria-labelledby="step1-title">
                <div>
                    <h2 id="step1-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Barang apa yang ingin Anda donasikan?</h2>
                    <p class="text-sm text-slate-500 mt-1">Isi sesuai kondisi sebenarnya agar pemeriksaan di hub berjalan cepat.</p>
                </div>

                <div>
                    <label for="category_id" class="gd-label">Kategori barang</label>
                    <select id="category_id" name="category_id" x-model="categoryId" required class="gd-input" @error('category_id') aria-invalid="true" @enderror>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="gd-field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="event_id" class="gd-label">Salurkan ke program <span class="gd-optional">(opsional)</span></label>

                    <div x-show="matchedEvents.length > 0" class="flex flex-wrap gap-2 mb-2.5">
                        <template x-for="ev in matchedEvents" :key="ev.id">
                            <button
                                type="button"
                                @click="eventId = (eventId === ev.id ? '' : ev.id)"
                                class="text-left text-xs px-3 py-2 rounded-lg border transition-colors cursor-pointer"
                                :class="eventId === ev.id ? 'bg-blue-50 text-blue-800 border-blue-400' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                                :aria-pressed="(eventId === ev.id).toString()"
                            >
                                <span class="font-medium" x-text="ev.title"></span>
                                <span class="text-slate-500" x-show="ev.province" x-text="', ' + ev.province"></span>
                            </button>
                        </template>
                    </div>

                    <select id="event_id" name="event_id" x-model="eventId" class="gd-input" @error('event_id') aria-invalid="true" @enderror>
                        <option value="">Belum tahu, salurkan ke kebutuhan paling mendesak</option>
                        @foreach($events as $ev)
                            <option value="{{ $ev->id }}">{{ $ev->title }}@if($ev->foundation) ({{ $ev->foundation->name }})@endif</option>
                        @endforeach
                    </select>
                    <p class="gd-hint" x-show="matchedEvents.length > 0">Program di atas sedang membutuhkan kategori ini.</p>
                    @error('event_id') <p class="gd-field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="item_name" class="gd-label">Nama barang</label>
                    <input id="item_name" type="text" name="item_name" x-model="itemName" required maxlength="255" class="gd-input" placeholder="Contoh: Buku pelajaran SD kelas 4" @error('item_name') aria-invalid="true" @enderror>
                    @error('item_name') <p class="gd-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="quantity_declared" class="gd-label">Jumlah</label>
                        <input id="quantity_declared" type="number" inputmode="numeric" name="quantity_declared" x-model="quantity" min="1" max="100000" required class="gd-input" @error('quantity_declared') aria-invalid="true" @enderror>
                        @error('quantity_declared') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="unit" class="gd-label">Satuan</label>
                        <input id="unit" type="text" name="unit" x-model="unit" list="unit-options" required maxlength="40" class="gd-input" placeholder="pcs" @error('unit') aria-invalid="true" @enderror>
                        <datalist id="unit-options">
                            <option value="pcs"></option>
                            <option value="paket"></option>
                            <option value="dus"></option>
                            <option value="set"></option>
                            <option value="kg"></option>
                            <option value="lusin"></option>
                        </datalist>
                        @error('unit') <p class="gd-field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <fieldset>
                    <legend class="gd-label">Kondisi barang</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach(\App\Enums\ItemCondition::cases() as $cond)
                            <label class="gd-choice py-3">
                                <input type="radio" name="condition" value="{{ $cond->value }}" x-model="condition" required class="sr-only">
                                <span class="block text-sm font-medium text-slate-900">{{ $cond->label() }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">{{ $conditionHints[$cond->value] ?? '' }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('condition') <p class="gd-field-error">{{ $message }}</p> @enderror
                </fieldset>

                <div>
                    <label for="description" class="gd-label">Deskripsi singkat</label>
                    <textarea id="description" name="description" x-model="description" rows="3" required maxlength="2000" class="gd-input" placeholder="Isi paket, kelengkapan, dan catatan kondisi. Contoh: 20 buku, sampul sedikit lecek, isi lengkap." @error('description') aria-invalid="true" @enderror></textarea>
                    @error('description') <p class="gd-field-error">{{ $message }}</p> @enderror
                </div>

                <details class="group rounded-xl border border-slate-200 px-4 py-3" @if($hasOptionalErrors) open @endif>
                    <summary class="cursor-pointer list-none flex items-center justify-between text-sm font-medium text-slate-700">
                        <span>Detail tambahan <span class="font-normal text-slate-400">(opsional)</span></span>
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

                <div class="flex justify-end pt-2">
                    <button type="button" @click="next()" class="gd-btn-primary px-6">Lanjut ke pengiriman</button>
                </div>
            </section>

            {{-- STEP 2: Foto & pengiriman --}}
            <section x-ref="step2" x-cloak x-show="step === 2" class="space-y-6" aria-labelledby="step2-title">
                <div>
                    <h2 id="step2-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Foto dan cara penyerahan</h2>
                    <p class="text-sm text-slate-500 mt-1">Foto membantu admin menilai kelayakan sebelum barang dikirim.</p>
                </div>

                <div>
                    <span class="gd-label">Foto barang <span class="gd-optional">(opsional, maks. 5 foto, 5 MB per foto)</span></span>
                    <input id="photos" x-ref="photoInput" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="peer sr-only" @change="handlePhotos($event)">
                    <label
                        for="photos"
                        class="flex flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed px-4 py-6 text-center cursor-pointer transition-colors peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-500"
                        :class="photoError ? 'border-rose-300 bg-rose-50/60' : 'border-slate-300 hover:border-blue-400 hover:bg-blue-50/40'"
                    >
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-sm font-medium text-slate-700" x-text="photos.length ? 'Ganti foto' : 'Pilih foto dari perangkat'"></span>
                        <span class="text-xs text-slate-500">JPG, PNG, atau WEBP</span>
                    </label>

                    <p x-cloak x-show="photoError" x-text="photoError" class="gd-field-error" role="alert"></p>
                    @error('photos') <p class="gd-field-error">{{ $message }}</p> @enderror
                    @error('photos.*') <p class="gd-field-error">{{ $message }}</p> @enderror

                    <ul x-cloak x-show="photos.length" class="mt-3 grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                        <template x-for="(photo, index) in photos" :key="photo.url">
                            <li class="relative aspect-square rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                                <img :src="photo.url" :alt="photo.name" class="w-full h-full object-cover">
                                <button
                                    type="button"
                                    @click="removePhoto(index)"
                                    class="absolute top-1 right-1 w-6 h-6 rounded-full bg-white/95 border border-slate-200 text-slate-700 inline-flex items-center justify-center hover:bg-white cursor-pointer"
                                    :aria-label="'Hapus foto ' + photo.name"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </li>
                        </template>
                    </ul>
                </div>

                <fieldset>
                    <legend class="gd-label">Cara menyerahkan barang</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach(\App\Enums\ShippingMethod::cases() as $method)
                            <label class="gd-choice">
                                <input type="radio" name="shipping_method" value="{{ $method->value }}" x-model="shippingMethod" required class="sr-only">
                                <span class="block text-sm font-medium text-slate-900">{{ $method->label() }}</span>
                                <span class="block text-xs text-slate-500 mt-1 leading-relaxed">{{ $methodHints[$method->value] ?? '' }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('shipping_method') <p class="gd-field-error">{{ $message }}</p> @enderror
                </fieldset>

                <div x-show="warehouses.length > 0">
                    <label for="warehouse_id" class="gd-label" x-text="shippingMethod === 'drop_off' ? 'Titik drop-off' : 'Donation Hub tujuan'"></label>
                    <select id="warehouse_id" name="warehouse_id" x-model="warehouseId" class="gd-input" @error('warehouse_id') aria-invalid="true" @enderror>
                        <template x-for="wh in availableWarehouses" :key="wh.id">
                            <option :value="wh.id" x-text="wh.name + ' (' + wh.city + ')'" :selected="wh.id === warehouseId"></option>
                        </template>
                    </select>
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
                    <input id="shipping_notes" type="text" name="shipping_notes" value="{{ old('shipping_notes') }}" maxlength="1000" class="gd-input" placeholder="Contoh: dikemas dalam 2 kardus" @error('shipping_notes') aria-invalid="true" @enderror>
                    @error('shipping_notes') <p class="gd-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 pt-2">
                    <button type="button" @click="back()" class="gd-btn-outline">Kembali</button>
                    <button type="button" @click="next()" class="gd-btn-primary px-6">Tinjau donasi</button>
                </div>
            </section>

            {{-- STEP 3: Tinjau --}}
            <section x-ref="step3" x-cloak x-show="step === 3" class="space-y-6" aria-labelledby="step3-title">
                <div>
                    <h2 id="step3-title" tabindex="-1" class="text-xl font-medium text-slate-900 outline-none">Periksa sebelum mengirim</h2>
                    <p class="text-sm text-slate-500 mt-1">Pastikan semuanya sudah benar. Anda bisa kembali untuk mengubah.</p>
                </div>

                <div class="rounded-xl border border-slate-200 divide-y divide-slate-100">
                    <div class="p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <h3 class="text-sm font-medium text-slate-900">Barang</h3>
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
                    <div class="p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <h3 class="text-sm font-medium text-slate-900">Pengiriman</h3>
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
                            <dd class="text-slate-900" x-text="photos.length ? photos.length + ' foto' : 'Tanpa foto'"></dd>
                        </dl>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 text-sm text-slate-600 leading-relaxed">
                    Setelah dikirim, pengajuan Anda ditinjau admin. Anda akan mendapat notifikasi dan bisa memantau setiap tahapnya di halaman <span class="font-medium text-slate-900">Lacak donasi</span>. Barang baru tercatat sebagai stok setelah lolos pemeriksaan fisik di hub.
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
    </div>
@endsection
