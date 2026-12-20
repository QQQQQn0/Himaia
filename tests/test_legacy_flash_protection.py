import unittest

from legacy_flash_protection import FLASH_LOCK_KEYS, apply_flash_protection


class FlashProtectionTests(unittest.TestCase):
    def test_enable_sets_legacy_bundle_and_flood_guard(self):
        original = {"locks": {"chat": 0}, "anti_flood": 0, "welcome": "hello"}
        updated = apply_flash_protection(original, True)
        self.assertEqual(updated["anti_flood"], 1)
        self.assertEqual(updated["welcome"], "hello")
        self.assertEqual(updated["locks"]["chat"], 0)
        for key in FLASH_LOCK_KEYS:
            self.assertEqual(updated["locks"][key], 1)
        self.assertEqual(original["anti_flood"], 0)
        self.assertEqual(original["locks"], {"chat": 0})

    def test_disable_opens_only_the_legacy_bundle(self):
        original = {"locks": {key: 1 for key in FLASH_LOCK_KEYS} | {"chat": 1}, "anti_flood": 1}
        updated = apply_flash_protection(original, False)
        self.assertEqual(updated["anti_flood"], 0)
        self.assertEqual(updated["locks"]["chat"], 1)
        for key in FLASH_LOCK_KEYS:
            self.assertEqual(updated["locks"][key], 0)

    def test_empty_settings_are_supported(self):
        updated = apply_flash_protection({}, True)
        self.assertEqual(updated["anti_flood"], 1)
        self.assertTrue(all(updated["locks"][key] == 1 for key in FLASH_LOCK_KEYS))


if __name__ == "__main__":
    unittest.main()
