"""Arabic button menus for Raawi."""
from telegram import InlineKeyboardButton, InlineKeyboardMarkup
from telegram.ext import ContextTypes

from . import db
from .arabic import ARABIC_COMMANDS, ARABIC_LOCK_TYPES
from .config import BOT_NAME, OWNER_ID
from .registry import COMMANDS, LOOKUP
from .modules.protection import FEATURES
from .modules.locks import LOCK_TYPES
from .utils import is_admin

SECTIONS = {
    "admin": ("الإدارة", ("Moderation", "Warnings", "Admin")),
    "settings": ("الإعدادات", ("Welcome", "Notes")),
    "locks": ("القفل والفتح", ("Locks",)),
    "features": ("الميزات", ("Protection",)),
    "fun": ("التسلية", ("Fun", "Games", "Random")),
    "services": ("الخدمات", ("Info", "Text", "Math", "Converters", "Time")),
}
FEATURE_AR = {
    "welcome": "الترحيب",
    "goodbye": "الوداع",
    "antiflood": "منع التكرار",
    "antibot": "منع البوتات",
    "cleanservice": "تنظيف رسائل الخدمة",
    "cleanwelcome": "تنظيف رسائل الترحيب",
    "antichannel": "منع رسائل القنوات",
    "reports": "البلاغات",
}

def _lock_name(name):
    return next((label for label, value in ARABIC_LOCK_TYPES.items() if value == name), name)

ICONS = {
    "menu": "5282843764451195532", "admin": "5251203410396458957",
    "settings": "5341715473882955310", "lock": "5296369303661067030",
    "feature": "5422439311196834318", "fun": "5361741454685256344",
    "service": "5334544901428229844", "back": "5416117059207572332",
    "next": "5416117059207572332", "ok": "5206607081334906820",
    "off": "5210952531676504517", "owner": "5217822164362739968",
    "refresh": "5375338737028841420",
}

def _btn(label, data, style="primary", icon=None):
    return InlineKeyboardButton(
        label, callback_data=data,
        api_kwargs={"style": style, "icon_custom_emoji_id": icon or ICONS["menu"]},
    )

def _root(user_id=None):
    rows = []
    for key, (label, _) in SECTIONS.items():
        icon_key = {"admin":"admin","settings":"settings","locks":"lock",
                    "features":"feature","fun":"fun","services":"service"}[key]
        rows.append([_btn(label, f"raawi_menu:section:{key}", icon=ICONS[icon_key])])
    if user_id == OWNER_ID:
        rows.append([_btn("لوحة المطوّر", "raawi:home", style="success", icon=ICONS["owner"])])
    return InlineKeyboardMarkup(rows)

def _arabic_name(name):
    aliases = [a for a, target in ARABIC_COMMANDS.items() if target == name]
    # Prefer a concise alias; avoid generated descriptive aliases where possible.
    aliases.sort(key=lambda x: (len(x), " " in x, x))
    return aliases[0] if aliases else name

