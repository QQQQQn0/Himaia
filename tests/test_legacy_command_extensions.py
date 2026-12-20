from pathlib import Path

APP = Path(__file__).resolve().parents[1] / "app.py"
source = APP.read_text(encoding="utf-8")

checks = {
    "custom reply toggle": '"custom_replies_enabled"' in source and '"تفعيل الردود"' in source and '"تعطيل الردود"' in source,
    "welcome toggle": '"welcome_enabled"' in source and '"تفعيل الترحيب"' in source and '"تعطيل الترحيب"' in source,
    "member add aliases": '"تعطيل الاعضاء"' in source and '"تفعيل الاعضاء"' in source,
    "profile aliases": '"معرفي"' in source and '"يوزري"' in source and '"اسمي"' in source,
    "date and time commands": '"الوقت"' in source and '"التاريخ"' in source and '"اليوم"' in source,
}
failed = [name for name, ok in checks.items() if not ok]
if failed:
    raise SystemExit("LEGACY_COMMAND_EXTENSIONS_FAILED: " + ", ".join(failed))
print(f"LEGACY_COMMAND_EXTENSIONS_OK: {len(checks)} command families")
