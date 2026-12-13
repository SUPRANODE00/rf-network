# SL1TH3R-HID — Reciprocal Communication Specification

SL1TH3R-HID is the communication architecture between Capsulecraft
nodes: a human-interface discipline for how a node announces itself,
listens, and answers — reciprocally, never by silent extraction.

**Status in v0.1.0:** specification only. The local endpoints below
exist; no node-to-node transport, pairing, or synchronization is
enabled (`monitored_sync_enabled=false` in `node/manifest.json`).

## Principles

1. **Identity first.** A node speaks as itself:
   `node_id`, `version`, `status`, capabilities, synchronization
   status. `GET public/node.php` is the reference announcement.
2. **Health is public, internals are not.** `GET public/health.php`
   reports ok/degraded and configuration state, never credentials,
   paths, or member data.
3. **Read-only by default.** Telemetry flows outward only as the
   operator configured it. Nothing inbound commands the node:
   `physical_commands_enabled=false`,
   `external_actions_enabled=false`.
4. **Reciprocity.** A node that asks another node for its identity
   offers its own in the same exchange. One-way scraping of a peer
   is out of spec.
5. **Consent gates membership.** Recognition and membership records
   move between nodes only for members who consented, and only in
   the authenticated v0.2.0 design — never in the scaffold.
6. **Fail closed.** Unknown peer, malformed announcement, or version
   skew beyond the supported window: log to `audit_log`, answer with
   identity only, change nothing.

## Announcement shape (v0.1.0 reference)

```json
{
  "node_id": "CAPSULECRAFT-AXIS-09",
  "version": "0.1.0",
  "status": "scaffold",
  "capabilities": ["repository-node-identity", "health-reporting"],
  "synchronization": { "status": "local-only",
                       "monitored_sync_enabled": false },
  "external_actions_enabled": false,
  "physical_commands_enabled": false,
  "automatic_deployment_enabled": false
}
```

## Later milestones

- v0.2.0: persistent node identity, authenticated membership and
  recognition exchange.
- After v0.2.0: monitored synchronization between repository nodes,
  with sync state recorded in `node_sync_log` and every exchange
  auditable.
