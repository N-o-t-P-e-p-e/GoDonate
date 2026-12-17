# PRD --- Social Impact & Donation Platform

**Product Type:** Social Impact Platform / Donation & Volunteer
Management System\
**Platform:** Web Application\
**Target Market:** Indonesia, khususnya wilayah Tertinggal, Terdepan,
dan Terluar (3T)\
**Technology Stack:** PHP, Laravel, PHP Blade, Tailwind CSS, PostgreSQL\
**Document Version:** 1.0\
**Status:** Product Planning

------------------------------------------------------------------------

## 1. Product Overview

### 1.1 Product Vision

Membangun platform digital yang menghubungkan masyarakat, donatur,
yayasan, dan volunteer dalam satu ekosistem kolaborasi sosial untuk
membantu pemerataan akses terhadap kebutuhan dasar, pendidikan,
kesehatan, dan fasilitas masyarakat di daerah 3T.

Platform bukan hanya tempat mengumpulkan donasi, tetapi juga pusat
koordinasi distribusi barang dan pengembangan kegiatan sosial.

Pengguna dapat: - Mendonasikan barang yang masih layak pakai. -
Menemukan dan mengikuti program donasi dari berbagai yayasan. -
Berpartisipasi sebagai volunteer melalui tenaga dan keahlian. - Memantau
perjalanan donasi dari pengumpulan hingga penyaluran. - Melihat dampak
kontribusi yang telah diberikan.

Yayasan dapat: - Mendaftarkan organisasi dan memperoleh verifikasi. -
Membuat event atau program donasi. - Mengajukan kebutuhan barang
berdasarkan kondisi lapangan. - Mengelola pendaftaran volunteer. -
Melaporkan hasil distribusi dan dampak kegiatan.

### 1.2 Core Product Concept

Platform memiliki empat komponen utama:

1.  **Donation Marketplace:** Tempat donatur menemukan kebutuhan dan
    program donasi.
2.  **Centralized Donation Hub:** Pusat pengumpulan, pemeriksaan,
    penyimpanan, dan pengelolaan inventaris barang.
3.  **Volunteer Management:** Sistem perekrutan, pendaftaran, dan
    pengelolaan volunteer.
4.  **Organization & Event Management:** Sistem bagi yayasan untuk
    mengelola organisasi, mengajukan kebutuhan, dan menjalankan kegiatan
    sosial.

### 1.3 Product Objectives

  -----------------------------------------------------------------------
  Objective                           Description
  ----------------------------------- -----------------------------------
  Accessibility                       Mempermudah masyarakat
                                      berkontribusi dalam kegiatan
                                      sosial.

  Transparency                        Memberikan transparansi perjalanan
                                      dan status donasi.

  Accountability                      Memastikan yayasan dan program
                                      melalui proses verifikasi.

  Efficiency                          Mengoptimalkan pengumpulan,
                                      penyimpanan, dan distribusi barang.

  Collaboration                       Mempertemukan donatur, yayasan, dan
                                      volunteer.

  Social Impact                       Membantu pemerataan distribusi
                                      bantuan ke daerah 3T.
  -----------------------------------------------------------------------

### 1.4 Target Users

**Guest** - Melihat event donasi, yayasan, kebutuhan barang, dan
kegiatan volunteer. - Melihat laporan dampak. - Tidak dapat melakukan
transaksi kontribusi sebelum login.

**Donor** - Mendaftarkan barang donasi. - Memilih event donasi atau
berdonasi ke pool umum. - Mendapatkan instruksi pengiriman. - Melacak
status donasi. - Melihat riwayat kontribusi.

**Volunteer** - Menemukan kesempatan volunteer. - Melihat persyaratan
kegiatan. - Mendaftar kegiatan. - Memantau status pendaftaran. -
Mendapatkan informasi kegiatan dan sertifikat jika tersedia.

**Foundation / Organization** - Mendaftarkan organisasi. - Mengajukan
event dan kebutuhan barang. - Mengelola volunteer. - Memantau alokasi
dan pengiriman barang. - Mengunggah laporan kegiatan.

**Platform Administrator** - Memverifikasi yayasan, event, dan barang. -
Mengelola inventaris dan distribusi. - Mengawasi volunteer. - Menangani
laporan, pengaduan, dan operasional platform.

**Warehouse Operator** - Mengonfirmasi barang diterima. - Melakukan
inspeksi fisik. - Memasukkan barang ke inventaris. - Menyiapkan dan
mencatat barang keluar.

Satu pengguna dapat memiliki lebih dari satu peran, misalnya Donor
sekaligus Volunteer. Hak akses organisasi diberikan melalui keanggotaan
yayasan yang telah disetujui.

------------------------------------------------------------------------

## 2. System Architecture & Product Ecosystem

### 2.1 Main Workflows

**Donation Flow**

Donor → Donation Registration → Admin Verification → Shipping to
Donation Hub → Physical Inspection → Inventory → Event Allocation →
Distribution → Delivery Confirmation.

**Volunteer Flow**

Foundation → Volunteer Opportunity Submission → Admin Verification →
Recruitment → Application → Selection → Participation → Attendance
Validation → Activity Report.

**Foundation Flow**

Foundation Registration → Document Verification → Admin Approval →
Organization Dashboard → Event Creation → Event Verification → Program
Execution → Reporting.

### 2.2 Centralized Donation Hub

Donation Hub adalah pusat pengelolaan barang yang membedakan platform
ini dari website donasi biasa.

Barang tidak otomatis berpindah dari donatur ke yayasan. Barang terlebih
dahulu dikumpulkan, diperiksa, dicatat sebagai inventaris, lalu
dialokasikan berdasarkan kebutuhan event yang telah disetujui.

Contoh: 1. Donatur mendaftarkan 20 buku pelajaran. 2. Admin memeriksa
informasi dan menyetujui pengiriman. 3. Donatur memperoleh Donation
Reference Code. 4. Donatur mengirim barang ke Donation Hub. 5. Petugas
memeriksa jumlah dan kondisi fisik. 6. Barang yang lolos inspeksi
dimasukkan ke inventaris. 7. Yayasan memiliki event yang membutuhkan 15
buku. 8. Admin mengalokasikan 15 buku ke event tersebut. 9. Barang
dikemas dan dikirim. 10. Yayasan mengonfirmasi penerimaan. 11. Lima buku
yang tersisa tetap tersedia untuk kebutuhan berikutnya.

### 2.3 Physical Donation Logistics Model

**Method A --- Ship to Donation Hub (Default)**

-   Donasi disetujui.
-   Sistem menghasilkan kode donasi.
-   Donatur memperoleh alamat dan instruksi pengiriman.
-   Donatur mengisi nomor resi.
-   Admin memantau kedatangan.
-   Petugas memeriksa barang saat diterima.

**Method B --- Drop-off Point**

Donatur dapat menyerahkan barang ke lokasi mitra, misalnya kantor
yayasan, kampus, komunitas sosial, atau gudang mitra. Setiap lokasi
memiliki identitas dan petugas penerima.

**Method C --- Scheduled Pickup**

Untuk barang besar atau donasi dalam jumlah besar, admin dapat
menjadwalkan penjemputan. Contohnya meja, kursi, lemari, dan
perlengkapan fasilitas.

**Rekomendasi operasional:** Mulai dengan satu Donation Hub dan beberapa
Drop-off Point mitra. Platform berperan sebagai pengelola sistem dan
koordinasi, bukan otomatis menanggung seluruh biaya logistik.

Biaya pengiriman dapat diatur melalui kebijakan: - Donatur membayar
pengiriman ke hub. - Platform memberikan subsidi untuk program
tertentu. - Yayasan atau sponsor menanggung pengiriman ke penerima. -
Pengiriman dilakukan melalui mitra logistik.

------------------------------------------------------------------------

## 3. Core Feature Requirements

### 3.1 Authentication & User Management

Fitur: - Register, login, logout. - Forgot password dan reset
password. - Email verification. - User profile dan profile picture. -
Password management. - Role-based access control. - Notification
preferences.

