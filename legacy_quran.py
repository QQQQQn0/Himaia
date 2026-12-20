"""باحث القرآن المتوافق مع أوامر PHP القديمة.

يعتمد على Quran.com للبحث عن الآيات، وQuranEnc للتفسير والترجمة،
وMP3Quran v4 لفهرسة القراء وتشغيل التلاوات. لا يحتاج مفاتيح API.
"""
from __future__ import annotations

import html
import re
import unicodedata
from typing import Any
from urllib.parse import quote

import httpx

QURAN_SEARCH_URL = "https://api.quran.com/api/v4/search"
QURANENC_URL = "https://quranenc.com/api/v1"
MP3QURAN_URL = "https://api.mp3quran.net/v4"
TIMEOUT = httpx.Timeout(18.0, connect=6.0)


class QuranServiceError(RuntimeError):
    """رسالة آمنة لعرض أخطاء خدمات القرآن للمستخدم."""


def normalize_arabic(value: str) -> str:
    value = unicodedata.normalize("NFKD", value or "")
    value = "".join(ch for ch in value if unicodedata.category(ch) != "Mn")
    value = value.replace("ـ", "").replace("أ", "ا").replace("إ", "ا").replace("آ", "ا").replace("ٱ", "ا")
    value = value.replace("ى", "ي").replace("ؤ", "و").replace("ئ", "ي")
    return " ".join(value.casefold().split())


def _clean_text(value: Any, limit: int = 3000) -> str:
    raw = html.unescape(str(value or ""))
    raw = re.sub(r"<[^>]*>", "", raw)
    raw = re.sub(r"[\x00-\x08\x0b\x0c\x0e-\x1f]", "", raw)
    return raw.strip()[:limit]


def _data(payload: Any) -> Any:
    if isinstance(payload, dict):
        return payload.get("data", payload.get("result", payload))
    return payload


async def _get_json(url: str, params: dict[str, Any] | None = None) -> Any:
    try:
        async with httpx.AsyncClient(timeout=TIMEOUT, follow_redirects=True) as client:
            response = await client.get(url, params=params, headers={"User-Agent": "HimaiaTelegramBot/1.0"})
            response.raise_for_status()
            return response.json()
    except (httpx.TimeoutException, httpx.NetworkError):
        raise QuranServiceError("تعذر الاتصال بخدمة القرآن حالياً. حاول مرة أخرى بعد قليل.") from None
    except httpx.HTTPStatusError as exc:
        if exc.response.status_code == 404:
            raise QuranServiceError("لم أجد نتيجة مطابقة في المصدر.") from None
        if exc.response.status_code == 429:
            raise QuranServiceError("الخدمة مزدحمة حالياً. انتظر قليلاً ثم أعد المحاولة.") from None
        raise QuranServiceError("تعذر جلب بيانات القرآن من المصدر حالياً.") from None
    except (ValueError, TypeError):
        raise QuranServiceError("وصلت استجابة غير مفهومة من خدمة القرآن.") from None


def _search_results(payload: Any) -> list[dict[str, Any]]:
    if not isinstance(payload, dict):
        return []
    search = payload.get("search", payload)
    rows = search.get("results", []) if isinstance(search, dict) else []
    return [row for row in rows if isinstance(row, dict)] if isinstance(rows, list) else []


async def search_verses(query: str, limit: int = 5) -> list[dict[str, str]]:
    query = (query or "").strip()
    if not query or len(query) > 180:
        raise QuranServiceError("أرسل عبارة قرآنية بين حرف واحد و180 حرفاً.")
    payload = await _get_json(QURAN_SEARCH_URL, {"q": query, "size": max(1, min(limit, 10)), "language": "ar"})
    rows = _search_results(payload)
    results = []
    for row in rows[:limit]:
        key = str(row.get("verse_key") or row.get("verse", {}).get("verse_key") or "")
        text = _clean_text(row.get("text") or row.get("verse", {}).get("text") or "")
        if key and text:
            results.append({"verse_key": key, "text": text})
    if not results:
        raise QuranServiceError("لم أعثر على آية مطابقة. جرّب كتابة جزء أوضح من الآية.")
    return results


async def _find_tafsir_key(kind: str) -> str:
    payload = await _get_json(f"{QURANENC_URL}/tafsirs/list/ar", {"localization": "ar"})
    if isinstance(payload, dict):
        rows = payload.get("tafsirs", payload.get("translations", payload.get("data", [])))
    else:
        rows = payload
    if not isinstance(rows, list):
        rows = []
    candidates = []
    for row in rows:
        if not isinstance(row, dict):
            continue
        key = str(row.get("key") or row.get("translation_key") or "")
        title = normalize_arabic(str(row.get("title") or row.get("name") or ""))
        if not key:
            continue
        if kind == "muyassar" and ("ميسر" in title or "muyassar" in key.casefold()):
            candidates.append(key)
        elif kind == "jalalayn" and ("جلال" in title or "jalal" in key.casefold()):
            candidates.append(key)
    if candidates:
        return candidates[0]
    # المفتاح الموثق في موسوعة القرآن الكريم للتفسير الميسر.
    if kind == "muyassar":
        return "arabic_moyassar"
    # لا نخمن مفتاح الجلالين إذا لم يظهر في دليل الخدمة.
    raise QuranServiceError("مصدر تفسير الجلالين غير متاح حالياً في فهرس QuranEnc.")


