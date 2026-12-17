@extends('layouts.dashboard')

@section('title', 'Profil Saya — GoDonate')
@section('page_title', 'Profil & Pengaturan Akun')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-5">
            <div>
                <h2 class="text-lg font-medium text-slate-900">Informasi Pribadi &amp; Keahlian</h2>
                <p class="text-xs text-slate-500 mt-1">Peran aktif: {{ $user->roles->pluck('name')->implode(', ') }}</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="gd-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Kota / Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $user->profile?->city) }}" class="gd-input">
                    </div>
                    <div>
                        <label class="gd-label">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $user->profile?->province) }}" class="gd-input">
                    </div>
                </div>

                <div>
                    <label class="gd-label">Alamat</label>
                    <textarea name="address" rows="2" class="gd-input">{{ old('address', $user->profile?->address) }}</textarea>
                </div>

                <div>
                    <label class="gd-label">Keahlian (pisahkan koma, untuk rekomendasi volunteer)</label>
                    <input type="text" name="skills" value="{{ old('skills', implode(', ', $user->profile?->skills ?? [])) }}" class="gd-input" placeholder="Teaching, Logistics, Fotografi">
                </div>

                <div>
                    <label class="gd-label">Bio Singkat</label>
                    <textarea name="bio" rows="3" class="gd-input">{{ old('bio', $user->profile?->bio) }}</textarea>
                </div>

                <div>
                    <label class="gd-label">Foto Profil (opsional)</label>
                    <input type="file" name="avatar" accept="image/*" class="gd-input text-xs">
                </div>

                <div class="flex gap-6 pt-1 text-sm text-slate-700">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="notify_in_app" value="1" @checked($user->profile?->notification_preferences['in_app'] ?? true)>
                        <span>Notifikasi In-App</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="notify_email" value="1" @checked($user->profile?->notification_preferences['email'] ?? true)>
                        <span>Notifikasi Email</span>
                    </label>
                </div>

                <button type="submit" class="gd-btn-primary">Simpan Perubahan</button>
            </form>
        </div>

        <div class="lg:col-span-5 gd-card h-fit space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Ubah Kata Sandi</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="gd-label">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="gd-input">
                </div>
                <div>
                    <label class="gd-label">Kata Sandi Baru</label>
                    <input type="password" name="password" required class="gd-input">
                </div>
                <div>
                    <label class="gd-label">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="gd-input">
                </div>
                <button type="submit" class="gd-btn-ghost">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
@endsection
