"""Sanitize and apply the legacy group source-symbol prefix."""
from __future__ import annotations

import re


def clean_source_symbols(value: str, limit: int = 20) -> str:
    text = str(value or "").strip()
    text = re.sub(r"[\\r\\n<>;&]", "", text)
    return text[: max(0, min(int(limit), 32))]


def apply_source_symbols(message: str, symbols: str, chat_type: str) -> str:
    text = str(message or "")
    if str(chat_type) not in ("group", "supergroup"):
        return text
    prefix = clean_source_symbols(symbols)
    return f"{prefix} {text}" if prefix else text
