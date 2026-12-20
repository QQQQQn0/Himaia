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
        for name in ("app.py", "ui_3mh.py", "legacy_compat.py", "legacy_command_adapter.py", "custom_replies.py", "game_logic.py", "sqlite_utils.py", "text_styler.py"):
            self.assertIn(name, self.source)
        self.assertIn("def sync_child_files", self.source)

    def test_create_update_and_recovery_use_sync(self):
        self.assertGreaterEqual(self.source.count("sync_child_files(folder)"), 4)

if __name__ == "__main__":
    unittest.main()
