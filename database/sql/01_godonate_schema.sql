CREATE EXTENSION IF NOT EXISTS "pgcrypto";

CREATE TABLE IF NOT EXISTS users (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40) NULL,
    avatar VARCHAR(255) NULL,
    email_verified_at TIMESTAMPTZ NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'active',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    deleted_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_users_status CHECK (status IN ('active', 'inactive', 'suspended'))
);

CREATE INDEX IF NOT EXISTS idx_users_status ON users (status);

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ NULL
);

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id UUID NULL,
    ip_address INET NULL,
    user_agent TEXT NULL,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_sessions_user_id ON sessions (user_id);
CREATE INDEX IF NOT EXISTS idx_sessions_last_activity ON sessions (last_activity);

CREATE TABLE IF NOT EXISTS roles (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT NULL
);

CREATE TABLE IF NOT EXISTS user_roles (
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    role_id BIGINT NOT NULL REFERENCES roles(id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, role_id)
);

CREATE TABLE IF NOT EXISTS user_profiles (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
    birth_date DATE NULL,
    address TEXT NULL,
    city VARCHAR(120) NULL,
    province VARCHAR(120) NULL,
    postal_code VARCHAR(20) NULL,
    bio TEXT NULL,
    skills JSONB NULL,
    notification_preferences JSONB NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE INDEX IF NOT EXISTS idx_user_profiles_skills_gin ON user_profiles USING GIN (skills);

-- ============================================================================
-- 2. FRAMEWORK SUPPORT TABLES (CACHE & QUEUE JOBS)
-- ============================================================================

CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration BIGINT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_cache_expiration ON cache (expiration);

CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration BIGINT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_cache_locks_expiration ON cache_locks (expiration);

CREATE TABLE IF NOT EXISTS jobs (
    id BIGSERIAL PRIMARY KEY,
    queue VARCHAR(255) NOT NULL,
    payload TEXT NOT NULL,
    attempts SMALLINT NOT NULL,
    reserved_at INTEGER NULL,
    available_at INTEGER NOT NULL,
    created_at INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_jobs_queue ON jobs (queue);

CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    total_jobs INTEGER NOT NULL,
    pending_jobs INTEGER NOT NULL,
    failed_jobs INTEGER NOT NULL,
    failed_job_ids TEXT NOT NULL,
    options TEXT NULL,
    cancelled_at INTEGER NULL,
    created_at INTEGER NOT NULL,
    finished_at INTEGER NULL
);

CREATE TABLE IF NOT EXISTS failed_jobs (
    id BIGSERIAL PRIMARY KEY,
    uuid UUID NOT NULL UNIQUE,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload TEXT NOT NULL,
    exception TEXT NOT NULL,
    failed_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_failed_jobs_failed_at ON failed_jobs (failed_at);

-- ============================================================================
-- 3. FOUNDATIONS & VERIFICATION DOCUMENTS
-- ============================================================================

CREATE TABLE IF NOT EXISTS foundations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    owner_user_id UUID NOT NULL REFERENCES users(id),
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    mission TEXT NULL,
    logo VARCHAR(255) NULL,
    cover_image VARCHAR(255) NULL,
    established_year SMALLINT NULL,
    category VARCHAR(100) NULL,
    focus_areas JSONB NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    website VARCHAR(255) NULL,
    address TEXT NOT NULL,
    city VARCHAR(120) NOT NULL,
    province VARCHAR(120) NOT NULL,
    operational_area VARCHAR(255) NULL,
    pic_name VARCHAR(255) NULL,
    legal_number VARCHAR(255) NULL,
    verification_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    verification_notes TEXT NULL,
    verified_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    deleted_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_foundations_verification_status CHECK (
        verification_status IN ('draft', 'pending', 'under_review', 'revision_required', 'approved', 'rejected', 'suspended')
    )
);

CREATE INDEX IF NOT EXISTS idx_foundations_province ON foundations (province);
CREATE INDEX IF NOT EXISTS idx_foundations_verification_status ON foundations (verification_status);
CREATE INDEX IF NOT EXISTS idx_foundations_approved_active
    ON foundations (province, name)
    WHERE verification_status = 'approved' AND deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS foundation_members (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    foundation_id UUID NOT NULL REFERENCES foundations(id) ON DELETE CASCADE,
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    role VARCHAR(40) NOT NULL DEFAULT 'admin',
    status VARCHAR(30) NOT NULL DEFAULT 'active',
    joined_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT uq_foundation_members_foundation_user UNIQUE (foundation_id, user_id),
    CONSTRAINT chk_foundation_members_status CHECK (status IN ('active', 'inactive', 'invited'))
);

CREATE TABLE IF NOT EXISTS foundation_documents (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    foundation_id UUID NOT NULL REFERENCES foundations(id) ON DELETE CASCADE,
    document_type VARCHAR(60) NOT NULL,
    original_name VARCHAR(255) NULL,
    file_path VARCHAR(255) NOT NULL,
    verification_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    reviewed_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    review_notes TEXT NULL,
    uploaded_at TIMESTAMPTZ NOT NULL,
    CONSTRAINT chk_foundation_documents_verification_status CHECK (
        verification_status IN ('pending', 'approved', 'rejected', 'revision_required')
    )
);

CREATE TABLE IF NOT EXISTS foundation_media (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    foundation_id UUID NOT NULL REFERENCES foundations(id) ON DELETE CASCADE,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) NULL,
    taken_at DATE NULL,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE INDEX IF NOT EXISTS idx_foundation_media_foundation_sort ON foundation_media (foundation_id, sort_order);

-- ============================================================================
-- 4. ITEM CATEGORIES, EVENTS & REQUIREMENTS
-- ============================================================================

CREATE TABLE IF NOT EXISTS item_categories (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE TABLE IF NOT EXISTS events (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    foundation_id UUID NOT NULL REFERENCES foundations(id),
    created_by UUID NOT NULL REFERENCES users(id),
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    objectives TEXT NOT NULL,
    expected_impact TEXT NULL,
    beneficiary_summary TEXT NULL,
    cover_image VARCHAR(255) NULL,
    category_id UUID NOT NULL REFERENCES item_categories(id),
    beneficiary_count INTEGER NOT NULL DEFAULT 0,
    registration_start TIMESTAMPTZ NOT NULL,
    registration_end TIMESTAMPTZ NOT NULL,
    collection_deadline DATE NULL,
    distribution_date DATE NULL,
    completion_date DATE NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'draft',
    review_notes TEXT NULL,
    published_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    deleted_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_events_beneficiary_count CHECK (beneficiary_count >= 0),
    CONSTRAINT chk_events_status CHECK (
        status IN ('draft', 'submitted', 'under_review', 'revision_required', 'approved', 'rejected', 'published', 'completed')
    )
);

CREATE INDEX IF NOT EXISTS idx_events_status ON events (status);
CREATE INDEX IF NOT EXISTS idx_events_published_public
    ON events (published_at DESC)
    WHERE status IN ('published', 'completed') AND deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS event_locations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    event_id UUID NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    province VARCHAR(120) NOT NULL,
    regency VARCHAR(120) NOT NULL,
    district VARCHAR(120) NOT NULL,
    village VARCHAR(120) NOT NULL,
    address TEXT NULL,
    latitude DECIMAL(10, 7) NULL,
    longitude DECIMAL(10, 7) NULL,
    access_notes TEXT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE INDEX IF NOT EXISTS idx_event_locations_province ON event_locations (province);

CREATE TABLE IF NOT EXISTS event_requirements (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    event_id UUID NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    item_category_id UUID NOT NULL REFERENCES item_categories(id),
    item_name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    quantity_target INTEGER NOT NULL,
    quantity_allocated INTEGER NOT NULL DEFAULT 0,
    minimum_condition VARCHAR(20) NOT NULL DEFAULT 'good',
    priority VARCHAR(20) NOT NULL DEFAULT 'medium',
    unit VARCHAR(40) NOT NULL DEFAULT 'pcs',
    status VARCHAR(30) NOT NULL DEFAULT 'open',
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_event_requirements_qty CHECK (quantity_target > 0 AND quantity_allocated >= 0),
    CONSTRAINT chk_event_requirements_condition CHECK (minimum_condition IN ('new', 'like_new', 'good', 'fair')),
    CONSTRAINT chk_event_requirements_priority CHECK (priority IN ('urgent', 'high', 'medium', 'low'))
);

CREATE INDEX IF NOT EXISTS idx_event_requirements_priority ON event_requirements (priority);
CREATE INDEX IF NOT EXISTS idx_event_requirements_status ON event_requirements (status);

-- ============================================================================
-- 5. WAREHOUSES, DONATIONS & INVENTORY
-- ============================================================================

CREATE TABLE IF NOT EXISTS warehouses (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(30) NOT NULL DEFAULT 'hub',
    address TEXT NOT NULL,
    city VARCHAR(120) NOT NULL,
    province VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'active',
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_warehouses_type CHECK (type IN ('hub', 'drop_off'))
);

CREATE INDEX IF NOT EXISTS idx_warehouses_status ON warehouses (status);

CREATE TABLE IF NOT EXISTS warehouse_locations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    warehouse_id UUID NOT NULL REFERENCES warehouses(id) ON DELETE CASCADE,
    code VARCHAR(40) NOT NULL,
    name VARCHAR(255) NULL,
    description TEXT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT uq_warehouse_locations_warehouse_code UNIQUE (warehouse_id, code)
);

CREATE TABLE IF NOT EXISTS donations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    reference_code VARCHAR(50) NOT NULL UNIQUE,
    donor_id UUID NOT NULL REFERENCES users(id),
    event_id UUID NULL REFERENCES events(id) ON DELETE SET NULL,
    shipping_method VARCHAR(30) NOT NULL DEFAULT 'ship_to_hub',
    shipping_status VARCHAR(30) NOT NULL DEFAULT 'not_shipped',
    submission_status VARCHAR(30) NOT NULL DEFAULT 'pending_review',
    warehouse_id UUID NULL REFERENCES warehouses(id) ON DELETE SET NULL,
    courier_name VARCHAR(120) NULL,
    tracking_number VARCHAR(120) NULL,
    donor_city VARCHAR(120) NULL,
    donor_province VARCHAR(120) NULL,
    shipping_notes TEXT NULL,
    review_notes TEXT NULL,
    submitted_at TIMESTAMPTZ NULL,
    approved_at TIMESTAMPTZ NULL,
    received_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    deleted_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_donations_shipping_method CHECK (shipping_method IN ('ship_to_hub', 'drop_off', 'scheduled_pickup')),
    CONSTRAINT chk_donations_shipping_status CHECK (shipping_status IN ('not_shipped', 'waiting_shipment', 'in_transit', 'received_at_hub', 'inspected')),
    CONSTRAINT chk_donations_submission_status CHECK (submission_status IN ('draft', 'pending_review', 'under_review', 'revision_required', 'approved', 'rejected', 'cancelled'))
);

