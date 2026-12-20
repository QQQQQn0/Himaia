"""Persistent temporary lock scheduling helpers."""
from __future__ import annotations

import re
import unicodedata

_DIGITS = str.maketrans("٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹", "01234567890123456789")
_UNITS = {
    "ثانية": 1, "ثواني": 1,
    "دقيقة": 60, "دقائق": 60,
    "ساعة": 3600, "ساعات": 3600,
    "يوم": 86400, "أيام": 86400, "ايام": 86400,
}


def normalize_label(value: str) -> str:
    value = unicodedata.normalize("NFKD", value or "")
    value = "".join(ch for ch in value if unicodedata.category(ch) != "Mn")
    value = value.replace("ـ", "").replace("أ", "ا").replace("إ", "ا").replace("آ", "ا").replace("ى", "ي")
    return " ".join(value.casefold().split())


def parse_timed_lock_command(text: str, lock_labels: dict[str, str]):
    """Return (new_locked_value, lock_key, seconds) or None."""
    text = (text or "").translate(_DIGITS).strip()
    match = re.fullmatch(
        r"(قفل|فتح)\s+(.+?)\s+لمدة\s+(\d{1,5})\s+(ثانية|ثواني|دقيقة|دقائق|ساعة|ساعات|يوم|أيام|ايام)",
        text,
    )
    if not match:
        return None
    action, label, amount, unit = match.groups()
    seconds = int(amount) * _UNITS[unit]
    if not 10 <= seconds <= 7 * 86400:
        return None
    wanted = normalize_label(label)
    key = next((key for key, title in lock_labels.items() if normalize_label(title) == wanted), None)
    if not key:
        return None
    return (1 if action == "قفل" else 0, key, seconds)


def due_lock_rows(db, now: int):
    return db.execute(
        "SELECT chat_id,lock_key,restore_value FROM scheduled_lock_changes WHERE due_at<=? ORDER BY due_at",
        (int(now),),
    ).fetchall()
