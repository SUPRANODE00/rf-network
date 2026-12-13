-- CAPSULECRAFT-AXIS-09 seed: the nine AXIS divisions + academy courses.
-- Run after database/schema.sql. Idempotent (INSERT IGNORE).

INSERT IGNORE INTO divisions (id, code, name, mandate) VALUES
  (1, 'DIV-01', 'Spatial Operations',    'Geometry, position, and spatial state'),
  (2, 'DIV-02', 'Daemon Radar',          'Detection, sweep, and telemetry display'),
  (3, 'DIV-03', 'Urban Systems',         'City-scale systems and infrastructure'),
  (4, 'DIV-04', 'AXIS Academy',          'Curriculum, training, and certification'),
  (5, 'DIV-05', 'Trust Registry',        'Identity, recognition, and trust records'),
  (6, 'DIV-06', 'Mesh Engineering',      'Node mesh design and synchronization'),
  (7, 'DIV-07', 'Signal Intelligence',   'RF signal analysis and interpretation'),
  (8, 'DIV-08', 'Capsule Governance',    'Compartments, consent, and authority'),
  (9, 'DIV-09', 'Continuity Operations', 'Continuity between nodes and cycles');

INSERT IGNORE INTO courses (division_id, code, title, summary, status) VALUES
  (1, 'AXIS-101', 'Spatial Operations Foundations', 'Coordinates, frames, and spatial state.', 'draft'),
  (2, 'AXIS-201', 'Daemon Radar Foundations',       'Sweeps, returns, and telemetry reading.', 'draft'),
  (3, 'AXIS-301', 'Urban Systems Foundations',      'Reading a city as a system of systems.', 'draft'),
  (4, 'AXIS-401', 'AXIS Academy Orientation',       'How the nine-course curriculum fits together.', 'draft'),
  (5, 'AXIS-501', 'Trust Registry Foundations',     'Identity and recognition records.', 'draft'),
  (6, 'AXIS-601', 'Mesh Engineering Foundations',   'Repository nodes and monitored synchronization.', 'draft'),
  (7, 'AXIS-701', 'Signal Intelligence Foundations','RF validation and signal interpretation.', 'draft'),
  (8, 'AXIS-801', 'Capsule Governance Foundations', 'Consent, compartments, and authority gates.', 'draft'),
  (9, 'AXIS-901', 'Continuity Operations Foundations','Continuity, recovery, and cycle closure.', 'draft');

INSERT IGNORE INTO node_sync_log (node_id, version, status, detail) VALUES
  ('CAPSULECRAFT-AXIS-09', '0.1.0', 'scaffold',
   'Repository node scaffold seeded; monitored sync not enabled.');