Role yang didukung: - Guest. - Donor. - Volunteer. - Foundation
Administrator. - Platform Administrator. - Warehouse Operator.

Satu pengguna dapat memiliki beberapa peran. Role yayasan harus berasal
dari keanggotaan organisasi yang disetujui, bukan sekadar pilihan saat
registrasi.

### 3.2 Foundation Registration & Verification

Yayasan dapat mendaftarkan organisasi melalui formulir khusus.

**Informasi organisasi:** - Nama yayasan. - Logo dan deskripsi. - Tahun
berdiri. - Kategori organisasi. - Nomor telepon dan email resmi. -
Website atau media sosial. - Alamat kantor dan wilayah operasional. -
Nama penanggung jawab. - Informasi legalitas. - Dokumen pendukung.

Dokumen dapat meliputi akta pendirian, SK pengesahan atau dokumen
legalitas terkait, identitas penanggung jawab, serta dokumen tambahan
sesuai kebijakan platform.

**Verification status:**

  Status              Description
  ------------------- -------------------------------------
  Draft               Formulir belum disubmit.
  Pending             Menunggu pemeriksaan admin.
  Under Review        Sedang diperiksa.
  Revision Required   Perlu perbaikan dokumen.
  Approved            Yayasan telah diverifikasi.
  Rejected            Pendaftaran ditolak.
  Suspended           Organisasi dinonaktifkan sementara.

Admin dapat melihat dokumen, meminta revisi, menyetujui, menolak dengan
alasan, atau menangguhkan yayasan. Hanya yayasan berstatus Approved yang
dapat mempublikasikan event.

### 3.3 Donation Event Management

Yayasan dapat membuat event donasi berdasarkan kebutuhan masyarakat.

**General information** - Event title, cover image, description,
category. - Objectives, target beneficiaries, expected impact.

**Location information** - Desa atau wilayah. - Kecamatan,
kabupaten/kota, provinsi. - Detail lokasi penyaluran. - Koordinat
(opsional). - Keterangan akses menuju lokasi.

**Beneficiary information** - Jumlah penerima manfaat. - Karakteristik
penerima. - Kondisi masyarakat. - Permasalahan yang ingin
diselesaikan. - Kebutuhan utama.

**Timeline** - Tanggal pengajuan. - Periode pendaftaran. - Batas
pengumpulan. - Rencana distribusi. - Tanggal penyelesaian.

**Donation requirements** - Daftar barang yang dibutuhkan. - Jumlah
target dan satuan. - Prioritas. - Spesifikasi barang. - Kondisi
minimum. - Keterangan tambahan.

**Volunteer requirements** - Jumlah volunteer. - Posisi dan deskripsi
tugas. - Persyaratan dan skill. - Durasi dan lokasi kegiatan. -
Fasilitas yang diberikan.

**Event verification workflow**

Draft → Submitted → Under Review → Revision Required / Approved /
Rejected → Published.

Admin memeriksa kredibilitas yayasan, tujuan, validitas penerima
manfaat, kesesuaian kebutuhan, lokasi, timeline, serta potensi
penyalahgunaan. Perubahan penting setelah approval dapat memerlukan
verifikasi ulang.

**Event Detail Page** harus memuat: 1. Hero image. 2. Nama dan status
event. 3. Nama yayasan dan badge terverifikasi. 4. Deskripsi dan tujuan.
5. Informasi penerima manfaat. 6. Lokasi penyaluran. 7. Daftar kebutuhan
barang. 8. Progress pemenuhan barang. 9. Volunteer opportunities. 10.
Timeline. 11. Dokumentasi dan galeri. 12. FAQ. 13. CTA Donasikan Barang.
14. CTA Bergabung sebagai Volunteer.

### 3.4 Item Donation Management

Donatur dapat mendaftarkan barang melalui formulir.

**Donation registration fields** - Nama dan kategori barang. -
Deskripsi. - Jumlah dan satuan. - Kondisi. - Brand/model (opsional). -
Foto barang. - Dimensi atau berat jika relevan. - Lokasi donatur. -
Metode penyerahan. - Event tujuan (opsional).

**Kategori barang**

  Category         Examples
  ---------------- ----------------------------------------------
  Education        Buku, alat tulis, tas, perlengkapan sekolah.
  Clothing         Pakaian, jaket, seragam.
  Health           Perlengkapan kesehatan non-obat.
  Electronics      Laptop, komputer, perangkat elektronik.
  Household        Peralatan rumah tangga.
  Infrastructure   Meja, kursi, perlengkapan fasilitas.
  Other            Kebutuhan lain yang disetujui admin.

**Item condition** - New. - Like New. - Good. - Fair.

Barang rusak, tidak aman, tidak higienis, kedaluwarsa, atau tidak sesuai
kebutuhan dapat ditolak. Barang kesehatan dan elektronik memerlukan
pemeriksaan tambahan sesuai kategori.

**Donation verification status** - Draft. - Pending Review. - Under
Review. - Revision Required. - Approved. - Rejected. - Cancelled.

Admin dapat memeriksa foto, deskripsi, kondisi, dan jumlah; menyetujui;
meminta foto tambahan atau revisi; serta menolak barang.

Persetujuan pendaftaran bukan berarti barang telah diterima atau menjadi
stok. Barang baru masuk inventaris setelah pemeriksaan fisik.

### 3.5 Inventory & Warehouse Management

**Inventory dashboard** - Total barang diterima. - Stok tersedia. -
Barang dialokasikan. - Barang dikirim. - Barang didistribusikan. -
Barang menunggu inspeksi. - Barang yang memerlukan perhatian khusus.

Setiap inventory item memiliki Inventory ID, Donation Reference, nama
dan kategori barang, jumlah diterima, tersedia, direservasi, dan
dikirim, kondisi, lokasi gudang, tanggal diterima, hasil inspeksi, serta
status.

**Stock movement** - Received. - Reserved. - Released. - Dispatched. -
Adjustment. - Return. - Damage.

Seluruh perubahan stok wajib dicatat dalam inventory transactions.
Jangan hanya memperbarui angka stok tanpa audit trail.

**Warehouse operator dapat:** - Melihat barang yang akan datang. -
Mengonfirmasi penerimaan. - Melakukan inspeksi. - Mengunggah foto
kondisi. - Memasukkan jumlah aktual. - Menentukan lokasi penyimpanan. -
Melakukan stock adjustment dengan alasan. - Menyiapkan barang untuk
pengiriman.

### 3.6 Donation Allocation & Distribution

Sistem menghubungkan inventaris dengan kebutuhan event.

**Allocation process** 1. Yayasan membuat event dan kebutuhan. 2. Admin
memverifikasi event. 3. Sistem menampilkan stok yang sesuai. 4. Admin
memilih barang dan jumlah. 5. Barang direservasi untuk event. 6. Barang
dipersiapkan. 7. Barang dikirim ke yayasan atau titik distribusi.

**Allocation matching** dapat merekomendasikan stok berdasarkan
kategori, spesifikasi, jumlah kebutuhan, kondisi minimum, lokasi tujuan,
prioritas event, dan ketersediaan. Matching bersifat rekomendasi;
keputusan final tetap pada admin.

**Distribution tracking status** - Pending Allocation. - Allocated. -
Preparing. - Ready to Ship. - Shipped. - In Transit. - Delivered. -
Confirmed Received. - Completed.

Informasi pengiriman meliputi Shipment ID, event, yayasan penerima,
daftar barang dan jumlah, kurir, nomor resi, tanggal pengiriman, bukti
pengiriman, dan bukti penerimaan.

Yayasan wajib mengonfirmasi penerimaan. Jika jumlah atau kondisi tidak
sesuai, yayasan dapat membuat discrepancy report.

### 3.7 Volunteer Management System

Volunteer Management adalah pilar utama platform, bukan fitur tambahan.

**Volunteer categories** - Teaching Volunteer. - Medical Support
Volunteer. - Logistics Volunteer. - Construction Volunteer. -
Documentation Volunteer. - Technology Volunteer. - Social Outreach
Volunteer. - General Volunteer.