CREATE INDEX IF NOT EXISTS idx_donations_donor_id ON donations (donor_id);
CREATE INDEX IF NOT EXISTS idx_donations_shipping_status ON donations (shipping_status);
CREATE INDEX IF NOT EXISTS idx_donations_submission_status ON donations (submission_status);

CREATE TABLE IF NOT EXISTS donation_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    donation_id UUID NOT NULL REFERENCES donations(id) ON DELETE CASCADE,
    category_id UUID NOT NULL REFERENCES item_categories(id),
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    brand_model VARCHAR(255) NULL,
    quantity_declared INTEGER NOT NULL,
    quantity_actual INTEGER NULL,
    condition VARCHAR(20) NOT NULL DEFAULT 'good',
    unit VARCHAR(40) NOT NULL DEFAULT 'pcs',
    weight DECIMAL(8, 2) NULL,
    dimensions VARCHAR(120) NULL,
    inspection_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    inspection_notes TEXT NULL,
    inspected_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    inspected_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_donation_items_qty CHECK (quantity_declared > 0 AND (quantity_actual IS NULL OR quantity_actual >= 0)),
    CONSTRAINT chk_donation_items_condition CHECK (condition IN ('new', 'like_new', 'good', 'fair')),
    CONSTRAINT chk_donation_items_inspection_status CHECK (inspection_status IN ('pending', 'passed', 'partial', 'rejected'))
);

