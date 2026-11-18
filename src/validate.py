#!/usr/bin/env python3

import json
import math
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SCHEMA = ROOT / "schema.json"

def fail(message):
    print("[FAIL]", message)
    return False

def numeric(value):
    return (
        isinstance(value, (int, float))
        and not isinstance(value, bool)
        and math.isfinite(value)
    )

def validate(data):
    required = [
        "nodeId", "geometry", "frequencyHz", "impedanceOhms",
        "voltage", "current", "sParameters", "phaseDegrees",
        "gainDb", "lossDb", "coupling", "polarization",
        "conductivitySm", "permittivity"
    ]

    if not isinstance(data, dict):
        return fail("Root must be an object.")

    if set(data) != set(required):
        return fail("Missing or unexpected root properties.")

    if not isinstance(data["nodeId"], str) or not data["nodeId"].strip():
        return fail("nodeId must be a non-empty string.")

    if not isinstance(data["geometry"], dict):
        return fail("geometry must be an object.")

    if set(data["geometry"]) != {"x", "y", "z"}:
        return fail("geometry requires exactly x, y, z.")

    for key, value in data["geometry"].items():
        if not numeric(value):
            return fail(f"geometry.{key} must be finite numeric.")

    positive = ["frequencyHz", "permittivity"]
    nonnegative = [
        "impedanceOhms", "lossDb", "coupling", "conductivitySm"
    ]

    for key in positive:
        if not numeric(data[key]) or data[key] <= 0:
            return fail(f"{key} must be positive and finite.")

    for key in nonnegative:
        if not numeric(data[key]) or data[key] < 0:
            return fail(f"{key} must be nonnegative and finite.")

    for key in ["phaseDegrees", "gainDb"]:
        if not numeric(data[key]):
            return fail(f"{key} must be finite numeric.")

    for key in ["voltage", "current"]:
        value = data[key]
        if not isinstance(value, dict) or set(value) != {"real", "imag"}:
            return fail(f"{key} requires real and imag.")
        if not all(numeric(v) for v in value.values()):
            return fail(f"{key} components must be finite numeric.")

    sparams = data["sParameters"]
    if not isinstance(sparams, dict):
        return fail("sParameters must be an object.")

    if not set(sparams).issubset({"s11", "s21", "s12", "s22"}):
        return fail("Unknown S-parameter.")

    for key, value in sparams.items():
        if value is not None and not numeric(value):
            return fail(f"{key} must be numeric or null.")

    if data["polarization"] not in [
        "linear", "circular", "elliptical", "unknown"
    ]:
        return fail("Invalid polarization.")

    print("[PASS] RF node model validated.")
    print("[INFO] Node ID:", data["nodeId"])
    print("[INFO] Frequency:", data["frequencyHz"], "Hz")
    print("[INFO] Validation only; no physical commands issued.")
    return True

def main():
    if len(sys.argv) != 2:
        print("Usage: python src/validate.py examples/sample-node.json")
        return 2

    target = Path(sys.argv[1])

    try:
        schema = json.loads(SCHEMA.read_text())
        data = json.loads(target.read_text())

        if schema.get("title") != "RF Node Model":
            return fail("Unexpected schema.") and 1

        return 0 if validate(data) else 1

    except FileNotFoundError:
        print("[FAIL] File not found.")
        return 1
    except json.JSONDecodeError as error:
        print("[FAIL] Invalid JSON:", error)
        return 1

if __name__ == "__main__":
    sys.exit(main())
