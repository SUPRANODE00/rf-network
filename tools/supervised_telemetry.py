#!/usr/bin/env python3
"""Consent-based, local-only provenance ledger for synthetic RF/model workflows.

This utility does not access radios, networks, devices, or remote endpoints. It
stores allow-listed metadata only; supplied identifiers are HMAC-pseudonymized.
"""
from __future__ import annotations

import argparse
import hashlib
import hmac
import json
import os
import secrets
import stat
import sys
import tempfile
import uuid
from datetime import datetime, timezone
from pathlib import Path
from typing import Any

SCHEMA_VERSION = 1
MAX_INPUT_BYTES = 64 * 1024
MAX_ATTACHMENT_BYTES = 1024 * 1024
MAX_RECORDS = 500
INTENTS = {"observe", "validate", "train", "simulate", "maintain"}
SOURCES = {"synthetic", "authorized-lab", "model-sandbox"}
CATEGORIES = {"provenance", "model", "pipeline", "anomaly", "attachment", "heartbeat"}
BUILD_TYPES = {"synthetic", "simulation", "test", "lab-model"}


def utc_now() -> str:
    return datetime.now(timezone.utc).isoformat(timespec="seconds")


def private_dir(path: Path) -> None:
    path.mkdir(parents=True, exist_ok=True, mode=0o700)
    try:
        path.chmod(0o700)
    except OSError:
        pass


def load_key(store: Path) -> bytes:
    private_dir(store)
    key_path = store / ".local-pseudonym-key"
    if not key_path.exists():
        data = secrets.token_bytes(32)
        fd = os.open(key_path, os.O_WRONLY | os.O_CREAT | os.O_EXCL, 0o600)
        with os.fdopen(fd, "wb") as handle:
            handle.write(data)
        return data
    mode = stat.S_IMODE(key_path.stat().st_mode)
    if mode & 0o077:
        raise ValueError(f"Refusing insecure key permissions ({mode:o}); set key to 0600")
    data = key_path.read_bytes()
    if len(data) != 32:
        raise ValueError("Local pseudonym key must be exactly 32 bytes")
    return data


def pseudonym(key: bytes, value: str) -> str:
    # The original identifier is never written to the ledger.
    digest = hmac.new(key, value.encode("utf-8"), hashlib.sha256).hexdigest()[:24]
    return "local-hmac:" + digest


def read_json(path: Path) -> dict[str, Any]:
    raw = path.read_bytes()
    if len(raw) > MAX_INPUT_BYTES:
        raise ValueError(f"Input exceeds {MAX_INPUT_BYTES} bytes")
    value = json.loads(raw)
    if not isinstance(value, dict):
        raise ValueError("Input must be one JSON object")
    return value


def attachment_metadata(path: Path | None) -> dict[str, Any] | None:
    if path is None:
        return None
    if not path.is_file():
        raise ValueError("Attachment must be a regular file")
    size = path.stat().st_size
    if size > MAX_ATTACHMENT_BYTES:
        raise ValueError(f"Attachment exceeds {MAX_ATTACHMENT_BYTES} bytes")
    # Hash only. File content and path are deliberately not retained.
    digest = hashlib.sha256(path.read_bytes()).hexdigest()
    suffix = path.suffix.lower()
    media = {".json": "application/json", ".txt": "text/plain", ".csv": "text/csv"}.get(suffix, "application/octet-stream")
    if media == "application/octet-stream":
        raise ValueError("Only .json, .txt, or .csv metadata attachments are accepted")
    return {"sha256": digest, "bytes": size, "media_type": media}


def load_ledger(path: Path) -> list[dict[str, Any]]:
    if not path.exists():
        return []
    rows = []
    for number, line in enumerate(path.read_text(encoding="utf-8").splitlines(), 1):
        try:
            row = json.loads(line)
            if isinstance(row, dict):
                rows.append(row)
        except json.JSONDecodeError:
            print(f"Warning: skipped malformed ledger line {number}", file=sys.stderr)
    return rows


def save_ledger(path: Path, rows: list[dict[str, Any]]) -> None:
    private_dir(path.parent)
    rows = rows[-MAX_RECORDS:]
    fd, temp_name = tempfile.mkstemp(prefix=".ledger-", dir=path.parent, text=True)
    try:
        os.fchmod(fd, 0o600)
        with os.fdopen(fd, "w", encoding="utf-8") as handle:
            for row in rows:
                handle.write(json.dumps(row, sort_keys=True, separators=(",", ":")) + "\n")
        os.replace(temp_name, path)
        try:
            path.chmod(0o600)
        except OSError:
            pass
    finally:
        if os.path.exists(temp_name):
            os.unlink(temp_name)


