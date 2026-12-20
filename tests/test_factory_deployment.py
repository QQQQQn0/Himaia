"""Static deployment checks for factory-generated child bots."""
import ast
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

class FactoryDeploymentTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.source = (ROOT / "factory.py").read_text(encoding="utf-8")
        cls.tree = ast.parse(cls.source)

    def test_all_runtime_modules_are_copied(self):
        for name in ("app.py", "ui_3mh.py", "legacy_compat.py", "legacy_command_adapter.py", "legacy_help_settings.py", "custom_replies.py", "game_logic.py", "sqlite_utils.py", "text_styler.py"):
            self.assertIn(name, self.source)
        self.assertIn("def sync_child_files", self.source)

    def test_create_update_and_recovery_use_sync(self):
        self.assertGreaterEqual(self.source.count("sync_child_files(folder)"), 3)
        self.assertIn("sync_child_files(staging)", self.source)

    def test_factory_capacity_and_atomic_creation_are_wired(self):
        self.assertIn("FACTORY_MAX_CHILD_BOTS", self.source)
        self.assertIn("can_register_bot", self.source)
        self.assertIn("staging.rename(folder)", self.source)
        self.assertIn("child_process_matches", self.source)

    def test_all_pid_checks_are_bound_to_expected_child_folder(self):
        for line in self.source.splitlines():
            if "process_alive(" in line and not line.lstrip().startswith("def "):
                self.assertTrue(", folder)" in line or ", p)" in line, line)

if __name__ == "__main__":
    unittest.main()
