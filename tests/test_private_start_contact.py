from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")
FACTORY = (ROOT / "factory.py").read_text(encoding="utf-8")

required = (
    'CREATE TABLE IF NOT EXISTS bot_runtime_settings',
    'async def private_owner_command',
    'async def private_contact_message',
    '"تعيين رد الخاص"',
    '"تفعيل رد الخاص"',
    '"تعطيل رد الخاص"',
    '"تعيين رد التواصل"',
    '"جلب رد التواصل"',
    '"تفعيل التواصل"',
    '"تعطيل التواصل"',
    'await ctx.bot.forward_message(chat_id=DEVELOPER_ID',
    'runtime_setting("private_start_text"',
    '"تعيين رد الخاص ،📄‘"',
    '"تفعيل رد الخاص ،📁‘"',
    '"تعطيل التواصل ،📤‘"',
    '"• تعيين رد التواصل ؛ 💥"',
)
missing = [item for item in required if item not in APP]
assert not missing, f"Missing private settings features: {missing}"
# The factory ships the same app.py so newly-created bots receive the feature.
assert '"app.py"' in FACTORY
print("PRIVATE_START_AND_CONTACT_OK")
