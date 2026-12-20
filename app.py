"""هِمايا — بوت الحماية الرئيسي.
إدارة وصيانة المشروع: @cv3zw | القناة الرسمية: https://t.me/LaaEooo
ملاحظة: هذه ليست ترجمة حرفية مكتملة لكل منطق PHP؛ راجع README_AR.md.
"""

# ================================================
# 3MH TECHNOLOGIES
# Telegram: t.me/j49_c
# Website : 3mh.pages.dev
# ================================================
import os, re, sqlite3, logging, time, random, json, zipfile, tempfile, asyncio
from datetime import datetime, timezone
from pathlib import Path
from collections import defaultdict, deque
from dotenv import load_dotenv
from telegram import Update, ChatPermissions, InlineKeyboardButton, InlineKeyboardMarkup
from telegram.constants import ChatType
from telegram.ext import Application, CommandHandler, CallbackQueryHandler, MessageHandler, ContextTypes, filters
from ui_3mh import send_rich
from legacy_compat import runtime_config, import_legacy_json_tree, import_legacy_text_tree, migrate_legacy_chat_settings
from legacy_command_adapter import adapt_legacy_text
from custom_replies import custom_reply_media_payload, send_custom_media_reply
from game_logic import answer_matches
from text_styler import decorate_text
from sqlite_utils import connect_sqlite
from legacy_features import resolve_language, translate_replied_message
from legacy_content_filters import detect_legacy_content
from legacy_runtime import public_bot_profile
from legacy_quran import handle_quran_message
from scheduled_locks import parse_timed_lock_command, due_lock_rows
from legacy_help_settings import parse_help_customization_command
from legacy_flash_protection import apply_flash_protection
from legacy_ban_registry import ensure_schema as ensure_ban_schema, record_ban, forget_ban, list_bans
from source_symbols import apply_source_symbols, clean_source_symbols
from verification import parse_verification_callback_data, default_member_permissions_snapshot, verification_restriction_permissions, verification_callback_data

load_dotenv()
LEGACY_CONFIG = runtime_config()
TOKEN = LEGACY_CONFIG["bot_token"]
DEVELOPER_ID = LEGACY_CONFIG["developer_id"]
SUDO_IDS = set(LEGACY_CONFIG["sudo_ids"])
OWNER_IDS = ({DEVELOPER_ID} if DEVELOPER_ID else set()) | SUDO_IDS
DEVELOPER_USERNAME = LEGACY_CONFIG["developer_username"] or "@cv3zw"
DEVELOPER_NAME = LEGACY_CONFIG["developer_name"] or "مسؤول المشروع"
BOT_DISPLAY_NAME = LEGACY_CONFIG["bot_display_name"] or "هِمايا"
BOT_USERNAME = LEGACY_CONFIG["bot_username"] or ""
DEVELOPER_CHANNEL = LEGACY_CONFIG["developer_channel"] or "https://t.me/LaaEooo"
FORCE_CHANNEL = LEGACY_CONFIG["force_channel"]  # مثال: @channelname
FORCE_CHANNEL_2 = os.getenv("FORCE_CHANNEL_2", "").strip()
FORCE_SUB_ENABLED = os.getenv("FORCE_SUB_ENABLED", "1" if (FORCE_CHANNEL or FORCE_CHANNEL_2) else "0").strip().lower() in ("1", "true", "yes", "on")
DB_PATH = Path(os.getenv("DATABASE_PATH", "data/himaia.sqlite3"))
DB_PATH.parent.mkdir(parents=True, exist_ok=True)
logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
log = logging.getLogger("himaia")

LOCKS = {
 "links": ("الروابط", ("قفل الروابط", "قفل الرابط"), ("فتح الروابط", "فتح الرابط")),
 "photo": ("الصور", ("قفل الصور", "قفل صور"), ("فتح الصور", "فتح صور")),
 "video": ("الفيديو", ("قفل الفيديو", "قفل فيديو"), ("فتح الفيديو", "فتح فيديو")),
 "audio": ("الصوت", ("قفل الصوت", "قفل الموسيقى", "قفل البصمات"), ("فتح الصوت", "فتح صوت", "فتح البصمات")),
 "stickers": ("الملصقات", ("قفل الملصقات",), ("فتح الملصقات",)),
 "documents": ("الملفات", ("قفل الملفات", "قفل ملفات"), ("فتح الملفات", "فتح ملفات")),
 "forward": ("التوجيه", ("قفل التوجيه",), ("فتح التوجيه",)),
 "contacts": ("جهات الاتصال", ("قفل الجهات", "قفل جهات"), ("فتح الجهات", "فتح جهات")),
 "animations": ("المتحركة", ("قفل المتحركة", "قفل المتحركه"), ("فتح المتحركة", "فتح المتحركه")),
 "bots": ("إضافة البوتات", ("قفل البوتات", "قفل بوتات", "قفل البوتات بالطرد"), ("فتح البوتات", "فتح بوتات")),
 "edit": ("التعديل", ("قفل التعديل", "قفل تعديل"), ("فتح التعديل", "فتح تعديل")),
 "chat": ("الدردشة", ("قفل الدردشة", "قفل الدردشه"), ("فتح الدردشة", "فتح الدردشه")),
 "tags": ("الإشارات", ("قفل المعرف", "قفل المنشن"), ("فتح المعرف", "فتح المنشن")),
 "members": ("إضافة الأعضاء", ("قفل الاعضاء", "قفل الأعضاء", "قفل اضافة الاعضاء", "تعطيل الاعضاء", "تعطيل اضافة الاعضاء", "تعطيل اضافة الاعضاء"), ("فتح الاعضاء", "فتح الأعضاء", "فتح اضافة الاعضاء", "تفعيل الاعضاء", "تفعيل اضافة الاعضاء", "تفعيل لاعضاء")),
 "notifications": ("إشعارات الخدمة", ("قفل الاشعارات", "قفل الإشعارات"), ("فتح الاشعارات", "فتح الإشعارات")),
 "hashtag": ("الهاشتاك", ("قفل الهاشتاك", "قفل الهاش تاك", "قفل التاك"), ("فتح الهاشتاك", "فتح الهاش تاك", "فتح التاك")),
 "inline": ("الانلاين", ("قفل الانلاين",), ("فتح الانلاين",)),
 "polls": ("الاستطلاعات", ("قفل الاستطلاعات", "قفل التصويت"), ("فتح الاستطلاعات", "فتح التصويت")),
 "locations": ("المواقع", ("قفل المواقع", "قفل الموقع"), ("فتح المواقع", "فتح الموقع")),
 "videonotes": ("بصمة الفيديو", ("قفل بصمة الفيديو", "قفل بصمه الفيديو"), ("فتح بصمة الفيديو", "فتح بصمه الفيديو")),
 "games": ("الألعاب", ("قفل الألعاب", "قفل الالعاب", "قفل العاب"), ("فتح الألعاب", "فتح الالعاب", "فتح العاب")),
 "dice": ("الوسائط التفاعلية", ("قفل التحشيش", "قفل النرد"), ("فتح التحشيش", "فتح النرد")),
 "animated_stickers": ("الملصقات المتحركة", ("قفل الملصقات المتحركة", "قفل الملصقات المتحركه"), ("فتح الملصقات المتحركة", "فتح الملصقات المتحركه")),
 "markdown": ("تنسيق الرسائل", ("قفل الماركدون", "قفل الماركدون", "قفل الماركداون", "قفل الماركدون"), ("فتح الماركدون", "فتح الماركداون")),
 "reply": ("الردود", ("قفل الرد", "قفل الردود"), ("فتح الرد", "فتح الردود")),
 "english": ("اللغة الإنجليزية", ("قفل الانكليزيه", "قفل الانجليزية"), ("فتح الانكليزيه", "فتح الانجليزية")),
 "arabic": ("اللغة العربية", ("قفل العربيه", "قفل العربية"), ("فتح العربيه", "فتح العربية")),
 "online": ("معرفات المستخدمين", ("قفل الاونلاين", "قفل المعرفات"), ("فتح الاونلاين", "فتح المعرفات")),
 "blasphemy": ("الألفاظ الدينية المسيئة", ("قفل الكفر",), ("فتح الكفر",)),
 "profanity": ("الألفاظ النابية", ("قفل الفشار",), ("فتح الفشار",)),
 "sectarian": ("الطائفية", ("قفل الطائفية", "قفل الطائفيه"), ("فتح الطائفية", "فتح الطائفيه")),
 "persian": ("اللغة الفارسية", ("قفل الفارسية", "قفل الفارسيه"), ("فتح الفارسية", "فتح الفارسيه")),
 "character": ("طول الرسالة", ("قفل الكلايش",), ("فتح الكلايش",)),
}
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
FLOOD = defaultdict(lambda: deque(maxlen=12))
DEFAULT = {"enabled":1, "verification_enabled":0, "link":"", "flood_limit":0, "welcome":"", "games":1, "anti_flood":0, "flood_max":5, "flood_window":8, "anti_repeat":0, "id_enabled":1, "warn_limit":3, "warn_mute_minutes":30, "welcome_enabled":1, "custom_replies_enabled":1, "character_min":0, "character_max":0, "kickme_enabled":0, "group_subscription_enabled":0, "group_subscription_channel":"", "getlink_enabled":1, "locks":{k:0 for k in LOCKS}}

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def connect():
    c=connect_sqlite(DB_PATH, sqlite3.Row)
    c.execute("CREATE TABLE IF NOT EXISTS chats(chat_id INTEGER PRIMARY KEY, settings TEXT NOT NULL)")
    c.execute("CREATE TABLE IF NOT EXISTS roles(chat_id INTEGER, user_id INTEGER, role TEXT, PRIMARY KEY(chat_id,user_id,role))")
    c.execute("CREATE TABLE IF NOT EXISTS warnings(chat_id INTEGER, user_id INTEGER, count INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS restricted_members(chat_id INTEGER, user_id INTEGER, until_date INTEGER DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS global_bans(user_id INTEGER PRIMARY KEY, actor_id INTEGER, created_at INTEGER)")
    c.execute("CREATE TABLE IF NOT EXISTS private_users(user_id INTEGER PRIMARY KEY, username TEXT DEFAULT '', first_name TEXT DEFAULT '', started_at INTEGER)")
    c.execute("CREATE TABLE IF NOT EXISTS bot_runtime_settings(key TEXT PRIMARY KEY, value TEXT NOT NULL)")
    c.execute("CREATE TABLE IF NOT EXISTS global_custom_commands(trigger TEXT PRIMARY KEY, response TEXT NOT NULL, created_at INTEGER)")
    c.execute("CREATE TABLE IF NOT EXISTS points(chat_id INTEGER, user_id INTEGER, points INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS game_rounds(chat_id INTEGER PRIMARY KEY, kind TEXT, answer TEXT, question TEXT)")
    c.execute("CREATE TABLE IF NOT EXISTS custom_replies(chat_id INTEGER, trigger TEXT, response TEXT, PRIMARY KEY(chat_id,trigger))")
    c.execute("CREATE TABLE IF NOT EXISTS custom_reply_media(chat_id INTEGER, trigger TEXT, media_type TEXT, payload TEXT, PRIMARY KEY(chat_id,trigger))")
    c.execute("CREATE TABLE IF NOT EXISTS awards(chat_id INTEGER, user_id INTEGER, award TEXT, created_at INTEGER)")
    c.execute("CREATE TABLE IF NOT EXISTS message_wallet(chat_id INTEGER, user_id INTEGER, messages INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS member_added_stats(chat_id INTEGER, user_id INTEGER, added INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS member_edit_stats(chat_id INTEGER, user_id INTEGER, edits INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS factory_blocks(chat_id INTEGER PRIMARY KEY, reason TEXT DEFAULT '')")
    c.execute("CREATE TABLE IF NOT EXISTS factory_events(id INTEGER PRIMARY KEY AUTOINCREMENT, actor_id INTEGER, action TEXT, target TEXT, created_at INTEGER)")
    c.execute("CREATE TABLE IF NOT EXISTS word_filters(chat_id INTEGER, word TEXT, PRIMARY KEY(chat_id,word))")
    c.execute("CREATE TABLE IF NOT EXISTS message_history(chat_id INTEGER, user_id INTEGER, body TEXT, created_at INTEGER)")
    c.execute("CREATE INDEX IF NOT EXISTS idx_message_history ON message_history(chat_id,user_id,created_at)")
    c.execute("CREATE TABLE IF NOT EXISTS group_settings(chat_id INTEGER PRIMARY KEY, rules TEXT DEFAULT '')")
    c.execute("CREATE TABLE IF NOT EXISTS user_notes(chat_id INTEGER, user_id INTEGER, note TEXT, updated_at INTEGER, PRIMARY KEY(chat_id,user_id))")
    c.execute("CREATE TABLE IF NOT EXISTS chat_stats(chat_id INTEGER PRIMARY KEY, title TEXT DEFAULT '', first_seen INTEGER, last_seen INTEGER, messages INTEGER DEFAULT 0)")
    c.execute("CREATE TABLE IF NOT EXISTS moderation_log(id INTEGER PRIMARY KEY AUTOINCREMENT, chat_id INTEGER, actor_id INTEGER, target_id INTEGER, action TEXT, created_at INTEGER)")
    ensure_ban_schema(c)
    c.execute("CREATE TABLE IF NOT EXISTS scheduled_lock_changes(chat_id INTEGER, lock_key TEXT, restore_value INTEGER NOT NULL, due_at INTEGER NOT NULL, requested_by INTEGER DEFAULT 0, PRIMARY KEY(chat_id,lock_key))")
    c.execute("CREATE TABLE IF NOT EXISTS verification_requests(chat_id INTEGER NOT NULL, user_id INTEGER NOT NULL, message_id INTEGER DEFAULT 0, permissions_json TEXT NOT NULL DEFAULT '{}', created_at INTEGER NOT NULL, PRIMARY KEY(chat_id,user_id))")
    c.commit(); return c

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def settings(cid):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    import json
    with connect() as c:
        row=c.execute("SELECT settings FROM chats WHERE chat_id=?",(cid,)).fetchone()
        if row:
            s=json.loads(row[0])
            for k,v in DEFAULT.items():
                if k == "locks":
                    s.setdefault("locks", {})
                    for lk,lv in v.items(): s["locks"].setdefault(lk,lv)
                else: s.setdefault(k,v)
            return s
        s=dict(DEFAULT); s["locks"]=dict(DEFAULT["locks"])
        c.execute("INSERT INTO chats VALUES(?,?)",(cid,json.dumps(s,ensure_ascii=False))); return s

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def save(cid,s):
    import json
    with connect() as c: c.execute("INSERT INTO chats VALUES(?,?) ON CONFLICT(chat_id) DO UPDATE SET settings=excluded.settings",(cid,json.dumps(s,ensure_ascii=False)))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def role_ids(cid, role):
    with connect() as c: return [r[0] for r in c.execute("SELECT user_id FROM roles WHERE chat_id=? AND role=?",(cid,role))]

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def role_set(cid,uid,role,add=True):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    with connect() as c:
        if add: c.execute("INSERT OR IGNORE INTO roles VALUES(?,?,?)",(cid,uid,role))
        else: c.execute("DELETE FROM roles WHERE chat_id=? AND user_id=? AND role=?",(cid,uid,role))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def is_admin(update,ctx):
    u,c=update.effective_user,update.effective_chat
    if not u or not c: return False
    if u.id in OWNER_IDS: return True
    if u.id in role_ids(c.id,"owner")+role_ids(c.id,"manager")+role_ids(c.id,"developer")+role_ids(c.id,"admin"): return True
    try: return (await ctx.bot.get_chat_member(c.id,u.id)).status in ("administrator","creator")
    except Exception: return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def reply(update,ctx,text):
    if update.effective_message:
        chat_type = update.effective_chat.type if update.effective_chat else "private"
        text = apply_source_symbols(text, runtime_setting("source_symbols", ""), chat_type)
        await send_rich(ctx.bot, update.effective_chat.id, text, reply_to_message_id=update.effective_message.message_id)

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
# 3MH TECHNOLOGIES | لوحة تحكم الحماية الرئيسية
# كل زر يملك لوناً وأيقونة مخصصة من كتالوج 3MH؛ الأخضر للتفعيل والأحمر للإيقاف/الرجوع.
BUTTON_ICONS = {
    "shield": "5251203410396458957", "settings": "5341715473882955310",
    "lock": "5296369303661067030", "unlock": "5337080053119336309",
    "check": "5206607081334906820", "stop": "5210952531676504517",
    "back": "5416117059207572332", "games": "5361741454685256344",
    "info": "5334544901428229844", "spam": "5395695537687123235",
    "repeat": "5375338737028841420", "all": "5424972470023104089",
}

def panel_button(text, data, color="success", icon="check"):
    return {"text": text, "callback_data": data, "style": color,
            "icon_custom_emoji_id": BUTTON_ICONS[icon]}

def panel_keyboard(section="main", chat_id=None):
    rows=[]
    if section == "main":
        rows = [
            [panel_button("إعدادات الأقفال", "p:locks", "success", "lock"), panel_button("الحماية الذكية", "p:security", "success", "shield")],
            [panel_button("الألعاب", "p:games", "success", "games"), panel_button("حالة المجموعة", "p:status", "success", "info")],
            [panel_button("قفل الكل", "p:all:on", "danger", "stop"), panel_button("فتح الكل", "p:all:off", "success", "unlock")],
            [panel_button("الأوامر", "p:help", "success", "info")],
        ]
    elif section == "locks":
        for key, (label, _, _) in LOCKS.items():
            rows.append([panel_button(f"تبديل {label}", f"p:lock:{key}", "success", "lock")])
        rows.append([panel_button("قفل الكل", "p:all:on", "danger", "stop"), panel_button("فتح الكل", "p:all:off", "success", "unlock")])
        rows.append([panel_button("رجوع", "p:main", "danger", "back")])
    elif section == "security":
        rows = [
            [panel_button("تبديل منع السبام", "p:toggle:spam", "success", "spam")],
            [panel_button("تبديل منع التكرار", "p:toggle:repeat", "success", "repeat")],
            [panel_button("رجوع", "p:main", "danger", "back")],
        ]
    elif section == "games":
        rows = [
            [panel_button("تفعيل الألعاب", "p:games:on", "success", "check"), panel_button("تعطيل الألعاب", "p:games:off", "danger", "stop")],
            [panel_button("رجوع", "p:main", "danger", "back")],
        ]
    else:
        rows = [[panel_button("رجوع", "p:main", "danger", "back")]]
    return {"inline_keyboard": rows}

def panel_caption(section, chat_id):
    cfg = settings(chat_id)
    if section == "locks":
        lines = ["[[3MH:e1f6e1]] إعدادات الأقفال", "اضغط على القفل لتبديل حالته:"]
        for key, (label, _, _) in LOCKS.items():
            lines.append(f"{label}: {'مقفل' if cfg.get('locks', {}).get(key) else 'مفتوح'}")
        return "\n".join(lines)
    if section == "security":
        return ("[[3MH:e1f6e1]] الحماية الذكية\n"
                f"منع السبام: {'مفعل' if cfg.get('anti_flood') else 'معطل'}\n"
                f"منع التكرار: {'مفعل' if cfg.get('anti_repeat') else 'معطل'}\n"
                f"حد السبام: {cfg.get('flood_max', 5)} رسائل خلال {cfg.get('flood_window', 8)} ثوانٍ")
    if section == "games":
        return f"[[3MH:e1f3ae]] إعدادات الألعاب\nحالة الألعاب: {'مفعلة' if cfg.get('games', 1) else 'معطلة'}"
    if section == "status":
        locks_on = sum(bool(v) for v in cfg.get("locks", {}).values())
        return ("[[3MH:e1f6e1]] حالة الحماية\n"
                f"الحماية العامة: {'مفعلة' if cfg.get('enabled', 1) else 'معطلة'}\n"
                f"الأقفال المفعلة: {locks_on}/{len(LOCKS)}\n"
                f"منع السبام: {'مفعل' if cfg.get('anti_flood') else 'معطل'}\n"
                f"منع التكرار: {'مفعل' if cfg.get('anti_repeat') else 'معطل'}\n"
                f"الألعاب: {'مفعلة' if cfg.get('games', 1) else 'معطلة'}")
    if section == "help":
        return "[[3MH:e2139-fe0f]] لوحة الحماية\nاستخدم الأزرار لإدارة الأقفال والحماية الذكية والألعاب.\nويمكنك استخدام /help لعرض جميع الأوامر النصية."
    return ("[[3MH:e1f6e1]] لوحة هِمايا للحماية\n"
            f"المجموعة: {chat_id}\n"
            f"الحماية العامة: {'مفعلة' if cfg.get('enabled', 1) else 'معطلة'}\n"
            "اختر القسم المطلوب من الأزرار:")