**Volunteer opportunity information** - Position title. - Event dan
organization. - Description dan responsibilities. - Required skills. -
Minimum age jika diperlukan. - Required experience. - Number of slots. -
Location dan schedule. - Duration dan registration deadline. -
Benefits/facilities.

**Volunteer registration fields** - Nama, nomor telepon, email. - Alasan
bergabung. - Pengalaman dan skills. - Availability. - Emergency contact
jika kegiatan memerlukan.

**Application status** - Applied. - Under Review. - Accepted. -
Waitlisted. - Rejected. - Withdrawn. - Completed. - No Show.

Yayasan dapat melihat pendaftar, memeriksa profil dan skill, menerima
atau menolak, mengelola waiting list, mengirim pengumuman, mencatat
kehadiran, dan mengunggah dokumentasi.

**Volunteer profile** - Riwayat kegiatan. - Total kegiatan. - Skills. -
Organisasi yang pernah diikuti. - Kegiatan selesai. - Jam volunteer
tervalidasi. - Sertifikat.

**Volunteer certificate** dapat memuat Certificate ID, nama volunteer,
nama kegiatan dan yayasan, tanggal, jam yang disahkan, penanggung jawab,
serta URL atau QR verifikasi. Sertifikat hanya diterbitkan setelah
partisipasi divalidasi.

### 3.8 Donation Tracking & Transparency

Donatur dapat melacak perjalanan kontribusi:

1.  Donation Submitted.
2.  Awaiting Verification.
3.  Approved.
4.  Waiting for Shipment.
5.  In Transit to Hub.
6.  Received at Hub.
7.  Quality Inspection.
8.  Available in Inventory.
9.  Allocated to Event.
10. Shipped to Foundation.
11. Delivered.
12. Distribution Completed.

Donatur dapat melihat event penerima, jumlah barang disalurkan, tanggal
distribusi, dokumentasi, dan laporan dampak. Jika barang belum
dialokasikan, tampilkan bahwa barang masih tersimpan di Donation Hub.
Jangan menjanjikan barang untuk event tertentu sebelum alokasi
disetujui.

### 3.9 Impact & Transparency Reports

Yayasan wajib mengirim laporan setelah kegiatan selesai.

Informasi laporan: - Ringkasan kegiatan. - Tanggal pelaksanaan. - Jumlah
penerima manfaat. - Jumlah barang diterima dan disalurkan. - Foto atau
video dokumentasi. - Hasil kegiatan. - Kendala dan evaluasi. - Testimoni
dengan persetujuan.

Impact dashboard menampilkan total barang terkumpul dan disalurkan,
yayasan terverifikasi, event terlaksana, volunteer aktif, jam volunteer
tervalidasi, dan penerima manfaat berdasarkan laporan.

Bedakan angka terverifikasi dari angka yang baru dilaporkan oleh
organisasi.

------------------------------------------------------------------------

## 4. Additional Features

### 4.1 Donation Needs Board

Halaman kebutuhan barang dari seluruh yayasan. Contoh: - Yayasan A
membutuhkan 100 buku bacaan. - Yayasan B membutuhkan 30 meja belajar. -
Yayasan C membutuhkan 20 laptop.

Filter berdasarkan kategori, lokasi, prioritas, deadline, dan jumlah
yang masih dibutuhkan.

### 4.2 Smart Donation Matching

Sistem merekomendasikan event berdasarkan barang donatur. Contoh:
donatur memiliki 15 tas sekolah, lalu sistem menampilkan event yang
membutuhkan tas sekolah. Matching tahap awal menggunakan query
PostgreSQL berdasarkan kategori, spesifikasi, kondisi, lokasi, dan
kebutuhan; AI tidak diperlukan.

### 4.3 Donation Pool Campaign

Admin dapat membuat campaign pengumpulan barang seperti Back to School,
Disaster Relief Supplies, Digital Education Access, atau Healthy Living
for Rural Communities. Satu campaign dapat mengumpulkan barang dari
banyak donatur dan mendistribusikannya ke beberapa yayasan.

### 4.4 Wishlist & Save Event

Pengguna dapat menyimpan event, yayasan, kebutuhan barang, dan volunteer
opportunities.

### 4.5 Notification Center

Notifikasi untuk status verifikasi, pengiriman, penerimaan barang, event
baru, perubahan event, volunteer application, jadwal kegiatan, dan
laporan distribusi. Kanal awal: in-app dan email. WhatsApp integration
menjadi pengembangan lanjutan.

### 4.6 Community & Stories

Konten berupa kisah penerima manfaat, cerita volunteer, perjalanan
donasi, dokumentasi kegiatan, cerita yayasan, dan artikel edukasi
sosial. Konten dimoderasi sebelum dipublikasikan.

### 4.7 Organization Performance Profile

Profil publik yayasan menampilkan informasi organisasi, status
verifikasi, program, event aktif, riwayat kegiatan, laporan dampak, dan
jumlah volunteer. Jangan membuat rating hanya berdasarkan jumlah donasi;
gunakan indikator transparansi dan kelengkapan laporan yang objektif.

### 4.8 Volunteer Skill Matching

Sistem merekomendasikan kegiatan berdasarkan keahlian, misalnya
programming, desain grafis, mengajar, fotografi, atau logistik. Contoh
rekomendasi: mengajar komputer, membuat website yayasan, mendesain
materi edukasi, atau mendokumentasikan kegiatan.

### 4.9 Community Contribution Recognition

Milestone sederhana seperti First Donation, First Volunteer Experience,
Community Supporter, Education Contributor, dan 10 Volunteer Hours.
Hindari leaderboard yang menjadikan kontribusi finansial sebagai
kompetisi.

------------------------------------------------------------------------

## 5. Information Architecture & Page Structure

### 5.1 Public Website

**Landing Page** 1. Hero: headline, deskripsi, CTA Donate Items, CTA
Become Volunteer, foto utama. 2. Impact statistics. 3. How It Works:
Donate, Collect, Distribute, Make an Impact. 4. Featured Donation
Events. 5. Urgent Needs. 6. Volunteer Opportunities. 7. Featured
Foundations. 8. Impact Stories. 9. Final CTA. 10. Footer: About,
Contact, FAQ, Privacy Policy, Terms, Social Media.

Landing page harus human-centered. Gunakan foto manusia, aktivitas
sosial, pendidikan, dan distribusi bantuan; hindari kesan seperti
e-commerce.

**Explore Events** - Search. - Filter kategori, lokasi, dan status. -
Sort terbaru atau prioritas. - Event cards dan pagination.

**Event Detail** - Informasi event lengkap, kebutuhan, progress,
yayasan, lokasi, volunteer, timeline, dan CTA.

**Explore Foundations** - Daftar yayasan terverifikasi.

**Foundation Detail** - Profil, program, dan riwayat kegiatan.

**Volunteer Opportunities** - Daftar kesempatan volunteer.

**Volunteer Detail** - Informasi posisi dan formulir pendaftaran.

**Donation Needs** - Daftar kebutuhan barang.

**Stories & Impact** - Dokumentasi dan laporan dampak.

**About Us** - Visi, misi, dan cara kerja platform.

### 5.2 Authenticated User Pages

**Donor Dashboard** - Overview kontribusi. - Active donations dan
status. - Recent activity. - Saved events. - Recommended events. -
Impact summary.

**My Donations** - Daftar donasi, pencarian, filter status, detail, dan
tracking.

**Register Donation** Form multi-step: 1. Item information. 2. Condition
and quantity. 3. Upload photos. 4. Shipping method. 5. Review and
submit.

**Volunteer Dashboard** - Upcoming activities. - Application status. -
Recommended opportunities. - Volunteer history. - Verified hours. -
Certificates.

**My Applications** - Daftar pendaftaran volunteer.

**Profile & Settings** - Personal information. - Profile photo. -
Contact information. - Skills. - Password. - Notification preferences. -
Privacy settings.

### 5.3 Foundation Dashboard

-   **Overview:** Active events, pending applications, donation
    requests, incoming shipments, completed distributions, volunteer
    statistics.
-   **Organization Profile:** Informasi, dokumen legal, status
    verifikasi, anggota dan staf.