async def get_tafsir(verse_key: str, kind: str) -> str:
    try:
        surah, ayah = (int(part) for part in verse_key.split(":", 1))
    except (TypeError, ValueError):
        raise QuranServiceError("تعذر قراءة رقم الآية.") from None
    if not 1 <= surah <= 114 or ayah < 1:
        raise QuranServiceError("رقم السورة أو الآية غير صحيح.")
    key = await _find_tafsir_key(kind)
    payload = await _get_json(f"{QURANENC_URL}/tafsir/aya/{quote(key, safe='')}/{surah}/{ayah}")
    rows = payload
    if isinstance(payload, dict):
        rows = payload.get("tafsir", payload.get("data", payload.get("result", payload)))
    if isinstance(rows, dict):
        rows = [rows]
    if not isinstance(rows, list):
        raise QuranServiceError("لم يُرجع مصدر التفسير نصاً لهذه الآية.")
    blocks = []
    for row in rows:
        if isinstance(row, dict):
            text = _clean_text(row.get("text") or row.get("tafsir") or row.get("content"), 2800)
            if text:
                blocks.append(text)
    if not blocks:
        raise QuranServiceError("لا يتوفر تفسير لهذه الآية في المصدر حالياً.")
    return "\n\n".join(blocks)[:3500]


async def get_english_translation(verse_key: str) -> str:
    try:
        surah, ayah = (int(part) for part in verse_key.split(":", 1))
    except (TypeError, ValueError):
        raise QuranServiceError("تعذر قراءة رقم الآية.") from None
    payload = await _get_json(f"{QURANENC_URL}/translation/aya/english_saheeh/{surah}/{ayah}")
    if isinstance(payload, dict):
        row = payload.get("translation", payload.get("data", payload))
        if isinstance(row, dict):
            row = row.get("translation", row.get("text", ""))
    else:
        row = ""
    text = _clean_text(row, 3000)
    if not text:
        raise QuranServiceError("لم تتوفر الترجمة الإنجليزية لهذه الآية.")
    return text


async def find_reciter(query: str) -> dict[str, str]:
    payload = await _get_json(f"{MP3QURAN_URL}/reciters", {"q": query.strip(), "all": "true", "locale": "ar"})
    rows = _data(payload)
    if isinstance(rows, dict):
        rows = rows.get("reciters", rows.get("items", []))
    if not isinstance(rows, list):
        rows = []
    wanted = normalize_arabic(query)
    valid = [r for r in rows if isinstance(r, dict) and r.get("code")]
    if not valid:
        raise QuranServiceError("لم أجد هذا القارئ في فهرس التلاوات.")
    valid.sort(key=lambda r: (normalize_arabic(str(r.get("name", ""))) != wanted, -int(r.get("recitation_count") or 0)))
    item = valid[0]
    return {"code": str(item["code"]), "name": _clean_text(item.get("name") or query, 100)}


async def find_surah(query: str) -> dict[str, Any]:
    query = (query or "").strip()
    if query.isdigit():
        number = int(query)
        if 1 <= number <= 114:
            return {"number": number, "name": f"السورة رقم {number}"}
        raise QuranServiceError("رقم السورة يجب أن يكون من 1 إلى 114.")
    payload = await _get_json(f"{MP3QURAN_URL}/surahs", {"all": "true", "locale": "ar"})
    rows = _data(payload)
    if isinstance(rows, dict):
        rows = rows.get("surahs", rows.get("items", []))
    if not isinstance(rows, list):
        raise QuranServiceError("تعذر تحميل قائمة السور.")
    wanted = normalize_arabic(query)
    for row in rows:
        if not isinstance(row, dict):
            continue
        name = normalize_arabic(str(row.get("name") or row.get("name_ar") or ""))
        if name == wanted:
            return {"number": int(row.get("number")), "name": _clean_text(row.get("name") or query, 100)}
    for row in rows:
        if not isinstance(row, dict):
            continue
        name = normalize_arabic(str(row.get("name") or row.get("name_ar") or ""))
        if wanted and (wanted in name or name in wanted):
            return {"number": int(row.get("number")), "name": _clean_text(row.get("name") or query, 100)}
    raise QuranServiceError("لم أتعرف على اسم السورة. أرسل الاسم كما هو أو رقمها من 1 إلى 114.")


