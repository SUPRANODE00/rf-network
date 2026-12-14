# Supervised local observability

This is a **local-only provenance and review scaffold** for synthetic or explicitly authorized lab/model work. It is not a radio controller, RF scanner, telemetry receiver, client/server monitor, or remote service.

## Safety and privacy boundary

- No network, Bluetooth, NFC, GPS, SDR, RF transmit/receive, shell-command, or remote endpoint access is implemented. `dispatch` is always `disabled-local-only`.
- There is no autonomous beaconing, replication, client collection, or agent loop. A `heartbeat` command writes one local synthetic event only.
- Inputs are manually supplied JSON. Unknown fields are rejected, and raw attachment contents are never retained. Optional attachments are restricted by extension and size; only SHA-256, byte count, and media type are recorded.
- Identifier values supplied under `identifiers` are HMAC-pseudonymized with a random local 32-byte key. Raw values are not written. Tokens remain linkable within that local store; treat the store as sensitive and do not upload it.
- The ledger is private to the local user account, capped at 500 events, and stored as JSON Lines. Back it up only to an approved private location.
- Do not submit personal data, precise location, health/biometric signals, credentials, device addresses, or raw RF samples. Do not use this as a source of medical, emergency, security, or operational decisions.
- “Radioactive telemetry,” RF commands, active propagation, and real-world autonomous control are intentionally not supported. Use synthetic values and independently approved, shielded lab procedures.

## Run

Python 3.10+; no third-party packages required.

```sh
python3 tools/supervised_telemetry.py capture \
  --input examples/supervised-telemetry.example.json
python3 tools/supervised_telemetry.py heartbeat
python3 tools/supervised_telemetry.py inspect --limit 10
python3 tools/supervised_telemetry.py review
```

Override the default local store (`~/.axis09-local-observability`) with `AXIS09_LOCAL_STORE` or `--store`. Keep its key file private and do not move a ledger without its key if continuity of pseudonyms is needed. The key is generated locally and is never part of this repository.

## Review flags and placeholders

The rule-based checks only flag a repeated artifact digest, an inconsistent declared source/build type, or a missing model label. They are prompts for human review, not findings of wrongdoing. No “potential endpoint” is contacted: any endpoint remains a documentation placeholder until a separate reviewed design authorizes a narrowly scoped integration. There is no binary command payload; attachments are metadata-only hashes.

This scaffold is not a certification of legal compliance, RF safety, privacy compliance, or WCAG conformance. Validate deployment and accessibility independently before production use.
