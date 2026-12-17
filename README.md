# GoDonate — Ekosistem Digital Kolaborasi Sosial & Donasi Barang Daerah 3T

GoDonate adalah platform web berbasis **Laravel + Blade + Tailwind CSS v4 + Alpine.js** yang dirancang untuk menghubungkan donatur barang layak pakai, yayasan sosial terverifikasi, dan volunteer dalam satu ekosistem distribusi terpusat (**Centralized Donation Hub**) bagi wilayah Tertinggal, Terdepan, dan Terluar (3T) di Indonesia.

---

## Arsitektur Utama & Fitur

1. **Public Marketplace & Transparansi**
   - Tampilan **Light Theme** yang bersih, lega, dan mudah digunakan berbagai kalangan (kanvas `#f8f9fb`, kartu putih border halus `1px` dengan bayangan ringan, tombol utama `#111827`, tombol sekunder `#eff6ff` / `#1d4ed8`, tipografi `Inter` dengan `'ss01', 'ss03'`, dan foto asli donasi & volunteering dari Unsplash).
   - Eksplorasi Program Donasi, Papan Kebutuhan Barang (*Needs Board*), Daftar Yayasan Terverifikasi, Kesempatan Volunteer, Laporan Dampak & Cerita Komunitas, serta Verifikasi Publik Sertifikat Volunteer.

2. **Donor Portal**
   - Formulir pendaftaran donasi barang 5 langkah (*guided wizard*) dengan **Smart Donation Matching** otomatis sesuai kategori.
   - Generate **Donation Reference Code** unik (`GD-YYYYMMDD-XXXX`).
   - Input kurir & nomor resi pengiriman ke Donation Hub.
   - Pelacakan transparan **12 Tahap** dari pengajuan hingga distribusi selesai.

3. **Warehouse & Centralized Donation Hub**
   - Konfirmasi penerimaan fisik paket masuk di hub/drop-off point.
   - Inspeksi kualitas fisik (*Passed / Partial / Rejected*) beserta foto inspeksi privat. Barang yang ditolak tidak masuk inventaris tersedia.
   - Manajemen inventaris & **Inventory Transactions** (`RECEIVE`, `RESERVE`, `RELEASE`, `DISPATCH`, `ADJUSTMENT`, `RETURN`, `DAMAGE`) sebagai audit trail permanen.

4. **Foundation Portal**
   - Pendaftaran organisasi + unggah dokumen legalitas di penyimpanan privat terproteksi (`local` disk via controller berotorisasi).
   - Pengajuan program donasi (hanya untuk yayasan berstatus `Approved`), pengelolaan penerimaan barang + laporan selisih (*discrepancy report*), seleksi/kehadiran/sertifikat volunteer, serta pengiriman Laporan Dampak.

5. **Platform Administrator & Tata Kelola**
   - Pusat Verifikasi (Yayasan, Event, Donasi Barang).
   - **Atomic Inventory Allocation** (`DB::transaction()` + `lockForUpdate()`) untuk mencegah *double allocation* dan stok negatif.
   - Manajemen pengiriman distribusi, audit laporan dampak, manajemen gudang/drop-off, pengguna/peran, pengaduan, dan *Audit Logs*.

---

## Konfigurasi Database

### Mode Lokal (SQLite — Default Siap Pakai)
File `.env` dikonfigurasi menggunakan `DB_CONNECTION=sqlite` (`database/database.sqlite`) agar dapat langsung dijalankan dan diuji.

### Mode Produksi / PostgreSQL (Sesuai PRD)
File `.env.example` telah dikonfigurasi untuk PostgreSQL (`DB_CONNECTION=pgsql`, port `5432`, database `godonate`):
1. Pastikan server PostgreSQL aktif dan buat database `godonate`.
2. Jika menggunakan PHP di Windows (XAMPP), aktifkan ekstensi `extension=pdo_pgsql` dan `extension=pgsql` di `php.ini`.
3. Salin `.env.example` ke `.env`, sesuaikan kredensial PostgreSQL, lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

---

## Menjalankan Aplikasi Secara Lokal

```bash
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```

Untuk menjalankan seluruh pengujian otomatis:
```bash
php artisan test
```

---

## Akun Demo (Password semua akun: `password`)

| Peran | Email | Keterangan |
|---|---|---|
| Platform Admin | `admin@godonate.id` | Verifikasi yayasan/event/donasi, alokasi stok, audit |
| Warehouse Operator | `warehouse@godonate.id` | Penerimaan paket, inspeksi fisik, inventaris, dispatch |
| Admin Yayasan (Terverifikasi) | `yayasan@pelitatimur.org` | Yayasan Pelita Timur NTT |
| Donatur & Volunteer | `budi@godonate.id` | Multi-peran, memiliki donasi & sertifikat `CERT-2026-0001` |
| Donatur | `sari@godonate.id` | Memiliki donasi laptop tersedia di hub |
