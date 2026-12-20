import tempfile
import unittest
from pathlib import Path

from factory_safety import (
    DEFAULT_MAX_CHILD_BOTS,
    can_register_bot,
    child_process_matches,
    parse_child_bot_limit,
    registered_bot_count,
)


class FactorySafetyTests(unittest.TestCase):
    def test_default_and_custom_limits(self):
        self.assertEqual(parse_child_bot_limit(None), DEFAULT_MAX_CHILD_BOTS)
        self.assertEqual(parse_child_bot_limit("40"), 40)

    def test_rejects_invalid_limits(self):
        for value in ("abc", "0", "-1", "501"):
            with self.subTest(value=value), self.assertRaises(ValueError):
                parse_child_bot_limit(value)

    def test_global_capacity_and_existing_user(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp)
            (root / "101").mkdir()
            (root / "101" / ".env").write_text("BOT_TOKEN=x")
            self.assertEqual(registered_bot_count(root), 1)
            self.assertFalse(can_register_bot(root, 101, 2))
            self.assertTrue(can_register_bot(root, 202, 2))
            (root / "303").mkdir()
            (root / "303" / ".env").write_text("BOT_TOKEN=y")
            self.assertFalse(can_register_bot(root, 202, 2))

    def test_staging_folders_do_not_consume_capacity(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp)
            staging = root / ".creating-202"
            staging.mkdir()
            (staging / ".env").write_text("BOT_TOKEN=temporary")
            self.assertEqual(registered_bot_count(root), 0)
            self.assertTrue(can_register_bot(root, 202, 1))

    def test_invalid_user_ids_are_rejected(self):
        with tempfile.TemporaryDirectory() as tmp:
            for uid in (0, -1, "../escape", "abc"):
                self.assertFalse(can_register_bot(tmp, uid, 10))

    def test_pid_must_be_positive_and_matching(self):
        self.assertFalse(child_process_matches(0, "."))
        self.assertFalse(child_process_matches(-10, "."))


if __name__ == "__main__":
    unittest.main()
