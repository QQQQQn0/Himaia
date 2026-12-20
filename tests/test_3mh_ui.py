"""فحوصات واجهة 3MH دون الاتصال بتيليجرام."""
import ast
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
app = (ROOT / "app.py").read_text(encoding="utf-8")
factory = (ROOT / "factory.py").read_text(encoding="utf-8")
ui = (ROOT / "ui_3mh.py").read_text(encoding="utf-8")

# Every generated factory button must go through the centralized helper.
tree = ast.parse(factory)
button_calls = [n for n in ast.walk(tree) if isinstance(n, ast.Call) and isinstance(n.func, ast.Name) and n.func.id == "button"]
assert len(button_calls) == 11, f"Expected 11 factory buttons, found {len(button_calls)}"
for call in button_calls:
    assert len(call.args) >= 4
    style = ast.literal_eval(call.args[2])
    icon_id = ast.literal_eval(call.args[3])
    assert style in {"primary", "success", "danger"}
    assert icon_id.isdigit()
assert factory.count("InlineKeyboardButton(") == 1  # centralized constructor only

# No literal regular emoji is left in the converted bot source files.
emoji_re = re.compile(r"[\U0001F000-\U0001FAFF\u2600-\u27BF\u2B00-\u2BFF\u2300-\u23FF\u2190-\u21FF\u2900-\u297F\u00A9\u00AE\u203C\u2049\u2122\u2139\u3030\u303D\u3297\u3299\uFE0F\u200D]")
assert not emoji_re.search(app)
assert not emoji_re.search(factory)

# All source placeholders resolve through the custom emoji catalog helper.
for source in (app, factory):
    for key in set(re.findall(r"\[\[3MH:([^]]+)\]\]", source)):
        assert f"[[3MH:{key}]]" in ui, f"Unmapped 3MH token: {key}"

# Rich helper and its legacy-server safety fallback are present.
assert '"sendRichMessage"' in ui
assert '"editMessageText"' in ui
assert 'await bot.send_message(**fallback)' in ui
assert "def rich_html" in ui
assert "def legacy_reply_markup" in ui
assert "legacy_reply_markup(reply_markup)" in ui
print("3MH_UI_OK: 11 styled/iconed buttons, emoji audit, mapped custom emoji, Rich helpers")
