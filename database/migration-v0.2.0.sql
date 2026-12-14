-- CAPSULECRAFT-AXIS-09 v0.2.0 migration (MariaDB 11.8 / MySQL)
-- Persistent node identity + membership auth + authenticated recognition.
-- Run AFTER database/schema.sql and database/seed.sql, in phpMyAdmin.
-- Uses MariaDB "ADD COLUMN IF NOT EXISTS" so it is safe to re-run there.
-- Auth still ships disabled in config; this migration enables nothing.

-- Member role + last login (role gates recognition grants).
ALTER TABLE members
    ADD COLUMN IF NOT EXISTS role ENUM('member','admin')
        NOT NULL DEFAULT 'member' AFTER status,
    ADD COLUMN IF NOT EXISTS last_login_at DATETIME NULL;

-- Persistent node identity record (one row per provisioned instance).
-- The identity file on the server is the source of truth; this table
-- mirrors it for audit/sync. No secrets are stored here.
CREATE TABLE IF NOT EXISTS node_identity (
    node_id            VARCHAR(64) NOT NULL,
    instance_uuid      CHAR(36)    NOT NULL,
    fingerprint_sha256 CHAR(64)    NOT NULL,
    provisioned_at     DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (node_id),
    UNIQUE KEY uq_node_identity_uuid (instance_uuid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Login throttling / lockout evidence.
CREATE TABLE IF NOT EXISTS login_attempts (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    handle       VARCHAR(64) NOT NULL,
    success      TINYINT(1)  NOT NULL DEFAULT 0,
    attempted_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_login_attempts_handle_time (handle, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