-   **Event Management:** Create, edit, submit, dan pantau status event.
-   **Donation Requests:** Buat kebutuhan barang, pantau alokasi,
    konfirmasi penerimaan, dan laporkan selisih.
-   **Volunteer Management:** Buat posisi, review aplikasi, seleksi,
    attendance, dan komunikasi.
-   **Distribution Reports:** Buat laporan, unggah foto, catat penerima
    manfaat, dan submit laporan akhir.

### 5.4 Administrator Dashboard

-   **Overview:** Users, foundations, pending verifications, events,
    item reviews, stock, shipments, volunteer activities.
-   **Verification Center:** Foundation, event, dan item verification.
-   **Donation Management:** Donation records, shipment monitoring,
    inspection, history.
-   **Warehouse & Inventory:** Stock, movement, storage, allocation,
    adjustment.
-   **Distribution Management:** Allocation, shipment, delivery
    confirmation.
-   **Volunteer Management:** Records, participation, reports,
    certificates.
-   **Content Management:** Homepage, stories, campaigns, banners, FAQ.
-   **Reports & Analytics:** Donation, distribution, foundation,
    volunteer, geographic analytics.
-   **System Settings:** Users, roles, permissions, audit logs,
    notifications, warehouse configuration.

------------------------------------------------------------------------

## 6. User Journeys & End-to-End Workflows

### 6.1 Donor Journey

1.  User mengunjungi landing page.
2.  User mengeksplorasi event.
3.  User register atau login.
4.  User memilih event atau general donation.
5.  User mengisi informasi barang.
6.  User mengunggah foto.
7.  User submit donasi.
8.  Admin melakukan review.
9.  User menerima approval atau revision request.
10. User memperoleh kode donasi dan instruksi pengiriman.
11. User mengirim barang dan memasukkan nomor resi.
12. Admin mengonfirmasi penerimaan fisik.
13. Warehouse Operator melakukan inspeksi.
14. Barang yang lolos masuk inventaris.
15. Admin mengalokasikan barang.
16. User menerima pembaruan alokasi.
17. User melihat laporan distribusi setelah kegiatan selesai.

### 6.2 Foundation Journey

1.  Foundation membuat akun.
2.  Foundation mendaftarkan organisasi.
3.  Foundation mengirim dokumen.
4.  Admin memverifikasi.
5.  Foundation menerima approval.
6.  Foundation mengakses dashboard.
7.  Foundation membuat event.
8.  Foundation mendefinisikan penerima dan kebutuhan barang.
9.  Foundation submit event.
10. Admin review dan approve.
11. Event dipublikasikan.
12. Donatur berkontribusi.
13. Foundation memantau alokasi.
14. Foundation mengonfirmasi penerimaan.
15. Foundation mendistribusikan barang.
16. Foundation mengirim impact report.
17. Event ditandai selesai setelah pemeriksaan administratif.

### 6.3 Volunteer Journey

1.  User register.
2.  User melengkapi profil dan skills.
3.  User mengeksplorasi volunteer opportunities.
4.  User membuka detail posisi.
5.  User submit aplikasi.
6.  Foundation melakukan review.
7.  User menerima hasil seleksi.
8.  Volunteer yang diterima memperoleh detail kegiatan.
9.  User menghadiri kegiatan.
10. Foundation mencatat kehadiran.
11. Kegiatan selesai.
12. Foundation memvalidasi partisipasi.
13. Volunteer menerima sertifikat jika diterbitkan.

### 6.4 Admin Journey

Prioritas operasional: 1. Review foundation registrations. 2. Review
donation events. 3. Review item donations. 4. Monitor incoming goods. 5.
Perform item inspection. 6. Manage inventory. 7. Match inventory to
approved needs. 8. Prepare shipment. 9. Monitor distribution. 10.
Validate reports.

------------------------------------------------------------------------

## 7. Database Design --- PostgreSQL

### 7.1 Database Design Principles

-   Gunakan UUID sebagai primary key untuk entitas utama.
-   Gunakan ENUM atau VARCHAR tervalidasi untuk status.
-   Gunakan DECIMAL untuk nilai numerik yang membutuhkan presisi.
-   Gunakan TIMESTAMPTZ untuk timestamp.
-   Gunakan JSONB hanya untuk metadata fleksibel, bukan menggantikan
    relational structure.
-   Gunakan soft deletes untuk entitas tertentu.
-   Simpan seluruh perubahan inventaris sebagai transaksi.
-   Terapkan foreign key constraints.
-   Gunakan database transactions untuk alokasi dan perubahan stok.

### 7.2 Core Tables

#### 1. users

  Column              Type
  ------------------- ------------------
  id                  UUID PK
  name                VARCHAR
  email               VARCHAR UNIQUE
  password            VARCHAR
  phone               VARCHAR NULL
  avatar              VARCHAR NULL
  email_verified_at   TIMESTAMPTZ NULL
  status              VARCHAR
  created_at          TIMESTAMPTZ
  updated_at          TIMESTAMPTZ

#### 2. roles

  Column        Type
  ------------- ----------------
  id            BIGINT PK
  name          VARCHAR UNIQUE
  description   TEXT

#### 3. user_roles

  Column    Type
  --------- -----------
  user_id   UUID FK
  role_id   BIGINT FK

#### 4. user_profiles

  Column        Type
  ------------- ----------------
  id            UUID PK
  user_id       UUID FK UNIQUE
  birth_date    DATE NULL
  address       TEXT NULL
  city          VARCHAR NULL
  province      VARCHAR NULL
  postal_code   VARCHAR NULL
  bio           TEXT NULL
  skills        JSONB NULL

#### 5. foundations

  Column                Type
  --------------------- ------------------
  id                    UUID PK
  owner_user_id         UUID FK
  name                  VARCHAR
  slug                  VARCHAR UNIQUE
  description           TEXT
  logo                  VARCHAR NULL
  email                 VARCHAR
  phone                 VARCHAR
  website               VARCHAR NULL
  address               TEXT
  city                  VARCHAR
  province              VARCHAR
  verification_status   VARCHAR
  verified_at           TIMESTAMPTZ NULL
  created_at            TIMESTAMPTZ
  updated_at            TIMESTAMPTZ

#### 6. foundation_members

  Column          Type
  --------------- ------------------
  id              UUID PK
  foundation_id   UUID FK
  user_id         UUID FK
  role            VARCHAR
  status          VARCHAR
  joined_at       TIMESTAMPTZ NULL

#### 7. foundation_documents

  Column                Type
  --------------------- --------------
  id                    UUID PK
  foundation_id         UUID FK
  document_type         VARCHAR
  file_path             VARCHAR
  verification_status   VARCHAR
  reviewed_by           UUID FK NULL
  review_notes          TEXT NULL
  uploaded_at           TIMESTAMPTZ

#### 8. events

  Column               Type
  -------------------- ------------------
  id                   UUID PK
  foundation_id        UUID FK
  created_by           UUID FK
  title                VARCHAR
  slug                 VARCHAR UNIQUE
  description          TEXT
  objectives           TEXT
  cover_image          VARCHAR NULL
  category_id          UUID FK
  location_id          UUID FK
  beneficiary_count    INTEGER
  registration_start   TIMESTAMPTZ
  registration_end     TIMESTAMPTZ
  distribution_date    DATE NULL
  status               VARCHAR
  published_at         TIMESTAMPTZ NULL
  created_at           TIMESTAMPTZ
  updated_at           TIMESTAMPTZ

#### 9. event_locations

  Column         Type
  -------------- --------------
  id             UUID PK
  event_id       UUID FK
  province       VARCHAR
  regency        VARCHAR
  district       VARCHAR
  village        VARCHAR
  address        TEXT NULL
  latitude       DECIMAL NULL
  longitude      DECIMAL NULL
  access_notes   TEXT NULL

#### 10. event_requirements

  Column               Type
  -------------------- -------------------
  id                   UUID PK
  event_id             UUID FK
  item_category_id     UUID FK
  item_name            VARCHAR
  description          TEXT
  quantity_target      INTEGER
  quantity_allocated   INTEGER DEFAULT 0
  minimum_condition    VARCHAR
  priority             VARCHAR
  unit                 VARCHAR
  status               VARCHAR