CREATE INDEX IF NOT EXISTS idx_donation_items_inspection_status ON donation_items (inspection_status);

CREATE TABLE IF NOT EXISTS donation_item_images (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    donation_item_id UUID NOT NULL REFERENCES donation_items(id) ON DELETE CASCADE,
    image_path VARCHAR(255) NOT NULL,
    is_inspection_photo BOOLEAN NOT NULL DEFAULT FALSE,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE TABLE IF NOT EXISTS inventory_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    inventory_code VARCHAR(50) NOT NULL UNIQUE,
    donation_item_id UUID NOT NULL REFERENCES donation_items(id),
    category_id UUID NOT NULL REFERENCES item_categories(id),
    warehouse_id UUID NOT NULL REFERENCES warehouses(id),
    warehouse_location_id UUID NULL REFERENCES warehouse_locations(id) ON DELETE SET NULL,
    item_name VARCHAR(255) NOT NULL,
    condition VARCHAR(20) NOT NULL,
    unit VARCHAR(40) NOT NULL DEFAULT 'pcs',
    quantity_received INTEGER NOT NULL,
    quantity_available INTEGER NOT NULL,
    quantity_reserved INTEGER NOT NULL DEFAULT 0,
    quantity_dispatched INTEGER NOT NULL DEFAULT 0,
    status VARCHAR(30) NOT NULL DEFAULT 'available',
    received_at TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_inventory_non_negative CHECK (
        quantity_received >= 0 AND quantity_available >= 0 AND quantity_reserved >= 0 AND quantity_dispatched >= 0
    ),
    CONSTRAINT chk_inventory_items_status CHECK (
        status IN ('available', 'partially_allocated', 'reserved', 'dispatched', 'damaged')
    )
);

