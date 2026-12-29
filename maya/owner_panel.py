"""Owner-only control panel for Raawi."""
# 3MH TECHNOLOGIES-inspired button styling (Bot API button style/custom icon fields).
import asyncio

from telegram import InlineKeyboardButton, InlineKeyboardMarkup, Update
from telegram.ext import ContextTypes

from . import db
from .config import OWNER_ID, BOT_NAME
from .utils import reply

def _button(label, callback, style="primary", icon=None):
    # Button styling is supported by current Telegram clients; avoid hard-coded
    # custom-emoji IDs because invalid IDs can make the whole keyboard fail.
    return InlineKeyboardButton(label, callback_data=callback, api_kwargs={"style": style, "icon_custom_emoji_id": icon or "5334544901428229844"})

def _kb():
    return InlineKeyboardMarkup([
        [_button("إحصائيات البوت", "raawi:stats", icon="5422439311196834318"),
         _button("المجموعات", "raawi:groups", icon="5282843764451195532")],
        [_button("إذاعة رسالة", "raawi:broadcast", style="success", icon="5253742260054409879"),
         _button("الاشتراك الإجباري", "raawi:force", style="success", icon="5296369303661067030")],
        [_button("تحديث اللوحة", "raawi:home", icon="5375338737028841420")],
    ])

async def owner_panel(update: Update, context: ContextTypes.DEFAULT_TYPE):
    user = update.effective_user
    if not user or user.id != OWNER_ID or update.effective_chat.type != "private":
        return
    await update.effective_message.reply_text(
        f"لوحة مالك {BOT_NAME}\nاختر القسم المطلوب من الأزرار أدناه.",
        reply_markup=_kb(),
    )

async def owner_callbacks(update: Update, context: ContextTypes.DEFAULT_TYPE):
    q = update.callback_query
    if not q:
        return
    if not q.from_user or q.from_user.id != OWNER_ID:
        await q.answer("هذه اللوحة للمالك فقط.", show_alert=True)
        return
    await q.answer()
    action = (q.data or "").split(":", 1)[-1]
    if action in ("home", ""):
        return await q.edit_message_text(f"لوحة مالك {BOT_NAME}\nاختر القسم المطلوب.", reply_markup=_kb())
    if action == "stats":
        st = db.dashboard_stats()
        return await q.edit_message_text(
            f"إحصائيات {BOT_NAME}\n\nالمستخدمون المسجلون: {st['users']}\nالمجموعات المسجلة: {st['groups']}",
            reply_markup=_kb(),
        )
    if action == "groups":
        return await q.edit_message_text(
            f"عدد المجموعات المسجلة: {db.dashboard_stats()['groups']}\n"
            "تُسجل المجموعة تلقائياً عند وصول رسالة للبوت.",
            reply_markup=_kb(),
        )
    if action == "broadcast":
        context.user_data["raawi_owner_state"] = "broadcast"
        return await q.edit_message_text(
            "أرسل الآن نص الإذاعة. سيتم إرسالها للمستخدمين والمجموعات التي سبق أن تفاعلت مع البوت.",
            reply_markup=InlineKeyboardMarkup([[_button("إلغاء", "raawi:home", style="danger", icon="5445267414562389170")]]),
        )
    if action == "force":
        current = db.get_global("force_channel", "")
        context.user_data["raawi_owner_state"] = "force_channel"
        return await q.edit_message_text(
            f"القناة الحالية: {current or 'غير مفعّل'}\n"
            "أرسل @username للقناة لتفعيل الاشتراك الإجباري، أو أرسل (تعطيل) لإيقافه.\n"
            "يجب إضافة البوت إلى القناة ومنحه صلاحية الاطلاع على الأعضاء.",
            reply_markup=InlineKeyboardMarkup([[_button("رجوع", "raawi:home", icon="5334544901428229844")]]),
        )

async def owner_private_input(update: Update, context: ContextTypes.DEFAULT_TYPE):
    user = update.effective_user
    if not user or user.id != OWNER_ID or update.effective_chat.type != "private":
        return
    state = context.user_data.get("raawi_owner_state")
    if not state or not update.effective_message or not update.effective_message.text:
        return
    context.user_data["raawi_skip_next_dispatch"] = True
    text = update.effective_message.text.strip()
    if state == "force_channel":
        if text.lower() in ("تعطيل", "ايقاف", "إيقاف"):
            db.set_global("force_channel", "")
            await update.effective_message.reply_text("تم إيقاف الاشتراك الإجباري.", reply_markup=_kb())
        elif text.startswith("@") and len(text) > 2 and " " not in text:
            try:
                channel = await context.bot.get_chat(text)
                bot_member = await context.bot.get_chat_member(channel.id, context.bot.id)
                if channel.type != "channel" or bot_member.status not in ("administrator", "creator"):
                    raise ValueError("البوت ليس مشرفاً في القناة")
            except Exception:
                await update.effective_message.reply_text(
                    "ما كدرت أتحقق من القناة. تأكد من اليوزر وأن البوت مضاف مشرفاً بالقناة، وبعدها جرّب مرة ثانية."
                )
                return
            db.set_global("force_channel", text)
            await update.effective_message.reply_text(
                f"تم التحقق وحفظ قناة الاشتراك: {text}", reply_markup=_kb()
            )
        else:
            await update.effective_message.reply_text("أرسل يوزر قناة يبدأ بـ @ أو كلمة تعطيل.")
            return
        context.user_data.pop("raawi_owner_state", None)
        return
    if state == "broadcast":
        context.user_data.pop("raawi_owner_state", None)
        targets = db.broadcast_targets()
        sent = failed = 0
        for chat_id in targets:
            try:
                await context.bot.send_message(chat_id=chat_id, text=text)
                sent += 1
                await asyncio.sleep(0.05)
            except Exception:
                failed += 1
        await update.effective_message.reply_text(
            f"انتهت الإذاعة.\nتم الإرسال: {sent}\nتعذر الإرسال: {failed}",
            reply_markup=_kb(),
        )

async def check_forced_subscription(update: Update, context: ContextTypes.DEFAULT_TYPE) -> bool:
    user, chat = update.effective_user, update.effective_chat
    if not user or not chat or user.id == OWNER_ID:
        return True
    channel = db.get_global("force_channel", "")
    if not channel:
        return True
    try:
        member = await context.bot.get_chat_member(channel, user.id)
        if member.status in ("member", "administrator", "creator", "owner"):
            return True
        if member.status == "restricted" and getattr(member, "is_member", False):
            return True
    except Exception:
        pass
    link = "https://t.me/" + channel.lstrip("@")
    await update.effective_message.reply_text(
        f"لازم تشترك بالقناة أولاً حتى تستخدم {BOT_NAME}.\n{link}",
        disable_web_page_preview=True,
    )
    return False
