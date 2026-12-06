PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

CREATE TABLE migrations (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
);
CREATE UNIQUE INDEX migrations_migration_unique ON migrations (migration);

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    email_verified_at DATETIME,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at DATETIME,
    updated_at DATETIME,
    role VARCHAR(255) NOT NULL DEFAULT 'user',
    avatar VARCHAR(255)
);
CREATE UNIQUE INDEX users_email_unique ON users (email);
CREATE INDEX users_role_index ON users (role);

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME
);

CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY NOT NULL,
    user_id INTEGER,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);
CREATE INDEX sessions_user_id_index ON sessions (user_id);
CREATE INDEX sessions_last_activity_index ON sessions (last_activity);

CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY NOT NULL,
    value MEDIUMTEXT NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE INDEX cache_expiration_index ON cache (expiration);

CREATE TABLE cache_locks (
    key VARCHAR(255) PRIMARY KEY NOT NULL,
    owner VARCHAR(255) NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE INDEX cache_locks_expiration_index ON cache_locks (expiration);

CREATE TABLE jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    queue VARCHAR(255) NOT NULL,
    payload TEXT NOT NULL,
    attempts INTEGER NOT NULL,
    reserved_at INTEGER,
    available_at INTEGER NOT NULL,
    created_at INTEGER NOT NULL
);
CREATE INDEX jobs_queue_index ON jobs (queue);

CREATE TABLE job_batches (
    id VARCHAR(255) PRIMARY KEY NOT NULL,
    name VARCHAR(255) NOT NULL,
    total_jobs INTEGER NOT NULL,
    pending_jobs INTEGER NOT NULL,
    failed_jobs INTEGER NOT NULL,
    failed_job_ids TEXT NOT NULL,
    options MEDIUMTEXT,
    cancelled_at INTEGER,
    created_at INTEGER NOT NULL,
    finished_at INTEGER
);

CREATE TABLE failed_jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    uuid VARCHAR(255) NOT NULL,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload TEXT NOT NULL,
    exception TEXT NOT NULL,
    failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX failed_jobs_uuid_unique ON failed_jobs (uuid);
CREATE INDEX failed_jobs_connection_queue_failed_at_index ON failed_jobs (connection, queue, failed_at);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    created_at DATETIME,
    updated_at DATETIME
);
CREATE UNIQUE INDEX categories_slug_unique ON categories (slug);

CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    harga NUMERIC NOT NULL,
    stok INTEGER NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    dimensi VARCHAR(255),
    jenis_kayu VARCHAR(100),
    berat NUMERIC,
    galeri TEXT,
    kategori_id INTEGER NOT NULL REFERENCES categories (id) ON DELETE RESTRICT,
    created_at DATETIME,
    updated_at DATETIME
);
CREATE INDEX products_nama_index ON products (nama);
CREATE INDEX products_kategori_id_foreign ON products (kategori_id);
CREATE INDEX products_jenis_kayu_index ON products (jenis_kayu);

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    nama_pembeli VARCHAR(255) NOT NULL,
    alamat TEXT NOT NULL,
    total_harga NUMERIC NOT NULL DEFAULT 0,
    ongkir NUMERIC NOT NULL DEFAULT 0,
    status VARCHAR(255) NOT NULL DEFAULT 'pending',
    payment_status VARCHAR(255) NOT NULL DEFAULT 'unpaid',
    payment_method VARCHAR(255) NOT NULL DEFAULT 'bank_transfer',
    payment_proof VARCHAR(255),
    midtrans_order_id VARCHAR(255),
    snap_token VARCHAR(255),
    paid_at DATETIME,
    payment_channel VARCHAR(255),
    payment_reference VARCHAR(255),
    payment_expires_at DATETIME,
    cancelled_at DATETIME,
    user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE RESTRICT,
    created_at DATETIME,
    updated_at DATETIME
);
CREATE INDEX orders_user_id_status_index ON orders (user_id, status);
CREATE INDEX orders_payment_status_index ON orders (payment_status);
CREATE UNIQUE INDEX orders_midtrans_order_id_unique ON orders (midtrans_order_id);
CREATE INDEX orders_paid_at_index ON orders (paid_at);
CREATE INDEX orders_payment_reference_index ON orders (payment_reference);
CREATE INDEX orders_payment_expires_at_index ON orders (payment_expires_at);

CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    order_id INTEGER NOT NULL REFERENCES orders (id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products (id) ON DELETE RESTRICT,
    nama_produk VARCHAR(255) NOT NULL,
    harga_satuan NUMERIC NOT NULL,
    jumlah INTEGER NOT NULL,
    subtotal NUMERIC NOT NULL
);
CREATE INDEX order_items_order_id_foreign ON order_items (order_id);
CREATE INDEX order_items_product_id_index ON order_items (product_id);

CREATE TABLE product_reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    product_id INTEGER NOT NULL REFERENCES products (id) ON DELETE CASCADE,
    user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    rating INTEGER NOT NULL,
    ulasan TEXT NOT NULL,
    created_at DATETIME,
    updated_at DATETIME
);
CREATE UNIQUE INDEX product_reviews_product_id_user_id_unique ON product_reviews (product_id, user_id);

INSERT INTO migrations (migration, batch) VALUES
    ('0001_01_01_000000_create_users_table', 1),
    ('0001_01_01_000001_create_cache_table', 1),
    ('0001_01_01_000002_create_jobs_table', 1),
    ('2026_12_06_000000_add_role_to_users_table', 2),
    ('2026_12_07_000001_create_catalog_and_order_tables', 3),
    ('2026_12_07_000002_add_payment_fields_to_orders_table', 4),
    ('2026_12_07_000003_add_paid_at_to_orders_table', 5),
    ('2026_12_07_000004_add_product_specs_and_reviews', 6),
    ('2026_12_07_000006_add_manual_payment_fields_to_orders', 7),
    ('2026_12_07_000007_add_demo_payment_fields_to_orders', 8),
    ('2026_12_07_000008_add_avatar_to_users_table', 9);

COMMIT;