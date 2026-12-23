# GoDonate — Ekosistem Digital Kolaborasi Sosial & Donasi Barang Daerah 3T

GoDonate adalah layanan web dengan basis **Laravel + Blade + Tailwind CSS v4 + Alpine.js** yang dirancang untuk menghubungkan 3 pihak yaitu donatur barang, yayasan sosial, dan volunteer dalam satu layanan terpusat dan donasi tersebut diperuntukkan bagi wilayah Tertinggal, Terdepan, dan Terluar (3T) di Indonesia.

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

## Menjalankan Aplikasi Secara Lokal

```bash
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```