#### 11. item_categories

  Column        Type
  ------------- ----------------
  id            UUID PK
  name          VARCHAR
  slug          VARCHAR UNIQUE
  description   TEXT NULL
  is_active     BOOLEAN

#### 12. donations

  Column                Type
  --------------------- ------------------
  id                    UUID PK
  reference_code        VARCHAR UNIQUE
  donor_id              UUID FK
  event_id              UUID FK NULL
  shipping_method       VARCHAR
  shipping_status       VARCHAR
  submission_status     VARCHAR
  shipping_address_id   UUID FK NULL
  submitted_at          TIMESTAMPTZ NULL
  approved_at           TIMESTAMPTZ NULL
  created_at            TIMESTAMPTZ

#### 13. donation_items

  Column              Type
  ------------------- --------------
  id                  UUID PK
  donation_id         UUID FK
  category_id         UUID FK
  name                VARCHAR
  description         TEXT
  quantity_declared   INTEGER
  condition           VARCHAR
  unit                VARCHAR
  weight              DECIMAL NULL
  inspection_status   VARCHAR
  inspection_notes    TEXT NULL

#### 14. donation_item_images

  Column             Type
  ------------------ ---------
  id                 UUID PK
  donation_item_id   UUID FK
  image_path         VARCHAR
  sort_order         INTEGER

#### 15. warehouses

  Column     Type
  ---------- ---------
  id         UUID PK
  name       VARCHAR
  address    TEXT
  city       VARCHAR
  province   VARCHAR
  status     VARCHAR

#### 16. warehouse_locations

  Column         Type
  -------------- --------------
  id             UUID PK
  warehouse_id   UUID FK
  code           VARCHAR
  name           VARCHAR NULL
  description    TEXT NULL

#### 17. inventory_items

  Column                  Type
  ----------------------- --------------
  id                      UUID PK
  donation_item_id        UUID FK
  warehouse_id            UUID FK
  warehouse_location_id   UUID FK NULL
  item_name               VARCHAR
  condition               VARCHAR
  quantity_received       INTEGER
  quantity_available      INTEGER
  quantity_reserved       INTEGER
  quantity_dispatched     INTEGER
  status                  VARCHAR
  received_at             TIMESTAMPTZ

#### 18. inventory_transactions

  Column              Type
  ------------------- -------------
  id                  UUID PK
  inventory_item_id   UUID FK
  transaction_type    VARCHAR
  quantity            INTEGER
  reference_type      VARCHAR
  reference_id        UUID
  performed_by        UUID FK
  notes               TEXT NULL
  created_at          TIMESTAMPTZ

Transaction types: RECEIVE, RESERVE, RELEASE, DISPATCH, ADJUSTMENT,
RETURN, DAMAGE.

#### 19. allocations

  Column          Type
  --------------- -------------
  id              UUID PK
  event_id        UUID FK
  foundation_id   UUID FK
  allocated_by    UUID FK
  status          VARCHAR
  notes           TEXT NULL
  allocated_at    TIMESTAMPTZ

#### 20. allocation_items

  Column                 Type
  ---------------------- ---------
  id                     UUID PK
  allocation_id          UUID FK
  inventory_item_id      UUID FK
  event_requirement_id   UUID FK
  quantity               INTEGER

#### 21. shipments

  Column                Type
  --------------------- ------------------
  id                    UUID PK
  shipment_code         VARCHAR UNIQUE
  allocation_id         UUID FK
  warehouse_id          UUID FK
  destination_address   TEXT
  courier_name          VARCHAR NULL
  tracking_number       VARCHAR NULL
  status                VARCHAR
  shipped_at            TIMESTAMPTZ NULL
  delivered_at          TIMESTAMPTZ NULL
  received_by           UUID FK NULL

#### 22. shipment_items

  Column              Type
  ------------------- ---------
  id                  UUID PK
  shipment_id         UUID FK
  inventory_item_id   UUID FK
  quantity            INTEGER

#### 23. shipment_events

  Column          Type
  --------------- --------------
  id              UUID PK
  shipment_id     UUID FK
  status          VARCHAR
  description     TEXT
  location        VARCHAR NULL
  evidence_path   VARCHAR NULL
  recorded_by     UUID FK NULL
  recorded_at     TIMESTAMPTZ

#### 24. volunteer_opportunities

  Column                  Type
  ----------------------- -------------
  id                      UUID PK
  event_id                UUID FK
  title                   VARCHAR
  description             TEXT
  required_skills         JSONB NULL
  slots                   INTEGER
  location                TEXT
  start_date              TIMESTAMPTZ
  end_date                TIMESTAMPTZ
  registration_deadline   TIMESTAMPTZ
  status                  VARCHAR

#### 25. volunteer_applications

  Column           Type
  ---------------- ------------------
  id               UUID PK
  opportunity_id   UUID FK
  user_id          UUID FK
  motivation       TEXT
  experience       TEXT NULL
  status           VARCHAR
  applied_at       TIMESTAMPTZ
  reviewed_at      TIMESTAMPTZ NULL

Unique constraint: opportunity_id + user_id.

#### 26. volunteer_attendances

  Column              Type
  ------------------- ------------------
  id                  UUID PK
  application_id      UUID FK
  check_in_at         TIMESTAMPTZ NULL
  check_out_at        TIMESTAMPTZ NULL
  attendance_status   VARCHAR
  verified_by         UUID FK NULL
  notes               TEXT NULL

#### 27. volunteer_certificates

  Column               Type
  -------------------- ----------------
  id                   UUID PK
  application_id       UUID FK
  certificate_number   VARCHAR UNIQUE
  certificate_path     VARCHAR
  volunteer_hours      DECIMAL
  issued_by            UUID FK
  issued_at            TIMESTAMPTZ

#### 28. impact_reports

  Column                  Type
  ----------------------- ------------------
  id                      UUID PK
  event_id                UUID FK
  foundation_id           UUID FK
  beneficiaries_reached   INTEGER
  items_distributed       INTEGER
  report_summary          TEXT
  challenges              TEXT NULL
  outcome                 TEXT
  status                  VARCHAR
  submitted_at            TIMESTAMPTZ NULL
  reviewed_by             UUID FK NULL

#### 29. impact_report_media

  Column             Type
  ------------------ -----------
  id                 UUID PK
  impact_report_id   UUID FK
  media_path         VARCHAR
  media_type         VARCHAR
  caption            TEXT NULL

#### 30. notifications

  Column       Type
  ------------ ------------------
  id           UUID PK
  user_id      UUID FK
  type         VARCHAR
  title        VARCHAR
  message      TEXT
  data         JSONB NULL
  read_at      TIMESTAMPTZ NULL
  created_at   TIMESTAMPTZ

#### 31. audit_logs

  Column        Type
  ------------- --------------
  id            UUID PK
  user_id       UUID FK NULL
  action        VARCHAR
  entity_type   VARCHAR
  entity_id     UUID NULL
  old_values    JSONB NULL
  new_values    JSONB NULL
  ip_address    INET NULL
  created_at    TIMESTAMPTZ

### 7.3 Entity Relationships

-   User 1:N Donations.
-   User M:N Roles.
-   User M:N Foundations through Foundation Members.
-   Foundation 1:N Events.
-   Event 1:N Event Requirements.
-   Event 1:N Volunteer Opportunities.
-   Event 1:1 Impact Report (final report).
-   Donation 1:N Donation Items.
-   Donation Item 1:N Inventory Items (inventory lots).
-   Warehouse 1:N Inventory Items.
-   Inventory Item 1:N Inventory Transactions.
-   Event 1:N Allocations.
-   Allocation 1:N Allocation Items.
-   Allocation 1:N Shipments.
-   Shipment 1:N Shipment Items.
-   Shipment 1:N Shipment Events.
-   Volunteer Opportunity 1:N Applications.
-   Volunteer Application 1:1 Attendance.
-   Volunteer Application 1:0..1 Certificate.

