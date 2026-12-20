import unittest

from legacy_features import resolve_language, translation_request_params


class LegacyTranslationTests(unittest.TestCase):
    def test_supported_language_aliases(self):
        self.assertEqual(resolve_language("ar"), ("العربية", "ar"))
        self.assertEqual(resolve_language("en"), ("الإنجليزية", "en"))
        self.assertEqual(resolve_language("fa"), ("الفارسية", "fa"))
        self.assertEqual(resolve_language("ru"), ("الروسية", "ru"))
        self.assertEqual(resolve_language("tr"), ("التركية", "tr"))
        self.assertEqual(resolve_language("تركي"), ("التركية", "tr"))

    def test_unknown_language_is_not_claimed(self):
        self.assertIsNone(resolve_language("de"))

    def test_request_parameters(self):
        params = translation_request_params("dummy-key", "مرحبا", "ar")
        self.assertEqual(params["key"], "dummy-key")
        self.assertEqual(params["text"], "مرحبا")
        self.assertEqual(params["lang"], "ar")

    def test_rejects_missing_key(self):
        with self.assertRaises(ValueError):
            translation_request_params("", "hello", "ar")

    def test_rejects_empty_or_oversized_text(self):
        with self.assertRaises(ValueError):
            translation_request_params("dummy-key", "  ", "ar")
        with self.assertRaises(ValueError):
            translation_request_params("dummy-key", "x" * 4001, "ar")

    def test_rejects_unsupported_provider_language(self):
        with self.assertRaises(ValueError):
            translation_request_params("dummy-key", "hello", "de")


if __name__ == "__main__":
    unittest.main()
