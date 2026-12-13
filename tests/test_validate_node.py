"""Tests for the AXIS-09 repository node manifest validator (2 tests)."""
import copy
import importlib.util
import json
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
_spec = importlib.util.spec_from_file_location(
    "validate_node", ROOT / "src" / "validate_node.py"
)
validate_node = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(validate_node)


class TestValidateNode(unittest.TestCase):
    def setUp(self):
        self.manifest = json.loads(
            (ROOT / "node" / "manifest.json").read_text(encoding="utf-8")
        )

    def test_shipped_manifest_is_valid(self):
        self.assertEqual(validate_node.validate_manifest(self.manifest), [])
        self.assertEqual(self.manifest["node_id"], "CAPSULECRAFT-AXIS-09")
        self.assertIs(self.manifest["external_actions_enabled"], False)

    def test_unsafe_or_wrong_identity_is_rejected(self):
        bad = copy.deepcopy(self.manifest)
        bad["external_actions_enabled"] = True
        bad["node_id"] = "SOMEONE-ELSE"
        errors = validate_node.validate_manifest(bad)
        self.assertTrue(any("external_actions_enabled" in e for e in errors))
        self.assertTrue(any("node_id" in e for e in errors))


if __name__ == "__main__":
    unittest.main()
