@extends('layouts.dashboard')

@section('title', 'Daftarkan Yayasan — GoDonate')
@section('page_title', 'Pendaftaran Yayasan')

@section('content')
    <div class="max-w-3xl mx-auto gd-card p-6 sm:p-8 space-y-6">
        <div class="space-y-1.5">
            <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Verifikasi Organisasi</p>
            <h2 class="text-2xl font-medium text-slate-900">Daftarkan Yayasan Anda</h2>
            <p class="text-sm text-slate-600">Dokumen legalitas disimpan di penyimpanan privat terproteksi. Hanya yayasan terverifikasi yang dapat mempublikasikan program.</p>
        </div>

        <form method="POST" action="{{ route('foundation.register.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="gd-label">Nama Yayasan</label><input type="text" name="name" value="{{ old('name') }}" required class="gd-input" placeholder="Yayasan Peduli 3T"></div>
                <div><label class="gd-label">Kategori Fokus</label><input type="text" name="category" value="{{ old('category', 'Pendidikan & Sosial') }}" required class="gd-input"></div>
                <div><label class="gd-label">Email Resmi</label><input type="email" name="email" value="{{ old('email') }}" required class="gd-input"></div>
                <div><label class="gd-label">Telepon Resmi</label><input type="text" name="phone" value="{{ old('phone') }}" required class="gd-input"></div>
                <div><label class="gd-label">Tahun Berdiri</label><input type="number" name="established_year" value="{{ old('established_year', 2018) }}" class="gd-input"></div>
                <div><label class="gd-label">Website (opsional)</label><input type="url" name="website" value="{{ old('website') }}" class="gd-input" placeholder="https://"></div>
                <div><label class="gd-label">Nama Penanggung Jawab (PIC)</label><input type="text" name="pic_name" value="{{ old('pic_name', auth()->user()->name) }}" required class="gd-input"></div>
                <div><label class="gd-label">Nomor Akta / SK Legalitas</label><input type="text" name="legal_number" value="{{ old('legal_number') }}" required class="gd-input"></div>
                <div><label class="gd-label">Kota / Kabupaten</label><input type="text" name="city" value="{{ old('city') }}" required class="gd-input"></div>
                <div><label class="gd-label">Provinsi</label><input type="text" name="province" value="{{ old('province') }}" required class="gd-input"></div>
            </div>

            <div><label class="gd-label">Wilayah Operasional (3T)</label><input type="text" name="operational_area" value="{{ old('operational_area') }}" required class="gd-input" placeholder="Sumba Barat &amp; Manggarai, NTT"></div>
            <div><label class="gd-label">Alamat Kantor</label><textarea name="address" rows="2" required class="gd-input">{{ old('address') }}</textarea></div>
            <div><label class="gd-label">Deskripsi Organisasi</label><textarea name="description" rows="3" required class="gd-input">{{ old('description') }}</textarea></div>

            <div class="gd-panel space-y-3">
                <p class="text-sm font-medium text-slate-900">Dokumen Legalitas (Privat)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div><label class="gd-label">Logo Yayasan (opsional)</label><input type="file" name="logo" accept="image/*" class="gd-input text-xs"></div>
                    <div><label class="gd-label">Akta Pendirian (PDF/Gambar, wajib)</label><input type="file" name="doc_akta" required accept=".pdf,image/*" class="gd-input text-xs"></div>
                    <div><label class="gd-label">SK Pengesahan (opsional)</label><input type="file" name="doc_sk" accept=".pdf,image/*" class="gd-input text-xs"></div>
                    <div><label class="gd-label">Identitas PIC (PDF/Gambar, wajib)</label><input type="file" name="doc_pic_id" required accept=".pdf,image/*" class="gd-input text-xs"></div>
                </div>
            </div>

            <button type="submit" class="gd-btn-primary px-6 py-2.5">Kirim Pendaftaran</button>
        </form>
    </div>
@endsection