CREATE INDEX IF NOT EXISTS idx_inventory_items_category_id ON inventory_items (category_id);
CREATE INDEX IF NOT EXISTS idx_inventory_items_warehouse_id ON inventory_items (warehouse_id);
CREATE INDEX IF NOT EXISTS idx_inventory_items_status ON inventory_items (status);
CREATE INDEX IF NOT EXISTS idx_inventory_available_matching
    ON inventory_items (category_id, condition, quantity_available)
    WHERE quantity_available > 0;

CREATE TABLE IF NOT EXISTS inventory_transactions (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    inventory_item_id UUID NOT NULL REFERENCES inventory_items(id),
    transaction_type VARCHAR(20) NOT NULL,
    quantity INTEGER NOT NULL,
    reference_type VARCHAR(60) NOT NULL,
    reference_id UUID NULL,
    performed_by UUID NOT NULL REFERENCES users(id),
    notes TEXT NULL,
    created_at TIMESTAMPTZ NOT NULL,
    CONSTRAINT chk_inventory_transactions_type CHECK (
        transaction_type IN ('RECEIVE', 'RESERVE', 'RELEASE', 'DISPATCH', 'ADJUSTMENT', 'RETURN', 'DAMAGE')
    )
);

CREATE INDEX IF NOT EXISTS idx_inventory_transactions_type ON inventory_transactions (transaction_type);

-- ============================================================================
-- 6. ALLOCATIONS & SHIPMENTS
-- ============================================================================

CREATE TABLE IF NOT EXISTS allocations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    allocation_code VARCHAR(50) NOT NULL UNIQUE,
    event_id UUID NOT NULL REFERENCES events(id),
    foundation_id UUID NOT NULL REFERENCES foundations(id),
    allocated_by UUID NOT NULL REFERENCES users(id),
    status VARCHAR(30) NOT NULL DEFAULT 'allocated',
    notes TEXT NULL,
    allocated_at TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_allocations_status CHECK (
        status IN ('allocated', 'preparing', 'shipped', 'completed', 'cancelled')
    )
);

CREATE INDEX IF NOT EXISTS idx_allocations_status ON allocations (status);

CREATE TABLE IF NOT EXISTS allocation_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    allocation_id UUID NOT NULL REFERENCES allocations(id) ON DELETE CASCADE,
    inventory_item_id UUID NOT NULL REFERENCES inventory_items(id),
    event_requirement_id UUID NOT NULL REFERENCES event_requirements(id),
    quantity INTEGER NOT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_allocation_items_quantity CHECK (quantity > 0)
);

