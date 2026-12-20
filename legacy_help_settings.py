"""Safe parser for owner-only legacy help-page customization commands."""
from __future__ import annotations

import re

_DIGITS = str.maketrans("٠١٢٣٤٥٦٧٨٩", "0123456789")
_PAGE_COMMAND = re.compile(r"^تعيين امر م(\d{1,2})$")


def parse_help_customization_command(text: str):
    value = (text or "").strip().translate(_DIGITS)
    if value in ("استعادة كلايش الاوامر", "استعاده الاوامر", "استعاده الكلايش"):
        return ("reset", None)
    if value == "تعيين امر الاوامر":
        return ("set", "main")
    match = _PAGE_COMMAND.fullmatch(value)
    if match:
        page = int(match.group(1))
        if 1 <= page <= 10:
            return ("set", f"page_{page}")
    return None
