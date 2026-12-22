-- ============================================================================
-- GoDonate - 4 Views, 3 Stored Procedures, dan Query Analitik (PostgreSQL)
-- Jalankan SETELAH 01_godonate_schema.sql dan 03_godonate_seeder.sql
-- ============================================================================

-- 1.1 Active & Published Events Summary with Requirements Fulfillment Progress
CREATE OR REPLACE VIEW v_active_events_summary AS
WITH req_stats AS (
    SELECT
        event_id,
        COUNT(*) AS requirement_items_count,
        COALESCE(SUM(quantity_target), 0) AS total_target_qty,
        COALESCE(SUM(quantity_allocated), 0) AS total_allocated_qty,
        COUNT(*) FILTER (WHERE priority = 'urgent') AS urgent_items_count
    FROM event_requirements
    GROUP BY event_id
)
SELECT
    e.id AS event_id,
    e.slug,
    e.title,
    e.status,
    f.id AS foundation_id,
    f.name AS foundation_name,
    ic.name AS category_name,
    loc.province,
    loc.regency,
    e.beneficiary_count,
    e.registration_start,
    e.registration_end,
    e.collection_deadline,
    e.distribution_date,
    e.published_at,
    COALESCE(rs.requirement_items_count, 0) AS requirement_items_count,
    COALESCE(rs.total_target_qty, 0) AS total_target_qty,
    COALESCE(rs.total_allocated_qty, 0) AS total_allocated_qty,
    COALESCE(rs.urgent_items_count, 0) AS urgent_items_count,
    CASE
        WHEN COALESCE(rs.total_target_qty, 0) = 0 THEN 0.00
        ELSE ROUND((rs.total_allocated_qty::NUMERIC / rs.total_target_qty::NUMERIC) * 100, 2)
    END AS fulfillment_percentage
FROM events e
JOIN foundations f ON f.id = e.foundation_id
JOIN item_categories ic ON ic.id = e.category_id
LEFT JOIN LATERAL (
    SELECT el.province, el.regency
    FROM event_locations el
    WHERE el.event_id = e.id
    ORDER BY el.created_at ASC NULLS LAST
    LIMIT 1
) loc ON TRUE
LEFT JOIN req_stats rs ON rs.event_id = e.id
WHERE e.deleted_at IS NULL
  AND e.status IN ('published', 'completed');

-- 1.2 Warehouse Inventory Stock Overview
CREATE OR REPLACE VIEW v_inventory_stock_overview AS
SELECT
    ii.id AS inventory_item_id,
    ii.inventory_code,
    ii.item_name,
    ii.condition,
    ii.unit,
    ii.status,
    ic.id AS category_id,
    ic.name AS category_name,
    ic.slug AS category_slug,
    w.id AS warehouse_id,
    w.code AS warehouse_code,
    w.name AS warehouse_name,
    w.city AS warehouse_city,
    wl.code AS rack_code,
    wl.name AS rack_name,
    ii.quantity_received,
    ii.quantity_available,
    ii.quantity_reserved,
    ii.quantity_dispatched,
    ii.received_at
FROM inventory_items ii
JOIN item_categories ic ON ic.id = ii.category_id
JOIN warehouses w ON w.id = ii.warehouse_id
LEFT JOIN warehouse_locations wl ON wl.id = ii.warehouse_location_id;

-- 1.3 Volunteer Opportunity Capacity & Remaining Slots
CREATE OR REPLACE VIEW v_volunteer_opportunity_capacity AS
SELECT
    vo.id AS opportunity_id,
    vo.event_id,
    e.title AS event_title,
    f.name AS foundation_name,
    vo.title AS opportunity_title,
    vo.category,
    vo.location,
    vo.slots,
    vo.status,
    vo.start_date,
    vo.end_date,
    vo.registration_deadline,
    COUNT(va.id) FILTER (WHERE va.status IN ('accepted', 'completed')) AS filled_slots,
    COUNT(va.id) FILTER (WHERE va.status IN ('applied', 'under_review', 'waitlisted')) AS pending_applications,
    GREATEST(
        vo.slots - COUNT(va.id) FILTER (WHERE va.status IN ('accepted', 'completed')),
        0
    ) AS remaining_slots