CREATE TABLE IF NOT EXISTS shipments (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    shipment_code VARCHAR(50) NOT NULL UNIQUE,
    allocation_id UUID NOT NULL REFERENCES allocations(id),
    warehouse_id UUID NOT NULL REFERENCES warehouses(id),
    destination_address TEXT NOT NULL,
    courier_name VARCHAR(120) NULL,
    tracking_number VARCHAR(120) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'preparing',
    dispatch_evidence_path VARCHAR(255) NULL,
    receipt_evidence_path VARCHAR(255) NULL,
    discrepancy_notes TEXT NULL,
    shipped_at TIMESTAMPTZ NULL,
    delivered_at TIMESTAMPTZ NULL,
    confirmed_at TIMESTAMPTZ NULL,
    received_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_shipments_status CHECK (
        status IN ('preparing', 'ready_to_ship', 'shipped', 'in_transit', 'delivered', 'confirmed_received', 'discrepancy_reported', 'completed')
    )
);

CREATE INDEX IF NOT EXISTS idx_shipments_status ON shipments (status);

CREATE TABLE IF NOT EXISTS shipment_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    shipment_id UUID NOT NULL REFERENCES shipments(id) ON DELETE CASCADE,
    inventory_item_id UUID NOT NULL REFERENCES inventory_items(id),
    quantity INTEGER NOT NULL,
    quantity_received INTEGER NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_shipment_items_qty CHECK (quantity > 0 AND (quantity_received IS NULL OR quantity_received >= 0))
);

CREATE TABLE IF NOT EXISTS shipment_events (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    shipment_id UUID NOT NULL REFERENCES shipments(id) ON DELETE CASCADE,
    status VARCHAR(30) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NULL,
    evidence_path VARCHAR(255) NULL,
    recorded_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    recorded_at TIMESTAMPTZ NOT NULL
);

-- ============================================================================
-- 7. VOLUNTEERS, ATTENDANCES & CERTIFICATES
-- ============================================================================

CREATE TABLE IF NOT EXISTS volunteer_opportunities (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    event_id UUID NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'general',
    description TEXT NOT NULL,
    responsibilities TEXT NULL,
    required_skills JSONB NULL,
    min_age SMALLINT NULL,
    required_experience TEXT NULL,
    benefits TEXT NULL,
    slots INTEGER NOT NULL,
    location TEXT NOT NULL,
    start_date TIMESTAMPTZ NOT NULL,
    end_date TIMESTAMPTZ NOT NULL,
    registration_deadline TIMESTAMPTZ NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'open',
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_volunteer_opportunities_slots CHECK (slots > 0)
);

CREATE INDEX IF NOT EXISTS idx_volunteer_opportunities_category ON volunteer_opportunities (category);
CREATE INDEX IF NOT EXISTS idx_volunteer_opportunities_status ON volunteer_opportunities (status);
CREATE INDEX IF NOT EXISTS idx_vol_opp_skills_gin ON volunteer_opportunities USING GIN (required_skills);

CREATE TABLE IF NOT EXISTS volunteer_applications (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    opportunity_id UUID NOT NULL REFERENCES volunteer_opportunities(id) ON DELETE CASCADE,
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    phone VARCHAR(40) NULL,
    motivation TEXT NOT NULL,
    experience TEXT NULL,
    availability VARCHAR(255) NULL,
    emergency_contact VARCHAR(255) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'applied',
    review_notes TEXT NULL,
    applied_at TIMESTAMPTZ NOT NULL,
    reviewed_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT uq_volunteer_applications_opportunity_user UNIQUE (opportunity_id, user_id),
    CONSTRAINT chk_volunteer_applications_status CHECK (
        status IN ('applied', 'under_review', 'accepted', 'waitlisted', 'rejected', 'withdrawn', 'completed', 'no_show')
    )
);

CREATE INDEX IF NOT EXISTS idx_volunteer_applications_status ON volunteer_applications (status);

CREATE TABLE IF NOT EXISTS volunteer_attendances (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    application_id UUID NOT NULL UNIQUE REFERENCES volunteer_applications(id) ON DELETE CASCADE,
    check_in_at TIMESTAMPTZ NULL,
    check_out_at TIMESTAMPTZ NULL,
    hours_logged DECIMAL(6, 2) NOT NULL DEFAULT 0,
    attendance_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    verified_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    notes TEXT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_volunteer_attendances_hours CHECK (hours_logged >= 0),
    CONSTRAINT chk_volunteer_attendances_status CHECK (
        attendance_status IN ('pending', 'present', 'verified', 'absent')
    )
);

