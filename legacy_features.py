"""وظائف التوافق الإضافية مع أوامر هِمايا القديمة.

لا يحتوي هذا الملف على مفاتيح أو أسرار. خدمات الترجمة تتطلب
YANDEX_TRANSLATE_API_KEY في بيئة التشغيل.
"""
from __future__ import annotations

import os
from typing import Optional

import httpx

LANGUAGES = {
    "ar": ("العربية", "ar"),
    "عربي": ("العربية", "ar"),
    "العربية": ("العربية", "ar"),
    "en": ("الإنجليزية", "en"),
    "انكليزي": ("الإنجليزية", "en"),
    "إنجليزي": ("الإنجليزية", "en"),
    "الانجليزية": ("الإنجليزية", "en"),
    "fa": ("الفارسية", "fa"),
    "فارسي": ("الفارسية", "fa"),
    "الفارسية": ("الفارسية", "fa"),
    "ru": ("الروسية", "ru"),
    "روسي": ("الروسية", "ru"),
    "الروسية": ("الروسية", "ru"),
    "tr": ("التركية", "tr"),
    "تركي": ("التركية", "tr"),
    "التركية": ("التركية", "tr"),
}

YANDEX_TRANSLATE_URL = "https://translate.yandex.net/api/v1.5/tr.json/translate"


def resolve_language(value: str) -> Optional[tuple[str, str]]:
    """Return (Arabic display name, provider code) for a supported language."""
    return LANGUAGES.get((value or "").strip().casefold())


def translation_request_params(api_key: str, text: str, language_code: str) -> dict[str, str]:
    """Build provider parameters without ever logging or exposing the API key."""
    if not api_key or not api_key.strip():
        raise ValueError("مفتاح خدمة الترجمة غير مضبوط.")
    if language_code not in {"ar", "en", "fa", "ru", "tr"}:
        raise ValueError("لغة الترجمة غير مدعومة.")
    clean_text = (text or "").strip()
    if not clean_text:
        raise ValueError("لا يوجد نص لترجمته.")
    if len(clean_text) > 4000:
        raise ValueError("النص طويل جداً؛ الحد الأقصى 4000 حرف.")
    return {
        "key": api_key.strip(),
        "text": clean_text,
        "lang": language_code,
        "format": "plain",
    }


async def translate_replied_message(update, ctx, language_value: str) -> bool:
    """Translate the replied-to text/caption; return False for unrelated messages."""
    message = update.effective_message
    if not message:
        return False
    language = resolve_language(language_value)
    if not language:
        return False

    target_name, language_code = language
    source_message = message.reply_to_message
    if not source_message:
        await message.reply_text("استخدم أمر الترجمة بالرد على الرسالة التي تريد ترجمتها.")
        return True

    source_text = source_message.text or source_message.caption or ""
    if not source_text.strip():
        await message.reply_text("الرسالة المحددة لا تحتوي على نص قابل للترجمة.")
        return True

    api_key = os.getenv("YANDEX_TRANSLATE_API_KEY", "").strip()
    if not api_key:
        await message.reply_text(
            "خدمة الترجمة غير مهيأة حالياً. أضف YANDEX_TRANSLATE_API_KEY إلى متغيرات البيئة."
        )
        return True

    try:
        params = translation_request_params(api_key, source_text, language_code)
        async with httpx.AsyncClient(timeout=httpx.Timeout(15.0, connect=5.0)) as client:
            response = await client.get(YANDEX_TRANSLATE_URL, params=params)
            response.raise_for_status()
            payload = response.json()
        if payload.get("code") != 200 or not payload.get("text"):
            await message.reply_text("تعذر إتمام الترجمة من مزود الخدمة.")
            return True
        translated = "\n".join(str(part) for part in payload["text"] if part)
        if not translated.strip():
            await message.reply_text("لم تُرجع خدمة الترجمة نصاً.")
            return True
        await message.reply_text(
            f"الترجمة إلى {target_name}:\n{translated[:4000]}",
            reply_to_message_id=source_message.message_id,
        )
    except (httpx.TimeoutException, httpx.NetworkError):
        await message.reply_text("تعذر الاتصال بخدمة الترجمة. حاول مرة أخرى لاحقاً.")
    except httpx.HTTPStatusError:
        await message.reply_text("رفض مزود الترجمة الطلب؛ تحقق من صلاحية مفتاح الخدمة.")
    except (ValueError, TypeError):
        await message.reply_text("تعذر قراءة نتيجة الترجمة.")
    return True
