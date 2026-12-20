"""طبقة توافق Python لملفات هِمايا PHP القديمة.
تستبدل ملفات الإعداد المفقودة مثل info.php / sudo.php / username.php
بإعدادات بيئية وطبقة تخزين آمنة. لا تنفذ PHP ولا تشغل أوامر مصدرية.
"""
from __future__ import annotations
import json, os, re, sqlite3
from contextlib import closing
from pathlib import Path
from typing import Any
from legacy_runtime import build_runtime_config

ROOT = Path(__file__).resolve().parent
DATA = ROOT / "data"

def env_value(name: str, default: str = "") -> str:
    return os.getenv(name, default).strip()

def runtime_config() -> dict[str, Any]:
    """بديل آمن لملفات info.php وsudo.php وusername.php."""
    return build_runtime_config()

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


def _legacy_bool(value, default=None):
    if isinstance(value, bool):
        return value
    if isinstance(value, (int, float)):
        return bool(value)
    raw=str(value or "").strip().casefold()
    if raw in {"true","1","yes","on","مفتوح","مفعله","مفعلة","مفعل","فعال","enabled","open"}:
        return True
    if raw in {"false","0","no","off","مقفول","مغلق","معطله","معطلة","معطل","disabled","closed"}:
        return False
    return default


def _legacy_locked(value) -> bool:
    raw=str(value or "").strip().casefold()
    return raw in {"مقفول","مغلق","locked","closed","true","1","yes","on"}


def _legacy_member_ids(value) -> list[int]:
    if isinstance(value, dict):
        values=[key for key,enabled in value.items() if _legacy_bool(enabled, True)]
    elif isinstance(value, (list, tuple, set)):
        values=value
    elif value in (None, "", False):
        values=[]
    else:
        values=[value]
    result=[]
    for item in values:
        try:
            uid=int(str(item).strip())
            if uid>0: result.append(uid)
        except (TypeError,ValueError):
            continue
    return sorted(set(result))


LEGACY_LOCK_MAP = {
    "link":"links", "photo":"photo", "video":"video", "audio":"audio",
    "sticker":"stickers", "is_sticker":"animated_stickers", "forward":"forward",
    "contact":"contacts", "gif":"animations", "bot":"bots", "edit":"edit",
    "text":"chat", "tag":"tags", "username":"online", "inline":"inline",
    "document":"documents", "location":"locations", "game":"games",
    "markdown":"markdown", "reply":"reply", "en":"english", "ar":"arabic",
    "video_msg":"videonotes", "fshar":"profanity", "kaf":"blasphemy",
    "taf":"sectarian", "farsi":"persian", "lockcharacter":"character",
    "tgservic":"notifications",
}

LEGACY_ROLE_MAP = {
    "admin":"admin", "admin_user":"admin", "manger":"manager",
    "manager":"manager", "mmaiz":"vip", "vip":"vip",
    "developer":"developer", "owner":"owner", "munsha":"owner",
}


def _legacy_media_payload(media_type: str, raw_text: str):
    media_type={"document":"document","videonote":"video_note","videonotes":"video_note",
                "animation":"animation","sticker":"sticker","audio":"audio",
                "voice":"voice","photo":"photo","video":"video","contact":"contact"}.get(media_type.casefold())
    if not media_type:
        return None, None
    if media_type=="contact":
        return media_type, {"phone_number":raw_text[:64],"first_name":"جهة اتصال"}
    try:
        decoded=json.loads(raw_text)
        payload=decoded if isinstance(decoded,dict) and decoded.get("file_id") else {"file_id":raw_text[:2000]}
    except json.JSONDecodeError:
        payload={"file_id":raw_text[:2000]}
    return media_type,payload


