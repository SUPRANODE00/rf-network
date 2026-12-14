#!/usr/bin/env python3
"""Validate the CAPSULECRAFT-AXIS-09 repository node manifest.

Read-only integrity check. Usage:
    python src/validate_node.py node/manifest.json
Prints "[PASS] repository node manifest" and exits 0 on success.
"""
import json
import re
import sys
from pathlib import Path

EXPECTED_NODE_ID = "CAPSULECRAFT-AXIS-09"
REQUIRED_FIELDS = [
    "node_id", "organization", "repository", "version", "status",
    "branches", "capabilities", "endpoints", "synchronization",
    "external_actions_enabled", "physical_commands_enabled",
    "automatic_deployment_enabled",
]
SAFETY_FLAGS = [
    "external_actions_enabled",
    "physical_commands_enabled",
    "automatic_deployment_enabled",
]
SEMVER = re.compile(r"^\d+\.\d+\.\d+$")


def validate_manifest(data):
    """Return a list of validation errors (empty list means valid)."""
    errors = []
    if not isinstance(data, dict):
        return ["manifest must be a JSON object"]
    for field in REQUIRED_FIELDS:
        if field not in data:
            errors.append(f"missing required field: {field}")
    if data.get("node_id") != EXPECTED_NODE_ID:
        errors.append(f"node_id must be {EXPECTED_NODE_ID!r}")
    if data.get("organization") != "SUPRANODE00":
        errors.append("organization must be 'SUPRANODE00'")
    if data.get("repository") != "rf-network":
        errors.append("repository must be 'rf-network'")
    if not SEMVER.match(str(data.get("version", ""))):
        errors.append("version must be semantic (MAJOR.MINOR.PATCH)")
    if data.get("status") not in ("scaffold", "local", "active"):
        errors.append("status must be one of: scaffold, local, active")
    branches = data.get("branches") or {}
    if branches.get("primary") != "main":
        errors.append("branches.primary must be 'main'")
    if branches.get("integration") != "develop":
        errors.append("branches.integration must be 'develop'")
    impl = str(branches.get("implementation", ""))
    if not impl.startswith("feature/"):
        errors.append("branches.implementation must be a feature/ branch")
    if not data.get("capabilities"):
        errors.append("capabilities must be a non-empty list")
    endpoints = data.get("endpoints") or {}
    for key in ("health", "node"):
        if key not in endpoints:
            errors.append(f"endpoints.{key} is required")
    # Fail closed: every safety flag must be exactly False in v0.1.0.
    for flag in SAFETY_FLAGS:
        if data.get(flag) is not False:
            errors.append(f"{flag} must be false (fail-closed scaffold)")
    safety = data.get("safety") or {}
    for flag in SAFETY_FLAGS:
        if safety.get(flag) is not False:
            errors.append(f"safety.{flag} must be false")
    if safety.get("read_only_telemetry_by_default") is not True:
        errors.append("safety.read_only_telemetry_by_default must be true")
    # Auth ships disabled in the scaffold; enabling it is a server-side
    # config decision by Erik, never a manifest edit alone.
    if "authenticated_membership_enabled" in safety and \
            safety.get("authenticated_membership_enabled") is not False:
        errors.append(
            "safety.authenticated_membership_enabled must be false in the scaffold")
    sync = data.get("synchronization") or {}
    if sync.get("monitored_sync_enabled") is not False:
        errors.append("synchronization.monitored_sync_enabled must be false in v0.1.0")
    return errors


def main(argv):
    path = Path(argv[1]) if len(argv) > 1 else Path("node/manifest.json")
    try:
        data = json.loads(path.read_text(encoding="utf-8"))
    except FileNotFoundError:
        print(f"[FAIL] manifest not found: {path}")
        return 1
    except json.JSONDecodeError as exc:
        print(f"[FAIL] manifest is not valid JSON: {exc}")
        return 1
    errors = validate_manifest(data)
    if errors:
        for error in errors:
            print(f"[FAIL] {error}")
        return 1
    print("[PASS] repository node manifest")
    print(f"node_id={data['node_id']} version={data['version']} status={data['status']}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main(sys.argv))
