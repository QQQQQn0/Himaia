from pathlib import Path

APP = (Path(__file__).resolve().parents[1] / "app.py").read_text(encoding="utf-8")
required = (
    "async def render_legacy_id_template",
    '"photos":str(photos)',
    '"rank":rank',
    '"msgs":str(messages)',
    '"formsg":str(total)',
    '"rate":rate',
    '"nkat":str(points)',
    '"cont":"غير متاح عبر Bot API"',
    '"edit":str(edits)',
    '"idgp":str(chat.id)',
    "value=await render_legacy_id_template(template,update,ctx)",
)
missing = [item for item in required if item not in APP]
assert not missing, missing
print("LEGACY_ID_PLACEHOLDERS_OK")
