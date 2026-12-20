"""مصنع بوتات هِمايا — إدارة وصيانة المشروع: @cv3zw | القناة: https://t.me/LaaEooo
يعمل على VPS/SSH يسمح بتشغيل عمليات Python فرعية. كل مستخدم يستطيع صنع بوت واحد.
"""

# ================================================
# 3MH TECHNOLOGIES
# Telegram: t.me/j49_c
# Website : 3mh.pages.dev
# ================================================
import os
import sys
import shutil
import signal
import subprocess
import logging
from pathlib import Path
from telegram import Update, InlineKeyboardButton, InlineKeyboardMarkup, Bot
from telegram.ext import Application, CommandHandler, CallbackQueryHandler, MessageHandler, ContextTypes, filters
from ui_3mh import rich_reply, rich_edit_query
from dotenv import load_dotenv, dotenv_values
from factory_safety import can_register_bot, child_process_matches, registered_bot_count, parse_child_bot_limit

ROOT = Path(__file__).resolve().parent
load_dotenv(ROOT / ".env")
FACTORY_TOKEN = os.getenv("FACTORY_BOT_TOKEN", "").strip()
DEVELOPER_USERNAME = os.getenv("DEVELOPER_USERNAME", "@cv3zw").strip() or "@cv3zw"
DEVELOPER_CHANNEL = os.getenv("DEVELOPER_CHANNEL", "https://t.me/LaaEooo").strip() or "https://t.me/LaaEooo"
try:
    OWNER_ID = int(os.getenv("FACTORY_OWNER_ID", "0") or 0)
except ValueError as exc:
    raise RuntimeError("FACTORY_OWNER_ID يجب أن يكون معرف تيليجرام رقمياً في ملف .env") from exc
if OWNER_ID <= 0:
    raise RuntimeError("يجب ضبط FACTORY_OWNER_ID بمعرف مالك المصنع في ملف .env")
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
FACTORY_FORCE_CHANNEL = os.getenv("FACTORY_FORCE_CHANNEL", "").strip()
CHILD_FORCE_CHANNEL = os.getenv("CHILD_FORCE_CHANNEL", "").strip()
BOTS_DIR = ROOT / "bots"
BOTS_DIR.mkdir(exist_ok=True)
try:
    MAX_CHILD_BOTS = parse_child_bot_limit(os.getenv("FACTORY_MAX_CHILD_BOTS"))
except ValueError as exc:
    raise RuntimeError(str(exc)) from exc
logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
log = logging.getLogger("himaia_factory")


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def button(label: str, callback_data: str, style: str, icon_id: str):
    # Every factory button is explicitly styled and uses a catalog custom emoji.
    return InlineKeyboardButton(
        label, callback_data=callback_data, style=style,
        icon_custom_emoji_id=icon_id,
    )


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def menu():
    return InlineKeyboardMarkup([
        [button("صنع بوت جديد", "make", "success", "5397916757333654639")],
        [button("بوتاتي المصنوعة", "mybots", "success", "5282843764451195532"), button("حذف بوت", "delete", "danger", "5445267414562389170")],
        [button("تحديث بوت الحماية", "update", "success", "5375338737028841420")],
        [button("تشغيل البوت", "start_child", "success", "5348125953090403204"), button("إيقاف البوت", "stop_child", "danger", "5359543311897998264")],
        [button("معلومات الحساب", "info", "success", "5334544901428229844")],
        [button("لوحة مالك المصنع", "owner_stats", "success", "5341715473882955310")],
    ])


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def child_dir(user_id: int) -> Path:
    return BOTS_DIR / str(user_id)


def sync_child_files(folder: Path) -> None:
    """انسخ كل وحدات Python المطلوبة، وليس app.py وحده، حتى لا يتعطل البوت الفرعي."""
    required = ("app.py", "ui_3mh.py", "legacy_quran.py", "scheduled_locks.py", "legacy_compat.py", "legacy_runtime.py", "legacy_features.py", "legacy_content_filters.py", "legacy_command_adapter.py", "legacy_help_settings.py", "legacy_flash_protection.py", "legacy_ban_registry.py", "source_symbols.py", "verification.py", "custom_replies.py", "game_logic.py", "sqlite_utils.py", "text_styler.py")
    for filename in required:
        source = ROOT / filename
        if not source.is_file():
            raise FileNotFoundError(f"ملف تشغيل مطلوب غير موجود: {filename}")
        shutil.copy2(source, folder / filename)


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def pid_path(folder: Path) -> Path:
    return folder / "bot.pid"


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def process_alive(pid: int, folder: Path) -> bool:
    """Check liveness and ensure a reused PID is not mistaken for our child."""
    return child_process_matches(pid, folder)



# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def stop_child(folder: Path):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    pf = pid_path(folder)
    if not pf.exists():
        return
    try:
        pid = int(pf.read_text().strip())
        if process_alive(pid, folder):
            os.kill(pid, signal.SIGTERM)
            # Give polling loop a short graceful shutdown window, then force-stop.
            import time
            deadline = time.time() + 5
            while time.time() < deadline and process_alive(pid, folder):
                time.sleep(0.1)
            if process_alive(pid, folder): os.kill(pid, signal.SIGKILL)
    except ProcessLookupError:
        pass
    except Exception:
        log.exception("Could not stop child process")
    try:
        pf.unlink(missing_ok=True)
    except Exception:
        pass


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def start_child(folder: Path) -> bool:
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    env_file = folder / ".env"
    script = folder / "app.py"
    if not env_file.exists() or not script.exists():
        return False
    pf = pid_path(folder)
    if pf.exists():
        try:
            if process_alive(int(pf.read_text().strip()), folder):
                return True
        except Exception:
            pass
        pf.unlink(missing_ok=True)
    log_file = open(folder / "bot.log", "a", encoding="utf-8")
    child_env = os.environ.copy()
    child_env.update({k: str(v) for k, v in dotenv_values(env_file).items() if v is not None})
    try:
        proc = subprocess.Popen(
            [sys.executable, "app.py"], cwd=str(folder), env=child_env,
            stdin=subprocess.DEVNULL, stdout=log_file, stderr=subprocess.STDOUT,
            start_new_session=True,
        )
    finally:
        log_file.close()
    pf.write_text(str(proc.pid), encoding="utf-8")
    import time
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    time.sleep(0.7)
    if not process_alive(proc.pid, folder):
        pf.unlink(missing_ok=True)
        return False
    return True


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def token_is_valid(token: str):
    bot = Bot(token=token)
    try:
        await bot.initialize()
        return await bot.get_me()
    finally:
        try:
            await bot.shutdown()
        except Exception:
            pass


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def subscribed(update: Update, context: ContextTypes.DEFAULT_TYPE) -> bool:
    if not FACTORY_FORCE_CHANNEL:
        return True
    try:
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        member = await context.bot.get_chat_member(FACTORY_FORCE_CHANNEL, update.effective_user.id)
        return member.status in ("member", "administrator", "creator", "owner")
    except Exception:
        return False


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def start(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_chat.type != "private":
        return
    if not await subscribed(update, context):
        await rich_reply(update, context, f"اشترك أولاً في {FACTORY_FORCE_CHANNEL} ثم أرسل /start.")
        return
    await rich_reply(update, context, 
        " أهلاً بك في مصنع هِمايا\n"
        "من هنا تقدر تصنع بوت حماية خاص بيك، تديره وتحدثه.\n"
        "ملاحظة: أنشئ توكن البوت من @BotFather قبل اختيار صنع بوت.",
        reply_markup=menu(),
    )


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def callback(update: Update, context: ContextTypes.DEFAULT_TYPE):
    q = update.callback_query
    await q.answer()
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    uid = q.from_user.id
    folder = child_dir(uid)
    action = q.data
    if not await subscribed(update, context):
        await rich_edit_query(q, context, f"اشترك أولاً في {FACTORY_FORCE_CHANNEL} ثم أعد /start.")
        return
    if action == "home":
        await rich_edit_query(q, context, " مصنع هِمايا\nاختر العملية:", reply_markup=menu())
    elif action == "make":
        if folder.exists():
            await rich_edit_query(q, context, "عندك بوت مصنوع مسبقاً. تقدر تحدثه أو تحذفه من القائمة.", reply_markup=menu())
        elif registered_bot_count(BOTS_DIR) >= MAX_CHILD_BOTS:
            await rich_edit_query(q, context, f"وصل المصنع إلى الحد الأعلى ({MAX_CHILD_BOTS} بوت). تواصل مع مالك المصنع لزيادة السعة.", reply_markup=menu())
        else:
            context.user_data["await_token"] = True
            await rich_edit_query(q, context, "أرسل توكن البوت الذي أنشأته من @BotFather. لا ترسله لأي شخص آخر.", reply_markup=InlineKeyboardMarkup([[button("إلغاء", "cancel", "danger", "5210952531676504517")]]))
    elif action == "cancel":
        context.user_data.pop("await_token", None)
        await rich_edit_query(q, context, "تم الإلغاء.", reply_markup=menu())
    elif action == "mybots":
        if folder.exists() and (folder / ".env").exists():
            username = (folder / "bot.username").read_text(encoding="utf-8").strip() if (folder / "bot.username").exists() else "غير معروف"
            running = False
            try: running = process_alive(int(pid_path(folder).read_text().strip()), folder)
            except Exception: pass
            await rich_edit_query(q, context, f"بوتك المصنوع: @{username}\nالحالة: {'يعمل' if running else 'متوقف'}", reply_markup=menu())
        else:
            # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
            await rich_edit_query(q, context, "ما عندك بوت مصنوع حالياً.", reply_markup=menu())
    elif action == "delete":
        if not folder.exists():
            await rich_edit_query(q, context, "ما عندك بوت حتى تحذفه.", reply_markup=menu())
        else:
            await rich_edit_query(q, context, "متأكد تريد حذف بوتك وإيقافه؟", reply_markup=InlineKeyboardMarkup([[button("نعم، احذف", "delete_yes", "danger", "5445267414562389170"), button("لا", "home", "danger", "5210952531676504517")]]))
    elif action == "delete_yes":
        if folder.exists():
            stop_child(folder)
            shutil.rmtree(folder, ignore_errors=True)
        await rich_edit_query(q, context, "تم حذف ملفات بوتك وإيقافه.", reply_markup=menu())
    elif action == "start_child":
        if not folder.exists():
            await rich_edit_query(q, context, "ما عندك بوت مسجل.", reply_markup=menu())
        else:
            ok=start_child(folder)
            await rich_edit_query(q, context, "تم تشغيل البوت." if ok else "تعذر تشغيل البوت؛ راجع ملفاته.", reply_markup=menu())
    elif action == "stop_child":
        if not folder.exists():
            await rich_edit_query(q, context, "ما عندك بوت مسجل.", reply_markup=menu())
        else:
            stop_child(folder)
            await rich_edit_query(q, context, "تم إيقاف البوت.", reply_markup=menu())
    elif action == "info":
        me=await context.bot.get_me()
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        await rich_edit_query(q, context, f"معلومات حسابك في المصنع\nالاسم: {q.from_user.full_name}\nالمعرف: {uid}\nبوت المصنع: @{me.username or 'غير معروف'}", reply_markup=menu())
    elif action == "update":
        if not folder.exists():
            await rich_edit_query(q, context, "اصنع بوتاً أولاً حتى تقدر تحدثه.", reply_markup=menu())
        else:
            stop_child(folder)
            sync_child_files(folder)
            ok = start_child(folder)
            await rich_edit_query(q, context, "تم تحديث ملفات بوتك وإعادة تشغيله." if ok else "تم تحديث الملفات لكن تعذر تشغيل البوت؛ راجع bot.log.", reply_markup=menu())
    elif action == "owner_stats":
        if uid != OWNER_ID:
            await rich_edit_query(q, context, "هذا الأمر للمالك فقط.", reply_markup=menu()); return
        count = registered_bot_count(BOTS_DIR)
        running=sum(1 for p in BOTS_DIR.iterdir() if p.is_dir() and pid_path(p).exists() and process_alive(int(pid_path(p).read_text().strip()), p))
        await rich_edit_query(q, context, f" لوحة المصنع\nعدد البوتات: {count}\nالبوتات العاملة: {running}\nالمستخدمون المسجلون: {count}\nقناة الاشتراك: {FACTORY_FORCE_CHANNEL or 'غير مفعلة'}\n\nالأوامر الإدارية: /bots /startbot /stopbot /deletebot /updateall", reply_markup=menu())


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def receive_token(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_chat.type != "private" or not context.user_data.get("await_token"):
        return
    if not await subscribed(update, context):
        await rich_reply(update, context, f"اشترك أولاً في {FACTORY_FORCE_CHANNEL} ثم أعد /start.")
        return
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    token = (update.effective_message.text or "").strip()
    # Remove the credential-bearing message immediately; never leave a bot token in chat history.
    try:
        await update.effective_message.delete()
    except Exception:
        # Never retain or use a credential that remains visible in chat history.
        context.user_data.pop("await_token", None)
        log.exception("Could not delete the submitted token message; refusing token")
        await rich_reply(
            update,
            context,
            "تعذر حذف رسالة التوكن، لذلك رفضت استخدامها. احذف الرسالة يدوياً وألغِ هذا التوكن من BotFather وأنشئ توكناً جديداً قبل المحاولة.",
        )
        return
    if any(ch.isspace() for ch in token) or len(token) > 120 or len(token) < 30 or ":" not in token:
        await rich_reply(update, context, "صيغة التوكن غير صحيحة. أرسل توكن BotFather الصحيح أو /cancel.")
        return
    try:
        me = await token_is_valid(token)
    except Exception:
        await rich_reply(update, context, "التوكن غير صالح أو تعذر الاتصال. تأكد منه وحاول مجدداً.")
        return
    uid = update.effective_user.id
    folder = child_dir(uid)
    if folder.exists():
        context.user_data.pop("await_token", None)
        await rich_reply(update, context, "عندك بوت مسجل مسبقاً.", reply_markup=menu())
        return
    if not can_register_bot(BOTS_DIR, uid, MAX_CHILD_BOTS):
        context.user_data.pop("await_token", None)
        await rich_reply(update, context, f"وصل المصنع إلى الحد الأعلى ({MAX_CHILD_BOTS} بوت)، أو أن حسابك لديه بوت مسجل مسبقاً.")
        return

    # Build in a private staging directory, then atomically publish the complete bot.
    staging = BOTS_DIR / f".creating-{uid}"
    try:
        staging.mkdir(parents=False, exist_ok=False)
        (staging / "data").mkdir(exist_ok=True)
        sync_child_files(staging)
        env_text = (
            f"BOT_TOKEN={token}\n"
            f"DEVELOPER_ID={uid}\n"
            "DATABASE_PATH=data/himaia.sqlite3\n"
            f"FORCE_CHANNEL={CHILD_FORCE_CHANNEL}\n"
        )
        env_path = staging / ".env"
        env_path.write_text(env_text, encoding="utf-8")
        try:
            env_path.chmod(0o600)
            staging.chmod(0o700)
        except OSError:
            log.warning("Could not apply private permissions to staging bot folder")
        (staging / "bot.username").write_text(me.username or "", encoding="utf-8")
        if not can_register_bot(BOTS_DIR, uid, MAX_CHILD_BOTS):
            raise RuntimeError("factory capacity reached while creating bot")
        if folder.exists():
            raise FileExistsError("user bot folder appeared during creation")
        staging.rename(folder)
    except Exception:
        shutil.rmtree(staging, ignore_errors=True)
        context.user_data.pop("await_token", None)
        log.exception("Child bot files could not be created safely")
        await rich_reply(update, context, "تعذر إنشاء ملفات البوت بأمان. لم يتم تسجيله؛ راجع سجل المصنع وحاول لاحقاً.")
        return
    try:
        started = start_child(folder)
    except Exception:
        started = False
        log.exception("Child bot launch failed")
    context.user_data.pop("await_token", None)
    status = "وتم تشغيله على السيرفر." if started else "لكن تعذر تشغيله حالياً؛ ملفاتك محفوظة وتقدر تعيد تشغيله من القائمة."
    await rich_reply(update, context,
        f"اكتمل إنشاء بوتك.\nاسم البوت: @{me.username}\nرابطه: https://t.me/{me.username}\n{status}",
        reply_markup=menu(),
    )


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def owner_panel(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_user.id != OWNER_ID:
        await rich_reply(update, context, "هذا الأمر للمالك فقط."); return
    count = registered_bot_count(BOTS_DIR)
    running = 0
    for folder in BOTS_DIR.iterdir():
        if folder.is_dir() and pid_path(folder).exists():
            try: running += int(process_alive(int(pid_path(folder).read_text().strip()), folder))
            except Exception: pass
    await rich_reply(update, context, f" لوحة مالك المصنع\nالبوتات المسجلة: {count}\nالبوتات العاملة: {running}\nقناة اشتراك المصنع: {FACTORY_FORCE_CHANNEL or 'غير مفعلة'}")


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def list_bots(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_user.id != OWNER_ID:
        await rich_reply(update, context, "هذا الأمر للمالك فقط."); return
    lines=[]
    for folder in sorted(BOTS_DIR.iterdir()):
        if not folder.is_dir() or not (folder/".env").exists(): continue
        username=(folder/"bot.username").read_text(encoding="utf-8").strip() if (folder/"bot.username").exists() else "غير معروف"
        try: alive=process_alive(int(pid_path(folder).read_text().strip()), folder)
        except Exception: alive=False
        lines.append(f"المستخدم {folder.name} | @{username} | {'يعمل' if alive else 'متوقف'}")
    await rich_reply(update, context, "قائمة البوتات المصنوعة:\\n"+("\\n".join(lines) if lines else "لا توجد بوتات."))

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def manage_child(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_user.id != OWNER_ID:
        await rich_reply(update, context, "هذا الأمر للمالك فقط."); return
    if not context.args or not context.args[0].isdigit():
        await rich_reply(update, context, "اكتب رقم المستخدم بعد الأمر."); return
    folder=child_dir(int(context.args[0])); command=update.effective_message.text.split()[0]
    if not folder.exists():
        await rich_reply(update, context, "لا يوجد بوت لهذا المستخدم."); return
    if command=="/stopbot":
        stop_child(folder); message="تم إيقاف البوت."
    elif command=="/startbot":
        message="تم تشغيل البوت." if start_child(folder) else "تعذر تشغيل البوت."
    else:
        stop_child(folder); shutil.rmtree(folder,ignore_errors=True); message="تم حذف البوت وملفاته."
    await rich_reply(update, context, message)

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def update_all(update: Update, context: ContextTypes.DEFAULT_TYPE):
    if update.effective_user.id != OWNER_ID:
        await rich_reply(update, context, "هذا الأمر للمالك فقط."); return
    updated = 0
    for folder in BOTS_DIR.iterdir():
        if not folder.is_dir() or not (folder / ".env").exists():
            continue
        # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
        try:
            stop_child(folder)
            sync_child_files(folder)
            if start_child(folder): updated += 1
        except Exception:
            log.exception("Update failed for %s", folder.name)
    await rich_reply(update, context, f"تم تحديث ملفات {updated} بوتاً وإعادة تشغيلها.")


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def cancel(update: Update, context: ContextTypes.DEFAULT_TYPE):
    context.user_data.pop("await_token", None)
    await rich_reply(update, context, "تم الإلغاء.", reply_markup=menu())


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def post_init(app: Application):
    # إعادة تشغيل البوتات المسجلة بعد إعادة تشغيل المصنع.
    for folder in BOTS_DIR.iterdir():
        if folder.is_dir() and (folder / ".env").exists():
            try:
                sync_child_files(folder)
                # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
                start_child(folder)
            except Exception: log.exception("Could not restore child bot %s", folder.name)


# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def main():
    if not FACTORY_TOKEN:
        raise SystemExit("أضف FACTORY_BOT_TOKEN داخل ملف .env لتشغيل المصنع")
    if not OWNER_ID:
        raise SystemExit("أضف FACTORY_OWNER_ID داخل ملف .env")
    app = Application.builder().token(FACTORY_TOKEN).post_init(post_init).build()
    app.add_handler(CommandHandler("start", start))
    app.add_handler(CommandHandler("cancel", cancel))
    app.add_handler(CommandHandler("panel", owner_panel))
    app.add_handler(CommandHandler("updateall", update_all))
    app.add_handler(CommandHandler("bots", list_bots))
    app.add_handler(CommandHandler("startbot", manage_child))
    app.add_handler(CommandHandler("stopbot", manage_child))
    app.add_handler(CommandHandler("deletebot", manage_child))
    app.add_handler(CallbackQueryHandler(callback))
    app.add_handler(MessageHandler(filters.TEXT & ~filters.COMMAND, receive_token))
    app.run_polling(allowed_updates=Update.ALL_TYPES)


if __name__ == "__main__":
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    main()
