import logging
import time
import random
import re

from telegram import BotCommand, Update
from telegram.ext import Application, MessageHandler, filters

from .config import BOT_TOKEN, OWNER_ID, BOT_NAME
from .registry import LOOKUP
from . import modules  # noqa: F401  (importing registers every command)
from .modules.watcher import on_left_member, on_new_members, watcher
from .utils import esc, is_admin, is_sudo, reply
from . import db
from .owner_panel import owner_panel, owner_callbacks, owner_private_input, check_forced_subscription
from .menu import show_menu, menu_callbacks

logging.basicConfig(format="%(asctime)s %(levelname)s %(name)s: %(message)s", level=logging.INFO)
log = logging.getLogger("raawi")

START_TIME = time.time()

MENU = ["start", "help", "rules", "ban", "unban", "kick", "mute", "unmute", "tmute", "warn",
        "warns", "lock", "unlock", "locks", "purge", "pin", "admins", "info", "id", "save",
        "get", "notes", "filter", "filters", "welcomeon", "welcomeoff", "setwelcome",
        "setrules", "report", "calc", "time", "search", "commands", "ping"]


from .arabic import resolve_text

async def track_activity(update, context):
    user, chat = update.effective_user, update.effective_chat
    if not user or not chat:
        return
    is_new = db.track_update(user, chat)
    # Notify the owner once when a person first opens the bot privately.
    if is_new and chat.type == "private" and user.id != OWNER_ID:
        username = f"@{user.username}" if user.username else "بدون يوزر"
        try:
            await context.bot.send_message(
                OWNER_ID,
                "👤 دخل مستخدم جديد إلى راوي\n"
                f"الاسم: {user.full_name}\n"
                f"المعرف: {user.id}\n"
                f"اليوزر: {username}"
            )
        except Exception as exc:
            log.info("could not notify owner about new user: %s", exc)

async def dispatch(update, context):
    """Dispatch slash commands and supported Arabic plain-text commands."""
    m = update.effective_message
    if not m or not m.text:
        return
    raw = m.text.strip()
    if context.user_data.pop("raawi_skip_next_dispatch", False):
        return
    if raw in ("لوحة المالك", "لوحة_المالك", "/owner"):
        return await owner_panel(update, context)
    if raw in ("الاوامر", "الأوامر", "اوامر", "القائمة", "قائمة الأوامر"):
        return await show_menu(update, context)
    # Forced subscription gates private and group text usage alike.
    if not await check_forced_subscription(update, context):
        return
    # Casual conversational replies when someone addresses the bot.
    if re.search(r"بوت", raw):
        replies = [
            "ها روح البوت حاضر 😂 شتريد؟",
            "عيون راوي، آمرني 😎",
            "ها شنو عندك؟ لا تطوّلها 😂",
            "انجب عاد، راوي دا يسمعك 😂",
            "نعم؟ راوي بالخدمة 🤖",
            "هااا، ناديتني؟ شكو ماكو؟",
        ]
        return await reply(update, random.choice(replies))
    # Per-group custom aliases are stored in SQLite. Syntax: اختصار <command> <alias>
    if raw.startswith("اختصار ") and update.effective_chat and update.effective_chat.type != "private":
        if not await is_admin(update, context):
            return await reply(update, "هذا الأمر للمشرفين فقط.")
        parts = raw.split(maxsplit=2)
        if len(parts) != 3:
            return await reply(update, "الاستخدام: اختصار <اسم_الأمر> <الاختصار>\nمثال: اختصار id ايدي")
        target, alias = parts[1].lower(), parts[2].strip()
        if target not in LOOKUP:
            return await reply(update, "هذا الأمر غير موجود بالسورس.")
        if not alias or alias.startswith("/") or len(alias) > 32 or " " in alias:
            return await reply(update, "الاختصار لازم يكون كلمة واحدة وبدون /.")
        db.put(update.effective_chat.id, "alias:" + alias, target)
        return await reply(update, f"تم ربط الاختصار «{esc(alias)}» بالأمر «{esc(target)}».")
    if raw.startswith("حذف اختصار ") and update.effective_chat and update.effective_chat.type != "private":
        if not await is_admin(update, context):
            return await reply(update, "هذا الأمر للمشرفين فقط.")
        alias = raw.split(maxsplit=2)[2].strip() if len(raw.split(maxsplit=2)) > 2 else ""
        if alias and db.delete(update.effective_chat.id, "alias:" + alias):
            return await reply(update, f"تم حذف الاختصار «{esc(alias)}».")
        return await reply(update, "ما لكيت هذا الاختصار.")
    if update.effective_chat:
        custom = dict(db.items(update.effective_chat.id, "alias:"))
        if raw.split(maxsplit=1)[0] in custom:
            alias = raw.split(maxsplit=1)[0]
            target = custom[alias]
            name, args = target, raw[len(alias):].strip().split()
        else:
            name, args = resolve_text(raw, context.bot.username or "")
    else:
        name, args = resolve_text(raw, context.bot.username or "")
    if not name:
        return
    if name == "owner":
        return await owner_panel(update, context)
    cmd = LOOKUP.get(name)
    if not cmd:
        return
    user, chat = update.effective_user, update.effective_chat
    if not user:
        return
    if cmd.group_only and chat.type == "private":
        return await reply(update, "هذا الأمر يعمل داخل المجموعات فقط.")
    if cmd.sudo and not is_sudo(user.id):
        return await reply(update, "هذا الأمر للمالك فقط.")
    if cmd.admin and not await is_admin(update, context):
        return await reply(update, "هذا الأمر للمشرفين فقط.")
    context.args = args
    try:
        await cmd.func(update, context)
    except Exception as e:
        log.warning("%s command failed: %s", cmd.name, e)
        await reply(update, f"حدث خطأ أثناء تنفيذ الأمر: {esc(e)}")


