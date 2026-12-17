@extends('layouts.dashboard')

@section('title', 'Buat Program Donasi — GoDonate')
@section('page_title', 'Ajukan Program Baru')

@section('content')
    <form method="POST" action="{{ route('foundation.events.store') }}" enctype="multipart/form-data" class="max-w-3xl mx-auto gd-card p-6 sm:p-8 space-y-6">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="gd-label">Judul Program</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="gd-input" placeholder="Perpustakaan Desa Sumba Barat">
            </div>
            <div>
                <label class="gd-label">Kategori</label>
                <select name="category_id" required class="gd-input">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="gd-label">Target Penerima Manfaat</label>
                <input type="number" name="beneficiary_count" value="{{ old('beneficiary_count', 100) }}" required class="gd-input">
            </div>
        </div>

        <div><label class="gd-label">Tujuan Utama</label><textarea name="objectives" rows="2" required class="gd-input">{{ old('objectives') }}</textarea></div>
        <div><label class="gd-label">Deskripsi Lengkap</label><textarea name="description" rows="4" required class="gd-input">{{ old('description') }}</textarea></div>
        <div><label class="gd-label">Karakteristik Penerima Manfaat</label><input type="text" name="beneficiary_summary" value="{{ old('beneficiary_summary') }}" required class="gd-input" placeholder="Siswa SD dan warga desa"></div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div><label class="gd-label">Provinsi</label><input type="text" name="province" value="{{ old('province') }}" required class="gd-input"></div>
            <div><label class="gd-label">Kabupaten / Kota</label><input type="text" name="regency" value="{{ old('regency') }}" required class="gd-input"></div>
            <div><label class="gd-label">Kecamatan</label><input type="text" name="district" value="{{ old('district') }}" required class="gd-input"></div>
            <div><label class="gd-label">Desa</label><input type="text" name="village" value="{{ old('village') }}" required class="gd-input"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div><label class="gd-label">Mulai</label><input type="date" name="registration_start" value="{{ old('registration_start', now()->toDateString()) }}" required class="gd-input"></div>
            <div><label class="gd-label">Batas Pengumpulan</label><input type="date" name="registration_end" value="{{ old('registration_end', now()->addDays(30)->toDateString()) }}" required class="gd-input"></div>
            <div><label class="gd-label">Rencana Distribusi</label><input type="date" name="distribution_date" value="{{ old('distribution_date', now()->addDays(40)->toDateString()) }}" class="gd-input"></div>
        </div>

        <div><label class="gd-label">Gambar Sampul (opsional)</label><input type="file" name="cover_image" accept="image/*" class="gd-input text-xs"></div>

        <div class="gd-panel space-y-3">
            <p class="text-sm font-medium text-slate-900">Kebutuhan Barang Utama</p>
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <input type="text" name="requirements[0][item_name]" class="gd-input sm:col-span-2" placeholder="Nama barang">
                <input type="number" name="requirements[0][quantity_target]" class="gd-input" placeholder="Target">
                <input type="text" name="requirements[0][unit]" value="pcs" class="gd-input" placeholder="Satuan">
                <select name="requirements[0][priority]" class="gd-input">
                    <option value="urgent">Urgent</option>
                    <option value="high">High</option>
                    <option value="medium" selected>Medium</option>
                </select>
            </div>
        </div>

        <div class="gd-panel space-y-3">
            <p class="text-sm font-medium text-slate-900">Posisi Volunteer (Opsional)</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" name="volunteers[0][title]" class="gd-input" placeholder="Judul posisi">
                <input type="number" name="volunteers[0][slots]" value="5" class="gd-input" placeholder="Kuota">
                <input type="text" name="volunteers[0][required_skills]" class="gd-input" placeholder="Skill (koma)">
            </div>
        </div>

        <div class="flex flex-wrap gap-3 justify-end">
            <button type="submit" name="submit_now" value="0" class="gd-btn-outline">Simpan Draf</button>
            <button type="submit" name="submit_now" value="1" class="gd-btn-primary">Simpan &amp; Ajukan Verifikasi</button>
        </div>
    </form>
@endsection
