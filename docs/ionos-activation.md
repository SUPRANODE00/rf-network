# IONOS Activation — HoustonSatanicCouncil.com

How the AXIS-09 node goes from local scaffold to the IONOS
PHP/MySQL environment. These are Erik's hands-on steps: Muse has no
IONOS access, and nothing here runs automatically
(`automatic_deployment_enabled=false`).

Known environment (from Erik's IONOS account): Web Hosting Plus with
SFTP + SSH enabled on port 22, MariaDB 11.8. Database name, user, and
password are entered by Erik directly in IONOS/Termux only — never in
chat, never committed.

## Sequence

1. **Back up first.** Download or rename the current site files on
   IONOS before uploading anything; `public/index.php` would become
   the homepage if placed at the web root.
2. **Upload by SFTP** (from Termux or FileZilla): the `public/`
   contents to the web root, and `node/`, `config/`, `database/`,
   `docs/` outside the web root where the host allows. If everything
   must sit under the web root, protect non-public folders with the
   host's directory protection / `.htaccess` deny rules.
3. **Create the database** in the IONOS panel if it does not exist,
   then in phpMyAdmin import, in order:
   `database/schema.sql`, then `database/seed.sql`.
   (IONOS blocks direct external database access, so phpMyAdmin is
   the import path.)
4. **Server-only config.** Copy `config/config.example.php` to
   `config/config.php` on the server and fill in the real database
   host/name/user/password there only. `config.php` is never
   committed to GitHub.
5. **Verify over HTTPS:**
   - `https://houstonsataniccouncil.com/health.php` → `status: ok`
   - `https://houstonsataniccouncil.com/node.php` →
     `node_id: CAPSULECRAFT-AXIS-09`, `status: scaffold`, all three
     safety flags `false`
   - phpMyAdmin: `divisions` and `courses` hold 9 rows each,
     `node_sync_log` holds the scaffold seed row.
6. **Record it.** Add an `audit_log` row for the activation and note
   the date; the node remains a scaffold until v0.2.0.

## What activation does not do

- It does not enable external actions, physical commands, or
  automatic deployment.
- It does not turn on authenticated membership or recognition
  (v0.2.0: Persistent Node Identity + Membership Database +
  Authenticated Recognition).
- It does not start monitored synchronization between nodes; that
  follows v0.2.0, with state in `node_sync_log`.

## Relationship to feature/ionos-php-platform

The earlier IONOS PHP platform work (gateway, AXIS-09 divisions,
telemetry scaffold) lives on `feature/ionos-php-platform`. This
overlay lands on `feature/capsulecraft-axis09`. Reconciling the two
branches is an integration decision for `develop`, made explicitly —
neither branch silently overwrites the other.