async def post_init(app):
    cmds = [BotCommand(n, (LOOKUP[n].help or f"{n} command")[:200].ljust(3))
            for n in MENU if n in LOOKUP]
    try:
        await app.bot.set_my_commands(cmds)
    except Exception as e:
        log.warning("could not set command menu: %s", e)


def main():
    if not BOT_TOKEN:
        raise SystemExit("BOT_TOKEN is missing. Copy .env.example to .env and fill it in.")
    app = Application.builder().token(BOT_TOKEN).post_init(post_init).build()
    app.add_handler(MessageHandler(filters.ALL, track_activity), group=-3)
    app.add_handler(MessageHandler(filters.TEXT & ~filters.COMMAND, owner_private_input), group=-2)
    app.add_handler(MessageHandler(filters.COMMAND | (filters.TEXT & ~filters.COMMAND), dispatch), group=0)
    from telegram.ext import CallbackQueryHandler
    async def start_menu_callbacks(update, context):
        q = update.callback_query
        if q and q.data == "raawi_start_help":
            await q.answer()
            await show_menu(update, context)
    app.add_handler(CallbackQueryHandler(owner_callbacks, pattern=r"^raawi:"), group=0)
    app.add_handler(CallbackQueryHandler(menu_callbacks, pattern=r"^raawi_menu:"), group=0)
    app.add_handler(CallbackQueryHandler(start_menu_callbacks, pattern=r"^raawi_start_"), group=0)
    app.add_handler(MessageHandler(filters.StatusUpdate.NEW_CHAT_MEMBERS, on_new_members), group=1)
    app.add_handler(MessageHandler(filters.StatusUpdate.LEFT_CHAT_MEMBER, on_left_member), group=1)
    app.add_handler(MessageHandler(filters.ChatType.GROUPS & ~filters.StatusUpdate.ALL, watcher), group=2)
    log.info("%s started with %d primary commands and %d names including aliases", BOT_NAME, len({c.name for c in LOOKUP.values()}), len(LOOKUP))
    app.run_polling(allowed_updates=Update.ALL_TYPES)


if __name__ == "__main__":
    main()
