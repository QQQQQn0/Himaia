from pathlib import Path
from legacy_command_adapter import adapt_legacy_text

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")

assert adapt_legacy_text("قفل الكلايش") == "قفل الكلايش"
assert adapt_legacy_text("فتح الكلايش") == "فتح الكلايش"
for feature in (
    '"character": ("طول الرسالة"',
    '"character_min":0',
    '"character_max":0',
    'text.startswith(("وضع كلايش ", "ضع عدد الاحرف "))',
    'if text in ("تفعيل اطردني","تفعيل ادفرني","تعطيل اطردني","تعطيل ادفرني")',
    'async def handle',
    '"self_kick_pending"',
    'await ctx.bot.ban_chat_member(chat.id,user.id)',
):
    assert feature in APP, feature
print("LEGACY_CHARACTER_AND_KICKME_OK")