FROM volunteer_opportunities vo
JOIN events e ON e.id = vo.event_id
JOIN foundations f ON f.id = e.foundation_id
LEFT JOIN volunteer_applications va ON va.opportunity_id = vo.id
WHERE e.deleted_at IS NULL
GROUP BY
    vo.id, vo.event_id, e.title, f.name, vo.title, vo.category,
    vo.location, vo.slots, vo.status, vo.start_date, vo.end_date, vo.registration_deadline;

-- 1.4 Verified Foundation Impact Summary
CREATE OR REPLACE VIEW v_foundation_impact_summary AS
WITH event_counts AS (
    SELECT
        foundation_id,
        COUNT(*) FILTER (WHERE status = 'published') AS published_events_count,
        COUNT(*) FILTER (WHERE status = 'completed') AS completed_events_count
    FROM events
    WHERE deleted_at IS NULL
    GROUP BY foundation_id
),
impact_agg AS (
    SELECT
        foundation_id,
        COUNT(*) FILTER (WHERE status = 'approved') AS approved_reports_count,
        COALESCE(SUM(beneficiaries_reached) FILTER (WHERE status = 'approved'), 0) AS total_beneficiaries_reached,
        COALESCE(SUM(items_distributed) FILTER (WHERE status = 'approved'), 0) AS total_items_distributed
    FROM impact_reports
    GROUP BY foundation_id
)
SELECT
    f.id AS foundation_id,
    f.name,
    f.slug,
    f.city,
    f.province,
    f.verification_status,
    f.verified_at,
    COALESCE(ec.published_events_count, 0) AS published_events_count,
    COALESCE(ec.completed_events_count, 0) AS completed_events_count,
    COALESCE(ia.approved_reports_count, 0) AS approved_reports_count,
    COALESCE(ia.total_beneficiaries_reached, 0) AS total_beneficiaries_reached,
    COALESCE(ia.total_items_distributed, 0) AS total_items_distributed
FROM foundations f
LEFT JOIN event_counts ec ON ec.foundation_id = f.id
LEFT JOIN impact_agg ia ON ia.foundation_id = f.id
WHERE f.deleted_at IS NULL;

-- ============================================================================
-- STORED PROCEDURES (PL/pgSQL)
-- ============================================================================

