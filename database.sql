-- ============================================================
--  KamgarSetu Local Job Portal — Full MySQL Database Schema
--  Import this file in phpMyAdmin (XAMPP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS kamgarsetu;
USE kamgarsetu;

-- ─────────────────────────────────────────
-- 1. WORKERS TABLE
-- ─────────────────────────────────────────
CREATE TABLE workers (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(100) NOT NULL,
    mobile       VARCHAR(15) UNIQUE NOT NULL,
    email        VARCHAR(100),
    password     VARCHAR(255) NOT NULL,
    trade        ENUM('Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other') NOT NULL,
    city         VARCHAR(100) NOT NULL,
    address      TEXT,
    experience   INT DEFAULT 0 COMMENT 'Years of experience',
    daily_rate   DECIMAL(8,2) DEFAULT 0,
    profile_pic  VARCHAR(255) DEFAULT 'default.png',
    aadhar_no    VARCHAR(20),
    bio          TEXT,
    is_available TINYINT(1) DEFAULT 1,
    is_verified  TINYINT(1) DEFAULT 0,
    is_active    TINYINT(1) DEFAULT 1,
    rating       DECIMAL(3,2) DEFAULT 0.00,
    total_jobs   INT DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- 2. CONTRACTORS TABLE
-- ─────────────────────────────────────────
CREATE TABLE contractors (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(100) NOT NULL,
    mobile          VARCHAR(15) UNIQUE NOT NULL,
    email           VARCHAR(100) UNIQUE NOT NULL,
    password        VARCHAR(255) NOT NULL,
    company_name    VARCHAR(150),
    city            VARCHAR(100) NOT NULL,
    address         TEXT,
    gst_no          VARCHAR(20),
    profile_pic     VARCHAR(255) DEFAULT 'default.png',
    is_verified     TINYINT(1) DEFAULT 0,
    is_active       TINYINT(1) DEFAULT 1,
    total_posted    INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- 3. ADMINS TABLE
-- ─────────────────────────────────────────
CREATE TABLE admins (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) UNIQUE NOT NULL,
    email       VARCHAR(100) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    full_name   VARCHAR(100),
    role        ENUM('superadmin','admin','moderator') DEFAULT 'admin',
    last_login  TIMESTAMP NULL,
    is_active   TINYINT(1) DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ⚠️ Admin password is set by setup_admin.php (not here)
-- After importing this SQL, open: http://localhost/kamgarsetu/setup_admin.php

-- ─────────────────────────────────────────
-- 4. JOBS TABLE
-- ─────────────────────────────────────────
CREATE TABLE jobs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    contractor_id   INT NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT NOT NULL,
    trade_required  ENUM('Plumber','Electrician','Kamgar','Painter','Carpenter','Mason','Welder','Gavandi','Other') NOT NULL,
    city            VARCHAR(100) NOT NULL,
    location        TEXT,
    workers_needed  INT DEFAULT 1,
    daily_wage      DECIMAL(8,2),
    duration_days   INT DEFAULT 1,
    start_date      DATE,
    end_date        DATE,
    status          ENUM('open','in_progress','closed','cancelled') DEFAULT 'open',
    is_approved     TINYINT(1) DEFAULT 0,
    views           INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (contractor_id) REFERENCES contractors(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────
-- 5. JOB APPLICATIONS TABLE
-- ─────────────────────────────────────────
CREATE TABLE applications (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    job_id        INT NOT NULL,
    worker_id     INT NOT NULL,
    cover_note    TEXT,
    expected_wage DECIMAL(8,2),
    status        ENUM('pending','shortlisted','accepted','rejected') DEFAULT 'pending',
    applied_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES workers(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, worker_id)
);

-- ─────────────────────────────────────────
-- 6. REVIEWS / RATINGS TABLE
-- ─────────────────────────────────────────
CREATE TABLE reviews (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    job_id        INT NOT NULL,
    worker_id     INT NOT NULL,
    contractor_id INT NOT NULL,
    rating        TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment       TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id),
    FOREIGN KEY (worker_id) REFERENCES workers(id),
    FOREIGN KEY (contractor_id) REFERENCES contractors(id)
);

-- ─────────────────────────────────────────
-- 7. NOTIFICATIONS TABLE
-- ─────────────────────────────────────────
CREATE TABLE notifications (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_type   ENUM('worker','contractor','admin') NOT NULL,
    user_id     INT NOT NULL,
    message     TEXT NOT NULL,
    link        VARCHAR(255),
    is_read     TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- 8. CONTACTS / MESSAGES TABLE
-- ─────────────────────────────────────────
CREATE TABLE contacts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(100),
    mobile      VARCHAR(15),
    subject     VARCHAR(200),
    message     TEXT NOT NULL,
    is_resolved TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- SAMPLE DATA
-- ─────────────────────────────────────────

-- Sample Workers
INSERT INTO workers (full_name, mobile, password, trade, city, experience, daily_rate, is_verified, is_active, rating) VALUES
('Ramesh Patil',    '9876543210', '$2y$10$xyz', 'Plumber',      'Pune',     5, 600.00, 1, 1, 4.5),
('Suresh Kamble',   '9876543211', '$2y$10$xyz', 'Electrician',  'Mumbai',   8, 750.00, 1, 1, 4.8),
('Mahesh Jadhav',   '9876543212', '$2y$10$xyz', 'Kamgar',       'Nashik',   2, 400.00, 0, 1, 3.9),
('Ganesh Shinde',   '9876543213', '$2y$10$xyz', 'Painter',      'Pune',     4, 550.00, 1, 1, 4.2),
('Vijay Mhatre',    '9876543214', '$2y$10$xyz', 'Carpenter',    'Nagpur',   6, 700.00, 1, 1, 4.6);

-- Sample Contractors
INSERT INTO contractors (full_name, mobile, email, password, company_name, city, is_verified, is_active) VALUES
('Anil Contractors',   '9112345678', 'anil@email.com',  '$2y$10$xyz', 'Anil Builders Pvt Ltd', 'Pune',   1, 1),
('Ravi Enterprises',   '9112345679', 'ravi@email.com',  '$2y$10$xyz', 'Ravi Infra Works',      'Mumbai', 1, 1),
('Sunil Construction', '9112345680', 'sunil@email.com', '$2y$10$xyz', 'Sunil & Sons',          'Nashik', 0, 1);

-- Sample Jobs
INSERT INTO jobs (contractor_id, title, description, trade_required, city, workers_needed, daily_wage, duration_days, start_date, status, is_approved) VALUES
(1, 'Plumber needed for housing project', 'Need experienced plumber for 2BHK flat plumbing work in Kothrud area. Should have minimum 3 years experience.', 'Plumber',     'Pune',   2, 600.00, 3,  CURDATE(), 'open', 1),
(1, 'Electrician for commercial site',    'Full wiring work for 3-storey commercial building in Baner. Must know industrial wiring.', 'Electrician', 'Pune',   1, 800.00, 7,  CURDATE(), 'open', 1),
(2, '10 Labourers for site work',         'Daily wage labourers needed at Andheri construction site. Immediate joining required.', 'Kamgar',      'Mumbai', 10, 400.00, 30, CURDATE(), 'open', 1),
(2, 'Painter for apartment complex',      '20 flats interior painting work in Powai. 15 days project. Material provided by contractor.', 'Painter', 'Mumbai', 4, 600.00, 15, CURDATE(), 'open', 1),
(3, 'Mason for boundary wall',            'Experienced mason needed for compound wall construction in Nashik Road area.', 'Mason', 'Nashik', 2, 650.00, 5, CURDATE(), 'open', 1),
(3, 'Carpenter for furniture work',       'Need skilled carpenter for wooden furniture fitting in new office. Nagpur.', 'Carpenter', 'Nagpur', 1, 700.00, 4, CURDATE(), 'open', 1);
