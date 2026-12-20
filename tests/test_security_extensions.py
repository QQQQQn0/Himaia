"""Static regression checks for expanded Himaia protection controls."""
import ast
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
APP = (ROOT / "app.py").read_text(encoding="utf-8")
FACTORY = (ROOT / "factory.py").read_text(encoding="utf-8")
TREE = ast.parse(APP)

# All added locks must be represented in the lock table and in message handling.
for key in ("animated_stickers", "markdown", "reply", "english", "arabic", "online"):
    assert f'"{key}"' in APP, key
for phrase in ("قفل الماركدون", "قفل الردود", "قفل الملصقات المتحركة", "قفل الانكليزيه", "قفل العربيه"):
    assert phrase in APP, phrase

# Moderation aliases and fail-closed role verification must remain present.
for phrase in ("رفع منشئ", "تنزيل منشئ", "الغاء الحظر", "الغاء التقييد", "طرد البوتات", "قفل الروابط بالطرد", "قفل المعرفات بالتحذير"):
    assert phrase in APP, phrase
assert 'mode=="kick"' in APP and 'mode=="warn"' in APP and 'mode=="restrict"' in APP
assert "لم يتم تنفيذ الإجراء حفاظاً على أمان المجموعة" in APP

# Factory palette must not contain blue/primary styles.
assert '"primary"' not in FACTORY
assert '"success"' in FACTORY and '"danger"' in FACTORY

# Every async handler and module parses.
for node in TREE.body:
    if isinstance(node, (ast.FunctionDef, ast.AsyncFunctionDef)):
        assert node.name
ast.parse(FACTORY)
print("SECURITY_EXTENSIONS_OK")
