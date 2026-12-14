# Security Runbook — CAPSULECRAFT-AXIS-09

Operational safeguards for the repository node. The scaffold is
fail-closed; every relaxation is a supervised, explicit decision by
Erik, recorded with the change that makes it.

## Standing rules

- **No credentials in the repository.** `config/config.example.php`
  holds placeholders only. Real database credentials live server-side
  in an uncommitted `config.php` (or host environment), entered by
  Erik directly in IONOS/Termux — never pasted into chat, issues, or
  commits.
- **Safety flags stay false** in v0.1.0:
  `external_actions_enabled`, `physical_commands_enabled`,
  `automatic_deployment_enabled`. The Python validator rejects a
  manifest where any of them is not exactly `false`.
- **Read-only telemetry by default.** `health.php` and `node.php`
  perform no writes and expose no member data, paths, or secrets.
- **No automatic deployment.** Merging to `develop` or `main` never
  deploys. Production deployment requires Erik's explicit approval
  for that deployment.
- **Passwords are hashes.** `members.password_hash` stores
  `password_hash()` output only, and stays NULL until authenticated
  membership ships in v0.2.0.
- **Recognition is granted by a person** and recorded with
  `granted_by`; nothing auto-grants it.

## Branch discipline

- `main` — stable releases only.
- `develop` — integration.
- `feature/capsulecraft-axis09` — implementation.
- Flow: feature → develop → main, each step reviewed; the GitHub
  Actions workflow (`.github/workflows/axis09-validate.yml`) must be
  green before integration.

## Before any remote activation

1. Back up whatever currently serves the domain.
2. Confirm the exact files being uploaded; the gateway/index you
   replace may be the live homepage.
3. Import `database/schema.sql` then `database/seed.sql` in
   phpMyAdmin (IONOS blocks direct external database access).
4. Create the server-only config with real credentials on the server.
5. Verify `health.php` and `node.php` over HTTPS, then check the
   tables (`members`, `divisions`, `courses`, `node_sync_log`).
6. Record the activation in `audit_log` and `node_sync_log`.

## Incident basics

- Suspected credential exposure: rotate the credential at the host
  first, then audit `audit_log`; do not commit the old or new value
  anywhere while investigating.
- Unexpected node status or sync records: set the node back to
  `scaffold` in the manifest, keep flags false, and investigate from
  logs before re-activating.

## v0.2.0 auth addendum

- Authenticated membership ships **disabled**
  (`auth_enabled=false`, `registration_enabled=false` in the
  server-only config). Enabling either is Erik's explicit
  server-side decision after migration, admin bootstrap, and HTTPS
  (see `docs/v0.2.0-identity-membership-auth.md`).
- Registration is pending-by-default; activation and recognition
  grants are admin acts, audited in `audit_log`.
- The persistent identity file lives outside the web root and
  repository (mode 0600) and is never overwritten by tooling.
- Rollback for auth is one config flip back to `false`; endpoints
  then refuse with 503.
