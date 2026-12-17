-- ============================================================================
-- GoDonate - PostgreSQL Master Reference Seed Data
-- Run AFTER godonate_postgresql_schema.sql
-- Safe to re-run (idempotent via ON CONFLICT DO NOTHING)
-- ============================================================================

BEGIN;

-- 1. Roles
INSERT INTO roles (name, description) VALUES
    ('donor', 'Donatur barang sosial dan pendukung program bantuan'),
    ('volunteer', 'Relawan lapangan dan pendukung operasional kegiatan'),
    ('foundation_admin', 'Pengelola yayasan dan penyelenggara event sosial'),
    ('platform_admin', 'Administrator dan verifikator tata kelola GoDonate'),
    ('warehouse_operator', 'Operator gudang untuk inspeksi barang, inventori, dan pengiriman')
ON CONFLICT (name) DO NOTHING;

-- 2. Item Categories
INSERT INTO item_categories (id, name, slug, description, is_active, created_at, updated_at) VALUES
    (gen_random_uuid(), 'Pendidikan', 'education', 'Buku, tas sekolah, alat tulis, dan perlengkapan belajar.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Pakaian', 'clothing', 'Pakaian layak pakai, seragam sekolah, selimut, dan perlengkapan sandang.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Kesehatan Non-Obat', 'health', 'Kotak P3K, perlengkapan sanitasi, kebersihan, dan alat bantu dasar.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Elektronik & Digital', 'electronics', 'Laptop belajar, proyektor, lampu darurat, dan perangkat penunjang edukasi.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Peralatan Rumah Tangga', 'household', 'Perlengkapan dapur komunal, matras, alat makan, dan logistik dasar.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Fasilitas & Infrastruktur', 'infrastructure', 'Meja belajar, rak buku, tenda posko, dan perlengkapan fasilitas umum.', TRUE, NOW(), NOW()),
    (gen_random_uuid(), 'Kebutuhan Lainnya', 'other', 'Perlengkapan sosial lain yang sesuai dengan kebutuhan event terverifikasi.', TRUE, NOW(), NOW())
ON CONFLICT (slug) DO NOTHING;

-- 3. Warehouses & Drop-Off Points
INSERT INTO warehouses (id, code, name, type, address, city, province, phone, status, created_at, updated_at) VALUES
    (gen_random_uuid(), 'HUB-JKT-01', 'GoDonate Hub Jakarta Pusat', 'hub', 'Jl. Kesehatan Raya No. 28, Tanah Abang', 'Jakarta Pusat', 'DKI Jakarta', '021-5550-8811', 'active', NOW(), NOW()),
    (gen_random_uuid(), 'DROP-SBY-01', 'Titik Drop-Off Surabaya Timur', 'drop_off', 'Jl. Dharmawangsa No. 114, Gubeng', 'Surabaya', 'Jawa Timur', '031-502-4421', 'active', NOW(), NOW()),
    (gen_random_uuid(), 'DROP-MKS-01', 'Titik Drop-Off Makassar', 'drop_off', 'Jl. Ahmad Yani No. 67, Wajo', 'Makassar', 'Sulawesi Selatan', '0411-361-7720', 'active', NOW(), NOW())
ON CONFLICT (code) DO NOTHING;

-- 4. Warehouse Rack Locations
WITH location_specs (warehouse_code, rack_code, rack_name, description) AS (
    VALUES
        ('HUB-JKT-01', 'A-01', 'Rak Pendidikan & Buku', 'Penyimpanan buku, tas, dan perlengkapan sekolah'),
        ('HUB-JKT-01', 'B-01', 'Rak Elektronik & Kesehatan', 'Penyimpanan perangkat belajar dan sanitasi non-obat'),
        ('HUB-JKT-01', 'C-01', 'Rak Sandang & Logistik', 'Penyimpanan selimut, pakaian, dan perlengkapan posko'),
        ('DROP-SBY-01', 'SBY-01', 'Zona Penerimaan Surabaya', 'Titik konsolidasi sementara Jawa Timur'),
        ('DROP-MKS-01', 'MKS-01', 'Zona Penerimaan Makassar', 'Titik konsolidasi sementara Indonesia Timur')
)
INSERT INTO warehouse_locations (id, warehouse_id, code, name, description, created_at, updated_at)
SELECT
    gen_random_uuid(),
    w.id,
    ls.rack_code,
    ls.rack_name,
    ls.description,
    NOW(),
    NOW()
FROM location_specs ls
JOIN warehouses w ON w.code = ls.warehouse_code
ON CONFLICT (warehouse_id, code) DO NOTHING;

COMMIT;