**Database implementation notes** - Gunakan unique constraint untuk kode
referensi. - Gunakan CHECK constraint agar jumlah stok tidak negatif. -
Alokasi stok harus menggunakan database transaction dan row locking
(`SELECT ... FOR UPDATE`) untuk menghindari double allocation. - Jumlah
stok tersedia, reserved, dan dispatched harus konsisten dengan inventory
transactions. - Gunakan soft delete hanya pada data yang boleh
diarsipkan, bukan untuk menghilangkan jejak transaksi.

------------------------------------------------------------------------

## 8. System Business Rules

### 8.1 Foundation Rules

1.  Yayasan harus memiliki akun.
2.  Yayasan wajib melengkapi dokumen.
3.  Yayasan tidak dapat mempublikasikan event sebelum diverifikasi.
4.  Yayasan hanya dapat mengelola organisasi tempat dirinya menjadi
    anggota.
5.  Yayasan wajib mengirim laporan kegiatan.
6.  Yayasan dapat ditangguhkan jika melanggar kebijakan.

### 8.2 Event Rules

1.  Event harus disetujui admin.
2.  Event harus memiliki tujuan yang jelas.
3.  Event harus memiliki penerima manfaat.
4.  Event harus memiliki lokasi penyaluran.
5.  Event harus memiliki timeline.
6.  Event harus memiliki setidaknya satu kebutuhan barang atau program
    volunteer.
7.  Event yang memiliki transaksi aktif tidak boleh dihapus begitu saja.
8.  Perubahan penting setelah approval dapat memerlukan verifikasi
    ulang.

### 8.3 Donation Rules

1.  Setiap donasi harus didaftarkan.
2.  Barang harus melewati verifikasi awal.
3.  Barang yang disetujui belum otomatis masuk inventaris.
4.  Barang hanya menjadi stok setelah pemeriksaan fisik.
5.  Jumlah aktual dapat berbeda dari jumlah yang didaftarkan.
6.  Admin dapat menolak barang saat pemeriksaan fisik.
7.  Barang yang tidak layak tidak boleh masuk stok tersedia.
8.  Donasi umum dapat dialokasikan ke event yang sesuai.
9.  Donasi yang ditujukan untuk event tertentu harus mengikuti aturan
    alokasi yang disetujui.
10. Semua perubahan stok wajib tercatat.

### 8.4 Inventory Rules

1.  Stok tersedia tidak boleh negatif.
2.  Barang yang sudah direservasi tidak boleh dialokasikan dua kali.
3.  Barang yang sudah dikirim tidak dapat langsung dikembalikan ke stok
    tersedia.
4.  Barang yang dikembalikan harus melalui pemeriksaan ulang.
5.  Stock adjustment wajib memiliki alasan dan aktor yang bertanggung
    jawab.

### 8.5 Volunteer Rules

1.  Volunteer harus memiliki akun.
2.  Pendaftaran hanya dapat dilakukan selama periode pendaftaran.
3.  Jumlah peserta tidak boleh melebihi slot tanpa persetujuan khusus.
4.  Yayasan bertanggung jawab melakukan seleksi.
5.  Attendance harus diverifikasi.
6.  Sertifikat hanya diberikan kepada peserta yang memenuhi persyaratan.
7.  Data volunteer tidak boleh ditampilkan secara publik tanpa
    persetujuan.

------------------------------------------------------------------------

## 9. UI/UX & Design Requirements

### 9.1 Design Reference

`DESIGN.md` adalah satu-satunya sumber kebenaran untuk identitas visual.
Sebelum implementasi, developer wajib membaca: - Color palette. -
Typography. - Spacing scale. - Border radius. - Shadows. - Component
styles. - Layout guidelines. - Image treatment. - Animation. -
Responsive breakpoints.

Jangan menetapkan design system baru yang bertentangan dengan dokumen
tersebut.

### 9.2 Visual Direction

Karakter pengalaman produk: - Human-centered. - Trustworthy. - Warm and
approachable. - Social impact oriented. - Clean and modern. -
Accessible. - Content-driven.

  Area                   Visual Experience
  ---------------------- ------------------------------------------------------
  Landing Page           Emotional storytelling, photography, clear CTA.
  Explore Events         Editorial-style cards and discovery.
  Event Detail           Detailed information and clear contribution actions.
  Donation Form          Simple, guided, multi-step experience.
  Donor Dashboard        Personal contribution journey.
  Volunteer Pages        Community-oriented and engaging.
  Foundation Dashboard   Operational and data-oriented.
  Admin Dashboard        Dense but organized management interface.
  Inventory              Table-oriented operational interface.

### 9.3 Photography & Image Requirements

Website wajib menyediakan ruang foto yang cukup. Prioritaskan: - Foto
kegiatan sosial. - Foto pendidikan. - Foto distribusi barang. - Foto
volunteer. - Foto fasilitas masyarakat. - Foto lingkungan daerah 3T. -
Foto barang donasi.

Placeholder image boleh digunakan selama development, tetapi konten demo
harus ditandai jelas. Jangan menggunakan foto dummy seolah-olah
merupakan dokumentasi kegiatan nyata. Gunakan rasio gambar konsisten,
object-fit yang sesuai, fallback image, dan alt text.

**Suggested image placement** - Landing: hero image, event cards,
foundation cards, impact stories. - Event detail: large cover,
supporting gallery, location, activity documentation. - Foundation
profile: organization cover, logo, program photos. - Volunteer: activity
and community collaboration photos. - Donation: item photographs.

### 9.4 UX Requirements

1.  Navigasi sederhana.
2.  CTA utama jelas.
3.  Pengguna tidak perlu memahami seluruh sistem untuk mulai berdonasi.
4.  Form memiliki validasi dan petunjuk.
5.  Status menggunakan label yang mudah dipahami.
6.  Empty states informatif.
7.  Loading states tersedia.
8.  Error messages jelas.
9.  Konfirmasi untuk tindakan penting.
10. Hindari informasi berlebihan dalam satu layar.
11. Dashboard menampilkan informasi sesuai role.
12. Pengguna selalu mengetahui langkah selanjutnya.

### 9.5 Responsive Design

Wajib mendukung: - Mobile 320--375 px. - Mobile 375--430 px. - Tablet. -
Laptop. - Desktop.

Mobile-first requirements: - Mobile navigation. - Form mudah
digunakan. - Card berubah menjadi satu kolom. - Tabel menggunakan card
view atau horizontal overflow terkontrol. - Tombol mudah dijangkau. -
Tidak ada horizontal overflow. - Modal menyesuaikan layar. - Gambar
tidak terpotong secara tidak wajar.

### 9.6 Accessibility

-   Semantic HTML.
-   Keyboard navigation.
-   Accessible form labels.
-   Visible focus states.
-   Sufficient color contrast.
-   Alt text.
-   Error descriptions.
-   Touch target yang nyaman.
-   Status tidak hanya dibedakan melalui warna.

Target pedoman: WCAG 2.2 AA.

------------------------------------------------------------------------

## 10. Technical Architecture

### 10.1 Technology Stack

  Layer            Technology
  ---------------- --------------------------
  Backend          PHP + Laravel
  Frontend         PHP Blade
  Styling          Tailwind CSS
  Database         PostgreSQL
  JavaScript       Alpine.js (optional)
  Asset Bundler    Vite
  Authentication   Laravel Breeze / Fortify
  Authorization    Laravel Policies / Gates
  Queue            Laravel Queue
  Cache            Laravel Cache
  File Storage     Laravel Filesystem
  Email            Laravel Mail
  Testing          PHPUnit / Pest

Jangan menggunakan React, Next.js, Vue SPA, atau backend framework lain
sebagai pengganti stack yang ditentukan.

### 10.2 Recommended Laravel Structure

``` text
app/
├── Models/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Middleware/
├── Policies/
├── Services/
├── Actions/
├── Enums/
├── Events/
├── Listeners/
├── Notifications/
├── Jobs/
└── Support/

resources/
└── views/
    ├── layouts/
    ├── components/
    └── pages/
        ├── public/
        ├── donor/
        ├── volunteer/
        ├── foundation/
        ├── admin/
        └── warehouse/

routes/
├── web.php
├── auth.php
├── donor.php
├── foundation.php
├── volunteer.php
├── admin.php
└── warehouse.php

database/
├── migrations/
├── factories/
└── seeders/
```