def build_event(data: dict[str, Any], key: bytes, attachment: Path | None = None) -> dict[str, Any]:
    allowed = {"source", "intent", "category", "build_type", "model", "artifact_sha256", "identifiers"}
    unknown = set(data) - allowed
    if unknown:
        raise ValueError("Unexpected fields (not retained): " + ", ".join(sorted(unknown)))
    source = data.get("source", "synthetic")
    intent = data.get("intent")
    category = data.get("category", "model")
    build_type = data.get("build_type", "simulation")
    model = data.get("model", "unspecified")
    if source not in SOURCES or intent not in INTENTS or category not in CATEGORIES or build_type not in BUILD_TYPES:
        raise ValueError("Use allowed source, intent, category, and build_type values; see docs/SUPERVISED-OBSERVABILITY.md")
    if not isinstance(model, str) or not model.strip() or len(model) > 80:
        raise ValueError("model must be a non-empty label of at most 80 characters")
    artifact_hash = data.get("artifact_sha256")
    if artifact_hash is not None and (not isinstance(artifact_hash, str) or len(artifact_hash) != 64 or any(c not in "0123456789abcdefABCDEF" for c in artifact_hash)):
        raise ValueError("artifact_sha256 must be a 64-character hexadecimal SHA-256 digest")
    ids = data.get("identifiers", {})
    if not isinstance(ids, dict) or len(ids) > 12:
        raise ValueError("identifiers must be an object with at most 12 entries")
    safe_ids = {}
    for label, value in ids.items():
        if not isinstance(label, str) or not label.replace("_", "").isalnum() or len(label) > 32:
            raise ValueError("identifier labels must be short alphanumeric/underscore names")
        if not isinstance(value, str) or not value or len(value) > 256:
            raise ValueError("identifier values must be non-empty strings up to 256 characters")
        safe_ids[label] = pseudonym(key, value)
    attach = attachment_metadata(attachment)
    return {
        "schema_version": SCHEMA_VERSION,
        "event_id": str(uuid.uuid4()),
        "timestamp_utc": utc_now(),
        "source": source,
        "intent": intent,
        "category": "attachment" if attach else category,
        "build_type": build_type,
        "model": model.strip(),
        "artifact_sha256": artifact_hash.lower() if artifact_hash else None,
        "identifier_tokens": safe_ids,
        "attachment_metadata": attach,
        "dispatch": "disabled-local-only",
    }


def anomaly_flags(event: dict[str, Any], prior: list[dict[str, Any]]) -> list[str]:
    flags = []
    digest = event.get("artifact_sha256")
    if digest and any(row.get("artifact_sha256") == digest for row in prior):
        flags.append("duplicate-artifact-digest")
    if event["source"] == "authorized-lab" and event["build_type"] == "synthetic":
        flags.append("source-build-type-mismatch-review")
    if event["model"] == "unspecified":
        flags.append("model-label-unspecified")
    return flags


def default_store() -> Path:
    return Path(os.environ.get("AXIS09_LOCAL_STORE", Path.home() / ".axis09-local-observability"))


def main() -> int:
    parser = argparse.ArgumentParser(description="Local-only supervised provenance ledger; no radio or network I/O")
    parser.add_argument("--store", type=Path, default=default_store(), help="private local ledger directory")
    sub = parser.add_subparsers(dest="command", required=True)
    capture = sub.add_parser("capture", help="validate and retain an explicitly supplied metadata JSON record")
    capture.add_argument("--input", type=Path, required=True)
    capture.add_argument("--attach", type=Path, help="optional small .json/.txt/.csv file; only its hash/type/size are kept")
    sub.add_parser("heartbeat", help="append one local, simulated status event; does not ping a device or endpoint")
    inspect = sub.add_parser("inspect", help="print recent local ledger records")
    inspect.add_argument("--limit", type=int, default=20)
    sub.add_parser("review", help="show local records carrying review flags")
    args = parser.parse_args()
    ledger_path = args.store / "events.jsonl"
    if args.command == "inspect":
        print(json.dumps(load_ledger(ledger_path)[-max(1, min(args.limit, 100)):], indent=2))
        return 0
    rows = load_ledger(ledger_path)
    if args.command == "review":
        found = [row for row in rows if row.get("review_flags")]
        print(json.dumps(found[-100:], indent=2))
        return 0
    key = load_key(args.store)
    if args.command == "heartbeat":
        event = {"schema_version": SCHEMA_VERSION, "event_id": str(uuid.uuid4()), "timestamp_utc": utc_now(), "source": "synthetic", "intent": "maintain", "category": "heartbeat", "build_type": "test", "model": "local-supervisor", "artifact_sha256": None, "identifier_tokens": {}, "attachment_metadata": None, "dispatch": "disabled-local-only"}
    else:
        event = build_event(read_json(args.input), key, args.attach)
    event["review_flags"] = anomaly_flags(event, rows)
    rows.append(event)
    save_ledger(ledger_path, rows)
    print(json.dumps({"event_id": event["event_id"], "retained": True, "store": str(ledger_path), "dispatch": event["dispatch"], "review_flags": event["review_flags"]}, indent=2))
    return 0


if __name__ == "__main__":
    try:
        raise SystemExit(main())
    except (OSError, ValueError, json.JSONDecodeError) as exc:
        print(f"error: {exc}", file=sys.stderr)
        raise SystemExit(2)