async def show_panel(update, ctx, section="main", edit=False):
    chat = update.effective_chat
    if not chat: return
    text = panel_caption(section, chat.id)
    markup = panel_keyboard(section, chat.id)
    if edit and update.callback_query:
        from ui_3mh import rich_edit_query
        await rich_edit_query(update.callback_query, ctx, text, reply_markup=markup)
    else:
        await send_rich(ctx.bot, chat.id, text, reply_markup=markup,
                        reply_to_message_id=update.effective_message.message_id if update.effective_message else None)

async def panel_command(update, ctx):
    if update.effective_chat.type not in (ChatType.GROUP, ChatType.SUPERGROUP):
        await reply(update, ctx, "افتح البوت داخل المجموعة واستخدم /panel لعرض لوحة الحماية."); return
    if not await is_admin(update, ctx):
        await reply(update, ctx, "لوحة الحماية للمشرفين فقط."); return
    await show_panel(update, ctx)

async def panel_callback(update, ctx):
    query = update.callback_query
    if not query or not query.message: return
    chat = query.message.chat
    if chat.type not in (ChatType.GROUP, ChatType.SUPERGROUP):
        await query.answer("افتح اللوحة داخل المجموعة.", show_alert=True); return
    if not await is_admin(update, ctx):
        await query.answer("هذه الأزرار للمشرفين فقط.", show_alert=True); return
    await query.answer()
    data = query.data or "p:main"
    section = "main"
    cfg = settings(chat.id)
    if data in ("p:main", "p:locks", "p:security", "p:games", "p:status", "p:help"):
        section = data.split(":", 1)[1]
    elif data == "p:all:on":
        cfg["locks"] = {k: 1 for k in LOCKS}; save(chat.id, cfg)
        section = "locks"
    elif data == "p:all:off":
        cfg["locks"] = {k: 0 for k in LOCKS}; save(chat.id, cfg)
        section = "locks"
    elif data.startswith("p:lock:"):
        key = data.split(":", 2)[2]
        if key in LOCKS:
            cfg.setdefault("locks", {})[key] = 0 if cfg.get("locks", {}).get(key) else 1
            save(chat.id, cfg)
        section = "locks"
    elif data == "p:toggle:spam":
        cfg["anti_flood"] = 0 if cfg.get("anti_flood") else 1; save(chat.id, cfg)
        section = "security"
    elif data == "p:toggle:repeat":
        cfg["anti_repeat"] = 0 if cfg.get("anti_repeat") else 1; save(chat.id, cfg)
        section = "security"
    elif data in ("p:games:on", "p:games:off"):
        cfg["games"] = int(data.endswith(":on")); save(chat.id, cfg)
        section = "games"
    await show_panel(update, ctx, section, edit=True)

async def start(update,ctx):
    chat=update.effective_chat; user=update.effective_user
    if not await force_sub_ok(update,ctx):
        required_channels=", ".join(ch for ch in (FORCE_CHANNEL,FORCE_CHANNEL_2) if ch)
        await reply(update,ctx, f"اشترك أولاً في قنوات الاشتراك المطلوبة: {required_channels} ثم أعد إرسال /start."); return
    is_new_private=False
    if chat and user and chat.type==ChatType.PRIVATE:
        with connect() as db:
            old=db.execute("SELECT 1 FROM private_users WHERE user_id=?",(user.id,)).fetchone()
            is_new_private=old is None
            db.execute("INSERT INTO private_users(user_id,username,first_name,started_at) VALUES(?,?,?,?) ON CONFLICT(user_id) DO UPDATE SET username=excluded.username,first_name=excluded.first_name",(user.id,user.username or "",user.first_name or "",int(time.time())))
        if is_new_private and os.getenv("NEW_USER_NOTIFICATIONS","0").strip().lower() in ("1","true","yes","on") and DEVELOPER_ID:
            try:
                await send_rich(ctx.bot,DEVELOPER_ID,f"مستخدم جديد بدأ البوت\nالاسم: {user.full_name}\nالمعرف: {user.id}\nالمستخدم: @{user.username or 'بدون معرف'}")
            except Exception: log.exception("new-user notification failed")
    if chat and chat.type in (ChatType.GROUP, ChatType.SUPERGROUP):
        if await is_admin(update, ctx): await show_panel(update, ctx)
        else: await reply(update,ctx,"أهلاً بك في بوت هِمايا للحماية. لوحة التحكم للمشرفين فقط.")
    else:
        me = await ctx.bot.get_me()
        add_url = f"https://t.me/{me.username}?startgroup=true"
        markup = {"inline_keyboard": [[{"text":"إضافة للمجموعة", "url":add_url, "style":"success", "icon_custom_emoji_id":BUTTON_ICONS["shield"]}]]}
        welcome_text = runtime_setting("private_start_text","") if runtime_setting("private_start_enabled","1") == "1" else ""
        if welcome_text:
            welcome_text=welcome_text.replace("{name}",user.full_name).replace("{id}",str(user.id)).replace("{username}","@"+user.username if user.username else "لا يوجد")
        else:
            welcome_text="[[3MH:e1f6e1]] أهلاً بك في بوت هِمايا للحماية\nأضف البوت إلى مجموعتك وارفعه مشرفاً، ثم استخدم /panel لفتح لوحة التحكم."
        await send_rich(ctx.bot, chat.id, welcome_text[:3500], reply_markup=markup)



def runtime_setting(key, default=""):
    with connect() as db:
        row=db.execute("SELECT value FROM bot_runtime_settings WHERE key=?",(key,)).fetchone()
    return str(row[0]) if row else default


def set_runtime_setting(key, value):
    with connect() as db:
        db.execute("INSERT INTO bot_runtime_settings(key,value) VALUES(?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value",(key,str(value)))


