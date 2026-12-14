-- D3M13N Nexus — IONOS Starter schema (MariaDB / MySQL, utf8mb4)
-- Run in phpMyAdmin on the server. IONOS blocks direct external DB access.

CREATE TABLE IF NOT EXISTS compartments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  compartment_key VARCHAR(64) NOT NULL,
  label VARCHAR(191) NOT NULL,
  state ENUM('sealed','open','quarantined') NOT NULL DEFAULT 'sealed',
  permeability DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_compartment_key (compartment_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  event_type VARCHAR(64) NOT NULL,
  compartment_key VARCHAR(64) NULL,
  source VARCHAR(191) NULL,
  payload_json JSON NULL,
  received_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_events_type_time (event_type, received_at),
  KEY idx_events_compartment (compartment_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS telemetry (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  node_key VARCHAR(64) NOT NULL,
  metric VARCHAR(64) NOT NULL,
  value_num DECIMAL(14,4) NULL,
  value_text VARCHAR(191) NULL,
  recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_telemetry_node_metric (node_key, metric, recorded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO compartments (compartment_key, label, state)
VALUES ('C-01', 'R01L 4179 / SELF-4179 origin compartment', 'sealed')
ON DUPLICATE KEY UPDATE label = VALUES(label);
