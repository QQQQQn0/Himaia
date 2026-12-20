"""Helpers for callback-based new-member verification."""
from __future__ import annotations


def verification_callback_data(chat_id: int, user_id: int) -> str:
    value = f"verify:{int(chat_id)}:{int(user_id)}"
    if len(value.encode("utf-8")) > 64:
        raise ValueError("verification callback data exceeds Telegram limit")
    return value


def parse_verification_callback_data(value: str):
    parts = (value or "").split(":")
    if len(parts) != 3 or parts[0] != "verify":
        return None
    try:
        chat_id, user_id = int(parts[1]), int(parts[2])
    except (TypeError, ValueError):
        return None
    if chat_id >= 0 or user_id <= 0:
        return None
    return chat_id, user_id


def default_member_permissions_snapshot(chat_permissions=None) -> dict:
    """Preserve the group's default permissions, with a safe allow-all fallback."""
    if chat_permissions is not None:
        try:
            values = chat_permissions.to_dict()
            if isinstance(values, dict) and values:
                return values
        except Exception:
            pass
    return {
        "can_send_messages": True,
        "can_send_audios": True,
        "can_send_documents": True,
        "can_send_photos": True,
        "can_send_videos": True,
        "can_send_video_notes": True,
        "can_send_voice_notes": True,
        "can_send_polls": True,
        "can_send_other_messages": True,
        "can_add_web_page_previews": True,
    }


def verification_restriction_permissions() -> dict:
    return {
        "can_send_messages": False,
        "can_send_audios": False,
        "can_send_documents": False,
        "can_send_photos": False,
        "can_send_videos": False,
        "can_send_video_notes": False,
        "can_send_voice_notes": False,
        "can_send_polls": False,
        "can_send_other_messages": False,
        "can_add_web_page_previews": False,
    }
