-- CAPSULECRAFT-AXIS-09 membership & recognition schema (MySQL / MariaDB)
-- AXIS-09 v0.1.0 scaffold: tables only. Authenticated membership and
-- recognition activate in v0.2.0. No credentials live in this file;
-- import it in phpMyAdmin (IONOS) or your local MySQL, server-side only.
-- Idempotent: safe to re-run.

CREATE TABLE IF NOT EXISTS members (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    handle        VARCHAR(64)  NOT NULL,
    display_name  VARCHAR(128) NULL,
    email         VARCHAR(255) NULL,
    -- Password hash only (password_hash()); NULL until v0.2.0 auth.
    password_hash VARCHAR(255) NULL,
    status        ENUM('pending','active','suspended','revoked')
                  NOT NULL DEFAULT 'pending',
    consent_at    DATETIME NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                  ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_members_handle (handle),
    UNIQUE KEY uq_members_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS divisions (
    id         TINYINT UNSIGNED NOT NULL,
    code       VARCHAR(16)  NOT NULL,
    name       VARCHAR(128) NOT NULL,
    mandate    VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_divisions_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS courses (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    division_id TINYINT UNSIGNED NOT NULL,
    code        VARCHAR(32)  NOT NULL,
    title       VARCHAR(255) NOT NULL,
    summary     TEXT NULL,
    status      ENUM('draft','published','archived')
                NOT NULL DEFAULT 'draft',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_courses_code (code),
    KEY idx_courses_division (division_id),
    CONSTRAINT fk_courses_division FOREIGN KEY (division_id)
        REFERENCES divisions (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enrollments (
    member_id   BIGINT UNSIGNED NOT NULL,
    course_id   BIGINT UNSIGNED NOT NULL,
    status      ENUM('enrolled','completed','withdrawn')
                NOT NULL DEFAULT 'enrolled',
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    PRIMARY KEY (member_id, course_id),
    CONSTRAINT fk_enrollments_member FOREIGN KEY (member_id)
        REFERENCES members (id) ON DELETE CASCADE,
    CONSTRAINT fk_enrollments_course FOREIGN KEY (course_id)
        REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS recognition_events (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    member_id   BIGINT UNSIGNED NOT NULL,
    kind        VARCHAR(64)  NOT NULL,
    detail      VARCHAR(512) NULL,
    -- Recognition is recorded, never auto-granted by this schema.
    granted_by  VARCHAR(128) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_recognition_member (member_id),
    CONSTRAINT fk_recognition_member FOREIGN KEY (member_id)
        REFERENCES members (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS node_sync_log (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    node_id      VARCHAR(64) NOT NULL,
    version      VARCHAR(32) NULL,
    status       VARCHAR(32) NOT NULL DEFAULT 'scaffold',
    detail       VARCHAR(512) NULL,
    recorded_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_node_sync_node (node_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS audit_log (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor       VARCHAR(128) NOT NULL,
    action      VARCHAR(128) NOT NULL,
    detail      VARCHAR(512) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_audit_actor (actor)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