CREATE TABLE IF NOT EXISTS volunteer_certificates (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    application_id UUID NOT NULL UNIQUE REFERENCES volunteer_applications(id) ON DELETE CASCADE,
    certificate_number VARCHAR(50) NOT NULL UNIQUE,
    certificate_path VARCHAR(255) NULL,
    volunteer_hours DECIMAL(6, 2) NOT NULL,
    issued_by UUID NOT NULL REFERENCES users(id),
    issued_at TIMESTAMPTZ NOT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_volunteer_certificates_hours CHECK (volunteer_hours >= 0)
);

-- ============================================================================
-- 8. IMPACT REPORTS, GOVERNANCE & COMMUNITY
-- ============================================================================

CREATE TABLE IF NOT EXISTS impact_reports (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    event_id UUID NOT NULL UNIQUE REFERENCES events(id),
    foundation_id UUID NOT NULL REFERENCES foundations(id),
    execution_date DATE NULL,
    beneficiaries_reached INTEGER NOT NULL DEFAULT 0,
    items_distributed INTEGER NOT NULL DEFAULT 0,
    report_summary TEXT NOT NULL,
    challenges TEXT NULL,
    outcome TEXT NOT NULL,
    testimonial TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'submitted',
    review_notes TEXT NULL,
    submitted_at TIMESTAMPTZ NULL,
    reviewed_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    reviewed_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_impact_reports_counts CHECK (beneficiaries_reached >= 0 AND items_distributed >= 0),
    CONSTRAINT chk_impact_reports_status CHECK (
        status IN ('draft', 'submitted', 'under_review', 'revision_required', 'approved', 'rejected')
    )
);

CREATE INDEX IF NOT EXISTS idx_impact_reports_status ON impact_reports (status);

CREATE TABLE IF NOT EXISTS impact_report_media (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    impact_report_id UUID NOT NULL REFERENCES impact_reports(id) ON DELETE CASCADE,
    media_path VARCHAR(255) NOT NULL,
    media_type VARCHAR(30) NOT NULL DEFAULT 'image',
    caption TEXT NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL
);

CREATE TABLE IF NOT EXISTS notifications (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    type VARCHAR(60) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    data JSONB NULL,
    read_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_notifications_user_id ON notifications (user_id);
CREATE INDEX IF NOT EXISTS idx_notifications_unread
    ON notifications (user_id, created_at DESC)
    WHERE read_at IS NULL;

CREATE TABLE IF NOT EXISTS audit_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    action VARCHAR(80) NOT NULL,
    entity_type VARCHAR(60) NOT NULL,
    entity_id UUID NULL,
    old_values JSONB NULL,
    new_values JSONB NULL,
    ip_address INET NULL,
    created_at TIMESTAMPTZ NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_audit_logs_entity_type ON audit_logs (entity_type);
CREATE INDEX IF NOT EXISTS idx_audit_logs_new_values_gin ON audit_logs USING GIN (new_values);

CREATE TABLE IF NOT EXISTS saved_items (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    saveable_type VARCHAR(40) NOT NULL,
    saveable_id UUID NOT NULL,
    created_at TIMESTAMPTZ NOT NULL,
    CONSTRAINT uq_saved_items_user_saveable UNIQUE (user_id, saveable_type, saveable_id)
);

CREATE TABLE IF NOT EXISTS stories (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    author_id UUID NOT NULL REFERENCES users(id),
    event_id UUID NULL REFERENCES events(id) ON DELETE SET NULL,
    foundation_id UUID NULL REFERENCES foundations(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL DEFAULT 'impact',
    excerpt TEXT NOT NULL,
    body TEXT NOT NULL,
    cover_image VARCHAR(255) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'published',
    published_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_stories_status CHECK (status IN ('draft', 'published', 'archived'))
);

CREATE INDEX IF NOT EXISTS idx_stories_status ON stories (status);

CREATE TABLE IF NOT EXISTS complaints (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    reporter_id UUID NOT NULL REFERENCES users(id),
    entity_type VARCHAR(40) NOT NULL,
    entity_id UUID NULL,
    category VARCHAR(80) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'open',
    resolution_notes TEXT NULL,
    handled_by UUID NULL REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NULL,
    updated_at TIMESTAMPTZ NULL,
    CONSTRAINT chk_complaints_status CHECK (status IN ('open', 'in_progress', 'resolved', 'dismissed'))
);

CREATE INDEX IF NOT EXISTS idx_complaints_status ON complaints (status);
