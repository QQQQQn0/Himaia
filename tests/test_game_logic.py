import unittest
from game_logic import answer_matches, normalize_game_answer

class GameLogicTests(unittest.TestCase):
    def test_arabic_diacritics_and_alef_variants(self):
        self.assertEqual(normalize_game_answer("إِبْرَاهِيم"), "ابراهيم")
        self.assertEqual(normalize_game_answer("  مُدَرِّسـة  "), "مدرسة")

    def test_answer_comparison_ignores_spacing_and_diacritics(self):
        self.assertTrue(answer_matches("  السَّلَامَة  ", "السلامة"))
        self.assertTrue(answer_matches("آدم", "ادم"))
        self.assertFalse(answer_matches("مكة", "المدينة"))
        self.assertFalse(answer_matches("أي شيء", ""))

if __name__ == "__main__":
    unittest.main()
