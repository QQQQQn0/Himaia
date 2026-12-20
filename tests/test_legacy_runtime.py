import os
import unittest
from unittest.mock import patch

from legacy_runtime import ConfigurationError, build_runtime_config, public_bot_profile


class RuntimeConfigTests(unittest.TestCase):
    def test_legacy_files_are_replaced_by_environment_values(self):
        env = {
            "DEVELOPER_ID": "123456",
            "SUDO_IDS": "22,33,22",
            "BOT_DISPLAY_NAME": "هِمايا بلس",
            "BOT_USERNAME": "@HimaiaBot",
            "DEVELOPER_USERNAME": "@cv3zw",
            "FACTORY_OWNER_ID": "123456",
        }
        with patch.dict(os.environ, env, clear=True):
            config = build_runtime_config()
        self.assertEqual(config["developer_id"], 123456)
        self.assertEqual(config["sudo_ids"], [22, 33])
        self.assertEqual(config["bot_username"], "@HimaiaBot")
        self.assertEqual(config["bot_display_name"], "هِمايا بلس")
        self.assertEqual(config["factory_owner_id"], 123456)

    def test_missing_owner_keeps_legacy_zero_default(self):
        with patch.dict(os.environ, {}, clear=True):
            self.assertEqual(build_runtime_config()["developer_id"], 0)

    def test_invalid_sudo_ids_are_ignored_like_legacy_parser(self):
        with patch.dict(os.environ, {"DEVELOPER_ID": "123", "SUDO_IDS": "abc,44,-1"}, clear=True):
            self.assertEqual(build_runtime_config()["sudo_ids"], [44])

    def test_public_profile_never_contains_secrets(self):
        config = {
            "bot_display_name": "هِمايا",
            "bot_username": "@HimaiaBot",
            "developer_name": "مسؤول المشروع",
            "developer_username": "@cv3zw",
            "developer_channel": "https://t.me/LaaEooo",
            "bot_token": "SECRET_TOKEN",
            "factory_token": "SECRET_FACTORY",
        }
        profile = public_bot_profile(config)
        self.assertNotIn("SECRET", repr(profile))
        self.assertEqual(profile["username"], "@HimaiaBot")


if __name__ == "__main__":
    unittest.main()
