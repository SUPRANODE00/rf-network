# D3M13N 𖤐 CAPSULECRAFT — AXIS-09 Repository Node

**Release:** AXIS-09 v0.2.0 · **Node:** `CAPSULECRAFT-AXIS-09`
**Repository:** SUPRANODE00/rf-network · **Owner:** Erik Ivan Rivera,
DBA D3M13N 𖤐 CAPSULECRAFT

This repository is both:

1. **The operational software repository** — the source of truth for
   Capsulecraft, AXIS Academy, membership, recognition, and the
   SL1TH3R communication architecture.
2. **A repository-as-a-node** — an independently identifiable software
   node that reports its identity, capabilities, operational health,
   version, and synchronization status to the wider network.

Existing repository history and the RF validation foundation are
preserved. This overlay is non-destructive: the installer skips any
filename that already exists.

| Property | Value |
|---|---|
| Organization | SUPRANODE00 |
| Repository | rf-network |
| Node designation | CAPSULECRAFT-AXIS-09 |
| Primary branch | `main` (stable releases) |
| Integration branch | `develop` |
| Implementation branch | `feature/capsulecraft-axis09` |
| Architecture | PHP / MySQL / JavaScript |
| Validation | Python / GitHub Actions |
| Operational principle | Read-only telemetry by default |

Safety defaults (fail-closed scaffold):
`external_actions_enabled=false`, `physical_commands_enabled=false`,
`automatic_deployment_enabled=false`.

## Components (25 files; v0.2.0 adds identity + auth)

| Component | Path | Purpose |
|---|---|---|
| Node manifest | `node/manifest.json` | Repository identity |
| Health endpoint | `public/health.php` | Application health |
| Node endpoint | `public/node.php` | Node discovery |
| Dashboard | `public/index.php` + `public/assets/axis09.js` | Local read-only display |
| MySQL schema | `database/schema.sql` + `database/seed.sql` | Membership and recognition |
| AXIS Academy | `docs/axis-academy.md` | Nine-course curriculum |
| SL1TH3R-HID | `docs/sl1thr-hid.md` | Reciprocal communication specification |
| Python validator | `src/validate_node.py` + `tests/test_validate_node.py` | Node integrity verification |
| GitHub Actions | `.github/workflows/axis09-validate.yml` | Automated validation |
| Security runbook | `docs/security-runbook.md` | Operational safeguards |
| IONOS activation | `docs/ionos-activation.md` | Server activation steps |
| Config example | `config/config.example.php` | Placeholders only |
| Installation script | `scripts/install-overlay.sh` | Non-destructive repository integration |
| This readme | `docs/AXIS09-README.md` | Operational overview |
| Persistent identity | `scripts/provision-node-identity.php` | One-time instance UUID + fingerprint |
| Membership auth | `public/auth.php` + `public/lib/` | Register/login, disabled by default |
| Recognition API | `public/recognition.php` | Admin-granted, audited |
| Admin bootstrap | `scripts/create-admin.php` | First admin, no default password |
| v0.2.0 migration | `database/migration-v0.2.0.sql` | Role, identity, login attempts |
| v0.2.0 guide | `docs/v0.2.0-identity-membership-auth.md` | Activation sequence |

## Install using Termux

Download `D3M13N_CAPSULECRAFT_AXIS09_repository_overlay_v0.2.0.zip`
into your Android Downloads folder, then:

```bash
pkg update
pkg install -y unzip python php git

mkdir -p "$HOME/capsulecraft-axis09-stage"

unzip -o "$HOME/storage/downloads/D3M13N_CAPSULECRAFT_AXIS09_repository_overlay_v0.2.0.zip" \
  -d "$HOME/capsulecraft-axis09-stage"

bash "$HOME/capsulecraft-axis09-stage/scripts/install-overlay.sh" \
  "$HOME/rf-network"
```

The installer checks that `rf-network` is a Git repository, refuses to
modify a dirty working tree, preserves existing files, skips filename
collisions, and does not automatically push or deploy.

## Verify the repository node

```bash
cd "$HOME/rf-network"
python src/validate_node.py node/manifest.json
python -m unittest discover -s tests -v
git status --short
```

Expected: `[PASS] repository node manifest`, `Ran 2 tests`, `OK`.

## Activate the local node

```bash
cd "$HOME/rf-network"
php -S 127.0.0.1:8080 -t public
```

In another Termux session:

```bash
curl http://127.0.0.1:8080/health.php
curl http://127.0.0.1:8080/node.php
```

The node identifies itself as `CAPSULECRAFT-AXIS-09`, status
`scaffold`, with all three safety flags `false`. This establishes a
local operational node interface, not yet a publicly deployed
network node.

## Roadmap

`feature/capsulecraft-axis09` carries: Repository Node, Golden Core,
AXIS Academy, Membership Engine, Recognition Engine, SL1TH3R-HID,
Zenith-Axis, Planetary Equilibrium, and the Continuity Engine.
Integration flows feature → `develop` → `main`, with production
deployment only on Erik's explicit approval.

Before remote activation: integrate the overlay, verify the remote and
preserve history, commit the implementation branch, run GitHub
Actions, configure the IONOS PHP/MySQL environment, activate
authenticated membership and recognition, and establish monitored
synchronization between repository nodes.

v0.2.0 (persistent identity + membership auth + authenticated
recognition) ships disabled by default; see
`docs/v0.2.0-identity-membership-auth.md` for activation.

**Next milestone:** AXIS-09 v0.3.0 — Monitored Synchronization
Between Repository Nodes.

> THE REPOSITORY IS THE BLUEPRINT. THE NODE IS ITS OPERATIONAL
> IDENTITY. THE NETWORK IS THE CONTINUITY BETWEEN NODES.
>
> D3M13N 𖤐 CAPSULECRAFT — NOCTURNAL • INFERNAL • ETERNAL
