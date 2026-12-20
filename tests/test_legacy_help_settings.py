import unittest

from legacy_help_settings import parse_help_customization_command


class HelpCustomizationParserTests(unittest.TestCase):
    def test_main_help_customization(self):
        self.assertEqual(parse_help_customization_command("تعيين امر الاوامر"), ("set", "main"))

    def test_pages_accept_arabic_and_western_digits(self):
        self.assertEqual(parse_help_customization_command("تعيين امر م1"), ("set", "page_1"))
        self.assertEqual(parse_help_customization_command("تعيين امر م١"), ("set", "page_1"))
        self.assertEqual(parse_help_customization_command("تعيين امر م10"), ("set", "page_10"))
        self.assertEqual(parse_help_customization_command("تعيين امر م١٠"), ("set", "page_10"))

    def test_rejects_pages_outside_existing_help_range(self):
        self.assertIsNone(parse_help_customization_command("تعيين امر م0"))
        self.assertIsNone(parse_help_customization_command("تعيين امر م11"))
        self.assertIsNone(parse_help_customization_command("تعيين امر م"))

    def test_restore_aliases(self):
        for command in ("استعادة كلايش الاوامر", "استعاده الاوامر", "استعاده الكلايش"):
            self.assertEqual(parse_help_customization_command(command), ("reset", None))


if __name__ == "__main__":
    unittest.main()
