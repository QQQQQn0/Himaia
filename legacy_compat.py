"""طبقة توافق Python لملفات هِمايا PHP القديمة.
تستبدل ملفات الإعداد المفقودة مثل info.php / sudo.php / username.php
بإعدادات بيئية وطبقة تخزين آمنة. لا تنفذ PHP ولا تشغل أوامر مصدرية.
"""
from __future__ import annotations
import json, os, re, sqlite3
from contextlib import closing
from pathlib import Path
from typing import Any

ROOT = Path(__file__).resolve().parent
DATA = ROOT / "data"

def env_value(name: str, default: str = "") -> str:
    return os.getenv(name, default).strip()

def runtime_config() -> dict[str, Any]:
    """بديل ملفات info.php وsudo.php وusername.php؛ الأسرار من .env فقط."""
    return {
        "bot_token": env_value("BOT_TOKEN"),
        "developer_id": int(env_value("DEVELOPER_ID", "0") or 0),
        "developer_username": env_value("DEVELOPER_USERNAME", "@cv3zw"),
        "developer_channel": env_value("DEVELOPER_CHANNEL", "https://t.me/LaaEooo"),
        "sudo_ids": _csv_ids(env_value("SUDO_IDS", "")),
        "force_channel": env_value("FORCE_CHANNEL"),
        "factory_token": env_value("FACTORY_BOT_TOKEN"),
        "factory_owner_id": int(env_value("FACTORY_OWNER_ID", "0") or 0),
    }

def _csv_ids(value: str) -> list[int]:
    out=[]
    for part in value.split(","):
        try:
            n=int(part.strip())
            if n > 0: out.append(n)
        except (TypeError, ValueError):
            continue
    return sorted(set(out))

def safe_legacy_path(relative: str) -> Path:
    """منع اجتياز المسارات عند قراءة ملفات البيانات القديمة."""
    p=(DATA / relative).resolve()
    if p != DATA.resolve() and DATA.resolve() not in p.parents:
        raise ValueError("مسار بيانات غير مسموح")
    return p

def read_legacy_json(relative: str, default=None):
    p=safe_legacy_path(relative)
    if not p.is_file(): return {} if default is None else default
    try:
        return json.loads(p.read_text(encoding="utf-8"))
    except (OSError, UnicodeError, json.JSONDecodeError):
        return {} if default is None else default

def read_legacy_lines(relative: str) -> list[str]:
    p=safe_legacy_path(relative)
    if not p.is_file(): return []
    try: return [x.strip() for x in p.read_text(encoding="utf-8").splitlines() if x.strip()]
    except (OSError, UnicodeError): return []

def discover_legacy_data() -> dict[str, int]:
    """جرد بيانات PHP القديمة الموجودة فعلياً دون تنفيذها أو تعديلها."""
    result={"json":0,"text":0,"other":0}
    if not DATA.exists(): return result
    for p in DATA.rglob("*"):
        if p.is_file():
            key="json" if p.suffix.lower()==".json" else "text" if p.suffix.lower()==".txt" else "other"
            result[key]+=1
    return result

def import_legacy_json_tree(db_path: str | Path) -> int:
    """يحفظ ملفات JSON القديمة كما هي في جدول ترحيل؛ لا يخلطها بإعدادات البوت تلقائياً."""
    db_path=Path(db_path); db_path.parent.mkdir(parents=True, exist_ok=True)
    DATA.mkdir(parents=True, exist_ok=True)
    rows=[]
    for p in DATA.rglob("*.json"):
        try:
            rel=p.relative_to(DATA).as_posix()
            raw=p.read_text(encoding="utf-8")
            json.loads(raw)
            rows.append((rel,raw))
        except (OSError, UnicodeError, json.JSONDecodeError):
            continue
    with closing(sqlite3.connect(db_path)) as db:
        with db:
            db.execute("CREATE TABLE IF NOT EXISTS legacy_json_import(path TEXT PRIMARY KEY, payload TEXT NOT NULL)")
            db.executemany("INSERT INTO legacy_json_import(path,payload) VALUES(?,?) ON CONFLICT(path) DO UPDATE SET payload=excluded.payload",rows)
    return len(rows)

def import_legacy_text_tree(db_path: str | Path, max_file_bytes: int = 2_000_000) -> int:
    """يحفظ ملفات TXT القديمة كنصوص مرجعية دون افتراض معناها أو تنفيذ محتواها."""
    db_path=Path(db_path); db_path.parent.mkdir(parents=True, exist_ok=True)
    DATA.mkdir(parents=True, exist_ok=True)
    rows=[]
    for p in DATA.rglob("*.txt"):
        try:
            if not p.is_file() or p.stat().st_size > max_file_bytes:
                continue
            rel=p.relative_to(DATA).as_posix()
            # تحقق المسار مرة أخرى قبل القراءة لتجنب الروابط الرمزية الخارجة.
            safe=safe_legacy_path(rel)
            raw=safe.read_text(encoding="utf-8")
            rows.append((rel,raw))
        except (OSError, UnicodeError, ValueError):
            continue
    with closing(sqlite3.connect(db_path)) as db:
        with db:
            db.execute("CREATE TABLE IF NOT EXISTS legacy_text_import(path TEXT PRIMARY KEY, payload TEXT NOT NULL)")
            db.executemany("INSERT INTO legacy_text_import(path,payload) VALUES(?,?) ON CONFLICT(path) DO UPDATE SET payload=excluded.payload",rows)
    return len(rows)

# كلمات الأوامر القديمة المتكررة عبر فروع PHP؛ أسماء معيارية للربط في Python.
LEGACY_COMMAND_ALIASES = {
    "تفعيل الاشتراك الاجباري":"force_sub_enable", "تعطيل الاشتراك الاجباري":"force_sub_disable",
    "تفعيل اشتراك المجموعه":"group_sub_enable", "تعطيل اشتراك المجموعه":"group_sub_disable",
    "رفع مدير":"promote_manager", "تنزيل مدير":"demote_manager",
    "رفع مطور":"promote_developer", "تنزيل مطور":"demote_developer",
    "رفع مميز":"promote_vip", "تنزيل مميز":"demote_vip",
    "رفع منشئ":"promote_owner", "المطورين":"list_developers",
    "المدراء":"list_managers", "المميزين":"list_vip", "الاحصائيات":"statistics",
    "قفل الكل":"lock_all", "فتح الكل":"unlock_all", "فحص البوت":"health_check",
    "صلاحيتي":"my_permissions", "رتبتي":"my_role", "الاوامر":"help",
}

def normalize_command(text: str) -> str:
    return re.sub(r"\s+", " ", (text or "").strip()).casefold()
