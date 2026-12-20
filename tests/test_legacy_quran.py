import unittest
from unittest.mock import AsyncMock, patch

import legacy_quran as quran


class QuranHelpersTests(unittest.TestCase):
    def test_normalize_arabic_removes_marks_and_variants(self):
        self.assertEqual(quran.normalize_arabic("إِنَّ ٱللَّهَ عَلِيمٌ"), "ان الله عليم")

    def test_search_result_parser_accepts_quran_com_response(self):
        rows = quran._search_results({
            "search": {"results": [{"verse_key": "2:255", "text": "<b>اللَّهُ</b>"}]}
        })
        self.assertEqual(rows[0]["verse_key"], "2:255")

    def test_text_cleaner_removes_markup(self):
        self.assertEqual(quran._clean_text("<b>نص</b> &amp; نص"), "نص & نص")


class QuranAsyncTests(unittest.IsolatedAsyncioTestCase):
    async def test_search_verses_validates_and_returns_reference(self):
        with patch.object(quran, "_get_json", new=AsyncMock(return_value={
            "search": {"results": [{"verse_key": "1:1", "text": "بسم الله"}]}
        })) as get_json:
            rows = await quran.search_verses("بسم الله")
        self.assertEqual(rows, [{"verse_key": "1:1", "text": "بسم الله"}])
        get_json.assert_awaited_once()
        with self.assertRaises(quran.QuranServiceError):
            await quran.search_verses("")

    async def test_tafsir_uses_dynamic_key_and_returns_source_text(self):
        with patch.object(quran, "_get_json", new=AsyncMock(side_effect=[
            {"tafsirs": [{"key": "arabic_moyassar", "title": "التفسير الميسر"}]},
            [{"text": "<p>معنى الآية</p>"}],
        ])):
            result = await quran.get_tafsir("2:255", "muyassar")
        self.assertEqual(result, "معنى الآية")

    async def test_tafsir_does_not_guess_jalalayn_key(self):
        with patch.object(quran, "_get_json", new=AsyncMock(return_value={"tafsirs": []})):
            with self.assertRaises(quran.QuranServiceError):
                await quran._find_tafsir_key("jalalayn")

    async def test_english_translation_parses_translation_field(self):
        with patch.object(quran, "_get_json", new=AsyncMock(return_value={
            "sura": 1, "aya": 1, "translation": "In the name of Allah"
        })):
            self.assertEqual(await quran.get_english_translation("1:1"), "In the name of Allah")

    async def test_audio_resolves_reciter_surah_and_original_url(self):
        with patch.object(quran, "_get_json", new=AsyncMock(side_effect=[
            {"data": [{"code": "reader-code", "name": "قارئ", "recitation_count": 1}]},
            {"data": [{"number": 1, "name": "الفاتحة"}]},
            {"data": [{"code": "reader-code/r1", "coverage": {"surahs": [1]}}]},
            {"data": {"files": {"original": {"url": "https://cdn.example/surah.mp3"}}}},
        ])):
            result = await quran.get_recitation_audio("قارئ", "الفاتحة")
        self.assertEqual(result, ("https://cdn.example/surah.mp3", "قارئ", "الفاتحة"))

    async def test_surah_number_validation(self):
        with self.assertRaises(quran.QuranServiceError):
            await quran.find_surah("115")


if __name__ == "__main__":
    unittest.main()
