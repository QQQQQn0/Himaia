"""Regression test: Rich keyboard dictionaries must become PTB objects on fallback."""
import sys
import types
from pathlib import Path
sys.path.insert(0, str(Path(__file__).resolve().parents[1]))

class FakeButton:
    def __init__(self, text, **kwargs):
        self.text = text
        self.kwargs = kwargs

class FakeMarkup:
    def __init__(self, inline_keyboard):
        self.inline_keyboard = inline_keyboard

fake_telegram = types.ModuleType("telegram")
fake_telegram.InlineKeyboardButton = FakeButton
fake_telegram.InlineKeyboardMarkup = FakeMarkup
sys.modules.setdefault("telegram", fake_telegram)

from ui_3mh import legacy_reply_markup

source = {"inline_keyboard": [[
    {"text": "تفعيل", "callback_data": "p:on", "style": "success", "icon_custom_emoji_id": "123"},
    {"text": "القناة", "url": "https://t.me/example", "style": "danger"},
]]}
result = legacy_reply_markup(source)
assert isinstance(result, FakeMarkup)
assert len(result.inline_keyboard) == 1
assert result.inline_keyboard[0][0].kwargs == {"callback_data": "p:on"}
assert result.inline_keyboard[1-1][1].kwargs == {"url": "https://t.me/example"}
assert legacy_reply_markup(None) is None
print("LEGACY_KEYBOARD_FALLBACK_OK")
