import unittest

from preflight import check_database_path, validate_config


BOT = {
    "BOT_TOKEN": "123456:ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghi",
    "DEVELOPER_ID": "123456789",
}
FACTORY = {
    "FACTORY_BOT_TOKEN": "654321:ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghi",
    "FACTORY_OWNER_ID": "987654321",
}


class PreflightTests(unittest.TestCase):
    def test_valid_bot_config(self):
        self.assertEqual(validate_config(BOT, "bot", (3, 11)), [])

    def test_valid_factory_config(self):
        self.assertEqual(validate_config(FACTORY, "factory", (3, 11)), [])

    def test_all_mode_requires_both_tokens(self):
        self.assertEqual(len(validate_config({**BOT, **FACTORY}, "all", (3, 11))), 0)
        self.assertEqual(len(validate_config(BOT, "all", (3, 11))), 2)

    def test_missing_and_malformed_token_rejected_without_echoing(self):
        errors = validate_config({"BOT_TOKEN": "secret-invalid", "DEVELOPER_ID": "abc"}, "bot", (3, 11))
        self.assertEqual(len(errors), 2)
        self.assertNotIn("secret-invalid", " ".join(errors))

    def test_old_python_rejected(self):
        self.assertTrue(any("Python 3.10" in x for x in validate_config(BOT, "bot", (3, 9))))

    def test_database_parent_is_created_and_writable(self):
        import tempfile
        from pathlib import Path
        with tempfile.TemporaryDirectory() as folder:
            target = Path(folder) / "nested" / "bot.sqlite3"
            self.assertIsNone(check_database_path(str(target)))
            self.assertTrue(target.parent.is_dir())


if __name__ == "__main__":
    unittest.main()