### 10.3 Architecture Principles

-   Thin controllers.
-   Business logic in service/action classes.
-   Form Request validation.
-   Policies for authorization.
-   Eloquent relationships.
-   Database transactions for inventory.
-   Queue jobs for notifications and heavy operations.
-   Reusable Blade components.
-   Named routes.
-   Centralized status enums.
-   Service layer for logistics and allocation operations.

### 10.4 File Management

Gunakan private storage untuk: - Foundation documents. - Identity
documents. - Internal inspection photographs. - Sensitive beneficiary
information.

Public storage hanya untuk: - Approved event covers. - Public foundation
logos. - Published impact report media. - Public content images.

Private documents hanya dapat diakses melalui authorized controller atau
temporary signed URL.

### 10.5 Security

-   CSRF protection.
-   Authentication.
-   Role and permission authorization.
-   Ownership checks.
-   Password hashing.
-   Email verification.
-   Rate limiting.
-   Server-side validation.
-   Secure file upload validation.
-   MIME type checking.
-   File size limits.
-   Protection against mass assignment.
-   SQL injection protection melalui parameterized queries.
-   XSS prevention.
-   Audit logging.
-   HTTPS in production.
-   Secure session configuration.
-   Backup and recovery procedures.

Tambahkan perlindungan terhadap akses lintas yayasan dan akses antar
pengguna.

------------------------------------------------------------------------

## 11. Administrative Governance

### 11.1 Verification Governance

Admin harus memiliki kemampuan: - Approve. - Reject. - Request
revision. - Suspend. - Reactivate.

Setiap tindakan penting wajib mencatat: - Admin ID. - Timestamp. -
Reason. - Related entity. - Previous status. - New status.

### 11.2 Beneficiary Privacy

Informasi penerima manfaat tidak seluruhnya boleh ditampilkan secara
publik: - Lokasi umum dapat ditampilkan. - Alamat rumah penerima tidak
boleh ditampilkan. - Identitas anak-anak harus dilindungi. - Foto
penerima harus memiliki persetujuan yang sesuai. - Informasi kesehatan
tidak boleh dipublikasikan sembarangan.

### 11.3 Complaint & Reporting

Pengguna dapat melaporkan: - Yayasan mencurigakan. - Event tidak
valid. - Penyalahgunaan barang. - Informasi menyesatkan. - Perilaku
tidak pantas saat volunteer.

Admin dapat mengelola laporan dan menindaklanjuti kasus.

### 11.4 Dispute Management

Sediakan mekanisme untuk: - Barang tidak sesuai. - Barang rusak saat
pengiriman. - Jumlah barang tidak sesuai. - Pengiriman gagal. - Yayasan
tidak mengonfirmasi penerimaan.

Semua kasus memiliki status dan catatan penyelesaian.

------------------------------------------------------------------------

## 12. Analytics & Reporting

### 12.1 Platform Analytics

-   Total registered users.
-   Total verified foundations.
-   Total active events.
-   Total registered donations.
-   Total received items.
-   Total distributed items.
-   Total active volunteers.
-   Total completed volunteer hours.
-   Total reported beneficiaries.

### 12.2 Donation Analytics

-   Donation by category.
-   Donation by province.
-   Donation by condition.
-   Donation acceptance rate.
-   Average inspection time.
-   Average time from receipt to allocation.
-   Average time from dispatch to delivery.

### 12.3 Foundation Analytics

-   Total events.
-   Completed events.
-   Pending reports.
-   Total beneficiaries reported.
-   Donation requirements fulfilled.
-   Volunteer participation.

### 12.4 Geographic Analytics

Sediakan visualisasi peta Indonesia untuk: - Sebaran event. - Sebaran
yayasan. - Sebaran distribusi. - Wilayah dengan kebutuhan tinggi.

Tahap awal dapat menampilkan lokasi umum program, bukan alamat pribadi
penerima.

------------------------------------------------------------------------

## 13. MVP Scope & Development Priority

Pengembangan dilakukan bertahap. Prioritaskan alur donasi dan volunteer
yang benar-benar berjalan dari awal sampai akhir.

### Phase 1 --- Core Platform Foundation

**Priority: Critical**

-   Authentication.
-   Role management.
-   User profile.
-   Foundation registration.
-   Foundation verification.
-   Public landing page.
-   Event listing.
-   Event detail.
-   Event submission.
-   Event verification.

**Acceptance criteria** - User dapat register dan login. - Yayasan dapat
mendaftar. - Admin dapat memverifikasi yayasan. - Yayasan terverifikasi
dapat membuat event. - Event hanya tampil setelah approval.

### Phase 2 --- Donation Management

**Priority: Critical**

-   Donation registration.
-   Item image upload.
-   Donation verification.
-   Donation reference code.
-   Shipping instructions.
-   Shipping tracking input.
-   Incoming donation management.
-   Physical inspection.
-   Inventory creation.

**Acceptance criteria** - Donatur dapat mendaftarkan barang. - Admin
dapat memverifikasi barang. - Donatur memperoleh kode donasi. - Admin
dapat mengonfirmasi penerimaan. - Barang yang lolos inspeksi masuk
inventaris.

### Phase 3 --- Inventory & Distribution

**Priority: Critical**

-   Warehouse management.
-   Inventory dashboard.
-   Inventory transactions.
-   Event requirement management.
-   Allocation.
-   Shipment management.
-   Delivery confirmation.
-   Donation tracking.

**Acceptance criteria** - Admin dapat mengelola stok. - Admin dapat
mengalokasikan barang. - Sistem mencegah double allocation. - Admin
dapat membuat shipment. - Yayasan dapat mengonfirmasi penerimaan.

### Phase 4 --- Volunteer Management

**Priority: High**

-   Volunteer profile.
-   Volunteer opportunities.
-   Volunteer application.
-   Application management.
-   Acceptance/rejection.
-   Attendance.
-   Volunteer history.

**Acceptance criteria** - Yayasan dapat membuka lowongan volunteer. -
User dapat mendaftar. - Yayasan dapat menyeleksi. - Kehadiran dapat
dicatat. - Riwayat volunteer tersimpan.

### Phase 5 --- Impact & Transparency

**Priority: High**

-   Impact reports.
-   Report verification.
-   Donation history.
-   Public impact dashboard.
-   Foundation public profile.
-   Volunteer certificates.
-   Community stories.

**Acceptance criteria** - Yayasan dapat membuat laporan. - Admin dapat
memverifikasi laporan. - Donatur dapat melihat hasil penyaluran. -
Statistik publik berasal dari data yang dapat dipertanggungjawabkan.

### Phase 6 --- Advanced Features

**Priority: Medium / Future**

-   Smart donation matching.
-   Donation needs board.
-   Scheduled pickup.
-   Drop-off point management.
-   Multiple warehouses.
-   Logistics partner integration.
-   WhatsApp notifications.
-   Volunteer skill matching.
-   Geographic impact analytics.
-   Community contribution badges.
-   Campaign management.

------------------------------------------------------------------------

## 14. MVP Out of Scope

Untuk menghindari kompleksitas berlebihan, fitur berikut tidak perlu
dibuat pada tahap pertama:

1.  Financial donation atau crowdfunding uang.
2.  Payment gateway.
3.  Real-time courier API integration.
4.  AI-based donation matching.
5.  Automated beneficiary verification.
6.  Complex warehouse ERP.
7.  Mobile native application.
8.  Real-time GPS tracking.
9.  Public social media feed.
10. Gamified donation leaderboard.

Fokus awal adalah donasi barang dan volunteer.

------------------------------------------------------------------------

## 15. Non-Functional Requirements

### Performance

-   Halaman publik memiliki waktu respons yang baik.
-   Gunakan pagination.
-   Optimalkan gambar.
-   Gunakan database indexing.
-   Hindari N+1 queries.
-   Gunakan queue untuk proses berat.
-   Gunakan caching untuk data publik yang sering diakses.

