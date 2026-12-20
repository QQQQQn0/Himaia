"""Helpers for storing and replaying Telegram media replies.

3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
"""
import json

def custom_reply_media_payload(message):
    """Return a serializable Telegram media reference for legacy media replies."""
    if message.photo:
        return "photo", {"file_id": message.photo[-1].file_id, "caption": message.caption or ""}
    if message.video:
        return "video", {"file_id": message.video.file_id, "caption": message.caption or ""}
    if message.animation:
        return "animation", {"file_id": message.animation.file_id, "caption": message.caption or ""}
    if message.audio:
        return "audio", {"file_id": message.audio.file_id, "caption": message.caption or ""}
    if message.voice:
        return "voice", {"file_id": message.voice.file_id, "caption": message.caption or ""}
    if message.video_note:
        return "video_note", {"file_id": message.video_note.file_id}
    if message.document:
        return "document", {"file_id": message.document.file_id, "caption": message.caption or ""}
    if message.sticker:
        return "sticker", {"file_id": message.sticker.file_id}
    if message.contact:
        c = message.contact
        return "contact", {"phone_number": c.phone_number, "first_name": c.first_name,
                            "last_name": c.last_name or "", "vcard": c.vcard or ""}
    return None, None


async def send_custom_media_reply(ctx, chat_id, media_type, payload):
    """Send a saved media reply using the matching Telegram Bot API method."""
    p = json.loads(payload) if isinstance(payload, str) else payload
    method = {
        "photo": "send_photo", "video": "send_video", "animation": "send_animation",
        "audio": "send_audio", "voice": "send_voice", "video_note": "send_video_note",
        "document": "send_document", "sticker": "send_sticker", "contact": "send_contact",
    }.get(media_type)
    if not method:
        return False
    if media_type == "contact":
        await getattr(ctx.bot, method)(chat_id=chat_id, **p)
    else:
        kwargs = {"chat_id": chat_id, media_type if media_type != "video_note" else "video_note": p["file_id"]}
        if p.get("caption") and media_type in {"photo", "video", "animation", "audio", "document"}:
            kwargs["caption"] = p["caption"][:1024]
        await getattr(ctx.bot, method)(**kwargs)
    return True


