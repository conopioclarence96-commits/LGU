-- =====================================================================
-- LGU Management System - MySQL schema
-- Local Government Unit: residents, officials, document requests,
-- and complaints. Run this once to set up the database.
--
--   mysql -u lgu_user -p lgu_db < database/schema.sql
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- ---------------------------------------------------------------------
-- users : admin/staff accounts that can log in to the system
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(120) NOT NULL,
    role          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- residents : master list of citizens in the LGU
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS residents (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(80)  NOT NULL,
    middle_name    VARCHAR(80)  DEFAULT NULL,
    last_name      VARCHAR(80)  NOT NULL,
    gender         ENUM('male','female','other') NOT NULL DEFAULT 'male',
    birthdate      DATE         DEFAULT NULL,
    civil_status   ENUM('single','married','widowed','separated') NOT NULL DEFAULT 'single',
    address        VARCHAR(255) DEFAULT NULL,
    barangay       VARCHAR(120) DEFAULT NULL,
    contact_number VARCHAR(30)  DEFAULT NULL,
    email          VARCHAR(120) DEFAULT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_residents_name (last_name, first_name),
    INDEX idx_residents_barangay (barangay)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- officials : barangay / LGU officials
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS officials (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    full_name      VARCHAR(120) NOT NULL,
    position       VARCHAR(120) NOT NULL,
    barangay       VARCHAR(120) DEFAULT NULL,
    term_start     DATE         DEFAULT NULL,
    term_end       DATE         DEFAULT NULL,
    contact_number VARCHAR(30)  DEFAULT NULL,
    status         ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- document_requests : clearance / certificate requests filed by a
-- resident. Linked to residents via resident_id (FK).
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS document_requests (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    resident_id   INT NOT NULL,
    document_type ENUM('barangay_clearance','certificate_of_residency','certificate_of_indigency','business_permit','other') NOT NULL DEFAULT 'barangay_clearance',
    purpose       VARCHAR(255) DEFAULT NULL,
    status        ENUM('pending','processing','released','rejected') NOT NULL DEFAULT 'pending',
    requested_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    released_at   DATETIME DEFAULT NULL,
    CONSTRAINT fk_requests_resident
        FOREIGN KEY (resident_id) REFERENCES residents(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_requests_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- complaints : blotter / complaints, optionally tied to a resident
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS complaints (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    resident_id     INT DEFAULT NULL,
    complainant_name VARCHAR(120) NOT NULL,
    respondent_name  VARCHAR(120) DEFAULT NULL,
    complaint_type  VARCHAR(120) NOT NULL,
    description     TEXT         DEFAULT NULL,
    status          ENUM('open','in_progress','resolved','dismissed') NOT NULL DEFAULT 'open',
    filed_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaints_resident
        FOREIGN KEY (resident_id) REFERENCES residents(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_complaints_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Seed data
-- Default login -> username: admin   password: admin123
-- (hash below is a bcrypt hash of "admin123")
-- ---------------------------------------------------------------------
INSERT INTO users (username, password_hash, full_name, role)
VALUES ('admin', '$2y$10$02tAM6MjabvT.ChNjsuOl.RkbsHh8zM1m87z1x3HCmM1C0XFU1kr.', 'System Administrator', 'admin')
ON DUPLICATE KEY UPDATE username = username;