async def render_legacy_id_template(template, update, ctx):
    """Render legacy ID placeholders using counters available to Telegram Bot API."""
    user=update.effective_user; chat=update.effective_chat
    with connect() as db:
        msg_row=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        edit_row=db.execute("SELECT edits FROM member_edit_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        add_row=db.execute("SELECT added FROM member_added_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        point_row=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        total_row=db.execute("SELECT COALESCE(SUM(messages),0) FROM message_wallet WHERE chat_id=?",(chat.id,)).fetchone()
    messages=msg_row[0] if msg_row else 0
    edits=edit_row[0] if edit_row else 0
    added=add_row[0] if add_row else 0
    points=point_row[0] if point_row else 0
    total=total_row[0] if total_row else 0
    rate=(str(round(messages/total*100,1))+"%") if total else "0%"
    try:
        photos=(await ctx.bot.get_user_profile_photos(user.id,limit=1)).total_count
    except Exception:
        photos="غير متاح"
    try:
        member=await ctx.bot.get_chat_member(chat.id,user.id)
        rank={"creator":"منشئ المجموعة","administrator":"مشرف","member":"عضو","restricted":"مقيد","left":"غادر","kicked":"محظور"}.get(member.status,member.status)
    except Exception:
        rank="غير معروف"
    values={
        "username":"@"+user.username if user.username else "لا يوجد",
        "id":str(user.id),"name":user.full_name,"photos":str(photos),"rank":rank,
        "msgs":str(messages),"formsg":str(total),"rate":rate,"nkat":str(points),
        "cont":"غير متاح عبر Bot API","edit":str(edits),"idgp":str(chat.id),
        "added":str(added),"chat":str(chat.id),
    }
    names="|".join(re.escape(key) for key in values)
    token_pattern=re.compile(r"\{("+names+r")\}|%("+names+r")%|(?<![A-Za-z0-9_])("+names+r")(?![A-Za-z0-9_])")
    rendered=token_pattern.sub(lambda match: values[next(group for group in match.groups() if group)],template)
    return rendered[:3500]


async def private_owner_command(update, ctx, text):
    """Owner-only replacements for legacy private start/contact reply settings."""
    user=update.effective_user; chat=update.effective_chat
    if not user or not chat or chat.type != ChatType.PRIVATE or user.id not in OWNER_IDS:
        return False
    pending=ctx.user_data.get("private_config_pending")
    if pending:
        if text in ("الغاء", "إلغاء", "عودة"):
            ctx.user_data.pop("private_config_pending",None)
            await reply(update,ctx,"تم إلغاء التعيين.")
            return True
        ctx.user_data.pop("private_config_pending",None)
        if not text:
            await reply(update,ctx,"النص فارغ؛ لم يتم حفظ الإعداد.")
            return True
        if pending == "start":
            key="private_start_text"; label="رد الخاص"
        elif pending == "contact":
            key="private_contact_text"; label="التواصل"
        elif pending == "help_main":
            key="private_help_main_text"; label="الأوامر الرئيسية"
        elif pending == "source_symbols":
            key="source_symbols"; label="رموز السورس"
        elif pending.startswith("help_page_") and pending.removeprefix("help_page_").isdigit():
            page_number=pending.removeprefix("help_page_")
            if not 1 <= int(page_number) <= 10:
                await reply(update,ctx,"رقم صفحة الأوامر غير صالح.")
                return True
            key=f"private_help_page_{page_number}"; label=f"صفحة م{page_number}"
        else:
            await reply(update,ctx,"إعداد غير معروف؛ أعد المحاولة من قائمة المطور.")
            return True
        value = clean_source_symbols(text) if pending == "source_symbols" else text[:3500]
        if pending == "source_symbols" and not value:
            await reply(update,ctx,"الرموز فارغة أو تحتوي على محارف غير مسموحة.")
            return True
        set_runtime_setting(key,value)
        await reply(update,ctx,"تم حفظ "+label+".")
        return True

    if text in ("تعيين رموز السورس", "تعين رموز السورس"):
        ctx.user_data["private_config_pending"]="source_symbols"
        await reply(update,ctx,"أرسل الرمز أو العلامة التي تريد إظهارها قبل ردود البوت في المجموعات.")
        return True
    if text == "حذف رموز السورس":
        set_runtime_setting("source_symbols","")
        await reply(update,ctx,"تم حذف رموز السورس.")
        return True
    if text in ("جلب رموز السورس", "رموز السورس"):
        current=runtime_setting("source_symbols","") or "غير محددة"
        await reply(update,ctx,"رموز السورس الحالية: "+current)
        return True

    help_command = parse_help_customization_command(text)
    if help_command:
        action,target=help_command
        if action == "reset":
            with connect() as db:
                db.execute("DELETE FROM bot_runtime_settings WHERE key='private_help_main_text' OR key LIKE 'private_help_page_%'")
            await reply(update,ctx,"تمت استعادة كليشة الأوامر والصفحات إلى النصوص الافتراضية.")
            return True
        pending = "help_main" if target == "main" else "help_page_"+target.split("_",1)[1]
        ctx.user_data["private_config_pending"]=pending
        prompt = "أرسل نص قائمة الأوامر الرئيسية الآن." if target == "main" else f"أرسل نص صفحة م{target.split('_',1)[1]} الآن."
        await reply(update,ctx,prompt+"\nيمكنك الإلغاء بإرسال: عودة")
        return True
    commands={"تعيين رد الخاص":"start","تعيين الستارت":"start","تعيين رد التواصل":"contact"}
    if text in commands:
        ctx.user_data["private_config_pending"]=commands[text]
        await reply(update,ctx,"أرسل نص الكليشة الآن. يمكنك استخدام {name} و{id} و{username}.")
        return True
    if text in ("حذف رد الخاص","حذف الستارت"):
        set_runtime_setting("private_start_text","")
        await reply(update,ctx,"تم حذف كليشة رد الخاص.")
        return True
    if text in ("جلب رد الخاص","عرض رد الخاص"):
        value=runtime_setting("private_start_text","")
        await reply(update,ctx,"كليشة رد الخاص:\n"+(value or "غير معيّنة."))
        return True
    if text in ("تفعيل رد الخاص","تعطيل رد الخاص"):
        set_runtime_setting("private_start_enabled","1" if text=="تفعيل رد الخاص" else "0")
        await reply(update,ctx,"تم "+("تفعيل" if text=="تفعيل رد الخاص" else "تعطيل")+" رد الخاص.")
        return True
    if text == "حذف رد التواصل":
        set_runtime_setting("private_contact_text","")
        await reply(update,ctx,"تم حذف كليشة التواصل.")
        return True
    if text == "جلب رد التواصل":
        value=runtime_setting("private_contact_text","")
        await reply(update,ctx,"كليشة التواصل:\n"+(value or "غير معيّنة."))
        return True
    if text in ("تفعيل التواصل","تعطيل التواصل"):
        set_runtime_setting("private_contact_enabled","1" if text=="تفعيل التواصل" else "0")
        await reply(update,ctx,"تم "+("تفعيل" if text=="تفعيل التواصل" else "تعطيل")+" استقبال رسائل التواصل.")
        return True
    return False


async def private_contact_message(update, ctx):
    """Forward private messages to the configured owner only when contact is enabled."""
    msg=update.effective_message; chat=update.effective_chat; user=update.effective_user
    if not msg or not chat or not user or chat.type != ChatType.PRIVATE or user.id in OWNER_IDS:
        return False
    if runtime_setting("private_contact_enabled","0") != "1":
        return False
    if not DEVELOPER_ID:
        await reply(update,ctx,"خدمة التواصل غير متاحة حالياً.")
        return True
    try:
        await ctx.bot.forward_message(chat_id=DEVELOPER_ID,from_chat_id=chat.id,message_id=msg.message_id)
        template=runtime_setting("private_contact_text","")
        if template:
            template=template.replace("{name}",user.full_name).replace("{id}",str(user.id)).replace("{username}","@"+user.username if user.username else "لا يوجد")
            await reply(update,ctx,template[:3500])
        else:
            await reply(update,ctx,"وصلت رسالتك إلى المطور، شكراً لتواصلك.")
    except Exception:
        log.exception("private contact forwarding failed")
        await reply(update,ctx,"تعذر إرسال رسالتك حالياً. حاول لاحقاً.")
    return True


async def developer_info(update,ctx):
    await reply(update,ctx,
        "مطور ومشرف مشروع هِمايا\n"
        f"يوزر المطور: {DEVELOPER_USERNAME}\n"
        f"قناة المشروع: {DEVELOPER_CHANNEL}\n"
        "للتواصل والدعم راجع الروابط أعلاه."
    )

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def help_cmd(update,ctx):
    custom = runtime_setting("private_help_main_text", "").strip()
    if custom:
        await reply(update,ctx,custom[:3500])
        return
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    lines=["أوامر هِمايا المتاحة في هذه النسخة:","/panel لفتح لوحة الحماية التفاعلية", "/developer لعرض بيانات المطور والقناة الرسمية", "تفعيل / تعطيل", "قفل الكل / فتح الكل"]
    for _,(label,lock,unlock) in LOCKS.items(): lines.append(f"{lock[0]} / {unlock[0]}")
    lines += ["حظر، طرد، كتم، تقييد، الغاء كتم، الغاء حظر (بالرد)","رفع مدير، تنزيل مدير (بالرد)","رفع مالك، تنزيل مالك (بالرد)","تثبيت، الغاء تثبيت، حذف (بالرد)","رفع مميز، تنزيل مميز، رفع مطور، تنزيل مطور، رفع ادمن، تنزيل ادمن، المميزين، الادمنيه","وضع رابط، حذف الرابط، الرابط", "تعيين ترحيب، حذف الترحيب، تفعيل الترحيب، تعطيل الترحيب", "تفعيل الردود، تعطيل الردود", "معرفي، اسمي، يوزري، الوقت، التاريخ، اليوم", "تحذير، مسح التحذيرات (بالرد)","فلتر كلمة، الغاء منع كلمة، قائمة المنع، حذف قائمة المنع","تفعيل الحماية من السبام، تعطيل الحماية من السبام","تفعيل التكرار، تعطيل التكرار","تفعيل الحماية من التكرار، تفعيل الحماية من السبام", "الالعاب، الاسرع، معاني، العكس، ترتيب، المختلف، سمايلات، رياضيات، الاسئلة، امثله، تخمين، المتصدرين", "نقاطي، بيع نقاطي، رسائلي، مسح رسائلي، جوائز النقاط", "اضف رد، حذف رد، الردود", "اهداء نقاط (بالرد)، الجوائز، استبدال جائزة", "عواصم، ألغاز، حيوانات، علوم", "الاعدادات، معلومات المجموعة، ايدي المجموعة، القوانين، وضع قوانين", "قناة الاشتراك، مسح قناة الاشتراك، تفاعلي، صيح للادمنية", "قفل الهاشتاك، قفل الانلاين، قفل الاستطلاعات، قفل المواقع، قفل بصمة الفيديو، قفل الردود، قفل الماركدون، قفل الملصقات المتحركة", "زخرفه <الكلمة>، زخرفة، زخرفلي، فحص البوت، كشف البوت", "وضع ملاحظة (بالرد)، ملاحظتي، حذف ملاحظتي", "بحث، الميسر، الجلالين، شرح بالإنجليزية، بحث صوتي، عودة", "قفل الروابط لمدة 10 دقائق، المؤقتات، الغاء مؤقتات الأقفال", "ضبط حد التحذيرات 3، ضبط مدة الكتم 30"]
    await reply(update,ctx,"\n".join(lines))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
HELP_PAGES = {
    "م1": "أوامر حماية المجموعة\nقفل التفليش / فتح التفليش\nقفل الروابط / فتح الروابط\nقفل الصور / فتح الصور\nقفل الفيديو / فتح الفيديو\nقفل الصوت / فتح الصوت\nقفل الملفات / فتح الملفات\nقفل الملصقات / فتح الملصقات\nقفل التوجيه / فتح التوجيه\nقفل البوتات / فتح البوتات\nقفل الدردشة / فتح الدردشة\nقفل التعديل / فتح التعديل\nقفل الهاشتاك / فتح الهاشتاك\nقفل الكل / فتح الكل",
    "م2": "أوامر المشرفين\nحظر، طرد، كتم، تقييد، الغاء حظر، الغاء كتم (بالرد)\nالمحظورين، مسح المحظورين\nفتح التحقق / قفل التحقق\nتحذير، مسح التحذيرات (بالرد)\nتثبيت، الغاء تثبيت، حذف (بالرد)\nرفع مدير، تنزيل مدير (بالرد)\nالادمنيه، صيح للادمنيه",
    "م3": "أوامر الخدمة\nالاوامر، فحص البوت، معلومات المجموعة، ايدي المجموعة، الاحصائيات\nمعرفي، اسمي، يوزري، صلاحيتي، موقعي، معلوماتي\nصورتي، جهاتي، تعديلاتي، رسائلي، تفاعلي\nالوقت، التاريخ، اليوم، الرابط، القوانين، بوت، شسمك، المطور",
    "م9": "الباحث القرآني\nبحث: ابحث عن آية بكتابة جزء منها\nالميسر: تفسير الآية بالميسر\nالجلالين: تفسير الآية بالجلالين\nشرح بالإنجليزية: معنى الآية بالإنجليزية\nبحث صوتي: اختر القارئ ثم اسم السورة أو رقمها\nعودة: إلغاء البحث والرجوع",
    "م10": "مؤقتات الأقفال\nقفل الروابط لمدة 10 دقائق\nفتح الصور لمدة 5 دقائق\nالمؤقتات: عرض المؤقتات النشطة\nالغاء مؤقتات الأقفال: إلغاء مؤقتات المجموعة",
    "م4": "أوامر الوضع والتعيين\nوضع رابط، حذف الرابط، صنع رابط\nوضع قوانين (ثم أرسل القوانين)\nتعيين ترحيب (ثم أرسل الترحيب)، حذف الترحيب\nتعيين كليشة الايدي، حذف كليشة الايدي\nتعيين اسم البوت، تعيين كليشة مطور\nوضع قناة @ChannelName\nتفعيل اشتراك المجموعة، تعطيل اشتراك المجموعة\nضبط حد التحذيرات 3، ضبط مدة الكتم 30",
    "م5": "أوامر الرفع والتنزيل\nرفع مدير داخلي، تنزيل مدير داخلي (بالرد)\nرفع ادمن، تنزيل ادمن (بالرد)\nرفع مميز، تنزيل مميز (بالرد)\nرفع مطور، تنزيل مطور (بالرد — مالك البوت فقط)\nرفع مالك، تنزيل مالك (بالرد — مالك البوت فقط)\nقوائم: المدراء، الادمنيه، المميزين، المطورين",
    "م6": "أوامر التفعيل والتعطيل\nتفعيل / تعطيل الحماية\nتفعيل الترحيب / تعطيل الترحيب\nتفعيل الردود / تعطيل الردود\nتفعيل الحماية من السبام / تعطيل الحماية من السبام\nتفعيل التكرار / تعطيل التكرار\nتفعيل الالعاب / تعطيل الالعاب\nتفعيل اشتراك المجموعة / تعطيل اشتراك المجموعة",
    "م7": "أوامر حذف القوائم\nحذف قائمة المنع، مسح قائمة المنع\nحذف المدراء، حذف المميزين، حذف المطورين، حذف الادمنيه\nحذف ملاحظتي (بالرد)\nمسح قناة الاشتراك\nمسح رسائلي (عداد رسائلك)",
    "م8": "أوامر مالك البوت والمطور\n/developer معلومات المطور\n/panel لوحة الحماية\nنسخة احتياطية (في الخاص لمالك البوت)\nحظر عام، الغاء عام، قائمة العام\nاضف رد عام، حذف رد عام، الردود العامة\nقائمة المجموعات، قائمة روابط القروبات، مغادرة مجموعة\nتعيين امر الاوامر، تعيين امر م1 إلى م10، استعادة كلايش الاوامر\nإعداد رد الخاص والتواصل من الخاص\nإذاعة المصنع وإدارة المجموعات عبر لوحة المصنع\nملاحظة: أوامر إدارة المصنع تتطلب تشغيل factory.py وإعداد متغيراته.",
}

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def help_page(update, ctx, text):
    page = text.translate(str.maketrans("٠١٢٣٤٥٦٧٨٩", "0123456789"))
    if page not in HELP_PAGES:
        return False
    if page == "م8":
        if update.effective_user.id not in OWNER_IDS:
            await reply(update, ctx, "هذه الصفحة لمالك البوت فقط.")
            return True
    elif not await is_admin(update, ctx):
        await reply(update, ctx, "صفحات الأوامر للمشرفين فقط.")
        return True
    page_number = page[1:]
    custom = runtime_setting(f"private_help_page_{page_number}", "").strip()
    await reply(update, ctx, (custom or HELP_PAGES[page])[:3500])
    return True

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def target(update):
    m=update.effective_message
    return m.reply_to_message.from_user if m and m.reply_to_message else None

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def do_moderation(update,ctx,cmd):
    chat=update.effective_chat; m=update.effective_message; actor=update.effective_user; t=await target(update)
    if not t: await reply(update,ctx,"استخدم الأمر بالرد على رسالة العضو."); return
    if t.is_bot and cmd not in ("حظر", "طرد", "الغاء حظر"):
        await reply(update,ctx,"هذا الإجراء غير متاح على البوتات."); return
    if t.id == actor.id:
        await reply(update,ctx,"لا يمكنك تنفيذ هذا الأمر على نفسك."); return
    try:
        target_member=await ctx.bot.get_chat_member(chat.id,t.id)
        actor_member=await ctx.bot.get_chat_member(chat.id,actor.id)
    except Exception:
        await reply(update,ctx,"تعذر التحقق من رتبة العضو. لم يتم تنفيذ الإجراء حفاظاً على أمان المجموعة."); return
    if target_member.status == "creator":
        await reply(update,ctx,"لا يمكن تنفيذ الأمر على مالك المجموعة."); return
    if target_member.status == "administrator" and actor_member.status != "creator":
        await reply(update,ctx,"لا يمكن تنفيذ الأمر على مشرف أعلى منك."); return
    if t.id in role_ids(chat.id,"owner") and actor.id not in OWNER_IDS:
        await reply(update,ctx,"لا يمكن تنفيذ الإجراء على المالك الداخلي."); return
    # Internal role assignment is deliberately restricted to the configured bot owner,
    # preventing ordinary group admins from granting themselves owner/developer roles.
    protected_roles={"رفع مالك":"owner","تنزيل مالك":"owner","رفع منشئ":"owner","تنزيل منشئ":"owner","رفع المنشئ":"owner","تنزيل المنشئ":"owner","رفع منشىء":"owner","تنزيل منشىء":"owner","رفع مطور":"developer","تنزيل مطور":"developer"}
    if cmd in protected_roles and actor.id not in OWNER_IDS:
        await reply(update,ctx,"تعيين أو إزالة المالك والمطور محصور بمالك البوت."); return
    try:
        if cmd=="حظر":
            await ctx.bot.ban_chat_member(chat.id,t.id)
            with connect() as db: record_ban(db,chat.id,t.id,int(time.time()))
        elif cmd=="طرد":
            await ctx.bot.ban_chat_member(chat.id,t.id); await ctx.bot.unban_chat_member(chat.id,t.id)
        elif cmd in ("الغاء حظر", "الغاء الحظر"):
            await ctx.bot.unban_chat_member(chat.id,t.id)
            with connect() as db: forget_ban(db,chat.id,t.id)
        elif cmd in ("كتم", "تقييد"):
            await ctx.bot.restrict_chat_member(chat.id,t.id,ChatPermissions(can_send_messages=False))
            with connect() as db: db.execute("INSERT INTO restricted_members(chat_id,user_id,until_date) VALUES(?,?,0) ON CONFLICT(chat_id,user_id) DO UPDATE SET until_date=0",(chat.id,t.id))
        elif cmd in ("الغاء كتم", "الغاء تقييد", "الغاء التقييد"):
            await ctx.bot.restrict_chat_member(chat.id,t.id,ChatPermissions(can_send_messages=True,can_send_audios=True,can_send_documents=True,can_send_photos=True,can_send_videos=True,can_send_video_notes=True,can_send_voice_notes=True,can_send_polls=True,can_send_other_messages=True,can_add_web_page_previews=True))
            with connect() as db: db.execute("DELETE FROM restricted_members WHERE chat_id=? AND user_id=?",(chat.id,t.id))
        elif cmd=="رفع مدير": await ctx.bot.promote_chat_member(chat.id,t.id,can_delete_messages=True,can_restrict_members=True,can_invite_users=True,can_pin_messages=True)
        elif cmd=="تنزيل مدير": await ctx.bot.promote_chat_member(chat.id,t.id,can_manage_chat=False,can_delete_messages=False,can_restrict_members=False,can_invite_users=False,can_pin_messages=False,can_promote_members=False,can_change_info=False,can_post_messages=False,can_edit_messages=False)
        elif cmd in ("رفع مالك","تنزيل مالك", "رفع منشئ", "تنزيل منشئ", "رفع المنشئ", "تنزيل المنشئ", "رفع منشىء", "تنزيل منشىء"): role_set(chat.id,t.id,"owner",cmd in ("رفع مالك", "رفع منشئ", "رفع المنشئ", "رفع منشىء"))
        elif cmd in ("رفع مدير داخلي","تنزيل مدير داخلي"): role_set(chat.id,t.id,"manager",cmd=="رفع مدير داخلي")
        elif cmd in ("رفع ادمن","تنزيل ادمن", "رفع الادامن", "رفع الادمن", "تنزيل الادمن"): role_set(chat.id,t.id,"admin",cmd in ("رفع ادمن", "رفع الادامن", "رفع الادمن"))
        elif cmd in ("رفع مطور","تنزيل مطور"): role_set(chat.id,t.id,"developer",cmd=="رفع مطور")
        elif cmd in ("رفع مميز", "تنزيل مميز"): role_set(chat.id,t.id,"vip",cmd=="رفع مميز")
        elif cmd == "تثبيت": await ctx.bot.pin_chat_message(chat.id,m.reply_to_message.message_id)
        elif cmd in ("الغاء تثبيت", "إلغاء تثبيت"): await ctx.bot.unpin_chat_message(chat.id,m.reply_to_message.message_id)
        elif cmd == "حذف": await m.reply_to_message.delete()
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        elif cmd=="تحذير":
            with connect() as db:
                db.execute("INSERT INTO warnings VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET count=count+1",(chat.id,t.id))
                n=db.execute("SELECT count FROM warnings WHERE chat_id=? AND user_id=?",(chat.id,t.id)).fetchone()[0]
            limit=int(settings(chat.id).get("warn_limit",3)); mins=int(settings(chat.id).get("warn_mute_minutes",30))
            if n>=limit:
                await ctx.bot.restrict_chat_member(chat.id,t.id,ChatPermissions(can_send_messages=False),until_date=int(time.time())+mins*60)
                await reply(update,ctx,f"وصل العضو إلى {n} تحذيرات وتم تقييده لمدة {mins} دقيقة."); return
            await reply(update,ctx,f"تم تسجيل تحذير. مجموع التحذيرات: {n}/{limit}"); return
        elif cmd=="مسح التحذيرات":
            with connect() as db: db.execute("DELETE FROM warnings WHERE chat_id=? AND user_id=?",(chat.id,t.id))
        with connect() as db:
            db.execute("INSERT INTO moderation_log(chat_id,actor_id,target_id,action,created_at) VALUES(?,?,?,?,?)",(chat.id,actor.id,t.id,cmd,int(time.time())))
        await reply(update,ctx,"تم تنفيذ الأمر بنجاح.")
    except Exception:
        log.exception("moderation error"); await reply(update,ctx,"تعذر تنفيذ الأمر. تأكد من صلاحيات البوت ورتبته وأن الهدف ليس مشرفاً أعلى منك.")

# ألعاب المجموعة ونظام النقاط
GAME_BANK = {
 "الاسرع": [("أسرع واحد يرسل اسم: أحمد", "احمد"), ("أسرع واحد يرسل اسم: محمد", "محمد"), ("أسرع واحد يرسل كلمة: قناة", "قناة"), ("أسرع واحد يرسل: بوت روكي", "بوت روكي"), ("أسرع واحد يرسل: رمضان", "رمضان"), ("أسرع واحد يرسل: تيم كايدو", "تيم كايدو"), ("أسرع واحد يرسل: العبسي", "العبسي"), ("أسرع واحد يرسل: تلفون", "تلفون"), ("أسرع واحد يرسل: مطبخ", "مطبخ"), ("أسرع واحد يرسل اسم دولة: اليمن", "اليمن"), ("عاصمة العراق؟", "بغداد"), ("نعيش على كوكب؟", "الارض"), ("كم عدد حروف اللغة العربية؟", "28"), ("ما الحيوان المعروف بسفينة الصحراء؟", "الجمل"), ("ما لون السماء الصافية؟", "ازرق")],
 "معاني": [("ما الحيوان المعروف بالوفاء؟", "كلب"), ("ما الحيوان الملقب بملك الغابة؟", "اسد"), ("ما أكبر حيوان بحري؟", "حوت"), ("ما الحشرة التي تجمع العسل؟", "نحلة"), ("ما الجهاز المستخدم للاتصال؟", "هاتف"), ("ما الشيء الذي نقدمه في المناسبات؟", "هدية"), ("ما جمع كتاب؟", "كتب"), ("ما الأداة التي نعرف بها الوقت؟", "ساعة"), ("ما الحيوان الذي يحب الجبن في القصص؟", "فأر"), ("ما الحيوان الذي يقفز ويعيش قرب الماء؟", "ضفدع"), ("ما الطائر الذي ينشط ليلاً؟", "بومة"), ("ما الحيوان الذي يعطينا الحليب؟", "بقرة"), ("ما الطائر الذي يقلد الأصوات؟", "ببغاء"), ("ما عكس كلمة شجاع؟", "جبان"), ("ما معنى مغادرة؟", "رحيل"), ("ما عكس مالح؟", "حلو"), ("ما معنى فطن؟", "ذكي"), ("ما معنى نادر؟", "قليل"), ("ما عكس الكسل؟", "النشاط")],
 "العكس": [("عكس جائع", "شبعان"), ("عكس فارغ", "ممتلئ"), ("عكس سمين", "نحيف"), ("عكس بخيل", "سخي"), ("عكس شجاع", "جبان"), ("عكس الخوف", "الشجاعة"), ("عكس الذهاب", "العودة"), ("عكس الليل", "النهار"), ("عكس مظلم", "منير"), ("عكس طويل", "قصير"), ("عكس سريع", "بطيء"), ("عكس قريب", "بعيد"), ("عكس نظيف", "وسخ"), ("عكس ثقيل", "خفيف"), ("عكس صعب", "سهل")],
 "ترتيب": [("رتب الحروف: ت ب ا ك", "كتاب"), ("رتب الحروف: ر م ق", "قمر"), ("رتب الحروف: س ر د", "درس"), ("رتب الحروف: ب ا ب", "باب"), ("رتب الحروف: ل ي ل", "ليل"), ("رتب الحروف: م و ر", "روم"), ("رتب الحروف: ج ا د ج ه", "دجاجة"), ("رتب الحروف: خ م ب ط", "مطبخ"), ("رتب الحروف: س ر د م ه", "مدرسة")],
 "المختلف": [("حدد المختلف: تفاح، موز، سيارة", "سيارة"), ("حدد المختلف: قط، كلب، كرسي", "كرسي"), ("حدد المختلف: أحمر، أزرق، قلم", "قلم"), ("حدد المختلف: شتاء، صيف، قلم", "قلم"), ("حدد المختلف: بغداد، البصرة، تفاح", "تفاح"), ("حدد المختلف: تفاح، موز، برتقال، سيارة", "سيارة"), ("حدد المختلف: قط، كلب، حصان، كرسي", "كرسي"), ("حدد المختلف: أحمر، أزرق، أخضر، قلم", "قلم"), ("حدد المختلف: شتاء، صيف، ربيع، قلم", "قلم"), ("حدد المختلف: بغداد، البصرة، الموصل، تفاح", "تفاح")],
 "الاسئلة": [("ما أسرع المخلوقات البحرية؟", "سمكة ابو شراع"), ("ما أقوى أنواع الحجارة؟", "الألماس"), ("ما أول عملة إسلامية؟", "الدينار"), ("ما الحيوان الذي ينمو ذراعه بعد قطعه؟", "نجم البحر"), ("من مؤسس علم الجبر؟", "الخوارزمي"), ("ما أقوى الحيوانات ذاكرة؟", "الفيل"), ("كم عدد أيام الأسبوع؟", "7"), ("ما أكبر كوكب في المجموعة الشمسية؟", "المشتري"), ("كم ضلعاً للمثلث؟", "3"), ("كم عدد أشهر السنة؟", "12"), ("ما عاصمة مصر؟", "القاهرة"), ("ما الكوكب الأحمر؟", "المريخ")],
 "رياضيات": [("احسب: 7 + 8", "15"), ("احسب: 9 × 4", "36"), ("احسب: 50 - 17", "33"), ("احسب: 12 × 3", "36"), ("احسب: 81 ÷ 9", "9"), ("احسب: 15 + 17", "32"), ("احسب: 100 - 46", "54"), ("احسب: 8 × 7", "56"), ("احسب: 144 ÷ 12", "12"), ("احسب: 25 × 4", "100"), ("احسب: 99 + 1", "100")],
 "امثله": [("أكمل المثل: الصديق وقت ...", "الضيق"), ("أكمل المثل: من جد وجد ومن زرع ...", "حصد"), ("أكمل المثل: في التأني ...", "السلامة"), ("أكمل المثل: اليد الواحدة لا ...", "تصفق"), ("أكمل المثل: رب أخ لم تلده ...", "امك"), ("أكمل المثل: لكل جواد ...", "كبوة"), ("أكمل المثل: عادت حليمة إلى عادتها ...", "القديمة"), ("أكمل المثل: من طلب العلا ...", "سهر الليالي"), ("أكمل المثل: من حفر حفرة لأخيه ...", "وقع فيها"), ("أكمل المثل: كما تدين ...", "تدان")],
 "تخمين": [("كم عدد أصابع اليد الواحدة؟ خمن الرقم", "5"), ("كم عدد أيام الأسبوع؟ خمن الرقم", "7"), ("كم عدد أشهر السنة؟ خمن الرقم", "12"), ("كم عدد قارات العالم؟", "7"), ("كم عدد ألوان قوس قزح؟", "7"), ("كم عدد أرجل العنكبوت؟", "8"), ("كم عدد حروف كلمة باب؟", "3")],
 "سمايلات": [("أرسل إيموجي قلب", "\u2764\ufe0f"), ("أرسل إيموجي ضحك", "\U0001f602"), ("أرسل إيموجي نار [[3MH:e1f525]]", "\U0001f525"), ("أرسل إيموجي ضحك", "\U0001f602"), ("أرسل إيموجي قلب أزرق", "\U0001f499"), ("أرسل إيموجي نجمة", "\u2b50")],
 "عواصم": [("ما عاصمة الأردن؟", "عمان"), ("ما عاصمة السعودية؟", "الرياض"), ("ما عاصمة سوريا؟", "دمشق"), ("ما عاصمة لبنان؟", "بيروت"), ("ما عاصمة الكويت؟", "الكويت")],
 "ألغاز": [("شيء له أسنان ولا يعض؟", "المشط"), ("يمشي بلا قدمين ويبكي بلا عينين؟", "السحاب"), ("كلما أخذت منه كبر؟", "الحفرة"), ("ما الشيء الذي يكتب ولا يقرأ؟", "القلم"), ("له رقبة بلا رأس؟", "القنينة")],
 "حيوانات": [("ما أسرع حيوان بري؟", "الفهد"), ("ما الحيوان الذي يلقب بملك الغابة؟", "الاسد"), ("ما أكبر حيوان؟", "الحوت"), ("ما الحيوان الذي ينام واقفاً؟", "الحصان")],
 "علوم": [("ما الغاز الذي نتنفسه؟", "الاكسجين"), ("ما مركز المجموعة الشمسية؟", "الشمس"), ("كم عدد حالات المادة الأساسية؟", "3"), ("ما العضو الذي يضخ الدم؟", "القلب")],
}
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
GAME_ALIASES = {"كلمات":"الاسرع", "الاسرع":"الاسرع", "معاني":"معاني", "المعاني":"معاني", "العكس":"العكس", "عكس":"العكس", "ترتيب":"ترتيب", "الترتيب":"ترتيب", "المختلف":"المختلف", "مختلف":"المختلف", "الاسئلة":"الاسئلة", "الاسئله":"الاسئلة", "اسئله":"الاسئلة", "اسئلة":"الاسئلة", "رياضيات":"رياضيات", "الرياضيات":"رياضيات", "سمايلات":"سمايلات", "سمايل":"سمايلات", "امثله":"امثله", "أمثلة":"امثله", "امثلة":"امثله", "الامثال":"امثله", "تخمين":"تخمين", "خمن":"تخمين", "عواصم":"عواصم", "العواصم":"عواصم", "الغاز":"ألغاز", "الغاز":"ألغاز", "ألغاز":"ألغاز", "الغاز":"ألغاز", "حيوانات":"حيوانات", "علوم":"علوم"}

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def game_command(update, ctx, kind):
    chat=update.effective_chat; s=settings(chat.id)
    if not s.get("games",1):
        await reply(update,ctx,"الألعاب معطلة في هذه المجموعة."); return
    q,a=random.choice(GAME_BANK[kind])
    with connect() as db:
        db.execute("INSERT INTO game_rounds(chat_id,kind,answer,question) VALUES(?,?,?,?) ON CONFLICT(chat_id) DO UPDATE SET kind=excluded.kind,answer=excluded.answer,question=excluded.question",(chat.id,kind,a,q))
    await reply(update,ctx,f"[[3MH:e1f3ae]] لعبة {kind}\n[[3MH:e2753]] {q}\n أول إجابة صحيحة تحصل على نقطة!")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def game_answer(update, ctx, text):
    chat=update.effective_chat; user=update.effective_user
    if not settings(chat.id).get("games", 1):
        return False
    with connect() as db:
        row=db.execute("SELECT answer,kind FROM game_rounds WHERE chat_id=?",(chat.id,)).fetchone()
        if not row or not answer_matches(text, row["answer"]): return False
        db.execute("DELETE FROM game_rounds WHERE chat_id=?",(chat.id,))
        db.execute("INSERT INTO points(chat_id,user_id,points) VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET points=points+1",(chat.id,user.id))
        n=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()[0]
    await reply(update,ctx,f" أحسنت {user.first_name}! ربحت نقطة في لعبة {row['kind']}\n مجموع نقاطك: {n}")
    return True

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def game_points(update, ctx):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    with connect() as db:
        rows=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(update.effective_chat.id,update.effective_user.id)).fetchone()
    await reply(update,ctx,f" نقاطك: {rows[0] if rows else 0}")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def leaderboard(update,ctx):
    with connect() as db: rows=db.execute("SELECT user_id,points FROM points WHERE chat_id=? ORDER BY points DESC LIMIT 10",(update.effective_chat.id,)).fetchall()
    if not rows: await reply(update,ctx,"لا توجد نقاط مسجلة بعد."); return
    lines=[" أفضل اللاعبين"]
    for i,r in enumerate(rows,1):
        try:
            member=await ctx.bot.get_chat_member(update.effective_chat.id,r[0]); name=member.user.full_name
        except Exception: name=str(r[0])
        lines.append(f"{i}- {name}: {r[1]} نقطة")
    await reply(update,ctx,"\n".join(lines))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def sell_points(update,ctx):
    chat=update.effective_chat; user=update.effective_user
    with connect() as db:
        row=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        balance=row[0] if row else 0
        if balance>=100: cost,reward=100,1000
        elif balance>=50: cost,reward=50,600
        elif balance>=20: cost,reward=20,200
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        else:
            await reply(update,ctx,f"لا يمكنك بيع نقاطك. تحتاج 20 نقطة على الأقل، رصيدك {balance}."); return
        db.execute("UPDATE points SET points=points-? WHERE chat_id=? AND user_id=?",(cost,chat.id,user.id))
        db.execute("INSERT INTO message_wallet(chat_id,user_id,messages) VALUES(?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET messages=messages+excluded.messages",(chat.id,user.id,reward))
        db.execute("INSERT INTO awards VALUES(?,?,?,?)",(chat.id,user.id,f"استبدال {cost} نقطة بـ {reward} رسالة",int(time.time())))
        total=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()[0]
    await reply(update,ctx,f" تم بيع {cost} نقطة وإضافة {reward} رسالة إلى رصيدك.\nرصيد الرسائل: {total}")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def messages_wallet(update,ctx,clear=False):
    chat=update.effective_chat; user=update.effective_user
    with connect() as db:
        row=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        n=row[0] if row else 0
        if clear: db.execute("DELETE FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id))
    await reply(update,ctx,(f"تم مسح {n} من رصيد رسائلك." if clear else f"[[3MH:e1f4ac]] رصيد رسائلك: {n}"))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def force_sub_ok(update, ctx):
    channels=[ch for ch in (FORCE_CHANNEL,FORCE_CHANNEL_2) if ch]
    if not FORCE_SUB_ENABLED or not channels or not update.effective_user:
        return True
    for channel in channels:
        try:
            member=await ctx.bot.get_chat_member(channel,update.effective_user.id)
            if member.status not in ("member","administrator","creator","owner"):
                return False
        except Exception:
            return False
    return True


async def group_subscription_ok(update, ctx):
    chat, user = update.effective_chat, update.effective_user
    if not chat or not user or chat.type not in (ChatType.GROUP, ChatType.SUPERGROUP):
        return True
    cfg = settings(chat.id)
    channel = (cfg.get("group_subscription_channel") or "").strip()
    if not cfg.get("group_subscription_enabled") or not channel:
        return True
    if await is_admin(update, ctx):
        return True
    try:
        member = await ctx.bot.get_chat_member(channel, user.id)
        return member.status in ("member", "administrator", "creator", "owner")
    except Exception:
        return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def factory_panel(update, ctx):
    u = update.effective_user
    if not u or u.id not in OWNER_IDS:
        await reply(update,ctx, "هذه اللوحة خاصة بمالك المصنع. اضبط DEVELOPER_ID في ملف .env."); return
    with connect() as db:
        chats = db.execute("SELECT COUNT(*) FROM chats").fetchone()[0]
        active = sum(1 for row in db.execute("SELECT settings FROM chats").fetchall() if json.loads(row[0]).get("enabled",1))
        players = db.execute("SELECT COUNT(DISTINCT user_id) FROM points").fetchone()[0]
        total_points = db.execute("SELECT COALESCE(SUM(points),0) FROM points").fetchone()[0]
        awards_count = db.execute("SELECT COUNT(*) FROM awards").fetchone()[0]
        blocked = db.execute("SELECT COUNT(*) FROM factory_blocks").fetchone()[0]
        private_users = db.execute("SELECT COUNT(*) FROM private_users").fetchone()[0]
    await reply(update,ctx, f""" لوحة المصنع
━━━━━━━━━━━━
المجموعات المسجلة: {chats}
المجموعات النشطة تقريباً: {active}
المجموعات المحظورة: {blocked}
مستخدمو الخاص المسجلون: {private_users}
عدد اللاعبين: {players}
مجموع النقاط: {total_points}
الجوائز المسجلة: {awards_count}
قناة الاشتراك: {FORCE_CHANNEL or 'غير مفعلة'}
━━━━━━━━━━━━
أوامر المالك:
قائمة المجموعات
احصائيات المصنع
تعيين قناة الاشتراك @القناة
تعطيل الاشتراك الاجباري
حظر مجموعة -100123456789
الغاء حظر مجموعة -100123456789
تفاصيل مجموعة -100123456789
اذاعة المصنع / اذاعة بالخاص / اذاعة بالمجموعات / توجيه بالخاص / توجيه بالمجموعات ثم أرسل الرسالة التالية.""")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def factory_command(update, ctx, text):
    global FORCE_CHANNEL, FORCE_CHANNEL_2, FORCE_SUB_ENABLED
    u=update.effective_user
    if not u or u.id not in OWNER_IDS:
        if text in ("لوحة المصنع", "لوحة المطور", "احصائيات المصنع", "قائمة المجموعات"):
            await reply(update,ctx,"هذا الأمر خاص بمالك المصنع."); return True
        return False
    pending_slot=ctx.user_data.pop("await_force_channel_slot",None)
    if pending_slot:
        channel=(text or "").strip()
        if not (channel.startswith("@") or channel.startswith("-100")):
            await reply(update,ctx,"معرف القناة غير صحيح. أرسل @ChannelName أو معرف القناة."); return True
        key="FORCE_CHANNEL" if pending_slot==1 else "FORCE_CHANNEL_2"
        if pending_slot==1: FORCE_CHANNEL=channel
        else: FORCE_CHANNEL_2=channel
        envp=Path(".env"); lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
        lines=[ln for ln in lines if not ln.startswith(key+"=")]; lines.append(f"{key}={channel}")
        envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
        await reply(update,ctx,f"تم حفظ قناة الاشتراك: {channel}"); return True
    if text.startswith(("تغيير قناة الاشتراك 1", "تغيير قناة الاشتراك 2")) and text.strip() in ("تغيير قناة الاشتراك 1", "تغيير قناة الاشتراك 2"):
        ctx.user_data["await_force_channel_slot"]=1 if text.strip().endswith("1") else 2
        await reply(update,ctx,"أرسل معرف القناة الآن مثل @ChannelName."); return True
    if text in ("لوحة المصنع", "لوحة المطور", "احصائيات المصنع"):
        await factory_panel(update,ctx); return True
    if text in ("المشتركين", "عدد المشتركين"):
        with connect() as db:
            users = db.execute("SELECT COUNT(*) FROM private_users").fetchone()[0]
            groups = db.execute("SELECT COUNT(*) FROM chats").fetchone()[0]
        await reply(update,ctx,f"إحصائيات هِمايا\nمستخدمو الخاص الذين بدأوا البوت: {users}\nالمجموعات المسجلة: {groups}")
        return True
    if text in ("قائمة روابط القروبات", "قائمة الروابط", "روابط القروبات"):
        with connect() as db:
            rows=db.execute("SELECT c.chat_id,c.settings,COALESCE(s.title,'') AS title FROM chats c LEFT JOIN chat_stats s ON s.chat_id=c.chat_id ORDER BY s.last_seen DESC LIMIT 100").fetchall()
        lines=[]
        for row in rows:
            try: cfg=json.loads(row["settings"] or "{}")
            except (TypeError,ValueError): cfg={}
            link=(cfg.get("link") or "").strip()
            if link:
                lines.append(f"{row['title'] or 'مجموعة بلا اسم'} | {row['chat_id']}\n{link}")
        await reply(update,ctx,"روابط المجموعات المحفوظة:\n"+("\n\n".join(lines[:50]) if lines else "لا توجد روابط محفوظة. اطلب من البوت صنع رابط في المجموعة أولاً.")); return True
    if text in ("قائمة المجموعات", "المجموعات", "الكروبات"):
        with connect() as db: rows=db.execute("SELECT chat_id,title,messages FROM chat_stats ORDER BY last_seen DESC LIMIT 40").fetchall()
        if rows:
            lines=[f"{r['title'] or 'مجموعة بلا اسم'} | {r['chat_id']} | رسائل: {r['messages']}" for r in rows]
        else:
            with connect() as db: ids=db.execute("SELECT chat_id FROM chats ORDER BY chat_id DESC LIMIT 40").fetchall()
            lines=[str(r[0]) for r in ids]
        await reply(update,ctx," آخر المجموعات المسجلة:\n" + ("\n".join(lines) if lines else "لا توجد مجموعات بعد.")); return True
    if text in ("مغادرة مجموعة", "غادر", "بوت غادر") and update.effective_chat and update.effective_chat.type in (ChatType.GROUP, ChatType.SUPERGROUP):
        try:
            await ctx.bot.leave_chat(update.effective_chat.id)
            return True
        except Exception:
            await reply(update,ctx,"تعذر مغادرة المجموعة."); return True
    if text.startswith("تفاصيل مجموعة "):
        try: cid=int(text.split()[-1])
        except ValueError: await reply(update,ctx,"اكتب: تفاصيل مجموعة ثم معرف المجموعة."); return True
        with connect() as db:
            row=db.execute("SELECT title,messages,first_seen,last_seen FROM chat_stats WHERE chat_id=?",(cid,)).fetchone()
            cfg=db.execute("SELECT settings FROM chats WHERE chat_id=?",(cid,)).fetchone()
            blocked=db.execute("SELECT reason FROM factory_blocks WHERE chat_id=?",(cid,)).fetchone()
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        if not row: await reply(update,ctx,"المجموعة غير مسجلة."); return True
        conf=json.loads(cfg[0]) if cfg else {}
        await reply(update,ctx,f"تفاصيل المجموعة\nالاسم: {row['title']}\nالمعرف: {cid}\nالرسائل المسجلة: {row['messages']}\nالحماية: {'مفعلة' if conf.get('enabled',1) else 'معطلة'}\nالحظر من المصنع: {blocked['reason'] if blocked else 'لا'}")
        return True
    if text.startswith(("تغيير قناة الاشتراك 1", "تغيير قناة الاشتراك 2")):
        slot=1 if text.startswith("تغيير قناة الاشتراك 1") else 2
        prefix="تغيير قناة الاشتراك "+str(slot)
        channel=text[len(prefix):].strip()
        if channel.startswith("@") or channel.startswith("-100"):
            key="FORCE_CHANNEL" if slot==1 else "FORCE_CHANNEL_2"
            if slot==1: FORCE_CHANNEL=channel
            else: FORCE_CHANNEL_2=channel
            envp=Path(".env"); lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
            lines=[ln for ln in lines if not ln.startswith(key+"=")]; lines.append(f"{key}={channel}")
            envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
            await reply(update,ctx,f"تم حفظ قناة الاشتراك: {channel}"); return True
        ctx.user_data["await_force_channel_slot"]=slot
        await reply(update,ctx,"أرسل معرف القناة الآن مثل @ChannelName."); return True
    if text.startswith(("حذف الاشتراك الاجباري 1", "حذف الاشتراك الاجباري 2")):
        if text.startswith("حذف الاشتراك الاجباري 1"): FORCE_CHANNEL=""; key="FORCE_CHANNEL"
        else: FORCE_CHANNEL_2=""; key="FORCE_CHANNEL_2"
        if not FORCE_CHANNEL and not FORCE_CHANNEL_2: FORCE_SUB_ENABLED=False
        envp=Path(".env"); lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
        lines=[ln for ln in lines if not ln.startswith((key+"=", "FORCE_SUB_ENABLED="))]
        lines.append("FORCE_SUB_ENABLED="+("1" if FORCE_SUB_ENABLED else "0"))
        envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
        await reply(update,ctx,"تم حذف القناة المحددة من الاشتراك الإجباري."); return True
    if text.startswith("معلومات الاشتراك"):
        await reply(update,ctx,f"حالة الاشتراك الإجباري: {'مفعل' if FORCE_SUB_ENABLED else 'معطل'}\nالقناة الأولى: {FORCE_CHANNEL or 'غير محددة'}\nالقناة الثانية: {FORCE_CHANNEL_2 or 'غير محددة'}")
        return True
    if text.startswith("تعيين قناة الاشتراك "):
        channel=text.split(maxsplit=3)[-1].strip()
        if not channel.startswith("@") and not channel.startswith("-"):
            await reply(update,ctx,"أرسل معرف القناة مثل @MyChannel."); return True
        FORCE_CHANNEL=channel; FORCE_SUB_ENABLED=True
        envp=Path(".env")
        lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
        lines=[ln for ln in lines if not ln.startswith(("FORCE_CHANNEL=", "FORCE_SUB_ENABLED="))]
        lines.extend([f"FORCE_CHANNEL={channel}", "FORCE_SUB_ENABLED=1"])
        envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
        await reply(update,ctx,f"تم ضبط قناة الاشتراك وتفعيلها: {channel}"); return True
    if text == "تفعيل الاشتراك الاجباري":
        if not (FORCE_CHANNEL or FORCE_CHANNEL_2):
            await reply(update,ctx,"حدد قناة اشتراك واحدة على الأقل أولاً."); return True
        FORCE_SUB_ENABLED=True
    if text == "تعطيل الاشتراك الاجباري":
        FORCE_SUB_ENABLED=False
    if text in ("تفعيل الاشتراك الاجباري", "تعطيل الاشتراك الاجباري"):
        envp=Path(".env")
        lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
        lines=[ln for ln in lines if not ln.startswith("FORCE_SUB_ENABLED=")]
        lines.append("FORCE_SUB_ENABLED="+("1" if FORCE_SUB_ENABLED else "0"))
        envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
        await reply(update,ctx,"تم "+("تفعيل" if FORCE_SUB_ENABLED else "تعطيل")+" الاشتراك الإجباري العام."); return True
    if text.startswith("حظر مجموعة ") or text.startswith("الغاء حظر مجموعة "):
        parts=text.split(); action="حظر" if parts[0]=="حظر" else "الغاء حظر"
        try: cid=int(parts[-1])
        except ValueError: await reply(update,ctx,"صيغة الأمر: حظر مجموعة -100123456789"); return True
        with connect() as db:
            # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
            if action=="حظر": db.execute("INSERT OR REPLACE INTO factory_blocks(chat_id,reason) VALUES(?,?)",(cid,"حظر من لوحة المصنع"))
            else: db.execute("DELETE FROM factory_blocks WHERE chat_id=?",(cid,))
            db.execute("INSERT INTO factory_events(actor_id,action,target,created_at) VALUES(?,?,?,?)",(u.id,action,str(cid),int(time.time())))
        await reply(update,ctx,f"تم {action} المجموعة {cid}."); return True
    if text in ("تفعيل التنبيه", "تعطيل التنبيه"):
        enabled=text=="تفعيل التنبيه"
        envp=Path(".env")
        lines=envp.read_text(encoding="utf-8").splitlines() if envp.exists() else []
        lines=[ln for ln in lines if not ln.startswith("NEW_USER_NOTIFICATIONS=")]
        lines.append("NEW_USER_NOTIFICATIONS="+("1" if enabled else "0"))
        envp.write_text("\n".join(lines)+"\n",encoding="utf-8")
        os.environ["NEW_USER_NOTIFICATIONS"]="1" if enabled else "0"
        await reply(update,ctx,"تم "+("تفعيل" if enabled else "تعطيل")+" إشعار المستخدمين الجدد."); return True
    broadcast_commands={
        "اذاعة المصنع": ("groups", "copy"), "اذاعة بالمجموعات": ("groups", "copy"), "اذاعه بالمجموعات": ("groups", "copy"),
        "اذاعة بالخاص": ("private", "copy"), "اذاعه بالخاص": ("private", "copy"),
        "توجيه بالمجموعات": ("groups", "forward"), "توجية بالمجموعات": ("groups", "forward"),
        "توجيه بالخاص": ("private", "forward"), "توجية بالخاص": ("private", "forward"),
    }
    if text in broadcast_commands:
        ctx.user_data["factory_broadcast_mode"] = broadcast_commands[text]
        await reply(update,ctx,"أرسل الرسالة أو الوسائط الآن لإرسالها إلى "+("المجموعات المسجلة" if broadcast_commands[text][0]=="groups" else "مستخدمي الخاص الذين بدأوا البوت")+".")
        return True
    return False

async def global_custom_command(update,ctx,text):
    """Safe Python replacement for the legacy PHP include-based code editor."""
    user=update.effective_user; chat=update.effective_chat
    if not user or not chat: return False
    is_owner=user.id in OWNER_IDS
    if is_owner and text in ("تعيين أمر مخصص", "إضافة أمر مخصص", "اضف رد عام", "أضف رد عام"):
        ctx.user_data["await_global_command_trigger"]=True
        await reply(update,ctx,"أرسل نص الأمر الذي تريد إضافته. سيعمل في المجموعات المسجلة."); return True
    if is_owner and ctx.user_data.get("await_global_command_trigger"):
        trigger=(text or "").strip()[:80]
        if not trigger:
            await reply(update,ctx,"الأمر لا يمكن أن يكون فارغاً."); return True
        ctx.user_data.pop("await_global_command_trigger",None)
        ctx.user_data["global_command_trigger"]=trigger
        ctx.user_data["await_global_command_response"]=True
        await reply(update,ctx,"أرسل نص الرد الذي سيظهر عند استخدام هذا الأمر."); return True
    if is_owner and ctx.user_data.get("await_global_command_response"):
        trigger=ctx.user_data.pop("global_command_trigger","")
        ctx.user_data.pop("await_global_command_response",None)
        if not trigger or not text:
            await reply(update,ctx,"لم يتم الحفظ. أعد أمر تعيين أمر مخصص."); return True
        with connect() as db:
            db.execute("INSERT INTO global_custom_commands(trigger,response,created_at) VALUES(?,?,?) ON CONFLICT(trigger) DO UPDATE SET response=excluded.response,created_at=excluded.created_at",(trigger,text[:3500],int(time.time())))
        await reply(update,ctx,f"تم حفظ الأمر المخصص: {trigger}"); return True
    if is_owner and text in ("حذف أمر مخصص", "مسح أمر مخصص", "حذف رد عام", "مسح رد عام"):
        ctx.user_data["await_global_command_delete"]=True
        await reply(update,ctx,"أرسل نص الأمر الذي تريد حذفه."); return True
    if is_owner and ctx.user_data.get("await_global_command_delete"):
        ctx.user_data.pop("await_global_command_delete",None)
        with connect() as db: db.execute("DELETE FROM global_custom_commands WHERE trigger=?",(text,))
        await reply(update,ctx,"تم حذف الأمر المخصص إن كان موجوداً."); return True
    if is_owner and text in ("الأوامر المخصصة", "الاوامر المخصصة", "الردود العامة", "قائمة الردود العامة"):
        with connect() as db: rows=db.execute("SELECT trigger FROM global_custom_commands ORDER BY trigger").fetchall()
        await reply(update,ctx,"الأوامر المخصصة:\n"+("\n".join("- "+r[0] for r in rows) if rows else "لا توجد أوامر مخصصة.")); return True
    if is_owner and text in ("مسح جميع الأوامر المخصصة", "حذف جميع الردود العامة"):
        with connect() as db: db.execute("DELETE FROM global_custom_commands")
        await reply(update,ctx,"تم حذف جميع الأوامر المخصصة."); return True
    if chat.type in (ChatType.GROUP,ChatType.SUPERGROUP) and text:
        with connect() as db: row=db.execute("SELECT response FROM global_custom_commands WHERE trigger=?",(text,)).fetchone()
        if row:
            await reply(update,ctx,row[0]); return True
    return False


async def global_ban_command(update, ctx, text):
    """Developer-only global ban list applied to all groups registered in this bot DB."""
    user=update.effective_user; msg=update.effective_message
    if text in ("المحظورين عام", "قائمة الحظر العام", "قائمه العام"):
        if not user or user.id not in OWNER_IDS:
            await reply(update,ctx,"هذا الأمر خاص بمالك البوت."); return True
        with connect() as db: rows=db.execute("SELECT user_id,created_at FROM global_bans ORDER BY created_at DESC LIMIT 100").fetchall()
        await reply(update,ctx,"قائمة الحظر العام:\n"+("\n".join(f"- {r['user_id']}" for r in rows) if rows else "القائمة فارغة.")); return True
    action=None; raw_id=None
    if text.startswith("حظر عام "):
        action="ban"; raw_id=text.split(maxsplit=2)[2].strip()
    elif text.startswith("الغاء الحظر العام "):
        action="unban"; raw_id=text[len("الغاء الحظر العام "):].strip()
    elif text.startswith("إلغاء الحظر العام "):
        action="unban"; raw_id=text[len("إلغاء الحظر العام "):].strip()
    elif text.startswith("الغاء العام "):
        action="unban"; raw_id=text[len("الغاء العام "):].strip()
    elif text in ("حظر عام", "الغاء العام", "الغاء الحظر العام") and msg and msg.reply_to_message:
        action="ban" if text=="حظر عام" else "unban"
        raw_id=str(msg.reply_to_message.from_user.id)
    if not action:
        return False
    if not user or user.id not in OWNER_IDS:
        await reply(update,ctx,"الحظر العام محصور بمالك البوت."); return True
    try: target_id=int(raw_id)
    except (TypeError,ValueError):
        await reply(update,ctx,"اكتب معرف العضو بالأرقام أو استخدم الأمر بالرد عليه."); return True
    if target_id <= 0:
        await reply(update,ctx,"معرف العضو غير صالح."); return True
    with connect() as db: chat_ids=[r[0] for r in db.execute("SELECT chat_id FROM chats").fetchall()]
    succeeded=0; failed=0
    for cid in chat_ids:
        try:
            if action=="ban": await ctx.bot.ban_chat_member(cid,target_id)
            else: await ctx.bot.unban_chat_member(cid,target_id,only_if_banned=True)
            succeeded+=1
        except Exception:
            failed+=1
    with connect() as db:
        if action=="ban": db.execute("INSERT OR REPLACE INTO global_bans(user_id,actor_id,created_at) VALUES(?,?,?)",(target_id,user.id,int(time.time())))
        else: db.execute("DELETE FROM global_bans WHERE user_id=?",(target_id,))
    await reply(update,ctx,f"تم {'إضافة' if action=='ban' else 'إزالة'} العضو {target_id} من قائمة الحظر العام.\nنجح الإجراء في {succeeded} مجموعة، وتعذر في {failed} مجموعة.")
    return True


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def factory_broadcast_text(update,ctx,text):
    mode=ctx.user_data.get("factory_broadcast_mode")
    if not mode and ctx.user_data.get("factory_broadcast"):
        mode=("groups","copy")
    if not mode: return False
    u=update.effective_user; msg=update.effective_message
    if not u or u.id not in OWNER_IDS: return False
    ctx.user_data.pop("factory_broadcast_mode",None)
    ctx.user_data.pop("factory_broadcast",None)
    audience, delivery=mode
    with connect() as db:
        if audience=="groups": ids=[r[0] for r in db.execute("SELECT chat_id FROM chats")]
        else: ids=[r[0] for r in db.execute("SELECT user_id FROM private_users")]
    sent=0; failed=0
    for target_id in ids:
        try:
            if delivery=="forward":
                await ctx.bot.forward_message(chat_id=target_id,from_chat_id=msg.chat_id,message_id=msg.message_id)
            else:
                await ctx.bot.copy_message(chat_id=target_id,from_chat_id=msg.chat_id,message_id=msg.message_id)
            sent+=1
        except Exception as exc:
            failed+=1
            log.warning("Broadcast failed for %s: %s",target_id,exc)
        await asyncio.sleep(0.04)
    await reply(update,ctx,f"انتهت الإذاعة. نجح الإرسال: {sent}، تعذر: {failed}.")
    return True

async def custom_reply_command(update, ctx, text):
    chat=update.effective_chat; m=update.effective_message
    if text == "اضف رد":
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        ctx.user_data["await_custom_trigger"] = chat.id
        await reply(update,ctx,"أرسل كلمة الرد الجديدة."); return True
    if ctx.user_data.get("await_custom_trigger") == chat.id:
        if not await is_admin(update,ctx): return True
        trigger=(text or "").strip()[:80]
        if not trigger:
            await reply(update,ctx,"أرسل كلمة نصية صالحة للرد."); return True
        ctx.user_data["custom_trigger"] = trigger
        ctx.user_data.pop("await_custom_trigger",None)
        ctx.user_data["await_custom_response"] = chat.id
        await reply(update,ctx,"أرسل نص الرد أو أرسل صورة أو فيديو أو صوت أو ملصق أو جهة اتصال.")
        return True
    if ctx.user_data.get("await_custom_response") == chat.id:
        if not await is_admin(update,ctx): return True
        trigger=ctx.user_data.pop("custom_trigger", "")
        ctx.user_data.pop("await_custom_response",None)
        media_type, media_payload = custom_reply_media_payload(m)
        if trigger and media_type:
            with connect() as db:
                db.execute("DELETE FROM custom_replies WHERE chat_id=? AND trigger=?",(chat.id,trigger))
                db.execute("INSERT INTO custom_reply_media VALUES(?,?,?,?) ON CONFLICT(chat_id,trigger) DO UPDATE SET media_type=excluded.media_type,payload=excluded.payload",(chat.id,trigger,media_type,json.dumps(media_payload,ensure_ascii=False)))
            await reply(update,ctx,"تم حفظ الرد الوسائطي بنجاح.")
        elif trigger and text:
            with connect() as db:
                db.execute("DELETE FROM custom_reply_media WHERE chat_id=? AND trigger=?",(chat.id,trigger))
                db.execute("INSERT INTO custom_replies VALUES(?,?,?) ON CONFLICT(chat_id,trigger) DO UPDATE SET response=excluded.response",(chat.id,trigger,text[:3500]))
            await reply(update,ctx,"تم حفظ الرد النصي بنجاح.")
        else:
            await reply(update,ctx,"نوع الرسالة غير مدعوم. أعد أمر اضف رد.")
        return True
    if text in ("حذف رد", "مسح رد"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        ctx.user_data["await_delete_reply"] = chat.id
        await reply(update,ctx,"أرسل كلمة الرد المراد حذفه."); return True
    if ctx.user_data.get("await_delete_reply") == chat.id:
        if not await is_admin(update,ctx): return True
        ctx.user_data.pop("await_delete_reply",None)
        with connect() as db:
            db.execute("DELETE FROM custom_replies WHERE chat_id=? AND trigger=?",(chat.id,text))
            db.execute("DELETE FROM custom_reply_media WHERE chat_id=? AND trigger=?",(chat.id,text))
        await reply(update,ctx,"تم حذف الرد إن كان موجوداً."); return True
    if text in ("حذف الردود", "مسح الردود"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        with connect() as db:
            db.execute("DELETE FROM custom_replies WHERE chat_id=?",(chat.id,))
            db.execute("DELETE FROM custom_reply_media WHERE chat_id=?",(chat.id,))
        await reply(update,ctx,"تم حذف جميع الردود المخصصة."); return True
    if text == "الردود":
        with connect() as db:
            rows=db.execute("SELECT trigger,'نصي' AS kind FROM custom_replies WHERE chat_id=? UNION ALL SELECT trigger,'وسائطي' AS kind FROM custom_reply_media WHERE chat_id=? ORDER BY trigger",(chat.id,chat.id)).fetchall()
        await reply(update,ctx,"الردود المحفوظة:\n" + ("\n".join(f"- {r['trigger']} ({r['kind']})" for r in rows) if rows else "لا توجد ردود.")); return True
    if text in ("تفعيل الردود", "تعطيل الردود"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        cfg=settings(chat.id); cfg["custom_replies_enabled"]=int(text=="تفعيل الردود"); save(chat.id,cfg)
        await reply(update,ctx,"تم "+("تفعيل" if cfg["custom_replies_enabled"] else "تعطيل")+" الردود المخصصة."); return True
    if not text or not settings(chat.id).get("custom_replies_enabled",1):
        return False
    with connect() as db:
        row=db.execute("SELECT response FROM custom_replies WHERE chat_id=? AND trigger=?",(chat.id,text)).fetchone()
        media=db.execute("SELECT media_type,payload FROM custom_reply_media WHERE chat_id IN (?,0) AND trigger=? ORDER BY CASE WHEN chat_id=? THEN 0 ELSE 1 END LIMIT 1",(chat.id,text,chat.id)).fetchone()
    if row:
        await reply(update,ctx,row[0]); return True
    if media:
        try:
            await send_custom_media_reply(ctx,chat.id,media[0],media[1])
        except Exception:
            log.exception("custom media reply failed")
            await reply(update,ctx,"تعذر إرسال الرد الوسائطي المحفوظ.")
        return True
    return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def award_points(update, ctx, amount):
    target_user=await target(update); chat=update.effective_chat
    if not target_user:
        await reply(update,ctx,"استخدم الأمر بالرد على العضو."); return
    if amount <= 0 or amount > 10000:
        await reply(update,ctx,"عدد النقاط غير صالح."); return
    with connect() as db:
        db.execute("INSERT INTO points VALUES(?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET points=points+excluded.points",(chat.id,target_user.id,amount))
        db.execute("INSERT INTO awards VALUES(?,?,?,?)",(chat.id,target_user.id,f"{amount} نقطة",int(time.time())))
    await reply(update,ctx,f"تم إهداء {amount} نقطة إلى {target_user.full_name}.")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def rewards_command(update, ctx, text):
    chat=update.effective_chat; user=update.effective_user
    if text in ("الجوائز", "قائمة الجوائز", "جوائز النقاط", "جوائز الالعاب"):
        await reply(update,ctx," الجوائز المتاحة\n20 نقطة: 200 رسالة\n50 نقطة: 600 رسالة\n100 نقطة: 1000 رسالة\nويمكنك أيضاً استبدال 10 أو 25 أو 50 نقطة بالألقاب عبر: استبدال جائزة 10 أو 25 أو 50."); return True
    if text in ("الجوائز القديمة", "قائمة الجوائز القديمة"):
        await reply(update,ctx," الجوائز المتاحة\n10 نقاط: لقب مشارك مميز\n25 نقطة: لقب نجم المجموعة\n50 نقطة: لقب أسطورة المجموعة\nللاستبدال اكتب: استبدال جائزة ثم اختر العدد (10 أو 25 أو 50).")
        return True
    if text.startswith("استبدال جائزة"):
        parts=text.split()
        try: cost=int(parts[-1])
        except Exception: cost=0
        rewards={10:"مشارك مميز",25:"نجم المجموعة",50:"أسطورة المجموعة"}
        if cost not in rewards:
            await reply(update,ctx,"اختر 10 أو 25 أو 50 نقطة."); return True
        with connect() as db:
            row=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
            balance=row[0] if row else 0
            if balance < cost:
                await reply(update,ctx,f"نقاطك غير كافية. رصيدك {balance} نقطة."); return True
            db.execute("UPDATE points SET points=points-? WHERE chat_id=? AND user_id=?",(cost,chat.id,user.id))
            db.execute("INSERT INTO awards VALUES(?,?,?,?)",(chat.id,user.id,rewards[cost],int(time.time())))
        await reply(update,ctx,f"[[3MH:e1f389]] تم استبدال {cost} نقطة وحصلت على جائزة: {rewards[cost]}.")
        return True
    return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def filter_commands(update, ctx, text):
    chat=update.effective_chat
    if text.startswith(("فلتر ", "امنع ")):
        if not await is_admin(update,ctx): return True
        word=text.split(maxsplit=1)[1].strip().casefold()
        if not word or len(word)>80: await reply(update,ctx,"اكتب كلمة صحيحة بعد الأمر."); return True
        with connect() as db: db.execute("INSERT OR IGNORE INTO word_filters VALUES(?,?)",(chat.id,word))
        await reply(update,ctx,f"تم منع الكلمة: {word}"); return True
    if text.startswith(("الغاء منع ", "إلغاء منع ")):
        if not await is_admin(update,ctx): return True
        word=text.split(maxsplit=1)[1].strip().casefold()
        with connect() as db: db.execute("DELETE FROM word_filters WHERE chat_id=? AND word=?",(chat.id,word))
        await reply(update,ctx,"تم رفع المنع إن كانت الكلمة موجودة."); return True
    if text in ("قائمة المنع","قائمه المنع", "الممنوعات"):
        with connect() as db: rows=db.execute("SELECT word FROM word_filters WHERE chat_id=? ORDER BY word",(chat.id,)).fetchall()
        await reply(update,ctx,"قائمة الكلمات الممنوعة:\n"+("\n".join("- "+r[0] for r in rows) if rows else "فارغة.")); return True
    if text in ("حذف قائمة المنع","حذف قائمه المنع","مسح قائمة المنع", "مسح الممنوعات", "مسح قائمه المنع"):
        if not await is_admin(update,ctx): return True
        with connect() as db: db.execute("DELETE FROM word_filters WHERE chat_id=?",(chat.id,))
        await reply(update,ctx,"تم حذف قائمة المنع."); return True
    return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def group_admin_command(update,ctx,text):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    msg=update.effective_message
    chat=update.effective_chat
    user=update.effective_user
    if text in ("المحظورين", "المحضورين", "قائمة المحظورين"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"قائمة المحظورين للمشرفين فقط.")
            return True
        with connect() as db:
            ids=list_bans(db,chat.id)
        if not ids:
            await reply(update,ctx,"لا توجد حالات حظر مسجلة بواسطة البوت في هذه المجموعة.")
        else:
            body="\n".join(str(uid) for uid in ids[:100])
            suffix=f"\nويوجد {len(ids)-100} حالة أخرى." if len(ids)>100 else ""
            await reply(update,ctx,"المحظورون الذين سجل البوت حظرهم:\n"+body+suffix)
        return True
    if text in ("مسح المحظورين", "حذف المحظورين"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"مسح المحظورين للمشرفين فقط.")
            return True
        with connect() as db:
            ids=list_bans(db,chat.id)
        if not ids:
            await reply(update,ctx,"لا توجد حالات حظر مسجلة بواسطة البوت.")
            return True
        cleared=failed=0
        for uid in ids:
            try:
                await ctx.bot.unban_chat_member(chat.id,uid)
                with connect() as db: forget_ban(db,chat.id,uid)
                cleared += 1
            except Exception:
                failed += 1
                log.exception("Could not clear tracked ban for %s in %s",uid,chat.id)
        await reply(update,ctx,f"تم رفع الحظر عن {cleared} عضو. تعذر رفع الحظر عن {failed} عضو.")
        return True
    if text in ("فتح التحقق", "قفل التحقق"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"إعداد التحقق للمشرفين فقط.")
            return True
        enabled = text == "فتح التحقق"
        cfg=settings(chat.id); cfg["verification_enabled"]=int(enabled); save(chat.id,cfg)
        released=0; failed=0
        if not enabled:
            with connect() as db:
                pending=db.execute("SELECT user_id,permissions_json FROM verification_requests WHERE chat_id=?",(chat.id,)).fetchall()
            for row in pending:
                try:
                    permissions=json.loads(row["permissions_json"] or "{}")
                    await ctx.bot.restrict_chat_member(chat.id,row["user_id"],ChatPermissions(**permissions))
                    with connect() as db: db.execute("DELETE FROM verification_requests WHERE chat_id=? AND user_id=?",(chat.id,row["user_id"]))
                    released += 1
                except Exception:
                    failed += 1
                    log.exception("Could not release pending verification user %s",row["user_id"])
        await reply(update,ctx,"تم "+("فتح التحقق للأعضاء الجدد." if enabled else f"قفل التحقق. تم فك تقييد {released} عضو، وتعذر فك {failed}."))
        return True
    if text in ("قفل التفليش", "فتح التفليش", "تفعيل الحماية", "تعطيل الحماية"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"تفعيل أو تعطيل حماية التفليش للمشرفين فقط.")
            return True
        enabled = text in ("قفل التفليش", "تفعيل الحماية")
        cfg = apply_flash_protection(settings(chat.id), enabled)
        save(chat.id,cfg)
        await reply(update,ctx,"تم "+("تفعيل" if enabled else "تعطيل")+" حماية التفليش وحزمة الأقفال المرتبطة بها.")
        return True
    if text in ("تعيين اسم البوت", "تعيين اسم للبوت", "وضع اسم للبوت"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        ctx.user_data["await_bot_alias"] = chat.id
        await reply(update,ctx,"أرسل الاسم الذي تريد أن يجيب به البوت داخل هذه المجموعة.")
        return True
    if ctx.user_data.get("await_bot_alias") == chat.id:
        if not await is_admin(update,ctx):
            ctx.user_data.pop("await_bot_alias",None)
            await reply(update,ctx,"أُلغي التعيين لأن صلاحية المشرف غير متوفرة."); return True
        alias=(text or "").strip()
        if not alias or len(alias)>64:
            await reply(update,ctx,"الاسم يجب أن يكون بين حرف واحد و64 حرفاً."); return True
        cfg=settings(chat.id); cfg["bot_alias"]=alias; save(chat.id,cfg)
        ctx.user_data.pop("await_bot_alias",None)
        await reply(update,ctx,"تم حفظ اسم البوت لهذه المجموعة."); return True
    if text in ("تعيين كليشة مطور", "تعيين كليشة المطور"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        ctx.user_data["await_developer_caption"] = chat.id
        await reply(update,ctx,"أرسل النص الذي تريد عرضه عند طلب المطور.")
        return True
    if ctx.user_data.get("await_developer_caption") == chat.id:
        if not await is_admin(update,ctx):
            ctx.user_data.pop("await_developer_caption",None)
            await reply(update,ctx,"أُلغي التعيين لأن صلاحية المشرف غير متوفرة."); return True
        caption=(text or "").strip()
        if not caption or len(caption)>1500:
            await reply(update,ctx,"النص فارغ أو أطول من 1500 حرف."); return True
        cfg=settings(chat.id); cfg["developer_caption"]=caption; save(chat.id,cfg)
        ctx.user_data.pop("await_developer_caption",None)
        await reply(update,ctx,"تم حفظ كليشة المطور."); return True
    if text in ("تعيين كليشة الايدي", "تعيين الايدي"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        ctx.user_data["await_id_template"] = chat.id
        await reply(update,ctx,"أرسل نص كليشة الايدي الآن. المتغيرات المدعومة: username وid وname وphotos وrank وmsgs وformsg وrate وnkat وcont وedit وidgp، ويمكن كتابتها بين أقواس مثل {name}.")
        return True
    if ctx.user_data.get("await_id_template") == chat.id:
        if not await is_admin(update,ctx):
            ctx.user_data.pop("await_id_template",None)
            await reply(update,ctx,"أُلغي التعيين لأن صلاحية المشرف غير متوفرة."); return True
        if not text or len(text) > 1000:
            await reply(update,ctx,"الكليشة فارغة أو طويلة. أرسل نصاً لا يتجاوز 1000 حرف."); return True
        cfg=settings(chat.id); cfg["id_template"]=text; save(chat.id,cfg)
        ctx.user_data.pop("await_id_template",None)
        await reply(update,ctx,"تم حفظ كليشة الايدي."); return True
    if text in ("حذف كليشة الايدي", "حذف الايدي"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        cfg=settings(chat.id); cfg.pop("id_template",None); save(chat.id,cfg)
        await reply(update,ctx,"تمت إعادة كليشة الايدي إلى النص الافتراضي."); return True
    if text in ("الاحصائيات", "احصائيات", "مجموع الرسائل", "رسائل الكل", "عدد الرسائل"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"إحصائيات المجموعة للمشرفين فقط."); return True
        with connect() as db:
            total=db.execute("SELECT COALESCE(SUM(messages),0) FROM message_wallet WHERE chat_id=?",(chat.id,)).fetchone()[0]
            members=db.execute("SELECT COUNT(*) FROM message_wallet WHERE chat_id=? AND messages>0",(chat.id,)).fetchone()[0]
            stats=db.execute("SELECT messages,first_seen,last_seen FROM chat_stats WHERE chat_id=?",(chat.id,)).fetchone()
            warnings=db.execute("SELECT COALESCE(SUM(count),0) FROM warnings WHERE chat_id=?",(chat.id,)).fetchone()[0]
        try: member_count=await ctx.bot.get_chat_member_count(chat.id)
        except Exception: member_count="غير متاح"
        await reply(update,ctx,f"إحصائيات المجموعة\nالأعضاء: {member_count}\nالأعضاء الذين لديهم رسائل مسجلة: {members}\nمجموع الرسائل المسجلة: {total}\nالرسائل منذ بدء التسجيل: {stats['messages'] if stats else 0}\nالتحذيرات المسجلة: {warnings}")
        return True
    if text.startswith(("وضع قناة ", "اضف قناة ", "ضع قناة ")):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        channel=text.split(maxsplit=2)[-1].strip()
        if not (channel.startswith("@") or channel.startswith("-100")):
            await reply(update,ctx,"اكتب معرف القناة مثل: وضع قناة @ChannelName"); return True
        cfg=settings(chat.id); cfg["group_subscription_channel"]=channel; save(chat.id,cfg)
        await reply(update,ctx,f"تم حفظ قناة اشتراك المجموعة: {channel}\nتأكد من إضافة البوت مشرفاً في القناة.")
        return True
    if text in ("تفعيل اشتراك المجموعه", "تفعيل اشتراك المجموعة", "تعطيل اشتراك المجموعه", "تعطيل اشتراك المجموعة"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        cfg=settings(chat.id)
        enable=text.startswith("تفعيل")
        if enable and not cfg.get("group_subscription_channel"):
            await reply(update,ctx,"حدد قناة الاشتراك أولاً بالأمر: وضع قناة @ChannelName"); return True
        cfg["group_subscription_enabled"]=int(enable); save(chat.id,cfg)
        await reply(update,ctx,"تم "+("تفعيل" if enable else "تعطيل")+" الاشتراك الإجباري للمجموعة.")
        return True
    if text in ("قفل الايدي", "فتح الايدي") and await is_admin(update,ctx):
        cfg=settings(chat.id); cfg["id_enabled"]=int(text=="فتح الايدي"); save(chat.id,cfg)
        await reply(update,ctx,"تم تحديث إعداد الايدي."); return True
    if text in ("تعطيل الرابط", "تعطيل جلب الرابط", "تفعيل الرابط", "تفعيل جلب الرابط"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        cfg=settings(chat.id); cfg["getlink_enabled"]=int(text.startswith("تفعيل")); save(chat.id,cfg)
        await reply(update,ctx,"تم "+("تفعيل" if cfg["getlink_enabled"] else "تعطيل")+" عرض رابط المجموعة.")
        return True
    # Legacy PHP rank commands were announcement-only (they did not grant Telegram rights).
    # Preserve that behavior as a playful title announcement, never as real admin promotion.
    legacy_titles={
        "ترقية ملك":"ملك المجموعة", "رفع ملك":"ملك المجموعة",
        "ترقية رئيس":"رئيس المجموعة", "رفع رئيس":"رئيس المجموعة",
        "ترقية وزير":"وزير المجموعة", "رفع وزير":"وزير المجموعة",
        "ترقية شرطي":"شرطي مناوب", "رفع شرطي":"شرطي مناوب",
        "رفع مساعد":"مساعد المجموعة", "ترقية مساعد":"مساعد المجموعة",
        "رفع امير":"أمير المجموعة", "رفع اميره":"أميرة المجموعة",
        "رفع مؤدبه":"لقب مؤدب", "رفع مزه":"لقب مميز",
        "رفع مقوت":"لقب مقوت", "رفع مقوتي":"لقب مقوت", "ترقية مقوت":"لقب مقوت", "رفع مخزن":"لقب مخزن",
        "رفع مجنون":"لقب مجنون", "رفع مجنونه":"لقب مجنونة",
        "رفع بقره":"لقب البقرة", "رفع بقرة":"لقب البقرة", "رفع حمار":"لقب الحمار", "رفع جحش":"لقب الجحش",
        "رفع كلب":"لقب الكلب", "رفع مطي":"لقب المطي", "رفع بغل":"لقب البغل", "رفع فرخ":"لقب الفرخ",
        "رفع قرد":"لقب القرد", "رفع حصان":"لقب الحصان", "رفع زواحف":"لقب الزواحف",
        "رفع زوج":"لقب زوج", "رفع زوجه":"لقب زوجة", "رفع زوجة":"لقب زوجة",
    }
    if text in legacy_titles:
        target_message=update.effective_message.reply_to_message
        if not target_message:
            await reply(update,ctx,"استخدم الأمر بالرد على العضو المطلوب.")
            return True
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط.")
            return True
        target_user=target_message.from_user
        await reply(update,ctx,f"تم منح {target_user.full_name} لقب: {legacy_titles[text]}.")
        return True
    if text in ("بوت", "شسمك", "ايش اسمك", "مسمك"):
        await reply(update,ctx,settings(chat.id).get("bot_alias") or BOT_DISPLAY_NAME)
        return True
    if text in ("السورس", "سورس", "المطور", "قناة المطور", "معلومات البوت", "معلومات السورس", "/developer", "/info"):
        caption=settings(chat.id).get("developer_caption")
        if caption:
            await reply(update,ctx,caption)
        else:
            try:
                live_bot = await ctx.bot.get_me()
                live_username = live_bot.username or BOT_USERNAME
            except Exception:
                live_username = BOT_USERNAME
            profile = public_bot_profile(LEGACY_CONFIG, live_username)
            bot_user = profile["username"] or "غير متاح"
            await reply(update,ctx,
                f"{profile['name']} - بوت الحماية\\n"
                f"معرف البوت: {bot_user}\\n"
                f"المطور: {profile['developer_name']} {profile['developer_username']}\\n"
                f"القناة: {profile['developer_channel']}")
        return True
    if text in ("معرفي", "اسمي", "اسميي", "يوزري", "لقبي"):
        if text == "معرفي": value=f"معرفك: {user.id}"
        elif text in ("اسمي", "اسميي", "لقبي"): value=f"اسمك: {user.full_name}"
        else: value=f"يوزرك: @{user.username}" if user.username else "ما عندك يوزر تيليجرام."
        await reply(update,ctx,value); return True
    if text in ("معلوماتي", "معلوماتي الشخصية"):
        target_user=user
        try: member=await ctx.bot.get_chat_member(chat.id,user.id); status=member.status
        except Exception: status="عضو"
        with connect() as db:
            msgs=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
            added=db.execute("SELECT added FROM member_added_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
            edits=db.execute("SELECT edits FROM member_edit_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
            points=db.execute("SELECT points FROM points WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        try: photos=await ctx.bot.get_user_profile_photos(user.id,limit=1); photo_count=photos.total_count
        except Exception: photos=None; photo_count=0
        caption=(f"معلوماتك في المجموعة\nالاسم: {user.full_name}\nالمعرف: {user.id}\nالمستخدم: @{user.username or 'لا يوجد'}\nالرتبة: {status}\nالرسائل: {msgs[0] if msgs else 0}\nالأعضاء الذين أضفتهم: {added[0] if added else 0}\nتعديلاتي: {edits[0] if edits else 0}\nالنقاط: {points[0] if points else 0}\nصور الحساب: {photo_count}")
        try:
            if photos and photos.photos: await ctx.bot.send_photo(chat.id,photos.photos[0][-1].file_id,caption=caption,reply_to_message_id=msg.message_id)
            else: await reply(update,ctx,caption)
        except Exception: await reply(update,ctx,caption)
        return True
    if text in ("جهاتي", "جهاتيي", "اضافاتي"):
        with connect() as db: row=db.execute("SELECT added FROM member_added_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        await reply(update,ctx,f"عدد الأعضاء الذين أضفتهم إلى المجموعة: {row[0] if row else 0}")
        return True
    if text == "تعديلاتي":
        with connect() as db: row=db.execute("SELECT edits FROM member_edit_stats WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
        await reply(update,ctx,f"عدد تعديلاتك المسجلة: {row[0] if row else 0}")
        return True
    if text.startswith("صورتي"):
        parts=text.split(); index=1
        if len(parts)>1:
            try: index=int(parts[1])
            except ValueError: index=0
        if index<1:
            await reply(update,ctx,"اكتب: صورتي أو صورتي 2 لاختيار صورة برقمها."); return True
        try:
            photos=await ctx.bot.get_user_profile_photos(user.id,offset=index-1,limit=1)
            if not photos.photos:
                await reply(update,ctx,"لا توجد صورة بهذا الرقم في حسابك.")
            else:
                await ctx.bot.send_photo(chat.id,photos.photos[0][-1].file_id,caption=f"صورتك رقم {index} من أصل {photos.total_count}",reply_to_message_id=msg.message_id)
        except Exception: await reply(update,ctx,"تعذر جلب صورتك الشخصية حالياً.")
        return True
    if text == "موقعي":
        try: member=await ctx.bot.get_chat_member(chat.id,user.id); status=member.status
        except Exception: status="عضو"
        rank={"creator":"المنشئ الأساسي","administrator":"مشرف","member":"عضو","restricted":"مقيد","left":"غادر","kicked":"محظور"}.get(status,status)
        await reply(update,ctx,f"موقعك في المجموعة: {rank}")
        return True
    if text in ("الوقت", "التاريخ", "اليوم"):
        now=datetime.now().astimezone()
        value={"الوقت":now.strftime("%H:%M:%S"),"التاريخ":now.strftime("%Y-%m-%d"),"اليوم":now.strftime("%A")}[text]
        await reply(update,ctx,value); return True
    if text in ("ايدي","الايدي","ايديي","id"):
        u=update.effective_user
        if not settings(chat.id).get("id_enabled",1): await reply(update,ctx,"ميزة الايدي معطلة في هذه المجموعة."); return True
        template=settings(chat.id).get("id_template")
        if template:
            value=await render_legacy_id_template(template,update,ctx)
            await reply(update,ctx,value)
        else:
            await reply(update,ctx,f"اسمك: {u.full_name}\nمعرفك: {u.id}\nمعرف المجموعة: {chat.id}")
        return True
    if text in ("ايديه", "ايدي العضو", "معرفه") and update.effective_message.reply_to_message:
        target_user=update.effective_message.reply_to_message.from_user
        await reply(update,ctx,f"اسم العضو: {target_user.full_name}\nمعرف العضو: {target_user.id}\nالمستخدم: @{target_user.username or 'لا يوجد'}")
        return True
    if text in ("فحص البوت","كشف البوت","صلاحية البوت","صلاحيه البوت","فحص"):
        try:
            me=await ctx.bot.get_chat_member(chat.id,ctx.bot.id)
            checks=(
                ("حذف الرسائل", "can_delete_messages"),
                ("حظر وتقييد الأعضاء", "can_restrict_members"),
                ("دعوة الأعضاء", "can_invite_users"),
                ("تثبيت الرسائل", "can_pin_messages"),
                ("تغيير معلومات المجموعة", "can_change_info"),
                ("رفع المشرفين", "can_promote_members"),
                ("إدارة المحادثات الصوتية", "can_manage_video_chats"),
                ("إدارة المواضيع", "can_manage_topics"),
            )
            lines=[f"{label}: {'نعم' if getattr(me,field,False) else 'لا'}" for label,field in checks]
            await reply(update,ctx,"فحص صلاحيات هِمايا\nالحالة: "+str(me.status)+"\n"+"\n".join(lines))
        except Exception: await reply(update,ctx,"تعذر فحص الصلاحيات؛ تأكد أن البوت داخل المجموعة.")
        return True
    if text in ("زخرفه", "زخرفة", "زخرفلي", "زغرفه", "زغرفة"):
        ctx.user_data["await_decoration"] = chat.id
        await reply(update,ctx,"أرسل الكلمة أو الاسم الذي تريد زخرفته.")
        return True
    if text.startswith(("زخرفه ", "زخرفة ", "زخرفلي ", "زغرفه ", "زغرفة ")):
        value=text.split(" ",1)[1].strip()
        styles=decorate_text(value)
        if not styles: await reply(update,ctx,"أرسل نصاً صالحاً للزخرفة.")
        else: await reply(update,ctx,"نتائج الزخرفة (اختر وانسخ):\n"+"\n".join(f"{i}. {item}" for i,item in enumerate(styles,1)))
        return True
    if ctx.user_data.get("await_decoration") == chat.id:
        ctx.user_data.pop("await_decoration",None)
        styles=decorate_text(text)
        if not styles: await reply(update,ctx,"لم يصلني نص صالح للزخرفة.")
        else: await reply(update,ctx,"نتائج الزخرفة (اختر وانسخ):\n"+"\n".join(f"{i}. {item}" for i,item in enumerate(styles,1)))
        return True
    if text in ("الادمنيه","المشرفين","قائمة المشرفين"):
        try:
            admins=await ctx.bot.get_chat_administrators(chat.id)
            lines=[f"- {a.user.full_name} ({a.status})" for a in admins]
            await reply(update,ctx,"مشرفو المجموعة:\n"+"\n".join(lines[:50]))
        except Exception: await reply(update,ctx,"تعذر جلب قائمة المشرفين.")
        return True
    if text == "البوتات":
        try:
            admins=await ctx.bot.get_chat_administrators(chat.id)
            bots=[a.user for a in admins if a.user.is_bot and a.user.id != ctx.bot.id]
            lines=[f"- {b.full_name} (@{b.username or 'بدون معرف'}) — {b.id}" for b in bots]
            await reply(update,ctx,"البوتات الإدارية في المجموعة:\n"+("\n".join(lines) if lines else "لا توجد بوتات إدارية أخرى."))
        except Exception:
            await reply(update,ctx,"تعذر جلب قائمة البوتات الإدارية.")
        return True
    if text in ("المقيدين", "المكتومين"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        with connect() as db: rows=db.execute("SELECT user_id,until_date FROM restricted_members WHERE chat_id=? ORDER BY user_id",(chat.id,)).fetchall()
        if not rows:
            await reply(update,ctx,"لا توجد قائمة مقيدين محفوظة."); return True
        lines=[f"- {r['user_id']}"+(f" — ينتهي: {datetime.fromtimestamp(r['until_date']).astimezone().strftime('%Y-%m-%d %H:%M')}" if r['until_date'] else " — تقييد دائم") for r in rows[:50]]
        await reply(update,ctx,"قائمة المقيدين المحفوظة:\n"+"\n".join(lines)); return True
    if text in ("حذف المقيدين", "حذف المكتومين", "مسح المقيدين", "مسح المكتومين"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        with connect() as db: ids=[r[0] for r in db.execute("SELECT user_id FROM restricted_members WHERE chat_id=?",(chat.id,)).fetchall()]
        restored=0
        for uid in ids:
            try:
                await ctx.bot.restrict_chat_member(chat.id,uid,ChatPermissions(can_send_messages=True,can_send_audios=True,can_send_documents=True,can_send_photos=True,can_send_videos=True,can_send_video_notes=True,can_send_voice_notes=True,can_send_polls=True,can_send_other_messages=True,can_add_web_page_previews=True))
                restored+=1
            except Exception: log.exception("bulk unrestrict failed for %s",uid)
        with connect() as db: db.execute("DELETE FROM restricted_members WHERE chat_id=?",(chat.id,))
        await reply(update,ctx,f"تم رفع التقييد عن {restored} عضو من القائمة المحفوظة."); return True
    if text in ("تفاعلي", "نسبة تفاعلي", "نسبه تفاعلي", "مشاركاتي"):
        with connect() as db:
            row=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()
            total=db.execute("SELECT COALESCE(SUM(messages),0) FROM message_wallet WHERE chat_id=?",(chat.id,)).fetchone()[0]
        mine=int(row[0]) if row else 0
        percent=(mine*100/total) if total else 0
        await reply(update,ctx,f"رسائلك المسجلة: {mine}\nمجموع رسائل الأعضاء المسجلة: {total}\nنسبة مشاركتك: {percent:.1f}%")
        return True
    if text in ("اسم المجموعة", "اسم المجموعه"):
        await reply(update,ctx,chat.title or "هذه محادثة خاصة.")
        return True
    if text in ("قناة الاشتراك", "قناة الاشتراك الاجباري", "الاشتراك الاجباري", "جلب قناة الاشتراك"):
        cfg=settings(chat.id)
        channel=cfg.get("group_subscription_channel") or "لم يتم تعيين قناة اشتراك لهذه المجموعة."
        enabled="مفعل" if cfg.get("group_subscription_enabled") else "معطل"
        await reply(update,ctx,f"قناة الاشتراك: {channel}\nحالة الاشتراك الإجباري: {enabled}")
        return True
    if text in ("مسح قناة الاشتراك", "حذف قناة الاشتراك", "حذف الاشتراك الاجباري"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        cfg=settings(chat.id); cfg["group_subscription_channel"]=""; cfg["group_subscription_enabled"]=0; save(chat.id,cfg)
        await reply(update,ctx,"تم حذف قناة الاشتراك وتعطيل الاشتراك الإجباري لهذه المجموعة.")
        return True
    if text in ("صيح للادمنيه", "صيح للادمنية", "تاك للادمنيه", "تاك للادمنية", "صيح للادمنين"):
        try:
            admins=await ctx.bot.get_chat_administrators(chat.id)
            mentions=[]
            for item in admins:
                member=item.user
                if member.is_bot: continue
                # Telegram Bot API mention links are HTML entities; this Rich helper escapes text,
                # لذلك نستخدم اليوزر العلني إن وجد، وإلا نعرض الاسم والمعرف بأمان.
                label=f"@{member.username}" if member.username else f"{member.full_name} ({member.id})"
                mentions.append(label)
            if not mentions:
                await reply(update,ctx,"لم أجد مشرفين يمكن الإشارة إليهم.")
            else:
                await send_rich(ctx.bot,chat.id,"تنبيه للمشرفين: "+"، ".join(mentions[:30]),reply_to_message_id=update.effective_message.message_id)
        except Exception:
            await reply(update,ctx,"تعذر جلب قائمة المشرفين.")
        return True
    role_lists={"المميزين":"vip","قائمة المميزين":"vip","قائمه المميزين":"vip","المدراء الداخليين":"manager","المدراء":"manager","قائمه المدراء":"manager","المطورين":"developer","قائمه المطورين":"developer","الادمن الداخليين":"admin","الادمنية":"admin","الملاك":"owner","المنشئ":"owner"}
    if text in role_lists:
        role=role_lists[text]; ids=role_ids(chat.id,role)
        await reply(update,ctx,f"قائمة {text}:\n"+("\n".join(map(str,ids)) if ids else "القائمة فارغة.")); return True
    mass_clear={"حذف المدراء":"manager","مسح المدراء":"manager","حذف المميزين":"vip","مسح المميزين":"vip","حذف المطورين":"developer","مسح المطورين":"developer","حذف الادمنيه":"admin","مسح الادمنيه":"admin","مسح الادامن":"admin"}
    if text in mass_clear:
        if not await is_admin(update,ctx): await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return True
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        with connect() as db: db.execute("DELETE FROM roles WHERE chat_id=? AND role=?",(chat.id,mass_clear[text]))
        await reply(update,ctx,"تم مسح القائمة المطلوبة."); return True
    if text in ("قواعد المجموعة","القوانين"):
        with connect() as db: row=db.execute("SELECT rules FROM group_settings WHERE chat_id=?",(chat.id,)).fetchone()
        await reply(update,ctx,(row[0] if row and row[0] else "لم يتم تعيين قوانين.")); return True
    if text in ("معلومات المجموعة", "معلومات المجموعه", "معلومات المجموعة "):
        try:
            count=await ctx.bot.get_chat_member_count(chat.id)
        except Exception: count="غير متاح"
        await reply(update,ctx, f"معلومات المجموعة\nالاسم: {chat.title or 'خاص'}\nالمعرف: {chat.id}\nعدد الأعضاء: {count}\nنوع المحادثة: {chat.type}")
        return True
    if text in ("ايدي المجموعة", "ايدي المجموعه", "معرف المجموعة"):
        await reply(update,ctx, f"معرف المجموعة: {chat.id}")
        return True
    if text in ("الاعدادات", "الإعدادات", "اعدادات الحماية"):
        cfg=settings(chat.id)
        lines=["[[3MH:e2699-fe0f]] إعدادات الحماية", f"الحماية العامة: {'مفعلة' if cfg.get('enabled',1) else 'معطلة'}", f"الألعاب: {'مفعلة' if cfg.get('games',1) else 'معطلة'}", f"منع السبام: {'مفعل' if cfg.get('anti_flood') else 'معطل'}", f"منع التكرار: {'مفعل' if cfg.get('anti_repeat') else 'معطل'}", f"حد التحذيرات: {cfg.get('warn_limit',3)}", f"مدة الكتم: {cfg.get('warn_mute_minutes',30)} دقيقة", "", "الأقفال:"]
        for key,(label,_,_) in LOCKS.items(): lines.append(f"{label}: {'مقفل' if cfg.get('locks',{}).get(key) else 'مفتوح'}")
        await reply(update,ctx,"\n".join(lines)); return True
    if text in ("صلاحيتي","رتبتي","الرتبه","رتبتي؟"):
        u=update.effective_user
        try: member=await ctx.bot.get_chat_member(chat.id,u.id); status=member.status
        except Exception: status="عضو"
        labels={"creator":"منشئ المجموعة","administrator":"مشرف","member":"عضو","restricted":"مقيد","left":"غادر","kicked":"محظور"}
        internal=[]
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        for role,label in (("owner","مالك داخلي"),("manager","مدير داخلي"),("developer","مطور"),("admin","ادمن"),("vip","مميز")):
            if u.id in role_ids(chat.id,role): internal.append(label)
        await reply(update,ctx,"صلاحيتك: "+labels.get(status,status)+("\n"+"، ".join(internal) if internal else "")); return True
    if text in ("كشف", "رتبته", "الرتبه", "رتبته؟") and update.effective_message.reply_to_message:
        t=update.effective_message.reply_to_message.from_user
        try:
            target_member=await ctx.bot.get_chat_member(chat.id,t.id)
            status=target_member.status
        except Exception:
            status="غير معروف"
        labels={"creator":"مالك المجموعة","administrator":"مشرف","member":"عضو","restricted":"مقيد","left":"غادر","kicked":"محظور"}
        internal=[]
        for role,label in (("owner","مالك داخلي"),("manager","مدير داخلي"),("developer","مطور"),("admin","ادمن"),("vip","مميز")):
            if t.id in role_ids(chat.id,role): internal.append(label)
        with connect() as db:
            msg_count=db.execute("SELECT messages FROM message_wallet WHERE chat_id=? AND user_id=?",(chat.id,t.id)).fetchone()
            add_count=db.execute("SELECT added FROM member_added_stats WHERE chat_id=? AND user_id=?",(chat.id,t.id)).fetchone()
            edit_count=db.execute("SELECT edits FROM member_edit_stats WHERE chat_id=? AND user_id=?",(chat.id,t.id)).fetchone()
        await reply(update,ctx,f"الاسم: {t.full_name}\nالمعرف: {t.id}\nالمستخدم: @{t.username or 'لا يوجد'}\nالرتبة: {labels.get(status,status)}\nالصلاحيات الداخلية: {'، '.join(internal) if internal else 'لا توجد'}\nالرسائل المسجلة: {msg_count[0] if msg_count else 0}\nالأعضاء الذين أضافهم: {add_count[0] if add_count else 0}\nتعديلاته المسجلة: {edit_count[0] if edit_count else 0}\nبوت: {'نعم' if t.is_bot else 'لا'}")
        return True
    if text in ("كشف", "رتبته", "الرتبه", "رتبته؟"):
        await reply(update,ctx,"استخدم الأمر بالرد على رسالة العضو.")
        return True
    if text=="وضع قوانين" and await is_admin(update,ctx):
        ctx.user_data["await_rules"]=chat.id; await reply(update,ctx,"أرسل قوانين المجموعة الآن."); return True
    if ctx.user_data.get("await_rules")==chat.id and await is_admin(update,ctx):
        with connect() as db: db.execute("INSERT INTO group_settings(chat_id,rules) VALUES(?,?) ON CONFLICT(chat_id) DO UPDATE SET rules=excluded.rules",(chat.id,text))
        ctx.user_data.pop("await_rules",None); await reply(update,ctx,"تم حفظ قوانين المجموعة."); return True
    return False

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def anti_spam(update,ctx,msg,s,text):
    chat=update.effective_chat; user=update.effective_user; now=int(time.time())
    if (s.get("anti_flood") or s.get("anti_repeat")) and text:
        with connect() as db:
            db.execute("DELETE FROM message_history WHERE chat_id=? AND created_at<?",(chat.id,now-60))
            db.execute("INSERT INTO message_history VALUES(?,?,?,?)",(chat.id,user.id,text[:500],now))
            rows=db.execute("SELECT COUNT(*) FROM message_history WHERE chat_id=? AND user_id=? AND created_at>=?",(chat.id,user.id,now-int(s.get("flood_window",8)))).fetchone()[0]
            repeats=db.execute("SELECT COUNT(*) FROM message_history WHERE chat_id=? AND user_id=? AND body=? AND created_at>=?",(chat.id,user.id,text[:500],now-60)).fetchone()[0]
        if s.get("anti_flood") and rows>int(s.get("flood_max",5)):
            try: await msg.delete()
            except Exception: pass
            # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
            try: await ctx.bot.restrict_chat_member(chat.id,user.id,ChatPermissions(can_send_messages=False),until_date=now+60)
            except Exception: pass
            return True
        if s.get("anti_repeat") and repeats>=3:
            try: await msg.delete()
            except Exception: pass
            return True
    return False

# 3MH TECHNOLOGIES | المؤقتات الدائمة للأقفال
async def timed_lock_command(update, ctx, text):
    chat=update.effective_chat
    message=update.effective_message
    if not chat or not message or chat.type not in (ChatType.GROUP, ChatType.SUPERGROUP):
        return False
    if text == "المؤقتات":
        if not await is_admin(update,ctx):
            await reply(update,ctx,"عرض المؤقتات للمشرفين فقط."); return True
        with connect() as db:
            rows=db.execute("SELECT lock_key,due_at FROM scheduled_lock_changes WHERE chat_id=? ORDER BY due_at",(chat.id,)).fetchall()
        if not rows:
            await reply(update,ctx,"لا توجد أقفال مؤقتة مفعلة حالياً."); return True
        lines=["المؤقتات النشطة:"]
        for row in rows:
            label=LOCKS.get(row["lock_key"],(row["lock_key"],))[0]
            remaining=max(0,int(row["due_at"])-int(time.time()))
            minutes=max(1,(remaining+59)//60)
            lines.append(f"• {label}: يتبقى {minutes} دقيقة")
        await reply(update,ctx,"\n".join(lines)); return True
    if text == "الغاء مؤقتات الأقفال":
        if not await is_admin(update,ctx):
            await reply(update,ctx,"إلغاء المؤقتات للمشرفين فقط."); return True
        with connect() as db:
            cur=db.execute("DELETE FROM scheduled_lock_changes WHERE chat_id=?",(chat.id,))
        await reply(update,ctx,f"تم إلغاء {cur.rowcount} مؤقت من المجموعة."); return True
    labels={key:value[0] for key,value in LOCKS.items()}
    parsed=parse_timed_lock_command(text,labels)
    if not parsed:
        if text.startswith(("قفل ","فتح ")) and " لمدة " in text:
            await reply(update,ctx,"صيغة المؤقت: قفل الروابط لمدة 10 دقائق. المدة من 10 ثوانٍ إلى 7 أيام.")
            return True
        return False
    if not await is_admin(update,ctx):
        await reply(update,ctx,"المؤقتات للمشرفين فقط."); return True
    new_value,key,seconds=parsed
    cfg=settings(chat.id)
    cfg.setdefault("locks",{})
    old_value=int(bool(cfg["locks"].get(key,0)))
    cfg["locks"][key]=new_value
    save(chat.id,cfg)
    due=int(time.time())+seconds
    with connect() as db:
        db.execute(
            "INSERT INTO scheduled_lock_changes(chat_id,lock_key,restore_value,due_at,requested_by) VALUES(?,?,?,?,?) "
            "ON CONFLICT(chat_id,lock_key) DO UPDATE SET due_at=excluded.due_at,requested_by=excluded.requested_by",
            (chat.id,key,old_value,due,update.effective_user.id if update.effective_user else 0),
        )
    minutes=max(1,(seconds+59)//60)
    await reply(update,ctx,f"تم {'قفل' if new_value else 'فتح'} {labels[key]} مؤقتاً. سيعود إلى حالته السابقة بعد {minutes} دقيقة.")
    return True


async def scheduled_lock_worker(application):
    """Restore expired locks after their due time, including after bot restarts."""
    while True:
        try:
            now=int(time.time())
            with connect() as db:
                rows=due_lock_rows(db,now)
            for row in rows:
                chat_id=int(row["chat_id"]); key=str(row["lock_key"])
                if key not in LOCKS:
                    with connect() as db:
                        db.execute("DELETE FROM scheduled_lock_changes WHERE chat_id=? AND lock_key=?",(chat_id,key))
                    continue
                cfg=settings(chat_id)
                cfg.setdefault("locks",{})[key]=int(row["restore_value"])
                save(chat_id,cfg)
                with connect() as db:
                    db.execute("DELETE FROM scheduled_lock_changes WHERE chat_id=? AND lock_key=? AND due_at<=?",(chat_id,key,now))
                try:
                    label=LOCKS[key][0]
                    await application.bot.send_message(chat_id,f"انتهى مؤقت {label} وعاد إلى حالته السابقة.")
                except Exception:
                    log.exception("could not announce scheduled lock restoration for chat %s",chat_id)
        except asyncio.CancelledError:
            raise
        except Exception:
            log.exception("scheduled lock worker failed")
        await asyncio.sleep(10)


async def post_init(application):
    application.create_task(scheduled_lock_worker(application), name="himaia-scheduled-locks")


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def handle(update:Update,ctx:ContextTypes.DEFAULT_TYPE):
    msg,chat,user=update.effective_message,update.effective_chat,update.effective_user
    if not msg or not chat or not user: return
    text=(msg.text or msg.caption or "").strip()
    text=adapt_legacy_text(text)
    if text.startswith("__legacy_setname__ "):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"تغيير اسم المجموعة للمشرفين فقط."); return
        new_title=text.split(" ",1)[1].strip()[:128]
        try:
            await ctx.bot.set_chat_title(chat.id,new_title)
            await reply(update,ctx,"تم تغيير اسم المجموعة بنجاح.")
        except Exception:
            await reply(update,ctx,"تعذر تغيير الاسم؛ تأكد من صلاحية تغيير معلومات المجموعة.")
        return
    if await private_owner_command(update,ctx,text): return
    if chat.type==ChatType.PRIVATE and user.id not in OWNER_IDS:
        if not await force_sub_ok(update,ctx):
            required_channels=", ".join(ch for ch in (FORCE_CHANNEL,FORCE_CHANNEL_2) if ch)
            await reply(update,ctx,f"اشترك أولاً في قنوات الاشتراك المطلوبة: {required_channels} ثم أعد المحاولة.")
            return
        if await private_contact_message(update,ctx): return
        return
    s=settings(chat.id)
    if not await force_sub_ok(update,ctx):
        await reply(update,ctx, f"لاستخدام البوت اشترك أولاً في {FORCE_CHANNEL} ثم أرسل /start.")
        return
    if not await group_subscription_ok(update,ctx):
        channel=settings(chat.id).get("group_subscription_channel", "")
        markup=None
        if channel.startswith("@"):
            markup=InlineKeyboardMarkup([[InlineKeyboardButton("الاشتراك بالقناة", url="https://t.me/"+channel[1:])]])
        await send_rich(ctx.bot, chat.id, f"لاستخدام البوت، اشترك أولاً في قناة المجموعة: {channel}", reply_to_message_id=msg.message_id, reply_markup=markup)
        return
    # أوامر الترجمة القديمة تعمل بعد التحقق من صلاحيات الوصول والاشتراك.
    if msg.reply_to_message and resolve_language(text):
        await translate_replied_message(update, ctx, text)
        return
    if await handle_quran_message(update, ctx, text):
        return
    if await timed_lock_command(update,ctx,text):
        return
    if await factory_broadcast_text(update,ctx,text): return
    if await factory_command(update,ctx,text): return
    if await global_ban_command(update,ctx,text): return
    if await global_custom_command(update,ctx,text): return
    if text in ("نسخة احتياطية","نسخه احتياطيه"):
        await backup_command(update,ctx); return
    with connect() as db:
        is_blocked=db.execute("SELECT 1 FROM factory_blocks WHERE chat_id=?",(chat.id,)).fetchone() is not None
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    if is_blocked:
        await reply(update,ctx,"هذه المجموعة موقوفة من إدارة المصنع."); return
    if await rewards_command(update,ctx,text): return
    if text.startswith("اهداء نقاط"):
        if not await is_admin(update,ctx): return
        parts=text.split()
        try: amount=int(parts[-1])
        except Exception: amount=1
        await award_points(update,ctx,amount); return
    if await custom_reply_command(update,ctx,text): return
    if await filter_commands(update,ctx,text): return
    # سجل المجموعة ومعلومات المالك
    with connect() as db:
        db.execute("INSERT INTO chat_stats(chat_id,title,first_seen,last_seen,messages) VALUES(?,?,?,?,?) ON CONFLICT(chat_id) DO UPDATE SET title=excluded.title,last_seen=excluded.last_seen,messages=messages+excluded.messages",(chat.id,chat.title or "",int(time.time()),int(time.time()),0 if getattr(msg,"edit_date",None) else 1))
    # عداد رسائل المستخدمين الذي تعتمد عليه أوامر "رسائلي" و"تفاعلي".
    # نسجل الرسائل النصية والوسائط الواردة مرة واحدة لكل تحديث.
    with connect() as db:
        if not getattr(msg, "edit_date", None):
            db.execute("INSERT INTO message_wallet(chat_id,user_id,messages) VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET messages=messages+1",(chat.id,user.id))
        else:
            db.execute("INSERT INTO member_edit_stats(chat_id,user_id,edits) VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET edits=edits+1",(chat.id,user.id))
    if text.startswith("ضبط حد التحذيرات ") and await is_admin(update,ctx):
        try: value=int(text.split()[-1])
        except ValueError: value=0
        if not 1 <= value <= 10: await reply(update,ctx,"الحد يجب أن يكون من 1 إلى 10.")
        else: s["warn_limit"]=value; save(chat.id,s); await reply(update,ctx,f"تم ضبط حد التحذيرات إلى {value}.")
        return
    if text.startswith("ضبط مدة الكتم ") and await is_admin(update,ctx):
        try: value=int(text.split()[-1])
        except ValueError: value=0
        if not 1 <= value <= 10080: await reply(update,ctx,"المدة يجب أن تكون من دقيقة إلى 7 أيام.")
        else: s["warn_mute_minutes"]=value; save(chat.id,s); await reply(update,ctx,f"تم ضبط مدة التقييد إلى {value} دقيقة.")
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        return
    if text == "وضع ملاحظة" and await is_admin(update,ctx) and msg.reply_to_message:
        ctx.user_data["await_note_for"]=(chat.id,msg.reply_to_message.from_user.id)
        await reply(update,ctx,"أرسل الملاحظة الآن."); return
    if ctx.user_data.get("await_note_for",(None,None))[0] == chat.id and await is_admin(update,ctx):
        _, target_id=ctx.user_data.pop("await_note_for")
        with connect() as db: db.execute("INSERT INTO user_notes VALUES(?,?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET note=excluded.note,updated_at=excluded.updated_at",(chat.id,target_id,text[:1000],int(time.time())))
        await reply(update,ctx,"تم حفظ ملاحظة العضو."); return
    if text in ("ملاحظتي", "ملاحظة العضو"):
        target_id=msg.reply_to_message.from_user.id if msg.reply_to_message else user.id
        with connect() as db: row=db.execute("SELECT note FROM user_notes WHERE chat_id=? AND user_id=?",(chat.id,target_id)).fetchone()
        if await is_admin(update,ctx): await reply(update,ctx,row[0] if row else "لا توجد ملاحظة محفوظة.")
        else: await reply(update,ctx,"هذا الأمر للمشرفين.")
        return
    if text == "حذف ملاحظتي" and await is_admin(update,ctx) and msg.reply_to_message:
        with connect() as db: db.execute("DELETE FROM user_notes WHERE chat_id=? AND user_id=?",(chat.id,msg.reply_to_message.from_user.id))
        await reply(update,ctx,"تم حذف الملاحظة."); return
    if await group_admin_command(update,ctx,text): return
    if text in ("تفعيل السبام","تفعيل الحماية من السبام") and await is_admin(update,ctx):
        s["anti_flood"]=1; save(chat.id,s); await reply(update,ctx,"تم تفعيل الحماية من السبام."); return
    if text in ("تعطيل السبام","تعطيل الحماية من السبام") and await is_admin(update,ctx):
        s["anti_flood"]=0; save(chat.id,s); await reply(update,ctx,"تم تعطيل الحماية من السبام."); return
    if text in ("تفعيل التكرار","تفعيل منع التكرار") and await is_admin(update,ctx):
        s["anti_repeat"]=1; save(chat.id,s); await reply(update,ctx,"تم تفعيل منع تكرار الرسائل."); return
    if text in ("تعطيل التكرار","تعطيل منع التكرار") and await is_admin(update,ctx):
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        s["anti_repeat"]=0; save(chat.id,s); await reply(update,ctx,"تم تعطيل منع التكرار."); return
    if text in ("الالعاب","الألعاب","اللعبه","قائمه الالعاب"):
        await reply(update,ctx,"[[3MH:e1f3ae]] قائمة الألعاب\nسمايلات - أسئلة - المختلف - العكس - ترتيب - الأسرع - أمثلة - معاني - رياضيات - تخمين\nاكتب اسم اللعبة لبدئها.\nنقاطي | المتصدرين | بيع نقاطي | جوائز النقاط"); return
    if text in ("نقاطي","نقودي","عدد نقاطي","عدد نقودي"):
        await game_points(update,ctx); return
    if text in ("بيع نقودي","بيع نقاطي","بيع النقود","بيع النقاط"):
        await sell_points(update,ctx); return
    if text in ("رسائلي","msg"):
        await messages_wallet(update,ctx); return
    if text in ("مسح رسائلي","مسح رسايلي"):
        await messages_wallet(update,ctx,True); return
    if text in ("المتصدرين","أفضل اللاعبين","افضل اللاعبين"):
        await leaderboard(update,ctx); return
    if text in ("تفعيل الالعاب","تفعيل الألعاب") and await is_admin(update,ctx):
        s["games"]=1; save(chat.id,s); await reply(update,ctx,"تم تفعيل الألعاب."); return
    if text in ("تعطيل الالعاب","تعطيل الألعاب","قفل الالعاب","قفل الألعاب","قفل العاب") and await is_admin(update,ctx):
        s["games"]=0; save(chat.id,s); await reply(update,ctx,"تم تعطيل الألعاب."); return
    if text in ("انهاء اللعبة","إنهاء اللعبة","الغاء اللعبة","إلغاء اللعبة") and await is_admin(update,ctx):
        with connect() as db: db.execute("DELETE FROM game_rounds WHERE chat_id=?",(chat.id,))
        await reply(update,ctx,"تم إنهاء الجولة الحالية."); return
    kind=GAME_ALIASES.get(text)
    if kind:
        await game_command(update,ctx,kind); return
    if await game_answer(update,ctx,text): return
    if await help_page(update,ctx,text): return
    if text in ("الاوامر","مساعدة","مساعده"): await help_cmd(update,ctx); return
    if text in ("طرد البوتات", "حذف البوتات") and await is_admin(update,ctx):
        try:
            members = await ctx.bot.get_chat_administrators(chat.id)
            bot_ids = {m.user.id for m in members if m.user.is_bot and m.user.id != ctx.bot.id}
            # Telegram Bot API does not expose a full member list; this safely removes only bot admins returned by the API.
            removed = 0
            for bot_id in bot_ids:
                try:
                    await ctx.bot.ban_chat_member(chat.id, bot_id)
                    await ctx.bot.unban_chat_member(chat.id, bot_id)
                    removed += 1
                except Exception:
                    pass
            await reply(update,ctx,f"تمت إزالة {removed} بوت إداري. تيليجرام لا يتيح للبوت جلب قائمة كل الأعضاء تلقائياً.")
        except Exception:
            await reply(update,ctx,"تعذر فحص البوتات الإدارية.")
        return
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    if text.startswith(("وضع كلايش ", "ضع عدد الاحرف ")):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return
        prefix="وضع كلايش " if text.startswith("وضع كلايش ") else "ضع عدد الاحرف "
        raw=text[len(prefix):].strip().split()
        try:
            minimum,maximum=map(int,raw)
        except (ValueError,TypeError):
            await reply(update,ctx,"اكتب الأمر بهذا الشكل: وضع كلايش 5 200")
            return
        if len(raw)!=2 or minimum<0 or maximum<1 or minimum>maximum or maximum>4000:
            await reply(update,ctx,"الحد الأدنى والأعلى غير صالحين. الحد الأعلى 4000 حرف.")
            return
        s["character_min"]=minimum; s["character_max"]=maximum; save(chat.id,s)
        await reply(update,ctx,f"تم ضبط طول الرسالة من {minimum} إلى {maximum} حرف.")
        return
    if text in ("تفعيل اطردني","تفعيل ادفرني","تعطيل اطردني","تعطيل ادفرني"):
        if not await is_admin(update,ctx):
            await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return
        s["kickme_enabled"]=int(text.startswith("تفعيل")); save(chat.id,s)
        await reply(update,ctx,"تم "+("تفعيل" if s["kickme_enabled"] else "تعطيل")+" أمر اطردني.")
        return
    pending_kick=ctx.user_data.get("self_kick_pending")
    if pending_kick:
        if pending_kick.get("chat_id")==chat.id and pending_kick.get("user_id")==user.id:
            if time.time()>pending_kick.get("expires",0) or text=="لا":
                ctx.user_data.pop("self_kick_pending",None)
                await reply(update,ctx,"تم إلغاء طلب المغادرة.")
                return
            if text=="نعم":
                ctx.user_data.pop("self_kick_pending",None)
                try:
                    member=await ctx.bot.get_chat_member(chat.id,user.id)
                    if member.status in ("creator","administrator"):
                        await reply(update,ctx,"لا يمكن استخدام اطردني وأنت مشرف في المجموعة.")
                        return
                    invite=await ctx.bot.export_chat_invite_link(chat.id)
                    await ctx.bot.ban_chat_member(chat.id,user.id)
                    await ctx.bot.unban_chat_member(chat.id,user.id)
                    try: await ctx.bot.send_message(user.id,"تمت مغادرتك للمجموعة بناءً على طلبك. رابط العودة:\n"+invite)
                    except Exception: pass
                    await reply(update,ctx,"تم تنفيذ طلب مغادرتك.")
                except Exception:
                    log.exception("self kick failed")
                    await reply(update,ctx,"تعذر تنفيذ المغادرة؛ تحقق من صلاحيات البوت.")
                return
    if text in ("اطردني","ادفرني"):
        if user.id in OWNER_IDS:
            await reply(update,ctx,"حساب مالك البوت مستثنى من أمر اطردني.")
            return
        if not s.get("kickme_enabled",0):
            return
        ctx.user_data["self_kick_pending"]={"chat_id":chat.id,"user_id":user.id,"expires":time.time()+60}
        await reply(update,ctx,"هل أنت متأكد من مغادرة المجموعة؟ أرسل نعم للتأكيد أو لا للإلغاء خلال دقيقة.")
        return
    if text in ("تفعيل","تعطيل"):
        if await is_admin(update,ctx): s["enabled"]=int(text=="تفعيل"); save(chat.id,s); await reply(update,ctx,"تم " + ("تفعيل" if s["enabled"] else "تعطيل") + " الحماية.")
        return
    if text in ("تفعيل الايدي","تعطيل الايدي") and await is_admin(update,ctx):
        s["id_enabled"]=int(text=="تفعيل الايدي"); save(chat.id,s); await reply(update,ctx,"تم تحديث إعداد الايدي."); return
    if text in ("صنع رابط","انشاء رابط","إنشاء رابط") and await is_admin(update,ctx):
        try:
            link=await ctx.bot.export_chat_invite_link(chat.id); s["link"]=link; save(chat.id,s); await reply(update,ctx,f"رابط المجموعة:\n{link}")
        except Exception: await reply(update,ctx,"تعذر صنع الرابط؛ امنح البوت صلاحية دعوة المستخدمين.")
        return
    if text in ("قفل الكل","فتح الكل") and await is_admin(update,ctx):
        s["locks"]={k:int(text=="قفل الكل") for k in LOCKS}; save(chat.id,s); await reply(update,ctx,"تم تنفيذ الأمر."); return
    for key,(label,lock,unlock) in LOCKS.items():
        if text in lock+unlock:
            if await is_admin(update,ctx): s["locks"][key]=int(text in lock); save(chat.id,s); await reply(update,ctx,f"تم {'قفل' if text in lock else 'فتح'} {label}.")
            return
    if text in ("وضع رابط","ضع رابط","وضع الرابط") and await is_admin(update,ctx): ctx.user_data["await_link"]=chat.id; await reply(update,ctx,"أرسل الرابط الآن."); return
    if ctx.user_data.get("await_link")==chat.id and await is_admin(update,ctx): s["link"]=text; save(chat.id,s); ctx.user_data.pop("await_link",None); await reply(update,ctx,"تم حفظ الرابط."); return
    if text in ("حذف الرابط","مسح الرابط") and await is_admin(update,ctx): s["link"]=""; save(chat.id,s); await reply(update,ctx,"تم حذف الرابط."); return
    if text=="الرابط":
        if not s.get("getlink_enabled",1): await reply(update,ctx,"عرض رابط المجموعة معطل.")
        else: await reply(update,ctx,s.get("link") or "لم يتم تعيين رابط.")
        return
    if text in ("تعيين ترحيب","تعيين الترحيب") and await is_admin(update,ctx): ctx.user_data["await_welcome"]=chat.id; await reply(update,ctx,"أرسل نص الترحيب."); return
    if ctx.user_data.get("await_welcome")==chat.id and await is_admin(update,ctx): s["welcome"]=text; save(chat.id,s); ctx.user_data.pop("await_welcome",None); await reply(update,ctx,"تم حفظ الترحيب."); return
    if text in ("حذف الترحيب",) and await is_admin(update,ctx): s["welcome"]=""; save(chat.id,s); await reply(update,ctx,"تم حذف نص الترحيب."); return
    if text in ("تفعيل الترحيب", "فتح الترحيب", "تعطيل الترحيب", "قفل الترحيب"):
        if not await is_admin(update,ctx): await reply(update,ctx,"هذا الأمر للمشرفين فقط."); return
        s["welcome_enabled"]=int(text in ("تفعيل الترحيب", "فتح الترحيب")); save(chat.id,s)
        await reply(update,ctx,"تم "+("تفعيل" if s["welcome_enabled"] else "تعطيل")+" الترحيب."); return
    mods={"حظر","طرد","كتم","تقييد","الغاء كتم","الغاء تقييد","الغاء التقييد","الغاء حظر","الغاء الحظر","رفع مدير","تنزيل مدير","رفع المدير","تنزيل المدير","رفع مالك","تنزيل مالك","رفع منشئ","تنزيل منشئ","رفع المنشئ","تنزيل المنشئ","رفع منشىء","تنزيل منشىء","رفع مدير داخلي","تنزيل مدير داخلي","رفع ادمن","تنزيل ادمن","رفع الادامن","رفع الادمن","تنزيل الادمن","رفع الادمنيه","تنزيل الادمنيه","رفع مطور","تنزيل مطور","رفع مميز","تنزيل مميز","تحذير","مسح التحذيرات","تثبيت","الغاء تثبيت","إلغاء تثبيت","حذف"}
    if text in mods:
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        if await is_admin(update,ctx): await do_moderation(update,ctx,text)
        return
    if text.startswith(("تقييد لمدة ","كتم لمدة ")):
        if not await is_admin(update,ctx): return
        t=await target(update)
        if not t: await reply(update,ctx,"استخدم الأمر بالرد على العضو."); return
        try: minutes=int(text.split()[-1])
        except Exception: minutes=10
        if minutes<1 or minutes>10080: await reply(update,ctx,"المدة يجب أن تكون بين دقيقة و7 أيام."); return
        try:
            until=int(time.time())+minutes*60
            await ctx.bot.restrict_chat_member(chat.id,t.id,ChatPermissions(can_send_messages=False),until_date=until)
            with connect() as db: db.execute("INSERT INTO restricted_members(chat_id,user_id,until_date) VALUES(?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET until_date=excluded.until_date",(chat.id,t.id,until))
            await reply(update,ctx,f"تم تقييد العضو لمدة {minutes} دقيقة.")
        except Exception: await reply(update,ctx,"تعذر التقييد؛ تحقق من صلاحيات البوت.")
        return
    if text in ("مسح","حذف") and msg.reply_to_message and await is_admin(update,ctx):
        try: await msg.reply_to_message.delete(); await msg.delete()
        except Exception: await reply(update,ctx,"تعذر حذف الرسالة؛ تحقق من صلاحيات البوت.")
        return
    if text in ("قفل الروابط بالتحذير","فتح الروابط بالتحذير","قفل التوجيه بالتحذير","فتح التوجيه بالتحذير","قفل الروابط بالتقييد","فتح الروابط بالتقييد","قفل التوجيه بالتقييد","فتح التوجيه بالتقييد","قفل الروابط بالطرد","فتح الروابط بالطرد","قفل التوجيه بالطرد","فتح التوجيه بالطرد","قفل المعرفات بالتحذير","فتح المعرفات بالتحذير","قفل المعرفات بالتقييد","فتح المعرفات بالتقييد","قفل المعرفات بالطرد","فتح المعرفات بالطرد") and await is_admin(update,ctx):
        mode = "warn" if "بالتحذير" in text else ("restrict" if "بالتقييد" in text else "kick")
        item = "links" if "الروابط" in text else ("tags" if "المعرفات" in text else "forward")
        s.setdefault("modes",{})[item] = mode if text.startswith("قفل") else "delete"
        s["locks"][item] = int(text.startswith("قفل")); save(chat.id,s)
        await reply(update,ctx,"تم حفظ طريقة التعامل مع المخالفة."); return
    if not s.get("enabled",1): return
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    if msg.edit_date and s.get("locks",{}).get("edit"):
        try: await msg.delete()
        except Exception: pass
        return
    if msg.new_chat_members and s.get("locks",{}).get("notifications"):
        try: await msg.delete()
        except Exception: pass
        return
    if user.id in role_ids(chat.id,"owner")+role_ids(chat.id,"manager")+role_ids(chat.id,"developer")+role_ids(chat.id,"admin")+role_ids(chat.id,"vip"): return
    try:
        member=await ctx.bot.get_chat_member(chat.id,user.id)
        if member.status in ("administrator","creator"): return
    except Exception: pass
    if text and s.get("locks",{}).get("character"):
        minimum=int(s.get("character_min",0)); maximum=int(s.get("character_max",0))
        if (minimum and len(text)<minimum) or (maximum and len(text)>maximum):
            try: await msg.delete()
            except Exception: log.exception("character length lock deletion failed")
            return
    legacy_filter=detect_legacy_content(text,s.get("locks",{}))
    if legacy_filter:
        try: await msg.delete()
        except Exception: log.exception("legacy content filter deletion failed (%s)",legacy_filter)
        return
    media=None
    if msg.photo: media="photo"
    elif msg.video_note: media="videonotes"
    elif msg.video: media="video"
    elif msg.voice or msg.audio: media="audio"
    elif msg.document: media="documents"
    elif msg.animation: media="animations"
    elif msg.sticker:
        media = "animated_stickers" if (getattr(msg.sticker, "is_animated", False) or getattr(msg.sticker, "is_video", False)) else "stickers"
    elif msg.contact: media="contacts"
    elif msg.location or msg.venue: media="locations"
    elif msg.poll: media="polls"
    elif msg.dice: media="dice"
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    elif msg.game: media="games"
    elif msg.forward_origin: media="forward"
    is_link=bool(re.search(r"(https?://|t\.me/|telegram\.me/|www\.)",text,re.I))
    if await anti_spam(update,ctx,msg,s,text): return
    with connect() as db: bad=[r[0] for r in db.execute("SELECT word FROM word_filters WHERE chat_id=?",(chat.id,)).fetchall()]
    if text and any(w in text.casefold() for w in bad):
        try: await msg.delete()
        except Exception: pass
        with connect() as db:
            db.execute("INSERT INTO warnings VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET count=count+1",(chat.id,user.id))
        return
    if s["locks"].get("chat") and text:
        try: await msg.delete()
        except Exception: log.exception("chat lock delete failed")
        return
    if s["locks"].get("hashtag") and "#" in text:
        try: await msg.delete()
        except Exception: pass
        return
    if s["locks"].get("inline") and getattr(msg, "via_bot", None):
        try: await msg.delete()
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        except Exception: pass
        return
    if s["locks"].get("reply") and msg.reply_to_message:
        try: await msg.delete()
        except Exception: pass
        return
    entities = list(msg.entities or []) + list(msg.caption_entities or [])
    if s["locks"].get("markdown") and any(getattr(e, "type", "") in {"bold", "italic", "underline", "strikethrough", "spoiler", "code", "pre", "text_link", "text_mention"} for e in entities):
        try: await msg.delete()
        except Exception: pass
        return
    if text and s["locks"].get("english") and re.search(r"[A-Za-z]", text):
        try: await msg.delete()
        except Exception: pass
        return
    if text and s["locks"].get("arabic") and re.search(r"[\u0600-\u06ff]", text):
        try: await msg.delete()
        except Exception: pass
        return
    if text and s["locks"].get("online") and ("@" in text or re.search(r"t\.me/", text, re.I)):
        try: await msg.delete()
        except Exception: pass
        return
    blocked_kind = "links" if is_link else ("forward" if media in ("forward", "animated_stickers") else media)
    if ((is_link and s["locks"].get("links")) or
        (media and s["locks"].get(media)) or
        (s["locks"].get("tags") and ("@" in text or "t.me/" in text))):
        try: await msg.delete()
        except Exception: log.exception("message deletion failed")
        mode_key = "tags" if s["locks"].get("tags") and ("@" in text or "t.me/" in text) else ("links" if is_link else blocked_kind)
        mode=s.get("modes",{}).get(mode_key,"delete")
        if mode=="warn":
            with connect() as db:
                db.execute("INSERT INTO warnings VALUES(?,?,1) ON CONFLICT(chat_id,user_id) DO UPDATE SET count=count+1",(chat.id,user.id))
                n=db.execute("SELECT count FROM warnings WHERE chat_id=? AND user_id=?",(chat.id,user.id)).fetchone()[0]
            limit = int(s.get("warn_limit", 3)); minutes = int(s.get("warn_mute_minutes", 30))
            if n>=limit:
                try: await ctx.bot.restrict_chat_member(chat.id,user.id,ChatPermissions(can_send_messages=False),until_date=int(time.time())+minutes*60)
                except Exception: log.exception("warning threshold restriction failed")
        elif mode=="restrict":
            try: await ctx.bot.restrict_chat_member(chat.id,user.id,ChatPermissions(can_send_messages=False),until_date=int(time.time())+300)
            except Exception: log.exception("automatic restriction failed")
        elif mode=="kick":
            try:
                await ctx.bot.ban_chat_member(chat.id,user.id)
                await ctx.bot.unban_chat_member(chat.id,user.id)
            except Exception: log.exception("automatic kick failed")
        return
    if msg.new_chat_members and s["locks"].get("bots") and any(x.is_bot for x in msg.new_chat_members):
        for new_user in msg.new_chat_members:
            if new_user.is_bot:
                try: await ctx.bot.ban_chat_member(chat.id,new_user.id)
                except Exception: pass
        try: await msg.delete()
        except Exception: pass

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def welcome(update:Update,ctx:ContextTypes.DEFAULT_TYPE):
    m=update.effective_message; chat=update.effective_chat
    if not m or not chat or not m.new_chat_members: return
    with connect() as db: banned={r[0] for r in db.execute("SELECT user_id FROM global_bans").fetchall()}
    actor=m.from_user
    if actor and actor.id not in {x.id for x in m.new_chat_members}:
        added_count=sum(1 for x in m.new_chat_members if not x.is_bot)
        if added_count:
            with connect() as db:
                db.execute("INSERT INTO member_added_stats(chat_id,user_id,added) VALUES(?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET added=added+excluded.added",(chat.id,actor.id,added_count))
    for joined in m.new_chat_members:
        if joined.id in banned:
            try: await ctx.bot.ban_chat_member(chat.id,joined.id)
            except Exception: log.exception("global ban enforcement failed for %s",joined.id)
    cfg=settings(chat.id)
    if not cfg.get("enabled",1): return
    verification_enabled=bool(cfg.get("verification_enabled",0))
    default_permissions=None
    if verification_enabled:
        try:
            group_info=await ctx.bot.get_chat(chat.id)
            default_permissions=default_member_permissions_snapshot(group_info.permissions)
        except Exception:
            default_permissions=default_member_permissions_snapshot()
    for member in m.new_chat_members:
        if member.id==ctx.bot.id or member.id in banned: continue
        if cfg.get("locks",{}).get("members"):
            try: await ctx.bot.ban_chat_member(chat.id,member.id); await ctx.bot.unban_chat_member(chat.id,member.id)
            except Exception: log.exception("new member lock failed for %s",member.id)
            continue
        if cfg.get("locks",{}).get("bots") and member.is_bot:
            try: await ctx.bot.ban_chat_member(chat.id,member.id)
            except Exception: log.exception("new bot lock failed for %s",member.id)
            continue
        if verification_enabled and not member.is_bot:
            try:
                await ctx.bot.restrict_chat_member(chat.id,member.id,ChatPermissions(**verification_restriction_permissions()))
                keyboard=InlineKeyboardMarkup([[InlineKeyboardButton("أنا لست روبوت",callback_data=verification_callback_data(chat.id,member.id))]])
                sent=await ctx.bot.send_message(chat.id,f"أهلاً {member.full_name}، أكمل التحقق حتى تتمكن من الكتابة في المجموعة.",reply_markup=keyboard,reply_to_message_id=m.message_id)
                with connect() as db:
                    db.execute("INSERT INTO verification_requests(chat_id,user_id,message_id,permissions_json,created_at) VALUES(?,?,?,?,?) ON CONFLICT(chat_id,user_id) DO UPDATE SET message_id=excluded.message_id,permissions_json=excluded.permissions_json,created_at=excluded.created_at",(chat.id,member.id,sent.message_id,json.dumps(default_permissions,ensure_ascii=False),int(time.time())))
                continue
            except Exception:
                log.exception("new member verification could not be started for %s",member.id)
                try:
                    await ctx.bot.restrict_chat_member(chat.id,member.id,ChatPermissions(**default_permissions))
                except Exception: log.exception("failed to restore permissions after verification setup failure")
        if not cfg.get("welcome_enabled",1): continue
        text=cfg.get("welcome") or "أهلاً بك {name} في {chat}"
        await send_rich(ctx.bot,chat.id,text.replace("{name}",member.full_name).replace("{chat}",chat.title or "المجموعة"),reply_to_message_id=m.message_id)


async def verification_callback(update:Update,ctx:ContextTypes.DEFAULT_TYPE):
    query=update.callback_query
    if not query or not query.message:
        return
    parsed=parse_verification_callback_data(query.data or "")
    if not parsed:
        await query.answer("زر تحقق غير صالح.",show_alert=True); return
    chat_id,user_id=parsed
    if query.message.chat.id != chat_id or query.from_user.id != user_id:
        await query.answer("هذا الزر مخصص للعضو الذي انضم فقط.",show_alert=True); return
    with connect() as db:
        row=db.execute("SELECT permissions_json FROM verification_requests WHERE chat_id=? AND user_id=?",(chat_id,user_id)).fetchone()
    if not row:
        await query.answer("طلب التحقق غير موجود أو انتهت صلاحيته.",show_alert=True); return
    try:
        permissions=json.loads(row["permissions_json"] or "{}")
        await ctx.bot.restrict_chat_member(chat_id,user_id,ChatPermissions(**permissions))
    except Exception:
        log.exception("verification permission restore failed for %s",user_id)
        await query.answer("تعذر إكمال التحقق؛ حاول مرة أخرى أو تواصل مع المشرف.",show_alert=True); return
    with connect() as db:
        db.execute("DELETE FROM verification_requests WHERE chat_id=? AND user_id=?",(chat_id,user_id))
    await query.answer("تم التحقق بنجاح.")
    try:
        await query.edit_message_text(f"تم التحقق من {query.from_user.full_name} بنجاح. يمكنك المشاركة الآن.")
    except Exception:
        log.exception("verification message edit failed")


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def backup_command(update,ctx):
    if not update.effective_chat or update.effective_chat.type != ChatType.PRIVATE:
        await reply(update,ctx,"أرسل أمر النسخة الاحتياطية في الخاص مع البوت."); return
    if not update.effective_user or update.effective_user.id not in OWNER_IDS:
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        await reply(update,ctx,"هذا الأمر للمالك فقط."); return
    DB_PATH.parent.mkdir(parents=True,exist_ok=True)
    tmp=Path(tempfile.gettempdir())/f"himaia_backup_{int(time.time())}.sqlite3"
    with connect_sqlite(DB_PATH) as src, connect_sqlite(tmp) as dst: src.backup(dst)
    try:
        with open(tmp,"rb") as f: await ctx.bot.send_document(update.effective_chat.id,f,filename="himaia_backup.sqlite3",caption="نسخة احتياطية لقاعدة بيانات هِمايا")
    finally: tmp.unlink(missing_ok=True)

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def error_handler(update,ctx): log.error("Unhandled exception: %s",ctx.error)

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def main():
    if not TOKEN: raise SystemExit("أضف BOT_TOKEN داخل ملف .env")
    connect().close()
    imported_json = import_legacy_json_tree(DB_PATH)
    imported_text = import_legacy_text_tree(DB_PATH)
    migrated = migrate_legacy_chat_settings(DB_PATH)
    log.info("Legacy data snapshots imported (JSON=%s, TXT=%s); chat migration=%s", imported_json, imported_text, migrated)
    app=Application.builder().token(TOKEN).post_init(post_init).build()
    app.add_handler(CommandHandler("start",start)); app.add_handler(CommandHandler("help",help_cmd)); app.add_handler(CommandHandler("developer",developer_info)); app.add_handler(CommandHandler("panel",panel_command)); app.add_handler(CallbackQueryHandler(panel_callback, pattern=r"^p:")); app.add_handler(CallbackQueryHandler(verification_callback, pattern=r"^verify:"))
    app.add_handler(MessageHandler(filters.StatusUpdate.NEW_CHAT_MEMBERS,welcome))
    app.add_handler(MessageHandler(filters.ALL & ~filters.StatusUpdate.ALL,handle))
    app.add_error_handler(error_handler)
    app.run_polling(allowed_updates=Update.ALL_TYPES)
if __name__=="__main__": main()
