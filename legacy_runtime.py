"""Compatibilidad de info.php, sudo.php y username.php mediante configuración Python segura."""
from __future__ import annotations

import os
import re
from typing import Any


class ConfigurationError(ValueError):
    """Configuración crítica inválida; se evita arrancar con permisos ambiguos."""


def _value(*names: str, default: str = "") -> str:
    for name in names:
        value = os.getenv(name)
        if value is not None and value.strip():
            return value.strip()
    return default


def _id(value: str, key: str, *, required: bool = False) -> int:
    if not value:
        if required:
            raise ConfigurationError(f"يجب ضبط {key} في ملف .env")
        return 0
    try:
        result = int(value)
    except (TypeError, ValueError):
        raise ConfigurationError(f"قيمة {key} يجب أن تكون رقماً صحيحاً.")
    if result == 0 and not required:
        return 0
    if result < 0:
        raise ConfigurationError(f"قيمة {key} يجب أن تكون أكبر من صفر.")
    return result


def _ids(value: str) -> list[int]:
    result: set[int] = set()
    for raw in filter(None, (part.strip() for part in value.split(","))):
        try:
            number = int(raw)
        except (TypeError, ValueError):
            continue
        if number > 0:
            result.add(number)
    return sorted(result)


def _username(value: str, fallback: str = "") -> str:
    value = (value or "").strip().lstrip("@")
    if not value:
        return fallback
    if not re.fullmatch(r"[A-Za-z0-9_]{5,32}", value):
        raise ConfigurationError("اسم المستخدم في إعدادات البوت غير صالح.")
    return "@" + value


def build_runtime_config() -> dict[str, Any]:
    """بديل موحد لملفات الإعداد القديمة، دون تضمين أي سر داخل المستودع."""
    developer_id = _id(_value("DEVELOPER_ID", "OWNER_ID"), "DEVELOPER_ID")
    sudo_ids = set(_ids(_value("SUDO_IDS")))
    legacy_sudo = _value("SUDO_ID")
    if legacy_sudo:
        sudo_ids.update(_ids(legacy_sudo))
    factory_owner_raw = _value("FACTORY_OWNER_ID", default=str(developer_id))
    return {
        "bot_token": _value("BOT_TOKEN"),
        "developer_id": developer_id,
        "developer_name": _value("DEVELOPER_NAME", default="مسؤول المشروع"),
        "developer_username": _username(_value("DEVELOPER_USERNAME"), "@cv3zw"),
        "developer_channel": _value("DEVELOPER_CHANNEL", default="https://t.me/LaaEooo"),
        "sudo_ids": sorted(sudo_ids),
        "force_channel": _value("FORCE_CHANNEL"),
        "factory_token": _value("FACTORY_BOT_TOKEN"),
        "factory_owner_id": _id(factory_owner_raw, "FACTORY_OWNER_ID"),
        "bot_username": _username(_value("BOT_USERNAME")),
        "bot_display_name": _value("BOT_DISPLAY_NAME", default="هِمايا"),
    }


def public_bot_profile(config: dict[str, Any], live_username: str = "") -> dict[str, str]:
    """بيانات العرض العامة فقط؛ لا تعيد التوكنات أو المعرفات السرية."""
    username = _username(live_username) if live_username else config.get("bot_username", "")
    return {
        "name": str(config.get("bot_display_name") or "هِمايا")[:64],
        "username": username or "",
        "developer_name": str(config.get("developer_name") or "مسؤول المشروع")[:80],
        "developer_username": str(config.get("developer_username") or "@cv3zw"),
        "developer_channel": str(config.get("developer_channel") or ""),
    }
