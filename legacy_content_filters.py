"""Compatibility filters for the legacy Himaia text locks."""
from __future__ import annotations

import re
import unicodedata

BLASPHEMY_TERMS = (
    "خره بالله", "خبربك", "كسدينربك", "خرب بالله", "خرب الله",
    "خره بربك", "الله الكواد", "خره بمحمد", "كسم الله", "كسم ربك",
    "كسربك", "كسختالله", "كسخت الله", "خره بدينك", "خرهبدينك",
    "كسالله", "خربالله",
)

PROFANITY_TERMS = (
    "كس", "ديس", "انيجمك", "انيج", "نيج", "عير", "كسختك", "كسمك",
    "كسربك", "ابو العيوره", "منيوج", "كحبه", "كحاب", "الكحبه",
    "عير بطيزك", "كس امك", "امك الكحبه", "عيرك", "عير بيك", "نتنايج",
)

SECTARIAN_TERMS = (
    "شيعي نكس", "سني نكس", "شيعه", "الشيعه", "السنه", "طائفتكم",
    "شيعي", "طائفيه", "انا سني", "انا شيعي", "مسيحي", "يهودي",
    "صابئي", "ملحد", "بالسنه", "بالشيعه", "شيعة",
)

PERSIAN_TERMS = (
    "ڬ", "ٺ", "چ", "ڇ", "ڿ", "ڀ", "ڎ", "ݫ", "ژ", "ڟ", "ݜ",
    "ڸ", "پ", "۴", "مک", "زدن", "سکس", "سکسی", "کسی",
    "دخترا", "دیوث", "کلیپشن", "خوششون", "میدا", "بدانیم",
    "باید", "زناشویی", "آموزش",
)


def normalize_text(value: str) -> str:
    value = unicodedata.normalize("NFKC", value or "").casefold()
    value = re.sub(r"[\u064b-\u065f\u0670]", "", value)
    return re.sub(r"\s+", " ", value).strip()


def detect_legacy_content(text: str, locks: dict) -> str | None:
    """Return the active legacy filter key matching this message, if any."""
    if not text:
        return None
    clean = normalize_text(text)
    groups = (
        ("blasphemy", BLASPHEMY_TERMS),
        ("profanity", PROFANITY_TERMS),
        ("sectarian", SECTARIAN_TERMS),
        ("persian", PERSIAN_TERMS),
    )
    for key, terms in groups:
        if locks.get(key) and any(normalize_text(term) in clean for term in terms):
            return key
    return None
