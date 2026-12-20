from pathlib import Path
from legacy_command_adapter import adapt_legacy_text

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")

assert adapt_legacy_text("/developer") == "المطور"
assert adapt_legacy_text("/info") == "معلومات البوت"
assert adapt_legacy_text("/username") == "يوزري"
assert "public_bot_profile(LEGACY_CONFIG, live_username)" in APP
assert 'BOT_DISPLAY_NAME = LEGACY_CONFIG["bot_display_name"]' in APP
assert 'BOT_USERNAME = LEGACY_CONFIG["bot_username"]' in APP
print("IDENTITY_COMMANDS_OK")
