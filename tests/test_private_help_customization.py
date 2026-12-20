import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")


class PrivateHelpCustomizationWiringTests(unittest.TestCase):
    def test_custom_help_is_owner_private_only(self):
        start = APP.index("async def private_owner_command")
        end = APP.index("async def private_contact_message", start)
        function = APP[start:end]
        self.assertIn("chat.type != ChatType.PRIVATE", function)
        self.assertIn("user.id not in OWNER_IDS", function)
        self.assertIn("parse_help_customization_command(text)", function)

    def test_main_help_and_numbered_pages_read_saved_overrides(self):
        self.assertIn('runtime_setting("private_help_main_text", "")', APP)
        self.assertIn('runtime_setting(f"private_help_page_{page_number}", "")', APP)
        self.assertIn('private_help_page_{page_number}', APP)

    def test_reset_only_clears_custom_help_overrides(self):
        self.assertIn("private_help_main_text", APP)
        self.assertIn("private_help_page_%", APP)
        self.assertIn("استعادة كليشة الأوامر والصفحات", APP)

    def test_arabic_ten_is_supported_for_page_lookup(self):
        self.assertIn('str.maketrans("٠١٢٣٤٥٦٧٨٩", "0123456789")', APP)

    def test_source_symbols_are_owner_configured_and_group_scoped(self):
        for marker in ("تعيين رموز السورس", "حذف رموز السورس", "جلب رموز السورس", "apply_source_symbols", "source_symbols"):
            self.assertIn(marker, APP)
        self.assertIn("apply_source_symbols", (ROOT / "source_symbols.py").read_text(encoding="utf-8"))


if __name__ == "__main__":
    unittest.main()
