"""Compatibility behavior for the original Himaia anti-flash protection switch."""
from __future__ import annotations

FLASH_LOCK_KEYS = (
    "links",
    "forward",
    "photo",
    "bots",
    "video",
    "animations",
    "stickers",
    "character",
    "profanity",
    "blasphemy",
    "sectarian",
    "persian",
)


def apply_flash_protection(settings: dict, enabled: bool) -> dict:
    """Return a copy with the legacy anti-flash bundle toggled, preserving other settings."""
    updated = dict(settings or {})
    locks = dict(updated.get("locks") or {})
    value = int(bool(enabled))
    for key in FLASH_LOCK_KEYS:
        locks[key] = value
    updated["locks"] = locks
    updated["anti_flood"] = value
    return updated