async def get_recitation_audio(reciter_query: str, surah_query: str) -> tuple[str, str, str]:
    reciter = await find_reciter(reciter_query)
    surah = await find_surah(surah_query)
    payload = await _get_json(f"{MP3QURAN_URL}/recitations", {"reciter": reciter["code"], "all": "true", "locale": "ar"})
    rows = _data(payload)
    if isinstance(rows, dict):
        rows = rows.get("recitations", rows.get("items", []))
    if not isinstance(rows, list):
        rows = []
    for recitation in rows:
        if not isinstance(recitation, dict) or not recitation.get("code"):
            continue
        coverage = recitation.get("coverage") or {}
        available = coverage.get("surahs") if isinstance(coverage, dict) else None
        if isinstance(available, list) and surah["number"] not in available:
            continue
        try:
            audio_payload = await _get_json(
                f"{MP3QURAN_URL}/recitations/{quote(str(recitation['code']), safe='/')}/surahs/{surah['number']}"
            )
        except QuranServiceError:
            continue
        data = _data(audio_payload)
        files = data.get("files", {}) if isinstance(data, dict) else {}
        original = files.get("original", {}) if isinstance(files, dict) else {}
        url = str(original.get("url") or "") if isinstance(original, dict) else ""
        if url.startswith("https://"):
            return url, reciter["name"], surah["name"]
    raise QuranServiceError("هذه السورة غير متوفرة لهذا القارئ. جرّب قارئاً آخر أو سورة أخرى.")


async def handle_quran_message(update, ctx, text: str) -> bool:
    """Route legacy Quran commands and their follow-up messages."""
    message = update.effective_message
    chat = update.effective_chat
    if not message or not chat:
        return False
    state = ctx.user_data.get("himaia_quran_flow")
    if state and state.get("chat_id") != chat.id:
        state = None
    commands = {
        "بحث": "search",
        "الميسر": "muyassar",
        "الجلالين": "jalalayn",
        "شرح بالإنجليزية": "english",
        "شرح بالانجليزية": "english",
    }
    if text in ("عودة", "رجوع") and state:
        ctx.user_data.pop("himaia_quran_flow", None)
        await message.reply_text("تمت العودة. أوامر الباحث: بحث، الميسر، الجلالين، شرح بالإنجليزية، بحث صوتي.")
        return True
    if text == "بحث صوتي":
        ctx.user_data["himaia_quran_flow"] = {"chat_id": chat.id, "step": "reciter"}
        await message.reply_text("اختر اسم القارئ، مثال: محمود خليل الحصري أو ماهر المعيقلي.")
        return True
    if text in commands:
        ctx.user_data["himaia_quran_flow"] = {"chat_id": chat.id, "step": commands[text]}
        prompts = {
            "search": "أرسل جزءاً من الآية للبحث عنها.",
            "muyassar": "أرسل جزءاً من الآية لعرض تفسير الميسر.",
            "jalalayn": "أرسل جزءاً من الآية لعرض تفسير الجلالين.",
            "english": "أرسل جزءاً من الآية لعرض شرحها باللغة الإنجليزية.",
        }
        await message.reply_text(prompts[commands[text]])
        return True
    if not state or not text:
        return False
    step = state.get("step")
    if step == "reciter":
        state["reciter"] = text[:100]
        state["step"] = "surah"
        await message.reply_text("تم اختيار القارئ. أرسل اسم السورة أو رقمها من 1 إلى 114.")
        return True
    if step == "surah":
        ctx.user_data.pop("himaia_quran_flow", None)
        try:
            url, reciter_name, surah_name = await get_recitation_audio(state["reciter"], text)
            await ctx.bot.send_audio(
                chat_id=chat.id, audio=url,
                caption=f"تلاوة سورة {surah_name}\nالقارئ: {reciter_name}\nالمصدر: MP3Quran.net",
                reply_to_message_id=message.message_id,
            )
        except QuranServiceError as exc:
            await message.reply_text(str(exc))
        return True
    ctx.user_data.pop("himaia_quran_flow", None)
    try:
        results = await search_verses(text, limit=5)
        if step == "search":
            for item in results:
                await message.reply_text(f"﴿ {item['text']} ﴾\n📖 سورة وآية: {item['verse_key']}\nالمصدر: Quran.com")
            return True
        for item in results[:3]:
            if step in ("muyassar", "jalalayn"):
                tafsir = await get_tafsir(item["verse_key"], step)
                title = "التفسير الميسر" if step == "muyassar" else "تفسير الجلالين"
                body = f"﴿ {item['text']} ﴾\n📖 {item['verse_key']}\n\n{title}:\n{tafsir}\n\nالمصدر: QuranEnc.com"
            elif step == "english":
                translation = await get_english_translation(item["verse_key"])
                body = f"﴿ {item['text']} ﴾\n📖 {item['verse_key']}\n\nEnglish meaning:\n{translation}\n\nالمصدر: QuranEnc.com"
            else:
                return False
            await message.reply_text(body[:4000])
    except QuranServiceError as exc:
        await message.reply_text(str(exc))
    return True
