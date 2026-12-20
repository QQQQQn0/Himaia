"""فحوصات ثابتة سريعة لا تحتاج إلى اتصال Telegram."""
import ast
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
app_src = (ROOT / "app.py").read_text(encoding="utf-8")
factory_src = (ROOT / "factory.py").read_text(encoding="utf-8")
styler_src = (ROOT / "text_styler.py").read_text(encoding="utf-8")

# Parse both applications.
ast.parse(app_src)
ast.parse(factory_src)
ast.parse(styler_src)

# Ensure important user-facing controls exist in the migrated app.
required_app = [
    '"hashtag"', '"inline"', '"polls"', '"locations"',
    '"videonotes"', '"dice"', '"معلومات المجموعة"', '"الاعدادات"',
    '"قفل الكل"', '"فتح الكل"', '"زخرفه"', '"فحص البوت"',
]
for token in required_app:
    assert token in app_src, f"Missing feature marker: {token}"

# Ensure factory still validates tokens and removes the incoming credential message.
assert "async def token_is_valid" in factory_src
assert "await update.effective_message.delete()" in factory_src
assert "def start_child" in factory_src
assert "def stop_child" in factory_src
assert "text_styler.py" in factory_src

# The distributable template must not contain live credentials.
# A runtime .env is expected after install.sh; only validate the committed template.
env = (ROOT / ".env.example").read_text(encoding="utf-8")
assert "PUT_NEW_PROTECTION_BOT_TOKEN_HERE" in env
assert "PUT_NEW_FACTORY_BOT_TOKEN_HERE" in env
print("SMOKE_OK: syntax, decoration, bot permissions, new locks, group settings, factory token flow, safe env template")