### Reliability

-   Database backup rutin.
-   Transaction safety untuk stok.
-   Audit trail.
-   Error logging.
-   Recovery mechanism.

### Scalability

-   Mendukung penambahan yayasan.
-   Mendukung penambahan warehouse.
-   Mendukung peningkatan jumlah event.
-   Mendukung pertumbuhan inventaris.
-   Mendukung penambahan integrasi logistik.

### Maintainability

-   Modular codebase.
-   Consistent naming.
-   Reusable components.
-   Clear service boundaries.
-   Database migrations.
-   Automated testing.
-   Technical documentation.

------------------------------------------------------------------------

## 16. Key Performance Indicators (KPI)

  -----------------------------------------------------------------------
  KPI                                 Measurement
  ----------------------------------- -----------------------------------
  Verified Foundations                Jumlah yayasan yang berhasil
                                      diverifikasi.

  Active Donation Events              Event yang sedang berjalan.

  Item Collection                     Jumlah barang yang diterima.

  Item Distribution                   Jumlah barang yang berhasil
                                      disalurkan.

  Donation Fulfillment Rate           Persentase kebutuhan barang yang
                                      terpenuhi.

  Delivery Success Rate               Persentase pengiriman yang berhasil
                                      dikonfirmasi.

  Active Volunteers                   Jumlah volunteer yang aktif
                                      berpartisipasi.

  Volunteer Completion Rate           Persentase pendaftar diterima yang
                                      menyelesaikan kegiatan.

  Report Submission Rate              Persentase event selesai yang
                                      memiliki laporan.

  Beneficiaries Reached               Total penerima manfaat berdasarkan
                                      laporan tervalidasi.
  -----------------------------------------------------------------------

KPI harus menggunakan definisi dan periode pengukuran yang konsisten.

------------------------------------------------------------------------

## 17. Definition of Done

### General

-   Website berjalan menggunakan Laravel.
-   PostgreSQL dapat dikonfigurasi.
-   Migration dapat dijalankan dari database kosong.
-   Seeder tersedia.
-   Semua route utama berfungsi.
-   Responsive di desktop dan mobile.
-   Tidak ada broken navigation.
-   Tidak ada error Blade yang diketahui.

### Authentication

-   Register, login, dan logout berfungsi.
-   Role-based access berjalan.
-   User tidak dapat mengakses data pengguna lain.

### Foundation

-   Registration berfungsi.
-   Document upload berfungsi.
-   Verification workflow berfungsi.
-   Event submission berfungsi.
-   Admin approval berfungsi.

### Donation

-   Item submission berfungsi.
-   Admin verification berfungsi.
-   Shipping information dapat dikelola.
-   Incoming item inspection berfungsi.
-   Inventory dapat diperbarui dengan benar.

### Inventory & Distribution

-   Stock movement tercatat.
-   Alokasi barang berfungsi.
-   Double allocation dicegah.
-   Shipment dapat dibuat.
-   Delivery confirmation berfungsi.

### Volunteer

-   Opportunity creation berfungsi.
-   Application berfungsi.
-   Selection berfungsi.
-   Attendance dapat dicatat.

### Impact

-   Report dapat dibuat.
-   Admin dapat melakukan review.
-   Public impact data sesuai dengan sumbernya.

### Security

-   Authorization diuji.
-   File upload divalidasi.
-   Sensitive documents tidak dapat diakses publik.
-   Audit log tersedia.
-   Input tervalidasi.

------------------------------------------------------------------------

## 18. Final Product Recommendation

Platform sebaiknya tidak diposisikan sebagai website donasi barang
biasa.

**Positioning:**

> A Digital Ecosystem for Social Impact, Connecting Resources,
> Communities, and People.

Tiga pilar utama:

### 1. Give --- Donation Ecosystem

Mempertemukan orang yang memiliki sumber daya dengan masyarakat yang
membutuhkan.

### 2. Participate --- Volunteer Ecosystem

Memberikan kesempatan kepada siapa pun untuk berkontribusi melalui
waktu, tenaga, dan keahlian.

### 3. Empower --- Foundation Ecosystem

Membantu yayasan menjalankan program sosial dengan dukungan teknologi,
transparansi, dan pengelolaan sumber daya yang lebih baik.

**Core differentiators** 1. Centralized Donation Pool: barang
dikumpulkan dan dikelola secara terpusat sebelum didistribusikan. 2.
Verified Organizations: setiap yayasan dan event melewati proses
verifikasi. 3. Transparent Donation Tracking: donatur dapat mengetahui
perjalanan barang. 4. Integrated Volunteer Management: donasi barang dan
volunteer berada dalam satu ekosistem. 5. Impact Reporting: kontribusi
dapat dilihat dampaknya. 6. Needs-Based Distribution: distribusi
mengikuti kebutuhan nyata masyarakat, bukan hanya jumlah barang yang
tersedia.

**Prinsip utama produk:** Platform tidak sekadar mengukur berapa banyak
barang yang berhasil dikumpulkan, tetapi juga seberapa tepat barang
tersebut disalurkan, seberapa besar keterlibatan masyarakat, dan
seberapa nyata dampak yang dihasilkan.

------------------------------------------------------------------------

## 19. Recommended Product Decisions

### 19.1 Pisahkan Event dan Donation

Jangan mencampurkan event dan donation menjadi satu entitas.

Contoh: - Satu event membutuhkan 100 buku. - Lima donatur menyumbangkan
buku. - Buku berasal dari tiga lokasi pengumpulan.

Jika donation langsung terhubung sebagai satu transaksi ke event,
pengelolaan stok akan rumit.

Gunakan alur:

**Donation → Inventory → Allocation → Distribution**

Dengan struktur tersebut, satu donasi dapat memenuhi beberapa event, dan
satu event dapat menerima barang dari banyak donatur.

### 19.2 Jadikan Volunteer Setara dengan Donation

Volunteer tidak boleh hanya menjadi menu tambahan. Satu event dapat
memiliki kebutuhan barang dan volunteer sekaligus.

Contoh program pembangunan perpustakaan desa: - 100 buku bacaan. - 5
meja belajar. - 10 volunteer untuk pengelolaan perpustakaan. - 3
volunteer pengajar.

Dengan begitu, platform memiliki ekosistem kontribusi yang lebih luas.

### 19.3 Transparansi Perjalanan Barang

Tampilkan tracking yang mudah dipahami. Contoh:

  -----------------------------------------------------------------------
  Stage                               Description
  ----------------------------------- -----------------------------------
  Donation approved                   Pendaftaran disetujui admin.

  Received at Donation Hub            Barang diterima dan dicatat.

  Quality inspection completed        Barang lolos pemeriksaan.

  Allocated to an event               Barang dialokasikan ke program.

  Distribution completed              Penerimaan dan laporan distribusi
                                      dikonfirmasi.
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 20. Recommended UI/UX Design Priority

  Priority   Page                    Reason
  ---------- ----------------------- ----------------------------------------
  1          Landing Page            Identitas dan kesan pertama produk.
  2          Explore Events          Jalur utama menemukan program.
  3          Event Detail            Tempat pengguna memutuskan kontribusi.
  4          Donation Form           Core conversion flow.
  5          Donation Tracking       Transparansi dan kepercayaan.
  6          Volunteer Exploration   Core volunteer experience.
  7          Volunteer Detail        Conversion pendaftaran volunteer.
  8          Donor Dashboard         Personal contribution management.
  9          Foundation Dashboard    Pengelolaan yayasan dan event.
  10         Admin Dashboard         Operational management.
  11         Inventory Dashboard     Pengelolaan Donation Hub.

**Design note:** File `DESIGN.md` harus disediakan sebelum implementasi
UI final. PRD ini menetapkan kebutuhan visual dan penempatan foto,
tetapi tidak mengarang palet warna, typography, spacing, radius, atau
token desain yang belum tersedia. Setelah file tersebut tersedia,
seluruh halaman dan komponen harus diselaraskan dengan design system di
dalamnya.

------------------------------------------------------------------------

**END OF PRODUCT REQUIREMENTS DOCUMENT**
