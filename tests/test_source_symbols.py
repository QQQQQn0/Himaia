import unittest

from source_symbols import apply_source_symbols, clean_source_symbols


class SourceSymbolsTests(unittest.TestCase):
    def test_prefix_applies_only_in_groups(self):
        self.assertEqual(apply_source_symbols("تم", "✦", "group"), "✦ تم")
        self.assertEqual(apply_source_symbols("تم", "✦", "supergroup"), "✦ تم")
        self.assertEqual(apply_source_symbols("تم", "✦", "private"), "تم")

    def test_prefix_is_sanitized_and_bounded(self):
        self.assertEqual(clean_source_symbols("  ✦\\n<bad>&;  "), "✦bad")
        self.assertLessEqual(len(clean_source_symbols("x" * 100)), 20)

    def test_empty_prefix_preserves_message(self):
        self.assertEqual(apply_source_symbols("النص", "", "group"), "النص")


if __name__ == "__main__":
    unittest.main()
