<?php

namespace Database\Seeders;

use App\Enums\AllocationStatus;
use App\Enums\AttendanceStatus;
use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\ImpactReportStatus;
use App\Enums\InspectionStatus;
use App\Enums\InventoryStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\ItemCondition;
use App\Enums\RoleName;
use App\Enums\ShipmentStatus;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Models\Allocation;
use App\Models\AllocationItem;
use App\Models\AppNotification;
use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\DonationItemImage;
use App\Models\Event;
use App\Models\EventLocation;
use App\Models\EventRequirement;
use App\Models\Foundation;
use App\Models\FoundationDocument;
use App\Models\FoundationMember;
use App\Models\ImpactReport;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\ShipmentItem;
use App\Models\Story;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\VolunteerApplication;
use App\Models\VolunteerAttendance;
use App\Models\VolunteerCertificate;
use App\Models\VolunteerOpportunity;
use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            RoleName::DONOR->value => 'Donatur barang layak pakai',
            RoleName::VOLUNTEER->value => 'Relawan tenaga & keahlian',
            RoleName::FOUNDATION_ADMIN->value => 'Pengurus yayasan terverifikasi',
            RoleName::PLATFORM_ADMIN->value => 'Administrator utama platform GoDonate',
            RoleName::WAREHOUSE_OPERATOR->value => 'Petugas operasional Donation Hub',
        ];
        foreach ($roles as $name => $desc) {
            Role::firstOrCreate(['name' => $name], ['description' => $desc]);
        }

        // 2. Seed Users
        $password = Hash::make('password');

        $admin = $this->createUser('Nadia Pramesti (Admin)', 'admin@godonate.id', $password, [RoleName::PLATFORM_ADMIN], 'Jakarta Pusat', 'DKI Jakarta', ['Governance', 'Logistics']);
        $warehouseOp = $this->createUser('Raka Pratama (Hub)', 'warehouse@godonate.id', $password, [RoleName::WAREHOUSE_OPERATOR], 'Jakarta Timur', 'DKI Jakarta', ['Warehouse', 'Quality Control']);
        $budi = $this->createUser('Budi Santoso', 'budi@godonate.id', $password, [RoleName::DONOR, RoleName::VOLUNTEER], 'Bandung', 'Jawa Barat', ['Teaching', 'Logistics', 'Fotografi']);
        $sari = $this->createUser('Sari Wulandari', 'sari@godonate.id', $password, [RoleName::DONOR], 'Surabaya', 'Jawa Timur', ['Pendidikan']);
        $andi = $this->createUser('Andi Wijaya', 'andi@godonate.id', $password, [RoleName::VOLUNTEER], 'Makassar', 'Sulawesi Selatan', ['Teaching', 'Technology', 'Web Development']);
        $yayasanOwner1 = $this->createUser('Maria Lende', 'yayasan@pelitatimur.org', $password, [RoleName::DONOR, RoleName::FOUNDATION_ADMIN], 'Waikabubak', 'Nusa Tenggara Timur', ['Community Outreach']);
        $yayasanOwner2 = $this->createUser('Yohanes Mabel', 'yayasan@cahayapapua.org', $password, [RoleName::DONOR, RoleName::FOUNDATION_ADMIN], 'Agats', 'Papua Selatan', ['Digital Education']);
        $yayasanOwner3 = $this->createUser('Rizal Sikerei', 'yayasan@harapanmentawai.org', $password, [RoleName::DONOR], 'Tuapejat', 'Sumatera Barat', ['Infrastructure']);

        // 3. Seed Item Categories
        $categories = [
            'education' => ['Pendidikan', 'Buku pelajaran, alat tulis, tas, dan perlengkapan sekolah'],
            'clothing' => ['Pakaian', 'Seragam sekolah, jaket, dan pakaian layak pakai'],
            'health' => ['Kesehatan Non-Obat', 'Kotak P3K, termometer, alat sanitasi, dan perlengkapan medis dasar'],
            'electronics' => ['Elektronik & Digital', 'Laptop, tablet edukasi, proyektor, dan perangkat belajar'],
            'household' => ['Peralatan Rumah Tangga', 'Selimut, matras, peralatan dapur, dan wadah air bersih'],
            'infrastructure' => ['Fasilitas & Infrastruktur', 'Meja belajar, kursi sekolah, rak buku, dan papan tulis'],
            'other' => ['Kebutuhan Lainnya', 'Kebutuhan sosial lain yang disetujui admin'],
        ];
        $catModels = [];
        foreach ($categories as $slug => [$name, $desc]) {
            $catModels[$slug] = ItemCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $desc, 'is_active' => true]
            );
        }

        // 4. Seed Warehouses & Rack Locations
        $hubJkt = Warehouse::firstOrCreate(
            ['code' => 'HUB-JKT-01'],
            [
                'name' => 'GoDonate Central Hub Jakarta',
                'type' => 'hub',
                'address' => 'Jl. Raya Cakung Cilincing Kav. 18',
                'city' => 'Jakarta Timur',
                'province' => 'DKI Jakarta',
                'phone' => '021-5550192',
                'status' => 'active',
            ]
        );
        $rackA = WarehouseLocation::firstOrCreate(['warehouse_id' => $hubJkt->id, 'code' => 'A-01'], ['name' => 'Rak Buku & Pendidikan']);
        $rackB = WarehouseLocation::firstOrCreate(['warehouse_id' => $hubJkt->id, 'code' => 'B-01'], ['name' => 'Rak Elektronik Terkendali']);
        WarehouseLocation::firstOrCreate(['warehouse_id' => $hubJkt->id, 'code' => 'C-01'], ['name' => 'Area Fasilitas & Meubel']);

        $dropSby = Warehouse::firstOrCreate(
            ['code' => 'DROP-SBY-01'],
            [
                'name' => 'Drop-off Point Mitra Surabaya',
                'type' => 'drop_off',
                'address' => 'Jl. Dharmawangsa No. 45',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'phone' => '031-5558210',
                'status' => 'active',
            ]
        );
        WarehouseLocation::firstOrCreate(['warehouse_id' => $dropSby->id, 'code' => 'SBY-01'], ['name' => 'Titik Terima Surabaya']);

        $dropMks = Warehouse::firstOrCreate(
            ['code' => 'DROP-MKS-01'],
            [
                'name' => 'Drop-off Point Mitra Makassar',
                'type' => 'drop_off',
                'address' => 'Jl. AP Pettarani No. 102',
                'city' => 'Makassar',
                'province' => 'Sulawesi Selatan',
                'phone' => '0411-5554100',
                'status' => 'active',
            ]
        );
        WarehouseLocation::firstOrCreate(['warehouse_id' => $dropMks->id, 'code' => 'MKS-01'], ['name' => 'Titik Terima Makassar']);

        // 5. Seed Foundations (2 Approved, 1 Pending)
        $f1 = Foundation::create([
            'owner_user_id' => $yayasanOwner1->id,
            'name' => 'Yayasan Pelita Timur NTT',
            'slug' => 'yayasan-pelita-timur-ntt',
            'description' => 'Organisasi nirlaba yang berfokus pada akses literasi, perpustakaan desa, dan perlengkapan sekolah dasar di Sumba dan pulau-pulau kecil Nusa Tenggara Timur.',
            'established_year' => 2017,
            'category' => 'Pendidikan 3T',
            'email' => 'yayasan@pelitatimur.org',
            'phone' => '081239001122',
            'address' => 'Jl. Pemuda No. 14, Waikabubak',
            'city' => 'Sumba Barat',
            'province' => 'Nusa Tenggara Timur',
            'operational_area' => 'Sumba Barat, Sumba Tengah, Sabu Raijua',
            'pic_name' => 'Maria Lende',
            'legal_number' => 'AHU-0014210.AH.01.04.Tahun 2017',
            'verification_status' => FoundationStatus::APPROVED,
            'verified_at' => now()->subMonths(3),
        ]);
        FoundationMember::create(['foundation_id' => $f1->id, 'user_id' => $yayasanOwner1->id, 'role' => 'owner', 'status' => 'active', 'joined_at' => now()->subMonths(3)]);

        $f2 = Foundation::create([
            'owner_user_id' => $yayasanOwner2->id,
            'name' => 'Yayasan Cahaya Papua Selatan',
            'slug' => 'yayasan-cahaya-papua-selatan',
            'description' => 'Mendorong pemerataan literasi digital dan sanitasi sekolah dasar di wilayah pesisir dan pedalaman Papua Selatan.',
            'established_year' => 2019,
            'category' => 'Pendidikan & Kesehatan',
            'email' => 'yayasan@cahayapapua.org',
            'phone' => '081344009988',
            'address' => 'Jl. Yos Sudarso No. 8, Agats',
            'city' => 'Asmat',
            'province' => 'Papua Selatan',
            'operational_area' => 'Kabupaten Asmat & Mappi',
            'pic_name' => 'Yohanes Mabel',
            'legal_number' => 'AHU-0029104.AH.01.04.Tahun 2019',
            'verification_status' => FoundationStatus::APPROVED,
            'verified_at' => now()->subMonths(2),
        ]);
        FoundationMember::create(['foundation_id' => $f2->id, 'user_id' => $yayasanOwner2->id, 'role' => 'owner', 'status' => 'active', 'joined_at' => now()->subMonths(2)]);

        $f3 = Foundation::create([
            'owner_user_id' => $yayasanOwner3->id,
            'name' => 'Yayasan Harapan Mentawai',
            'slug' => 'yayasan-harapan-mentawai',
            'description' => 'Lembaga pemberdayaan fasilitas sekolah dan posyandu kepulauan di Kepulauan Mentawai.',
            'established_year' => 2021,
            'category' => 'Fasilitas Masyarakat',
            'email' => 'yayasan@harapanmentawai.org',
            'phone' => '081266778899',
            'address' => 'Jl. Raya Tuapejat Km 4',
            'city' => 'Kepulauan Mentawai',
            'province' => 'Sumatera Barat',
            'operational_area' => 'Siberut & Sipora',
            'pic_name' => 'Rizal Sikerei',
            'legal_number' => 'AHU-0088123.AH.01.04.Tahun 2021',
            'verification_status' => FoundationStatus::PENDING,
        ]);
        FoundationMember::create(['foundation_id' => $f3->id, 'user_id' => $yayasanOwner3->id, 'role' => 'owner', 'status' => 'active', 'joined_at' => now()->subDays(2)]);

        // Seed private verification documents
        Storage::disk('local')->put('private/foundation-documents/'.$f1->id.'/akta.txt', "Dokumen Akta Pendirian Resmi {$f1->name}\nNo: {$f1->legal_number}");
        Storage::disk('local')->put('private/foundation-documents/'.$f3->id.'/akta.txt', "Dokumen Akta Pendirian Resmi {$f3->name}\nNo: {$f3->legal_number}");
        FoundationDocument::create([
            'foundation_id' => $f1->id,
            'document_type' => 'akta_pendirian',
            'original_name' => 'akta-pelita-timur.txt',
            'file_path' => 'private/foundation-documents/'.$f1->id.'/akta.txt',
            'verification_status' => 'approved',
            'reviewed_by' => $admin->id,
            'uploaded_at' => now()->subMonths(3),
        ]);
        FoundationDocument::create([
            'foundation_id' => $f3->id,
            'document_type' => 'akta_pendirian',
            'original_name' => 'akta-harapan-mentawai.txt',
            'file_path' => 'private/foundation-documents/'.$f3->id.'/akta.txt',
            'verification_status' => 'pending',
            'uploaded_at' => now()->subDays(2),
        ]);

        // 6. Seed Events (4 Published, 1 Submitted)
        $ev1 = Event::create([
            'foundation_id' => $f1->id,
            'created_by' => $yayasanOwner1->id,
            'title' => 'Perpustakaan Desa & Tas Sekolah Anak Sumba Barat',
            'slug' => 'perpustakaan-desa-sumba-barat',
            'description' => 'Membangun sudut baca layak untuk 4 sekolah dasar di pedalaman Sumba Barat sekaligus mendistribusikan tas dan alat tulis layak pakai.',
            'objectives' => 'Menyediakan 300 buku bacaan anak dan 60 tas sekolah untuk meningkatkan minat baca siswa SD di Desa Wee Rena.',
            'expected_impact' => 'Siswa memiliki akses bacaan bermutu dan perlengkapan sekolah lengkap sepanjang tahun ajaran.',
            'beneficiary_summary' => '180 siswa SD kelas 1-6 dan 12 guru penggerak desa.',
            'cover_image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
            'category_id' => $catModels['education']->id,
            'beneficiary_count' => 180,
            'registration_start' => now()->subDays(20),
            'registration_end' => now()->addDays(40),
            'collection_deadline' => now()->addDays(35)->toDateString(),
            'distribution_date' => now()->addDays(45)->toDateString(),
            'status' => EventStatus::PUBLISHED,
            'published_at' => now()->subDays(18),
        ]);
        EventLocation::create(['event_id' => $ev1->id, 'province' => 'Nusa Tenggara Timur', 'regency' => 'Sumba Barat', 'district' => 'Kota Waikabubak', 'village' => 'Desa Wee Rena', 'access_notes' => 'Jalur darat 45 menit dari pusat kota Waikabubak.']);
        $req1a = EventRequirement::create(['event_id' => $ev1->id, 'item_category_id' => $catModels['education']->id, 'item_name' => 'Buku Bacaan & Pelajaran SD', 'quantity_target' => 150, 'quantity_allocated' => 50, 'minimum_condition' => ItemCondition::GOOD, 'priority' => 'urgent', 'unit' => 'eksemplar', 'status' => 'open']);
        $req1b = EventRequirement::create(['event_id' => $ev1->id, 'item_category_id' => $catModels['education']->id, 'item_name' => 'Tas Sekolah Layak Pakai', 'quantity_target' => 60, 'quantity_allocated' => 0, 'minimum_condition' => ItemCondition::GOOD, 'priority' => 'high', 'unit' => 'buah', 'status' => 'open']);

        $ev2 = Event::create([
            'foundation_id' => $f2->id,
            'created_by' => $yayasanOwner2->id,
            'title' => 'Kelas Literasi Digital & Laptop Pelajar Asmat',
            'slug' => 'kelas-literasi-digital-asmat',
            'description' => 'Menghadirkan perangkat belajar digital layak pakai bagi siswa SMP di Kabupaten Asmat yang belum memiliki fasilitas lab komputer.',
            'objectives' => 'Mengumpulkan laptop layak pakai dan melatih keterampilan komputer dasar bersama volunteer teknologi.',
            'expected_impact' => '120 pelajar mengenal pengoperasian komputer dan perangkat lunak edukatif offline.',
            'beneficiary_summary' => '120 pelajar SMP wilayah pesisir Distrik Agats.',
            'cover_image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
            'category_id' => $catModels['electronics']->id,
            'beneficiary_count' => 120,
            'registration_start' => now()->subDays(10),
            'registration_end' => now()->addDays(50),
            'collection_deadline' => now()->addDays(40)->toDateString(),
            'distribution_date' => now()->addDays(55)->toDateString(),
            'status' => EventStatus::PUBLISHED,
            'published_at' => now()->subDays(9),
        ]);
        EventLocation::create(['event_id' => $ev2->id, 'province' => 'Papua Selatan', 'regency' => 'Asmat', 'district' => 'Agats', 'village' => 'Kampung Bis', 'access_notes' => 'Akses sungai menggunakan perahu motor 30 menit dari dermaga Agats.']);
        EventRequirement::create(['event_id' => $ev2->id, 'item_category_id' => $catModels['electronics']->id, 'item_name' => 'Laptop / Notebook Edukasi', 'quantity_target' => 20, 'quantity_allocated' => 0, 'minimum_condition' => ItemCondition::GOOD, 'priority' => 'urgent', 'unit' => 'unit', 'status' => 'open']);

        $ev3 = Event::create([
            'foundation_id' => $f2->id,
            'created_by' => $yayasanOwner2->id,
            'title' => 'Paket Kesehatan Dasar & Sanitasi Sekolah Pedalaman',
            'slug' => 'paket-kesehatan-sanitasi-papua',
            'description' => 'Melengkapi unit kesehatan sekolah (UKS) dengan perlengkapan P3K, termometer digital, dan alat kebersihan non-obat.',
            'objectives' => 'Membantu 5 sekolah terpencil memiliki perlengkapan pertolongan pertama yang memadai.',
            'beneficiary_summary' => '250 warga sekolah dan keluarga di Distrik Fayit.',
            'cover_image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
            'category_id' => $catModels['health']->id,
            'beneficiary_count' => 250,
            'registration_start' => now()->subDays(12),
            'registration_end' => now()->addDays(35),
            'distribution_date' => now()->addDays(45)->toDateString(),
            'status' => EventStatus::PUBLISHED,
            'published_at' => now()->subDays(11),
        ]);
        EventLocation::create(['event_id' => $ev3->id, 'province' => 'Papua Selatan', 'regency' => 'Asmat', 'district' => 'Fayit', 'village' => 'Kampung Basim', 'access_notes' => 'Pengiriman melalui pelabuhan Agats.']);
        EventRequirement::create(['event_id' => $ev3->id, 'item_category_id' => $catModels['health']->id, 'item_name' => 'Perlengkapan P3K & Termometer', 'quantity_target' => 30, 'quantity_allocated' => 0, 'minimum_condition' => ItemCondition::LIKE_NEW, 'priority' => 'high', 'unit' => 'set', 'status' => 'open']);

        // Completed event with Impact Report
        $ev4 = Event::create([
            'foundation_id' => $f1->id,
            'created_by' => $yayasanOwner1->id,
            'title' => 'Renovasi Meja Belajar & Pojok Baca Sabu Timur',
            'slug' => 'renovasi-meja-belajar-sabu-timur',
            'description' => 'Program selesai yang menyalurkan meja belajar lipat dan buku bacaan untuk SD Inpres Sabu Timur.',
            'objectives' => 'Mengganti meja belajar rusak dan mendirikan pojok baca komunitas.',
            'beneficiary_summary' => '140 siswa SD di Pulau Sabu.',
            'cover_image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
            'category_id' => $catModels['infrastructure']->id,
            'beneficiary_count' => 140,
            'registration_start' => now()->subMonths(2),
            'registration_end' => now()->subDays(20),
            'distribution_date' => now()->subDays(12)->toDateString(),
            'completion_date' => now()->subDays(5)->toDateString(),
            'status' => EventStatus::COMPLETED,
            'published_at' => now()->subMonths(2),
        ]);
        EventLocation::create(['event_id' => $ev4->id, 'province' => 'Nusa Tenggara Timur', 'regency' => 'Sabu Raijua', 'district' => 'Sabu Timur', 'village' => 'Desa Bodae']);
        $req4 = EventRequirement::create(['event_id' => $ev4->id, 'item_category_id' => $catModels['infrastructure']->id, 'item_name' => 'Meja Belajar Lipat', 'quantity_target' => 30, 'quantity_allocated' => 30, 'minimum_condition' => ItemCondition::GOOD, 'priority' => 'medium', 'unit' => 'unit', 'status' => 'fulfilled']);

        // Pending Review Event
        $ev5 = Event::create([
            'foundation_id' => $f1->id,
            'created_by' => $yayasanOwner1->id,
            'title' => 'Seragam Layak Pakai Anak Pesisir Sumba Tengah',
            'slug' => 'seragam-layak-pakai-sumba-tengah',
            'description' => 'Pengumpulan seragam SD/SMP dan jaket anak untuk menghadapi musim angin kencang.',
            'objectives' => 'Menyalurkan 100 stel seragam dan jaket layak pakai.',
            'beneficiary_summary' => '100 siswa SD & SMP di Kecamatan Katikutana.',
            'cover_image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
            'category_id' => $catModels['clothing']->id,
            'beneficiary_count' => 100,
            'registration_start' => now(),
            'registration_end' => now()->addDays(45),
            'status' => EventStatus::SUBMITTED,
        ]);
        EventLocation::create(['event_id' => $ev5->id, 'province' => 'Nusa Tenggara Timur', 'regency' => 'Sumba Tengah', 'district' => 'Katikutana', 'village' => 'Desa Makatakeri']);
        EventRequirement::create(['event_id' => $ev5->id, 'item_category_id' => $catModels['clothing']->id, 'item_name' => 'Jaket & Seragam Anak', 'quantity_target' => 100, 'minimum_condition' => ItemCondition::GOOD, 'priority' => 'medium', 'unit' => 'stel']);

        // 7. Seed Volunteer Opportunities
        $opp1 = VolunteerOpportunity::create([
            'event_id' => $ev1->id,
            'title' => 'Relawan Pendamping Literasi & Katalog Perpustakaan',
            'category' => 'teaching',
            'description' => 'Membantu menata koleksi buku, membuat sistem peminjaman sederhana, dan mengadakan sesi membaca ceria bersama siswa SD.',
            'responsibilities' => 'Katalogisasi buku 150+ judul dan fasilitasi kelas baca 3 hari.',
            'required_skills' => ['Teaching', 'Storytelling', 'Organizing'],
            'slots' => 8,
            'location' => 'Desa Wee Rena, Sumba Barat, NTT',
            'start_date' => now()->addDays(42),
            'end_date' => now()->addDays(46),
            'registration_deadline' => now()->addDays(35),
            'status' => 'open',
        ]);
        $opp2 = VolunteerOpportunity::create([
            'event_id' => $ev2->id,
            'title' => 'Volunteer Pelatih Komputer & Literasi Digital',
            'category' => 'technology',
            'description' => 'Mengajar dasar penggunaan laptop, mengetik, dan aplikasi belajar offline untuk pelajar SMP di Agats.',
            'responsibilities' => 'Menyiapkan modul dasar dan melatih 2 sesi kelas praktik.',
            'required_skills' => ['Technology', 'Teaching', 'Web Development'],
            'slots' => 5,
            'location' => 'Distrik Agats, Asmat, Papua Selatan',
            'start_date' => now()->addDays(52),
            'end_date' => now()->addDays(56),
            'registration_deadline' => now()->addDays(42),
            'status' => 'open',
        ]);
        $opp4 = VolunteerOpportunity::create([
            'event_id' => $ev4->id,
            'title' => 'Relawan Logistik & Instalasi Pojok Baca Sabu Timur',
            'category' => 'logistics',
            'description' => 'Membantu bongkar muat meja belajar dan penataan ruang baca desa.',
            'required_skills' => ['Logistics', 'Fotografi'],
            'slots' => 6,
            'location' => 'Desa Bodae, Sabu Raijua, NTT',
            'start_date' => now()->subDays(14),
            'end_date' => now()->subDays(10),
            'registration_deadline' => now()->subDays(20),
            'status' => 'closed',
        ]);

        // 8. Seed Donations across entire lifecycle -> Inventory -> Allocation -> Shipment
        // Donation A: Fully Inspected -> Available in Inventory (General Pool / Books)
        $don1 = Donation::create([
            'reference_code' => 'GD-20260401-BK01',
            'donor_id' => $budi->id,
            'event_id' => $ev1->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::INSPECTED,
            'submission_status' => DonationSubmissionStatus::APPROVED,
            'warehouse_id' => $hubJkt->id,
            'courier_name' => 'JNE Cargo',
            'tracking_number' => 'JNE99120411',
            'donor_city' => 'Bandung',
            'donor_province' => 'Jawa Barat',
            'submitted_at' => now()->subDays(12),
            'approved_at' => now()->subDays(11),
            'received_at' => now()->subDays(8),
        ]);
        $don1Item = DonationItem::create([
            'donation_id' => $don1->id,
            'category_id' => $catModels['education']->id,
            'name' => 'Paket Buku Cerita & Pelajaran SD',
            'description' => '80 eksemplar buku bacaan anak bergambar dan buku latihan matematika dalam kondisi sangat baik.',
            'quantity_declared' => 80,
            'quantity_actual' => 80,
            'condition' => ItemCondition::LIKE_NEW,
            'unit' => 'eksemplar',
            'inspection_status' => InspectionStatus::PASSED,
            'inspection_notes' => 'Semua halaman utuh, bersih, dan layak baca.',
            'inspected_by' => $warehouseOp->id,
            'inspected_at' => now()->subDays(7),
        ]);
        DonationItemImage::create(['donation_item_id' => $don1Item->id, 'image_path' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=800&q=80', 'sort_order' => 0]);

        $inv1 = InventoryItem::create([
            'inventory_code' => 'INV-20260401-BK01',
            'donation_item_id' => $don1Item->id,
            'category_id' => $catModels['education']->id,
            'warehouse_id' => $hubJkt->id,
            'warehouse_location_id' => $rackA->id,
            'item_name' => 'Paket Buku Cerita & Pelajaran SD',
            'condition' => ItemCondition::LIKE_NEW,
            'unit' => 'eksemplar',
            'quantity_received' => 80,
            'quantity_available' => 30,
            'quantity_reserved' => 50,
            'quantity_dispatched' => 0,
            'status' => InventoryStatus::PARTIALLY_ALLOCATED,
            'received_at' => now()->subDays(7),
        ]);
        InventoryTransaction::create(['inventory_item_id' => $inv1->id, 'transaction_type' => InventoryTransactionType::RECEIVE, 'quantity' => 80, 'reference_type' => 'donation_item', 'reference_id' => $don1Item->id, 'performed_by' => $warehouseOp->id, 'notes' => 'Masuk hub dari donasi GD-20260401-BK01', 'created_at' => now()->subDays(7)]);

        // Allocate 50 of 80 books to Event 1 (30 remain available in hub!)
        $alloc1 = Allocation::create([
            'allocation_code' => 'ALC-20260403-SUM1',
            'event_id' => $ev1->id,
            'foundation_id' => $f1->id,
            'allocated_by' => $admin->id,
            'status' => AllocationStatus::PREPARING,
            'notes' => 'Alokasi tahap 1 untuk Perpustakaan Desa Sumba Barat',
            'allocated_at' => now()->subDays(3),
        ]);
        AllocationItem::create(['allocation_id' => $alloc1->id, 'inventory_item_id' => $inv1->id, 'event_requirement_id' => $req1a->id, 'quantity' => 50]);
        InventoryTransaction::create(['inventory_item_id' => $inv1->id, 'transaction_type' => InventoryTransactionType::RESERVE, 'quantity' => 50, 'reference_type' => 'allocation', 'reference_id' => $alloc1->id, 'performed_by' => $admin->id, 'notes' => 'Dialokasikan ke Sumba Barat', 'created_at' => now()->subDays(3)]);

        $ship1 = Shipment::create([
            'shipment_code' => 'SHP-20260404-SUM1',
            'allocation_id' => $alloc1->id,
            'warehouse_id' => $hubJkt->id,
            'destination_address' => 'Desa Wee Rena, Sumba Barat, NTT',
            'status' => ShipmentStatus::PREPARING,
        ]);
        ShipmentItem::create(['shipment_id' => $ship1->id, 'inventory_item_id' => $inv1->id, 'quantity' => 50]);
        ShipmentEvent::create(['shipment_id' => $ship1->id, 'status' => ShipmentStatus::PREPARING->value, 'description' => 'Sedang dikemas dengan pelapis anti-air di Hub Jakarta.', 'location' => 'Jakarta Timur', 'recorded_by' => $warehouseOp->id, 'recorded_at' => now()->subDays(2)]);

        // Donation B: Available Laptops ready to be allocated by Admin
        $don2 = Donation::create([
            'reference_code' => 'GD-20260402-LP02',
            'donor_id' => $sari->id,
            'event_id' => null,
            'shipping_method' => ShippingMethod::DROP_OFF,
            'shipping_status' => ShippingStatus::INSPECTED,
            'submission_status' => DonationSubmissionStatus::APPROVED,
            'warehouse_id' => $hubJkt->id,
            'donor_city' => 'Surabaya',
            'donor_province' => 'Jawa Timur',
            'submitted_at' => now()->subDays(6),
            'approved_at' => now()->subDays(5),
            'received_at' => now()->subDays(4),
        ]);
        $don2Item = DonationItem::create([
            'donation_id' => $don2->id,
            'category_id' => $catModels['electronics']->id,
            'name' => 'Laptop Edukasi ThinkPad Layak Pakai',
            'description' => '8 unit laptop Core i5 dengan baterai sehat dan tas pelindung.',
            'quantity_declared' => 8,
            'quantity_actual' => 8,
            'condition' => ItemCondition::GOOD,
            'unit' => 'unit',
            'inspection_status' => InspectionStatus::PASSED,
            'inspection_notes' => 'Lolos cek layar, keyboard, baterai, dan charger.',
            'inspected_by' => $warehouseOp->id,
            'inspected_at' => now()->subDays(3),
        ]);
        DonationItemImage::create(['donation_item_id' => $don2Item->id, 'image_path' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80', 'sort_order' => 0]);

        $inv2 = InventoryItem::create([
            'inventory_code' => 'INV-20260402-LP02',
            'donation_item_id' => $don2Item->id,
            'category_id' => $catModels['electronics']->id,
            'warehouse_id' => $hubJkt->id,
            'warehouse_location_id' => $rackB->id,
            'item_name' => 'Laptop Edukasi ThinkPad Layak Pakai',
            'condition' => ItemCondition::GOOD,
            'unit' => 'unit',
            'quantity_received' => 8,
            'quantity_available' => 8,
            'quantity_reserved' => 0,
            'quantity_dispatched' => 0,
            'status' => InventoryStatus::AVAILABLE,
            'received_at' => now()->subDays(3),
        ]);
        InventoryTransaction::create(['inventory_item_id' => $inv2->id, 'transaction_type' => InventoryTransactionType::RECEIVE, 'quantity' => 8, 'reference_type' => 'donation_item', 'reference_id' => $don2Item->id, 'performed_by' => $warehouseOp->id, 'notes' => 'Siap dialokasikan', 'created_at' => now()->subDays(3)]);

        // Donation C: Completed full cycle for Sabu Timur
        $don3 = Donation::create([
            'reference_code' => 'GD-20260315-MJ03',
            'donor_id' => $budi->id,
            'event_id' => $ev4->id,
            'shipping_method' => ShippingMethod::SCHEDULED_PICKUP,
            'shipping_status' => ShippingStatus::INSPECTED,
            'submission_status' => DonationSubmissionStatus::APPROVED,
            'warehouse_id' => $hubJkt->id,
            'donor_city' => 'Bandung',
            'donor_province' => 'Jawa Barat',
            'submitted_at' => now()->subDays(45),
            'approved_at' => now()->subDays(44),
            'received_at' => now()->subDays(40),
        ]);
        $don3Item = DonationItem::create([
            'donation_id' => $don3->id,
            'category_id' => $catModels['infrastructure']->id,
            'name' => 'Meja Belajar Lipat Kayu',
            'description' => '30 unit meja belajar lipat kokoh untuk ruang kelas.',
            'quantity_declared' => 30,
            'quantity_actual' => 30,
            'condition' => ItemCondition::GOOD,
            'unit' => 'unit',
            'inspection_status' => InspectionStatus::PASSED,
            'inspected_by' => $warehouseOp->id,
            'inspected_at' => now()->subDays(38),
        ]);
        $inv3 = InventoryItem::create([
            'inventory_code' => 'INV-20260315-MJ03',
            'donation_item_id' => $don3Item->id,
            'category_id' => $catModels['infrastructure']->id,
            'warehouse_id' => $hubJkt->id,
            'item_name' => 'Meja Belajar Lipat Kayu',
            'condition' => ItemCondition::GOOD,
            'unit' => 'unit',
            'quantity_received' => 30,
            'quantity_available' => 0,
            'quantity_reserved' => 0,
            'quantity_dispatched' => 30,
            'status' => InventoryStatus::DISPATCHED,
            'received_at' => now()->subDays(38),
        ]);
        $alloc3 = Allocation::create([
            'allocation_code' => 'ALC-20260320-SAB3',
            'event_id' => $ev4->id,
            'foundation_id' => $f1->id,
            'allocated_by' => $admin->id,
            'status' => AllocationStatus::COMPLETED,
            'allocated_at' => now()->subDays(25),
        ]);
        AllocationItem::create(['allocation_id' => $alloc3->id, 'inventory_item_id' => $inv3->id, 'event_requirement_id' => $req4->id, 'quantity' => 30]);
        $ship3 = Shipment::create([
            'shipment_code' => 'SHP-20260322-SAB3',
            'allocation_id' => $alloc3->id,
            'warehouse_id' => $hubJkt->id,
            'destination_address' => 'Desa Bodae, Sabu Raijua, NTT',
            'courier_name' => 'Pelni Logistics',
            'tracking_number' => 'PLN-882019',
            'status' => ShipmentStatus::CONFIRMED_RECEIVED,
            'shipped_at' => now()->subDays(22),
            'delivered_at' => now()->subDays(14),
            'confirmed_at' => now()->subDays(13),
            'received_by' => $yayasanOwner1->id,
        ]);
        ShipmentItem::create(['shipment_id' => $ship3->id, 'inventory_item_id' => $inv3->id, 'quantity' => 30, 'quantity_received' => 30]);
        ShipmentEvent::create(['shipment_id' => $ship3->id, 'status' => ShipmentStatus::CONFIRMED_RECEIVED->value, 'description' => '30 unit meja belajar diterima lengkap oleh Yayasan Pelita Timur.', 'recorded_by' => $yayasanOwner1->id, 'recorded_at' => now()->subDays(13)]);

        // Donation D: Pending Review from Donor
        $don4 = Donation::create([
            'reference_code' => 'GD-20260409-TS04',
            'donor_id' => $budi->id,
            'event_id' => $ev1->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::NOT_SHIPPED,
            'submission_status' => DonationSubmissionStatus::PENDING_REVIEW,
            'warehouse_id' => $hubJkt->id,
            'donor_city' => 'Bandung',
            'donor_province' => 'Jawa Barat',
            'submitted_at' => now()->subHours(5),
        ]);
        DonationItem::create([
            'donation_id' => $don4->id,
            'category_id' => $catModels['education']->id,
            'name' => 'Tas Ransel Sekolah Anak',
            'description' => '15 buah tas sekolah baru dan layak pakai untuk siswa SD.',
            'quantity_declared' => 15,
            'condition' => ItemCondition::NEW,
            'unit' => 'buah',
            'inspection_status' => InspectionStatus::PENDING,
        ]);

        // 9. Seed Volunteer Applications, Verified Attendance & Verifiable Certificate CERT-2026-0001
        VolunteerApplication::create([
            'opportunity_id' => $opp1->id,
            'user_id' => $andi->id,
            'phone' => '081244556677',
            'motivation' => 'Ingin membantu anak-anak Sumba membangun kebiasaan membaca.',
            'availability' => 'Penuh waktu selama program',
            'emergency_contact' => 'Ibu Rina - 081299887766',
            'status' => VolunteerApplicationStatus::ACCEPTED,
            'applied_at' => now()->subDays(5),
            'reviewed_at' => now()->subDays(3),
        ]);

        $completedVolApp = VolunteerApplication::create([
            'opportunity_id' => $opp4->id,
            'user_id' => $budi->id,
            'phone' => '081233445566',
            'motivation' => 'Berpengalaman menata logistik buku dan mendokumentasikan kegiatan sosial.',
            'availability' => 'Hadir penuh 3 hari',
            'emergency_contact' => 'Dewi - 081211223344',
            'status' => VolunteerApplicationStatus::COMPLETED,
            'applied_at' => now()->subDays(30),
            'reviewed_at' => now()->subDays(25),
        ]);
        VolunteerAttendance::create([
            'application_id' => $completedVolApp->id,
            'check_in_at' => now()->subDays(14),
            'check_out_at' => now()->subDays(11),
            'hours_logged' => 18.00,
            'attendance_status' => AttendanceStatus::VERIFIED,
            'verified_by' => $yayasanOwner1->id,
            'notes' => 'Sangat aktif membantu perakitan meja belajar dan dokumentasi.',
        ]);
        VolunteerCertificate::create([
            'application_id' => $completedVolApp->id,
            'certificate_number' => 'CERT-2026-0001',
            'volunteer_hours' => 18.00,
            'issued_by' => $yayasanOwner1->id,
            'issued_at' => now()->subDays(9),
        ]);

        // 10. Seed Approved Impact Report & Community Stories
        ImpactReport::create([
            'event_id' => $ev4->id,
            'foundation_id' => $f1->id,
            'execution_date' => now()->subDays(12)->toDateString(),
            'beneficiaries_reached' => 140,
            'items_distributed' => 30,
            'report_summary' => 'Sebanyak 30 meja belajar lipat dari Donation Hub Jakarta berhasil dirakit bersama relawan dan warga Desa Bodae untuk digunakan di 3 ruang kelas SD.',
            'challenges' => 'Gelombang laut sempat menunda kapal penyeberangan 1 hari.',
            'outcome' => 'Seluruh 140 siswa kini belajar menggunakan meja layak pakai dengan pojok baca aktif.',
            'testimonial' => 'Anak-anak jauh lebih bersemangat membaca setelah meja baru datang. — Kepala Sekolah SD Sabu Timur',
            'status' => ImpactReportStatus::APPROVED,
            'submitted_at' => now()->subDays(8),
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(6),
        ]);

        Story::create([
            'author_id' => $budi->id,
            'event_id' => $ev4->id,
            'foundation_id' => $f1->id,
            'title' => 'Tiga Hari Menata Pojok Baca di Sabu Timur',
            'slug' => 'tiga-hari-menata-pojok-baca-sabu-timur',
            'category' => 'volunteer',
            'excerpt' => 'Ketika 30 meja lipat dan relawan dari Bandung bertemu semangat belajar anak-anak pesisir NTT.',
            'body' => "Perjalanan laut menuju Pulau Sabu membawa puluhan meja belajar hasil donasi masyarakat.\n\nSesampainya di Desa Bodae, warga desa dan guru sekolah bahu-membahu membongkar kemasan dan menata ruang kelas. Di akhir hari ketiga, pojok baca resmi dibuka dan langsung dipenuhi siswa yang berebut memilih buku cerita.",
            'cover_image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80',
            'status' => 'published',
            'published_at' => now()->subDays(4),
        ]);

        Story::create([
            'author_id' => $admin->id,
            'event_id' => $ev1->id,
            'foundation_id' => $f1->id,
            'title' => 'Mengapa Centralized Donation Hub Penting untuk Wilayah 3T',
            'slug' => 'mengapa-centralized-donation-hub-penting-untuk-3t',
            'category' => 'education',
            'excerpt' => 'Pemeriksaan kualitas fisik sebelum pengiriman antarpulau memastikan biaya logistik tidak terbuang untuk barang yang tidak layak.',
            'body' => "Mengirimkan bantuan ke wilayah Tertinggal, Terdepan, dan Terluar membutuhkan biaya transportasi laut dan udara yang tinggi.\n\nMelalui Centralized Donation Hub, setiap barang diperiksa kualitasnya, dikelompokkan berdasarkan kebutuhan spesifik yayasan, dan baru dikirimkan ketika jumlah serta kesesuaiannya sudah tervalidasi.",
            'cover_image' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80',
            'status' => 'published',
            'published_at' => now()->subDays(2),
        ]);

        // 11. Sample Notification & Audit Log
        AppNotification::create([
            'user_id' => $budi->id,
            'type' => 'donation_allocated',
            'title' => '50 Buku Donasi Anda Dialokasikan ke Sumba Barat',
            'message' => 'Sebanyak 50 buku dari GD-20260401-BK01 dialokasikan ke program Perpustakaan Desa Sumba Barat; 30 buku lainnya tersimpan aman di Donation Hub.',
            'created_at' => now()->subDays(3),
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'platform.seeded',
            'entity_type' => 'System',
            'new_values' => ['version' => '1.0'],
            'created_at' => now(),
        ]);
    }

    private function createUser(
        string $name,
        string $email,
        string $password,
        array $roles,
        string $city,
        string $province,
        array $skills
    ): User {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'phone' => '0812'.rand(10000000, 99999999),
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'city' => $city,
            'province' => $province,
            'skills' => $skills,
            'notification_preferences' => ['in_app' => true, 'email' => true],
        ]);

        foreach ($roles as $role) {
            $user->assignRole($role);
        }

        return $user;
    }
}