def migrate_legacy_chat_settings(db_path: str | Path, data_root: str | Path = DATA) -> dict[str, int]:
    """Convert recognized legacy per-chat JSON settings/roles into SQLite once.

    Original JSON/TXT files are never modified. Existing Python chat settings are
    preserved through INSERT OR IGNORE, so rerunning startup cannot overwrite them.
    """
    root=Path(data_root).resolve()
    db_path=Path(db_path)
    counts={"files_seen":0,"chats_migrated":0,"roles_migrated":0,"rules_migrated":0,"text_role_files":0,"custom_replies_migrated":0,"media_replies_migrated":0,"global_custom_replies_migrated":0}
    if not root.exists():
        return counts

    with closing(sqlite3.connect(db_path)) as db:
        db.execute("CREATE TABLE IF NOT EXISTS chats(chat_id INTEGER PRIMARY KEY, settings TEXT NOT NULL)")
        db.execute("CREATE TABLE IF NOT EXISTS roles(chat_id INTEGER, user_id INTEGER, role TEXT, PRIMARY KEY(chat_id,user_id,role))")
        db.execute("CREATE TABLE IF NOT EXISTS group_settings(chat_id INTEGER PRIMARY KEY, rules TEXT DEFAULT '')")
        db.execute("CREATE TABLE IF NOT EXISTS custom_replies(chat_id INTEGER, trigger TEXT, response TEXT, PRIMARY KEY(chat_id,trigger))")
        db.execute("CREATE TABLE IF NOT EXISTS custom_reply_media(chat_id INTEGER, trigger TEXT, media_type TEXT, payload TEXT, PRIMARY KEY(chat_id,trigger))")
        db.execute("CREATE TABLE IF NOT EXISTS global_custom_commands(trigger TEXT PRIMARY KEY, response TEXT NOT NULL, created_at INTEGER)")
        db.commit()

        for path in root.rglob("*.json"):
            try:
                resolved=path.resolve()
                if root not in resolved.parents or not resolved.is_file():
                    continue
                rel=resolved.relative_to(root)
                candidates=[]
                if resolved.stem.lstrip("-").isdigit():
                    candidates.append(int(resolved.stem))
                if len(rel.parts)>=2 and rel.parts[-2].lstrip("-").isdigit() and rel.stem==rel.parts[-2]:
                    candidates.append(int(rel.parts[-2]))
                if not candidates:
                    continue
                raw=json.loads(resolved.read_text(encoding="utf-8"))
                if not isinstance(raw,dict):
                    continue
            except (OSError,UnicodeError,json.JSONDecodeError,ValueError):
                continue

            for chat_id in sorted(set(candidates)):
                counts["files_seen"]+=1
                nested=raw.get(str(chat_id),{})
                nested=nested if isinstance(nested,dict) else {}
                config=raw if ("lock" in raw or "information" in raw) else nested
                if not isinstance(config,dict):
                    continue
                locks=config.get("lock",{})
                info=config.get("information",{})
                if not isinstance(locks,dict): locks={}
                if not isinstance(info,dict): info={}

                settings={"locks":{}}
                for old_key,new_key in LEGACY_LOCK_MAP.items():
                    if old_key in locks:
                        settings["locks"][new_key]=_legacy_locked(locks[old_key])
                if "added" in info:
                    enabled=_legacy_bool(info.get("added"),None)
                    if enabled is not None: settings["enabled"]=int(enabled)
                if "welcome" in info:
                    enabled=_legacy_bool(info.get("welcome"),None)
                    if enabled is not None: settings["welcome_enabled"]=int(enabled)
                if info.get("textwelcome"):
                    settings["welcome"]=str(info["textwelcome"])[:3500]
                if info.get("addurl"):
                    settings["link"]=str(info["addurl"])[:1000]
                if info.get("textaddid"):
                    settings["id_template"]=str(info["textaddid"])[:1000]
                if info.get("kashf"):
                    settings["developer_caption"]=str(info["kashf"])[:1500]
                if info.get("setwarn") is not None:
                    try: settings["warn_limit"]=max(1,min(10,int(info["setwarn"])))
                    except (TypeError,ValueError): pass
                if info.get("pluscharacter") is not None:
                    try: settings["character_max"]=max(1,min(4000,int(info["pluscharacter"])))
                    except (TypeError,ValueError): pass
                if info.get("downcharacter") is not None:
                    try: settings["character_min"]=max(0,min(4000,int(info["downcharacter"])))
                    except (TypeError,ValueError): pass
                if "getlink" in locks:
                    settings["getlink_enabled"]=int(not _legacy_locked(locks["getlink"]))
                if "iduser" in locks:
                    settings["id_enabled"]=int(not _legacy_locked(locks["iduser"]))
                if "rdodsg" in locks:
                    enabled=_legacy_bool(locks["rdodsg"],None)
                    if enabled is not None: settings["custom_replies_enabled"]=int(enabled)
                if "gamess" in locks:
                    enabled=_legacy_bool(locks["gamess"],None)
                    if enabled is not None: settings["games"]=int(enabled)
                if "kickme" in locks:
                    enabled=_legacy_bool(locks["kickme"],None)
                    if enabled is not None: settings["kickme_enabled"]=int(enabled)

                chat_cursor=db.execute("INSERT OR IGNORE INTO chats(chat_id,settings) VALUES(?,?)",
                                        (chat_id,json.dumps(settings,ensure_ascii=False)))
                if chat_cursor.rowcount:
                    counts["chats_migrated"]+=1
                rules=str(info.get("rules") or "").strip()
                if rules and rules not in {"غير مسجل","لا توجد قوانين"}:
                    rules_cursor=db.execute("INSERT OR IGNORE INTO group_settings(chat_id,rules) VALUES(?,?)",
                                            (chat_id,rules[:3500]))
                    if rules_cursor.rowcount:
                        counts["rules_migrated"]+=1

                role_source=nested if nested else config
                for old_role,new_role in LEGACY_ROLE_MAP.items():
                    for uid in _legacy_member_ids(role_source.get(old_role)):
                        cur=db.execute("INSERT OR IGNORE INTO roles(chat_id,user_id,role) VALUES(?,?,?)",
                                       (chat_id,uid,new_role))
                        if cur.rowcount:
                            counts["roles_migrated"]+=1

        # Legacy role lists were also stored as one ID per line in these folders.
        text_role_map={"admin_user":"admin","manger":"manager","vipmem":"vip","developers":"developer"}
        reserved_reply_files={"from_id","getrd","mod","opption","media"}
        for path in root.rglob("*.txt"):
            try:
                resolved=path.resolve()
                if root not in resolved.parents or not resolved.is_file():
                    continue
                rel=resolved.relative_to(root)
                parts=rel.parts
                raw_text=resolved.read_text(encoding="utf-8").strip()
            except (OSError,UnicodeError,ValueError):
                continue
            if not raw_text:
                continue
            if len(parts)==2 and parts[0] in text_role_map and Path(parts[1]).stem.lstrip("-").isdigit():
                chat_id=int(Path(parts[1]).stem)
                for uid in _legacy_member_ids(re.split(r"[,;\s]+",raw_text)):
                    cur=db.execute("INSERT OR IGNORE INTO roles(chat_id,user_id,role) VALUES(?,?,?)",
                                   (chat_id,uid,text_role_map[parts[0]]))
                    if cur.rowcount:
                        counts["roles_migrated"]+=1
                        counts["text_role_files"]+=1
                continue
            if parts[0]!="addrd":
                continue
            if len(parts)==2:
                trigger=Path(parts[1]).stem
                if trigger not in reserved_reply_files and 0<len(trigger)<=128:
                    cur=db.execute("INSERT OR IGNORE INTO global_custom_commands(trigger,response,created_at) VALUES(?,?,0)",
                                   (trigger,raw_text[:3500]))
                    if cur.rowcount:
                        counts["global_custom_replies_migrated"]+=1
                continue
            if len(parts)>=3 and parts[1]=="media":
                chat_id=0
                if len(parts)==3:
                    media_folder="voice"; trigger=Path(parts[2]).stem
                elif len(parts)==4:
                    media_folder=parts[2]; trigger=Path(parts[3]).stem
                else:
                    continue
                if trigger in reserved_reply_files or not 0<len(trigger)<=128:
                    continue
                media_type,payload=_legacy_media_payload(media_folder,raw_text)
                if not media_type:
                    continue
                cur=db.execute("INSERT OR IGNORE INTO custom_reply_media(chat_id,trigger,media_type,payload) VALUES(?,?,?,?)",
                               (chat_id,trigger,media_type,json.dumps(payload,ensure_ascii=False)))
                if cur.rowcount:
                    counts["media_replies_migrated"]+=1
                continue
            if len(parts)<3 or not parts[1].lstrip("-").isdigit():
                continue
            chat_id=int(parts[1])
            if len(parts)==3:
                trigger=Path(parts[2]).stem
                if trigger in reserved_reply_files or len(trigger)>128:
                    continue
                cur=db.execute("INSERT OR IGNORE INTO custom_replies(chat_id,trigger,response) VALUES(?,?,?)",
                               (chat_id,trigger,raw_text[:3500]))
                if cur.rowcount:
                    counts["custom_replies_migrated"]+=1
            elif len(parts) in (4,5) and parts[2]=="media":
                if len(parts)==4:
                    media_folder="voice"; trigger=Path(parts[3]).stem
                else:
                    media_folder=parts[3]; trigger=Path(parts[4]).stem
                if trigger in reserved_reply_files or not 0<len(trigger)<=128:
                    continue
                media_type,payload=_legacy_media_payload(media_folder,raw_text)
                if not media_type:
                    continue
                cur=db.execute("INSERT OR IGNORE INTO custom_reply_media(chat_id,trigger,media_type,payload) VALUES(?,?,?,?)",
                               (chat_id,trigger,media_type,json.dumps(payload,ensure_ascii=False)))
                if cur.rowcount:
                    counts["media_replies_migrated"]+=1
        db.commit()
    return counts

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
