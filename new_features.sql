-- ============================================================
--  KamgarSetu — NEW FEATURE TABLES
--  Run this in phpMyAdmin AFTER importing database.sql
--  (If already have DB, just run this file separately)
-- ============================================================

USE kamgarsetu;

-- ─────────────────────────────────────────
-- OTP TABLE (Mobile Verification)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS otp_codes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    mobile     VARCHAR(15) NOT NULL,
    otp        VARCHAR(6) NOT NULL,
    purpose    ENUM('register','login','reset') DEFAULT 'register',
    is_used    TINYINT(1) DEFAULT 0,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- CHAT / MESSAGES TABLE
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS messages (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    job_id          INT NOT NULL,
    sender_type     ENUM('worker','contractor') NOT NULL,
    sender_id       INT NOT NULL,
    receiver_type   ENUM('worker','contractor') NOT NULL,
    receiver_id     INT NOT NULL,
    message         TEXT NOT NULL,
    is_read         TINYINT(1) DEFAULT 0,
    sent_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────
-- PUSH NOTIFICATION SUBSCRIPTIONS
-- (Browser push notifications for workers)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS push_subscriptions (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    worker_id   INT NOT NULL,
    endpoint    TEXT NOT NULL,
    p256dh      TEXT,
    auth_key    TEXT,
    city        VARCHAR(100),
    trade       VARCHAR(50),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (worker_id) REFERENCES workers(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────
-- Add area/location column to workers if missing
-- ─────────────────────────────────────────
ALTER TABLE workers ADD COLUMN IF NOT EXISTS area VARCHAR(100) DEFAULT NULL AFTER city;
ALTER TABLE workers ADD COLUMN IF NOT EXISTS fcm_token VARCHAR(255) DEFAULT NULL AFTER area;

-- Add area to jobs if missing
ALTER TABLE jobs ADD COLUMN IF NOT EXISTS area VARCHAR(100) DEFAULT NULL AFTER location;