-- SP 1: Mencatat hasil inspeksi fisik barang donasi di gudang hub
CREATE OR REPLACE PROCEDURE sp_record_donation_inspection(
    p_donation_item_id UUID,
    p_inspector_id UUID,
    p_quantity_actual INTEGER,
    p_inspection_status VARCHAR(30),
    p_warehouse_id UUID,
    p_warehouse_location_id UUID,
    p_notes TEXT DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_item RECORD;
    v_inv_id UUID;
    v_inv_code VARCHAR(50);
BEGIN
    SELECT id, donation_id, category_id, name, condition, unit, inspection_status
    INTO v_item
    FROM donation_items
    WHERE id = p_donation_item_id
    FOR UPDATE;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Donation item ID % tidak ditemukan.', p_donation_item_id;
    END IF;

    -- Mencegah barang yang sama masuk stok dua kali
    IF v_item.inspection_status <> 'pending' THEN
        RAISE EXCEPTION 'Barang "%" sudah diinspeksi (status: %).', v_item.name, v_item.inspection_status;
    END IF;

    UPDATE donation_items
    SET quantity_actual = CASE WHEN p_inspection_status = 'rejected' THEN 0 ELSE p_quantity_actual END,
        inspection_status = p_inspection_status,
        inspected_by = p_inspector_id,
        inspected_at = NOW(),
        inspection_notes = p_notes,
        updated_at = NOW()
    WHERE id = p_donation_item_id;

    -- Barang berstatus rejected tidak masuk ke inventory_items
    IF p_inspection_status IN ('passed', 'partial') AND p_quantity_actual > 0 THEN
        v_inv_code := 'INV-' || TO_CHAR(NOW(), 'YYYYMMDD') || '-' || UPPER(SUBSTRING(gen_random_uuid()::TEXT, 1, 8));

        INSERT INTO inventory_items (
            id, inventory_code, donation_item_id, category_id, warehouse_id,
            warehouse_location_id, item_name, condition, unit,
            quantity_received, quantity_available, quantity_reserved,
            quantity_dispatched, status, received_at, created_at, updated_at
        ) VALUES (
            gen_random_uuid(), v_inv_code, v_item.id, v_item.category_id, p_warehouse_id,
            p_warehouse_location_id, v_item.name, v_item.condition, v_item.unit,
            p_quantity_actual, p_quantity_actual, 0, 0, 'available', NOW(), NOW(), NOW()
        ) RETURNING id INTO v_inv_id;

        INSERT INTO inventory_transactions (
            id, inventory_item_id, transaction_type, quantity,
            reference_type, reference_id, performed_by, notes, created_at
        ) VALUES (
            gen_random_uuid(), v_inv_id, 'RECEIVE', p_quantity_actual,
            'donation_item', p_donation_item_id, p_inspector_id,
            COALESCE(p_notes, 'Lolos inspeksi gudang hub'), NOW()
        );
    END IF;
END;
$$;

-- SP 2: Alokasi inventaris atomik ke kebutuhan program donasi
CREATE OR REPLACE PROCEDURE sp_allocate_inventory_to_event(
    p_event_id UUID,
    p_foundation_id UUID,
    p_inventory_item_id UUID,
    p_event_requirement_id UUID,
    p_quantity INTEGER,
    p_allocated_by UUID
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_avail INTEGER;
    v_alloc_id UUID;
    v_alloc_code VARCHAR(50);
BEGIN
    -- Yayasan harus pemilik program, dan kebutuhan harus milik program tersebut
    IF NOT EXISTS (
        SELECT 1
        FROM events e
        JOIN event_requirements er ON er.event_id = e.id
        WHERE e.id = p_event_id
          AND e.foundation_id = p_foundation_id
          AND er.id = p_event_requirement_id
    ) THEN
        RAISE EXCEPTION 'Program, yayasan, dan kebutuhan barang tidak saling berkaitan.';
    END IF;

    SELECT quantity_available INTO v_avail
    FROM inventory_items
    WHERE id = p_inventory_item_id
    FOR UPDATE;

    IF v_avail IS NULL OR v_avail < p_quantity THEN
        RAISE EXCEPTION 'Stok tidak mencukupi (tersedia: %, diminta: %).', COALESCE(v_avail, 0), p_quantity;
    END IF;

    v_alloc_code := 'ALC-' || TO_CHAR(NOW(), 'YYYYMMDD') || '-' || UPPER(SUBSTRING(gen_random_uuid()::TEXT, 1, 8));

    INSERT INTO allocations (
        id, allocation_code, event_id, foundation_id, allocated_by,
        status, allocated_at, created_at, updated_at
    ) VALUES (
        gen_random_uuid(), v_alloc_code, p_event_id, p_foundation_id, p_allocated_by,
        'allocated', NOW(), NOW(), NOW()
    ) RETURNING id INTO v_alloc_id;

    INSERT INTO allocation_items (
        id, allocation_id, inventory_item_id, event_requirement_id, quantity, created_at, updated_at
    ) VALUES (
        gen_random_uuid(), v_alloc_id, p_inventory_item_id, p_event_requirement_id, p_quantity, NOW(), NOW()
    );

    UPDATE inventory_items
    SET quantity_available = quantity_available - p_quantity,
        quantity_reserved  = quantity_reserved + p_quantity,
        status = CASE
            WHEN quantity_available - p_quantity = 0 THEN 'reserved'
            ELSE 'partially_allocated'
        END,
        updated_at = NOW()
    WHERE id = p_inventory_item_id;

    UPDATE event_requirements
    SET quantity_allocated = quantity_allocated + p_quantity,
        status = CASE
            WHEN quantity_allocated + p_quantity >= quantity_target THEN 'fulfilled'
            ELSE status
        END,
        updated_at = NOW()
    WHERE id = p_event_requirement_id;

    INSERT INTO inventory_transactions (
        id, inventory_item_id, transaction_type, quantity,
        reference_type, reference_id, performed_by, notes, created_at
    ) VALUES (
        gen_random_uuid(), p_inventory_item_id, 'RESERVE', p_quantity,
        'allocation', v_alloc_id, p_allocated_by,
        'Alokasi atomik untuk program donasi', NOW()
    );
END;
$$;

-- SP 3: Konfirmasi penerimaan paket distribusi oleh yayasan
CREATE OR REPLACE PROCEDURE sp_confirm_shipment_delivery(
    p_shipment_id UUID,
    p_received_by UUID,
    p_has_discrepancy BOOLEAN DEFAULT FALSE,
    p_discrepancy_notes TEXT DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_ship RECORD;
    v_new_status VARCHAR(40);
    rec RECORD;
BEGIN
    SELECT id, allocation_id, status INTO v_ship
    FROM shipments
    WHERE id = p_shipment_id
    FOR UPDATE;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Pengiriman ID % tidak ditemukan.', p_shipment_id;
    END IF;

    IF v_ship.status IN ('confirmed_received', 'discrepancy_reported', 'completed') THEN
        RAISE EXCEPTION 'Pengiriman sudah dikonfirmasi sebelumnya (status: %).', v_ship.status;
    END IF;

    v_new_status := CASE WHEN p_has_discrepancy THEN 'discrepancy_reported' ELSE 'confirmed_received' END;

    UPDATE shipments
    SET status = v_new_status,
        received_by = p_received_by,
        shipped_at = COALESCE(shipped_at, NOW()),
        delivered_at = COALESCE(delivered_at, NOW()),
        confirmed_at = NOW(),
        discrepancy_notes = p_discrepancy_notes,
        updated_at = NOW()
    WHERE id = p_shipment_id;

    -- Alokasi baru dianggap selesai jika tidak ada selisih barang
    IF NOT p_has_discrepancy THEN
        UPDATE allocations
        SET status = 'completed', updated_at = NOW()
        WHERE id = v_ship.allocation_id;

        UPDATE shipment_items
        SET quantity_received = quantity, updated_at = NOW()
        WHERE shipment_id = p_shipment_id;
    END IF;

    -- Stok hanya dipindahkan jika DISPATCH belum tercatat saat paket diberangkatkan
    FOR rec IN
        SELECT si.inventory_item_id, si.quantity
        FROM shipment_items si
        WHERE si.shipment_id = p_shipment_id
          AND NOT EXISTS (
              SELECT 1 FROM inventory_transactions it
              WHERE it.inventory_item_id = si.inventory_item_id
                AND it.transaction_type = 'DISPATCH'
                AND it.reference_id = p_shipment_id
          )
    LOOP
        UPDATE inventory_items
        SET quantity_reserved   = quantity_reserved - rec.quantity,
            quantity_dispatched = quantity_dispatched + rec.quantity,
            status = CASE WHEN quantity_available = 0 AND quantity_reserved - rec.quantity = 0
                          THEN 'dispatched' ELSE status END,
            updated_at = NOW()
        WHERE id = rec.inventory_item_id;

        INSERT INTO inventory_transactions (
            id, inventory_item_id, transaction_type, quantity,
            reference_type, reference_id, performed_by, notes, created_at
        ) VALUES (
            gen_random_uuid(), rec.inventory_item_id, 'DISPATCH', rec.quantity,
            'shipment', p_shipment_id, p_received_by,
            'Konfirmasi penerimaan paket oleh yayasan', NOW()
        );
    END LOOP;

    INSERT INTO shipment_events (
        id, shipment_id, status, description, recorded_by, recorded_at
    ) VALUES (
        gen_random_uuid(), p_shipment_id, v_new_status,
        COALESCE(p_discrepancy_notes, 'Paket diterima lengkap oleh yayasan penerima'),
        p_received_by, NOW()
    );
END;
$$;

/*
CONTOH EKSEKUSI (jalankan satu per satu; setiap CALL mengubah data)

DO $$
DECLARE
    v_item  UUID := (SELECT id FROM donation_items WHERE name = 'Tas Ransel Sekolah Anak' LIMIT 1);
    v_user  UUID := (SELECT id FROM users WHERE email = 'warehouse@godonate.id');
    v_hub   UUID := (SELECT id FROM warehouses WHERE code = 'HUB-JKT-01');
    v_rack  UUID := (SELECT id FROM warehouse_locations WHERE code = 'A-01' LIMIT 1);
BEGIN
    CALL sp_record_donation_inspection(
        v_item, v_user, 15, 'passed', v_hub, v_rack,
        '15 tas ransel anak kondisi baru dan layak distribusi'
    );
END $$;

DO $$
DECLARE
    v_event UUID := (SELECT id FROM events WHERE slug = 'kelas-literasi-digital-asmat');
    v_found UUID := (SELECT id FROM foundations WHERE slug = 'yayasan-cahaya-papua-selatan');
    v_inv   UUID := (SELECT id FROM inventory_items WHERE inventory_code = 'INV-20260402-LP02');
    v_req   UUID := (SELECT id FROM event_requirements WHERE item_name = 'Laptop / Notebook Edukasi' LIMIT 1);
    v_admin UUID := (SELECT id FROM users WHERE email = 'admin@godonate.id');
BEGIN
    CALL sp_allocate_inventory_to_event(v_event, v_found, v_inv, v_req, 8, v_admin);
END $$;

DO $$
DECLARE
    v_ship UUID := (SELECT id FROM shipments WHERE shipment_code = 'SHP-20260404-SUM1');
    v_user UUID := (SELECT id FROM users WHERE email = 'yayasan@pelitatimur.org');
BEGIN
    CALL sp_confirm_shipment_delivery(v_ship, v_user, FALSE, NULL);
END $$;
*/

-- ============================================================================
-- SECTION 2: OPERATIONAL & ANALYTICAL READ QUERIES (EXECUTABLE DIRECTLY)
-- ============================================================================

-- 2.1 Platform-Wide KPI Summary (Landing Page & Admin Dashboard)
SELECT
    (SELECT COUNT(*) FROM foundations WHERE verification_status = 'approved' AND deleted_at IS NULL) AS verified_foundations,
    (SELECT COUNT(*) FROM events WHERE status IN ('published', 'completed') AND deleted_at IS NULL) AS active_or_completed_events,
    (SELECT COALESCE(SUM(beneficiaries_reached), 0) FROM impact_reports WHERE status = 'approved') AS total_beneficiaries_reached,
    (SELECT COALESCE(SUM(items_distributed), 0) FROM impact_reports WHERE status = 'approved') AS total_items_distributed,
    (SELECT COALESCE(SUM(quantity_available), 0) FROM inventory_items WHERE quantity_available > 0) AS inventory_units_available,
    (SELECT COUNT(DISTINCT user_id) FROM volunteer_applications WHERE status IN ('accepted', 'completed')) AS active_volunteers;

-- 2.2 Published Events Directory Ordered by Highest Urgency & Remaining Need
SELECT
    event_id,
    title,
    foundation_name,
    category_name,
    province,
    regency,
    beneficiary_count,
    total_target_qty,
    total_allocated_qty,
    fulfillment_percentage,
    urgent_items_count,
    collection_deadline
FROM v_active_events_summary
WHERE status = 'published'
ORDER BY urgent_items_count DESC, fulfillment_percentage ASC, published_at DESC NULLS LAST
LIMIT 20;

-- 2.3 Requirement-to-Inventory Matching Candidates (Available Stock per Unfulfilled Need)
SELECT
    e.id AS event_id,
    e.title AS event_title,
    er.id AS requirement_id,
    er.item_name AS needed_item,
    ic.name AS category_name,
    er.priority,
    er.minimum_condition,
    (er.quantity_target - er.quantity_allocated) AS remaining_needed,
    ii.id AS inventory_item_id,
    ii.inventory_code,
    ii.item_name AS stock_item_name,
    ii.condition AS stock_condition,
    ii.quantity_available,
    w.code AS warehouse_code,
    w.city AS warehouse_city
FROM event_requirements er
JOIN events e ON e.id = er.event_id
JOIN item_categories ic ON ic.id = er.item_category_id
JOIN inventory_items ii ON ii.category_id = er.item_category_id
JOIN warehouses w ON w.id = ii.warehouse_id
WHERE e.deleted_at IS NULL
  AND e.status = 'published'
  AND er.status = 'open'
  AND (er.quantity_target - er.quantity_allocated) > 0
  AND ii.quantity_available > 0
  AND (
      CASE ii.condition
          WHEN 'new' THEN 4
          WHEN 'like_new' THEN 3
          WHEN 'good' THEN 2
          ELSE 1
      END
  ) >= (
      CASE er.minimum_condition
          WHEN 'new' THEN 4
          WHEN 'like_new' THEN 3
          WHEN 'good' THEN 2
          ELSE 1
      END
  )
ORDER BY
    CASE er.priority
        WHEN 'urgent' THEN 1
        WHEN 'high' THEN 2
        WHEN 'medium' THEN 3
        ELSE 4
    END,
    ii.received_at ASC;

-- 2.4 Donation Submission & Shipping Pipeline Breakdown
SELECT
    submission_status,
    shipping_status,
    shipping_method,
    COUNT(*) AS donation_count,
    MAX(submitted_at) AS latest_submission_at
FROM donations
WHERE deleted_at IS NULL
GROUP BY submission_status, shipping_status, shipping_method
ORDER BY donation_count DESC;

-- 2.5 Detailed Donation Ledger with Item Totals (Donor & Admin Monitor)
SELECT
    d.reference_code,
    u.name AS donor_name,
    u.email AS donor_email,
    e.title AS target_event,
    w.name AS warehouse_name,
    d.shipping_method,
    d.submission_status,
    d.shipping_status,
    COUNT(di.id) AS distinct_item_lines,
    COALESCE(SUM(di.quantity_declared), 0) AS total_declared_qty,
    COALESCE(SUM(di.quantity_actual), 0) AS total_inspected_qty,
    d.submitted_at,
    d.received_at
FROM donations d
JOIN users u ON u.id = d.donor_id
LEFT JOIN events e ON e.id = d.event_id
LEFT JOIN warehouses w ON w.id = d.warehouse_id
LEFT JOIN donation_items di ON di.donation_id = d.id
WHERE d.deleted_at IS NULL
GROUP BY
    d.id, d.reference_code, u.name, u.email, e.title, w.name,
    d.shipping_method, d.submission_status, d.shipping_status, d.submitted_at, d.received_at
ORDER BY d.created_at DESC NULLS LAST
LIMIT 50;

-- 2.6 Warehouse Inventory Stock Summary by Category & Hub
SELECT
    warehouse_code,
    warehouse_name,
    category_name,
    COUNT(*) AS sku_count,
    COALESCE(SUM(quantity_received), 0) AS total_received,
    COALESCE(SUM(quantity_available), 0) AS total_available,
    COALESCE(SUM(quantity_reserved), 0) AS total_reserved,
    COALESCE(SUM(quantity_dispatched), 0) AS total_dispatched
FROM v_inventory_stock_overview
GROUP BY warehouse_code, warehouse_name, category_name
ORDER BY warehouse_code, category_name;

-- 2.7 Inventory Movement Audit Trail (Ledger Transactions)
SELECT
    it.created_at,
    it.transaction_type,
    ii.inventory_code,
    ii.item_name,
    it.quantity,
    it.reference_type,
    it.reference_id,
    u.name AS performed_by_name,
    it.notes
FROM inventory_transactions it
JOIN inventory_items ii ON ii.id = it.inventory_item_id
JOIN users u ON u.id = it.performed_by
ORDER BY it.created_at DESC
LIMIT 100;

-- 2.8 Outbound Shipments & Latest Tracking Milestone
SELECT
    s.shipment_code,
    s.status AS shipment_status,
    a.allocation_code,
    e.title AS event_title,
    w.name AS origin_warehouse,
    s.courier_name,
    s.tracking_number,
    s.shipped_at,
    s.delivered_at,
    s.confirmed_at,
    latest_ev.description AS latest_tracking_note,
    latest_ev.location AS latest_location,
    latest_ev.recorded_at AS latest_event_at
FROM shipments s
JOIN allocations a ON a.id = s.allocation_id
JOIN events e ON e.id = a.event_id
JOIN warehouses w ON w.id = s.warehouse_id
LEFT JOIN LATERAL (
    SELECT se.description, se.location, se.recorded_at
    FROM shipment_events se
    WHERE se.shipment_id = s.id
    ORDER BY se.recorded_at DESC
    LIMIT 1
) latest_ev ON TRUE
ORDER BY s.created_at DESC NULLS LAST
LIMIT 50;

-- 2.9 Volunteer Skill Matching Using PostgreSQL JSONB Containment & Overlap
SELECT
    u.id AS volunteer_user_id,
    u.name AS volunteer_name,
    up.city,
    up.skills AS volunteer_skills,
    vo.id AS opportunity_id,
    vo.title AS opportunity_title,
    vo.required_skills,
    e.title AS event_title
FROM volunteer_opportunities vo
JOIN events e ON e.id = vo.event_id
JOIN user_profiles up ON (
    up.skills IS NOT NULL
    AND vo.required_skills IS NOT NULL
    AND up.skills ?| ARRAY(
        SELECT jsonb_array_elements_text(vo.required_skills)
    )
)
JOIN users u ON u.id = up.user_id
WHERE vo.status = 'open'
  AND e.deleted_at IS NULL
  AND u.deleted_at IS NULL
  AND u.status = 'active'
ORDER BY vo.start_date ASC
LIMIT 50;

-- 2.10 Verified Volunteer Hours Leaderboard
SELECT
    u.id AS user_id,
    u.name,
    up.city,
    COUNT(DISTINCT va.id) AS completed_missions,
    COALESCE(SUM(vat.hours_logged), 0) AS total_verified_hours,
    COUNT(vc.id) AS certificates_earned
FROM users u
JOIN volunteer_applications va ON va.user_id = u.id
JOIN volunteer_attendances vat ON vat.application_id = va.id
LEFT JOIN volunteer_certificates vc ON vc.application_id = va.id
LEFT JOIN user_profiles up ON up.user_id = u.id
WHERE vat.attendance_status = 'verified'
  AND u.deleted_at IS NULL
GROUP BY u.id, u.name, up.city
ORDER BY total_verified_hours DESC, completed_missions DESC
LIMIT 25;

-- 2.11 Unread Notifications Queue & Open Governance Complaints
SELECT
    u.email,
    u.name,
    COUNT(n.id) AS unread_notifications,
    MAX(n.created_at) AS newest_notification_at
FROM notifications n
JOIN users u ON u.id = n.user_id
WHERE n.read_at IS NULL
GROUP BY u.id, u.email, u.name
ORDER BY unread_notifications DESC;

SELECT
    c.id,
    c.entity_type,
    c.category,
    c.subject,
    c.status,
    u.name AS reporter_name,
    c.created_at
FROM complaints c
JOIN users u ON u.id = c.reporter_id
WHERE c.status IN ('open', 'in_progress')
ORDER BY c.created_at ASC;

