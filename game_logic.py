"""منطق ألعاب هِمايا المستقل عن Telegram لتسهيل اختباره."""
from __future__ import annotations
import re
import unicodedata


def normalize_game_answer(value: str) -> str:
    """توحيد الأجوبة العربية لتقبل اختلافات الهمزات والتشكيل والمسافات."""
    value = unicodedata.normalize("NFKC", str(value or "")).casefold()
    value = re.sub(r"[\u064B-\u065F\u0670\u0640]", "", value)
    value = value.translate(str.maketrans({"أ": "ا", "إ": "ا", "آ": "ا", "ى": "ي", "ؤ": "و", "ئ": "ي"}))
    return re.sub(r"\s+", " ", value).strip()


def answer_matches(submitted: str, expected: str) -> bool:
    return bool(normalize_game_answer(expected)) and normalize_game_answer(submitted) == normalize_game_answer(expected)
