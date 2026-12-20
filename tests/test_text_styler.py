import unittest
from text_styler import decorate_text

class TextStylerTests(unittest.TestCase):
    def test_returns_multiple_unique_styles_and_preserves_content(self):
        values=decorate_text('Raoi راوي')
        self.assertGreaterEqual(len(values), 10)
        self.assertLessEqual(len(values), 29)
        self.assertEqual(len(values), len(set(values)))
        self.assertEqual(values[0], 'Raoi راوي')

    def test_empty_text_is_rejected(self):
        self.assertEqual(decorate_text('   '), [])

    def test_input_is_bounded(self):
        self.assertTrue(all(len(item) < 1000 for item in decorate_text('x' * 1000)))

if __name__ == '__main__':
    unittest.main()
