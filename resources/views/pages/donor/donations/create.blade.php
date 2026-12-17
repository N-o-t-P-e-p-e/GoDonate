@extends('layouts.dashboard')

@section('title', 'Donasikan Barang — GoDonate')
@section('page_title', 'Formulir Donasi Barang')

@section('content')
    @php
        $eventsJson = $events->map(fn($e) => [
            'id' => $e->id,
            'title' => $e->title,
            'category_id' => $e->category_id,
            'foundation' => $e->foundation?->name,
            'province' => $e->location?->province,
        ])->values();
    @endphp

    <div
        class="max-w-3xl mx-auto space-y-5"
        x-data="{
            step: 1,
            categoryId: '{{ old('category_id', $selectedEvent?->category_id ?? $categories->first()?->id) }}',
            eventId: '{{ old('event_id', $selectedEvent?->id ?? '') }}',
            itemName: '{{ old('item_name') }}',
            quantity: '{{ old('quantity_declared', 1) }}',
            unit: '{{ old('unit', 'pcs') }}',
            condition: '{{ old('condition', 'good') }}',
            shippingMethod: '{{ old('shipping_method', 'ship_to_hub') }}',
            events: @js($eventsJson),
            get matchedEvents() {
                return this.events.filter(e => e.category_id === this.categoryId).slice(0, 3);
            }
        }"
    >
        {{-- Clean Light Stepper --}}
        <div class="gd-card p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2 text-xs">
            @foreach([1 => '1. Barang', 2 => '2. Jumlah', 3 => '3. Foto', 4 => '4. Pengiriman', 5 => '5. Konfirmasi'] as $num => $label)
                <button
                    type="button"
                    @click="step = {{ $num }}"
                    class="px-3.5 py-2 rounded-lg font-medium transition-colors cursor-pointer"
                    :class="step === {{ $num }} ? 'bg-slate-900 text-white' : (step > {{ $num }} ? 'bg-blue-50 text-blue-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50')"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('donor.donations.store') }}" enctype="multipart/form-data" class="gd-card p-6 sm:p-8 space-y-6">
            @csrf

            {{-- Step 1 --}}
            <div x-show="step === 1" class="space-y-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">1. Informasi Barang</h2>
                    <p class="text-xs text-slate-500 mt-1">Pilih kategori dan beri tahu barang apa yang ingin Anda donasikan.</p>
                </div>

                <div>
                    <label class="gd-label">Kategori Barang</label>
                    <select name="category_id" x-model="categoryId" required class="gd-input">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="matchedEvents.length > 0" class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/80 space-y-2.5">
                    <p class="text-xs font-medium text-blue-700">Rekomendasi program yang membutuhkan kategori ini:</p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="ev in matchedEvents" :key="ev.id">
                            <button
                                type="button"
                                @click="eventId = ev.id"
                                class="text-left text-xs px-3 py-1.5 rounded-lg border transition-colors cursor-pointer"
                                :class="eventId === ev.id ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300'"
                            >
                                <span x-text="ev.title"></span> · <span x-text="ev.province"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="gd-label">Program Tujuan (Opsional)</label>
                    <select name="event_id" x-model="eventId" class="gd-input">
                        <option value="">Pool Umum Hub (Admin alokasikan ke kebutuhan paling mendesak)</option>
                        @foreach($events as $ev)
                            <option value="{{ $ev->id }}">{{ $ev->title }} — {{ $ev->foundation->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="gd-label">Nama Barang</label>
                    <input type="text" name="item_name" x-model="itemName" required class="gd-input" placeholder="Contoh: Buku Pelajaran SD &amp; Tas Sekolah">
                </div>

                <div>
                    <label class="gd-label">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" required class="gd-input" placeholder="Jelaskan isi paket dan kelengkapannya...">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="button" @click="step = 2" class="gd-btn-primary">Lanjutkan →</button>
                </div>
            </div>

            {{-- Step 2 --}}
            <div x-show="step === 2" class="space-y-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">2. Jumlah &amp; Kondisi</h2>
                    <p class="text-xs text-slate-500 mt-1">Pastikan barang masih bersih, aman, dan layak digunakan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="gd-label">Jumlah</label>
                        <input type="number" name="quantity_declared" x-model="quantity" min="1" required class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Satuan</label>
                        <input type="text" name="unit" x-model="unit" required class="gd-input" placeholder="pcs / paket / dus">
                    </div>
                    <div>
                        <label class="gd-label">Kondisi</label>
                        <select name="condition" x-model="condition" required class="gd-input">
                            <option value="new">Baru</option>
                            <option value="like_new">Seperti Baru</option>
                            <option value="good">Baik / Layak Pakai</option>
                            <option value="fair">Cukup Baik</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="gd-label">Merek / Model (opsional)</label>
                        <input type="text" name="brand_model" value="{{ old('brand_model') }}" class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Berat (kg, opsional)</label>
                        <input type="number" step="0.1" name="weight" value="{{ old('weight') }}" class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Dimensi (opsional)</label>
                        <input type="text" name="dimensions" value="{{ old('dimensions') }}" class="gd-input" placeholder="40x30x25 cm">
                    </div>
                </div>

                <div class="flex justify-between pt-2">
                    <button type="button" @click="step = 1" class="gd-btn-outline">← Kembali</button>
                    <button type="button" @click="step = 3" class="gd-btn-primary">Lanjutkan →</button>
                </div>
            </div>

            {{-- Step 3 --}}
            <div x-show="step === 3" class="space-y-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">3. Foto Barang</h2>
                    <p class="text-xs text-slate-500 mt-1">Unggah foto barang agar admin dapat memeriksa kelayakan awal sebelum pengiriman.</p>
                </div>

                <div>
                    <label class="gd-label">Pilih Foto (JPG/PNG/WEBP, maks 5MB)</label>
                    <input type="file" name="photos[]" multiple accept="image/*" class="gd-input text-xs">
                </div>

                <div class="flex justify-between pt-2">
                    <button type="button" @click="step = 2" class="gd-btn-outline">← Kembali</button>
                    <button type="button" @click="step = 4" class="gd-btn-primary">Lanjutkan →</button>
                </div>
            </div>

            {{-- Step 4 --}}
            <div x-show="step === 4" class="space-y-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">4. Metode Penyerahan</h2>
                    <p class="text-xs text-slate-500 mt-1">Pilih cara penyerahan barang ke Donation Hub yang paling nyaman bagi Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="gd-panel cursor-pointer" :class="shippingMethod === 'ship_to_hub' ? 'bg-blue-50/70 border-blue-400' : ''">
                        <input type="radio" name="shipping_method" value="ship_to_hub" x-model="shippingMethod" class="mr-1.5">
                        <span class="text-sm font-medium text-slate-900">Kirim Ekspedisi</span>
                        <p class="text-xs text-slate-500 mt-1">Kirim ke Hub setelah disetujui.</p>
                    </label>
                    <label class="gd-panel cursor-pointer" :class="shippingMethod === 'drop_off' ? 'bg-blue-50/70 border-blue-400' : ''">
                        <input type="radio" name="shipping_method" value="drop_off" x-model="shippingMethod" class="mr-1.5">
                        <span class="text-sm font-medium text-slate-900">Antar Drop-off</span>
                        <p class="text-xs text-slate-500 mt-1">Antar langsung ke titik mitra.</p>
                    </label>
                    <label class="gd-panel cursor-pointer" :class="shippingMethod === 'scheduled_pickup' ? 'bg-blue-50/70 border-blue-400' : ''">
                        <input type="radio" name="shipping_method" value="scheduled_pickup" x-model="shippingMethod" class="mr-1.5">
                        <span class="text-sm font-medium text-slate-900">Penjemputan</span>
                        <p class="text-xs text-slate-500 mt-1">Khusus barang berukuran besar.</p>
                    </label>
                </div>

                <div>
                    <label class="gd-label">Donation Hub / Drop-off Tujuan</label>
                    <select name="warehouse_id" class="gd-input">
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} — {{ $wh->city }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="gd-label">Kota Asal Anda</label>
                        <input type="text" name="donor_city" value="{{ old('donor_city', auth()->user()->profile?->city ?? 'Jakarta Selatan') }}" required class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Provinsi Asal Anda</label>
                        <input type="text" name="donor_province" value="{{ old('donor_province', auth()->user()->profile?->province ?? 'DKI Jakarta') }}" required class="gd-input">
                    </div>
                </div>

                <div>
                    <label class="gd-label">Catatan Pengiriman (opsional)</label>
                    <input type="text" name="shipping_notes" value="{{ old('shipping_notes') }}" class="gd-input" placeholder="Misal: Dikemas dalam 2 kardus">
                </div>

                <div class="flex justify-between pt-2">
                    <button type="button" @click="step = 3" class="gd-btn-outline">← Kembali</button>
                    <button type="button" @click="step = 5" class="gd-btn-primary">Tinjau Donasi →</button>
                </div>
            </div>

            {{-- Step 5 --}}
            <div x-show="step === 5" class="space-y-5">
                <div>
                    <h2 class="text-xl font-medium text-slate-900">5. Konfirmasi Pendaftaran</h2>
                    <p class="text-xs text-slate-500 mt-1">Periksa ringkasan sebelum mengirimkan pendaftaran donasi.</p>
                </div>

                <div class="gd-panel space-y-2.5 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Barang</span><span class="font-medium text-slate-900" x-text="itemName || '-'"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Jumlah</span><span class="font-medium text-slate-900" x-text="quantity + ' ' + unit"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Kondisi</span><span class="font-medium text-slate-900" x-text="condition"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Metode</span><span class="font-medium text-slate-900" x-text="shippingMethod"></span></div>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed">
                    Barang baru dicatat sebagai stok inventaris setelah tiba dan lolos pemeriksaan fisik di Donation Hub.
                </p>

                <div class="flex justify-between pt-2">
                    <button type="button" @click="step = 4" class="gd-btn-outline">← Kembali</button>
                    <button type="submit" class="gd-btn-primary px-6">Daftarkan Donasi</button>
                </div>
            </div>
        </form>
    </div>
@endsection