def _section_keyboard(key, page=0):
    label, categories = SECTIONS[key]
    cmds = sorted((c for c in COMMANDS.values() if c.category in categories), key=lambda c: c.name)
    per_page = 12
    pages = max(1, (len(cmds) + per_page - 1) // per_page)
    page = max(0, min(page, pages - 1))
    chunk = cmds[page * per_page:(page + 1) * per_page]
    rows = []
    if key == "locks":
        rows.append([
            _btn("قفل الكل", "raawi_menu:action:lockall", style="danger", icon=ICONS["lock"]),
            _btn("فتح الكل", "raawi_menu:action:unlockall", style="success", icon=ICONS["ok"]),
        ])
        rows.append([_btn("عرض الأقفال", "raawi_menu:action:locks", icon=ICONS["service"])])
    elif key == "features":
        rows.append([
            _btn("تفعيل الكل", "raawi_menu:action:features_on", style="success", icon=ICONS["ok"]),
            _btn("تعطيل الكل", "raawi_menu:action:features_off", style="danger", icon=ICONS["off"]),
        ])
        rows.append([_btn("حالة الميزات", "raawi_menu:action:features", icon=ICONS["service"])])
        for name, (_, desc) in FEATURES.items():
            rows.append([
                _btn("تفعيل " + FEATURE_AR.get(name, name)[:22], f"raawi_menu:feature:{name}:on", style="success", icon=ICONS["ok"]),
                _btn("تعطيل", f"raawi_menu:feature:{name}:off", style="danger", icon=ICONS["off"]),
            ])
    for i in range(0, len(chunk), 2):
        pair = chunk[i:i+2]
        rows.append([_btn(_arabic_name(c.name)[:32], f"raawi_menu:cmd:{c.name}",
                          style="primary", icon=ICONS["menu"]) for c in pair])
    nav = []
    if page > 0:
        nav.append(_btn("السابق", f"raawi_menu:page:{key}:{page-1}", icon=ICONS["back"]))
    nav.append(_btn(f"{page+1}/{pages}", f"raawi_menu:section:{key}", icon=ICONS["menu"]))
    if page + 1 < pages:
        nav.append(_btn("التالي", f"raawi_menu:page:{key}:{page+1}", icon=ICONS["next"]))
    rows.append(nav)
    rows.append([_btn("القائمة الرئيسية", "raawi_menu:home", icon=ICONS["back"])])
    return InlineKeyboardMarkup(rows)

async def show_menu(update, context):
    msg = update.effective_message
    if msg:
        await msg.reply_text(
            f"قائمة راوي الرئيسية\nاختر القسم المطلوب:",
            reply_markup=_root(update.effective_user.id if update.effective_user else None),
        )

async def menu_callbacks(update, context: ContextTypes.DEFAULT_TYPE):
    q = update.callback_query
    if not q:
        return
    await q.answer()
    parts = (q.data or "").split(":")
    action = parts[1] if len(parts) > 1 else "home"
    chat = update.effective_chat
    if action == "home":
        return await q.edit_message_text(
            "قائمة راوي الرئيسية\nاختر القسم المطلوب:",
            reply_markup=_root(q.from_user.id),
        )
    if action in ("section", "page"):
        key = parts[2]
        page = int(parts[3]) if action == "page" and len(parts) > 3 else 0
        if key not in SECTIONS:
            return
        return await q.edit_message_text(
            f"قسم {SECTIONS[key][0]}\nاختر الأمر:",
            reply_markup=_section_keyboard(key, page),
        )
    if action == "cmd":
        name = parts[2]
        cmd = COMMANDS.get(name)
        if not cmd:
            return
        alias = _arabic_name(name)
        if name not in ("lock", "unlock") and name.startswith(("lock", "unlock")) and cmd.group_only:
            if not chat or chat.type == "private":
                return await q.message.reply_text("أوامر القفل تعمل داخل الكروبات فقط.")
            if not await is_admin(update, context):
                return await q.message.reply_text("هذه الأزرار للمشرفين فقط.")
            context.args = []
            await cmd.func(update, context)
            return await q.edit_message_text(
                f"تم تنفيذ الأمر: {alias}",
                reply_markup=_section_keyboard("locks"),
            )
        return await q.edit_message_text(
            f"الأمر: {alias}\n"
            f"طريقة الاستخدام: أرسل «{alias}» في الكروب، وأضف اسم المستخدم أو رد على رسالته إذا كان الأمر يحتاج مستخدماً.",
            reply_markup=InlineKeyboardMarkup([[
                _btn("رجوع للقائمة", "raawi_menu:home", icon=ICONS["back"])
            ]]),
        )
    if action in ("action", "feature"):
        if not chat or chat.type == "private":
            return await q.message.reply_text("هذه الأزرار تعمل داخل الكروبات فقط.")
        if not await is_admin(update, context):
            return await q.message.reply_text("هذه الأزرار للمشرفين فقط.")
        if action == "feature":
            name, mode = parts[2], parts[3]
            if name not in FEATURES or mode not in ("on", "off"):
                return
            db.put(chat.id, f"feat:{name}", "1" if mode == "on" else "0")
            return await q.edit_message_text(
                f"تم {'تفعيل' if mode == 'on' else 'تعطيل'}: {FEATURE_AR.get(name, name)}",
                reply_markup=_section_keyboard("features"),
            )
        op = parts[2]
        if op == "lockall":
            for name in LOCK_TYPES:
                db.put(chat.id, f"lock:{name}", "1")
            msg = "تم قفل كل الأنواع."
            key = "locks"
        elif op == "unlockall":
            db.clear(chat.id, "lock:")
            msg = "تم فتح كل الأقفال."
            key = "locks"
        elif op in ("features_on", "features_off"):
            enabled = op == "features_on"
            for name in FEATURES:
                db.put(chat.id, f"feat:{name}", "1" if enabled else "0")
            msg = "تم تفعيل كل الميزات." if enabled else "تم تعطيل كل الميزات."
            key = "features"
        elif op == "locks":
            on = {k for k, _ in db.items(chat.id, "lock:")}
            msg = "حالة الأقفال:\n" + "\n".join(
                ("مقفول: " if t in on else "مفتوح: ") + _lock_name(t)
                for t in LOCK_TYPES
            )
            key = "locks"
        elif op == "features":
            msg = "حالة الميزات:\n" + "\n".join(
                ("مفعّل: " if (db.get(chat.id, f"feat:{n}") or ("1" if FEATURES[n][0] else "0")) == "1" else "معطّل: ") + FEATURE_AR.get(n, n)
                for n, (_, d) in FEATURES.items()
            )
            key = "features"
        else:
            return
        return await q.edit_message_text(msg, reply_markup=_section_keyboard(key))
