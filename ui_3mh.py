# ================================================
# Project maintainer: @cv3zw | Channel: https://t.me/LaaEooo
# 3MH TECHNOLOGIES
# Telegram: t.me/j49_c
# Website : 3mh.pages.dev
# ================================================
import html as _html
import re as _re
import httpx

EMOJI_IDS = {
    '⚡️': '5456140674028019486',
    '☄️': '5224607267797606837',
    '⛔️': '5260293700088511294',
    '❗️': '5274099962655816924',
    '‼️': '5440660757194744323',
    '⁉️': '5314504236132747481',
    '⚠️': '5420323339723881652',
    '✔️': '5206607081334906820',
    '▶️': '5348125953090403204',
    '➡️': '5416117059207572332',
    '🗣️': '5460795800101594035',
    'ℹ️': '5334544901428229844',
    '⭐️': '5438496463044752972',
    '✉️': '5253742260054409879',
    '⚙️': '5341715473882955310',
    '⬇️': '5406745015365943482',
    '☀️': '5402477260982731644',
    '❄️': '5449449325434266744',
    '✏️': '5395444784611480792',
    '👀': '5210956306952758910',
    '🙂': '5461117441612462242',
    '🛍': '5406683434124859552',
    '🚫': '5240241223632954241',
    '❓': '5452069934089641166',
    '🌐': '5447410659077661506',
    '💬': '5443038326535759644',
    '💭': '5467538555158943525',
    '📊': '5231200819986047254',
    '🔼': '5449683594425410231',
    '🔽': '5447183459602669338',
    '🕯': '5451882707875276247',
    '📈': '5244837092042750681',
    '📉': '5246762912428603768',
    '❌': '5210952531676504517',
    '🆒': '5222079954421818267',
    '🔔': '5458603043203327669',
    '🥸': '5391112412445288650',
    '🤡': '5269531045165816230',
    '🫦': '5395444514028529554',
    '📌': '5397782960512444700',
    '💵': '5409048419211682843',
    '💸': '5231005931550030290',
    '💱': '5402186569006210455',
    '🔴': '5411225014148014586',
    '🟢': '5416081784641168838',
    '🔥': '5424972470023104089',
    '💥': '5276032951342088188',
    '🎙': '5294339927318739359',
    '🎤': '5224736245665511429',
    '📣': '5424818078833715060',
    '🤫': '5431609822288033666',
    '👎': '5449875686837726134',
    '🔍': '5231012545799666522',
    '🛡': '5251203410396458957',
    '🔗': '5271604874419647061',
    '🖥': '5282843764451195532',
    '©': '5323442290708985472',
    '👍': '5337080053119336309',
    '⏸': '5359543311897998264',
    '💯': '5341498088408234504',
    '🔄': '5375338737028841420',
    '🔝': '5415655814079723871',
    '🆕': '5382357040008021292',
    '🔜': '5440621591387980068',
    '📍': '5391032818111363540',
    '➕': '5397916757333654639',
    '💎': '5427168083074628963',
    '✨': '5325547803936572038',
    '👑': '5217822164362739968',
    '🗑': '5445267414562389170',
    '🔖': '5222444124698853913',
    '🔒': '5296369303661067030',
    '😮': '5303479226882603449',
    '📎': '5305265301917549162',
    '🎮': '5361741454685256344',
    '🔈': '5388632425314140043',
    '⌛': '5386367538735104399',
    '🌧': '5399913388845322366',
    '🌛': '5449569374065152798',
    '🌈': '5409109841538994759',
    '💧': '5393512611968995988',
    '🗓': '5413879192267805083',
    '💡': '5422439311196834318',
    '🥇': '5440539497383087970',
    '🥈': '5447203607294265305',
    '🥉': '5453902265922376865',
    '🎵': '5463107823946717464',
    '🆓': '5406756500108501710',
    '🚨': '5395695537687123235',
    '🏠': '5416041192905265756',
    '🚩': '5460755126761312667',
    '🎉': '5461151367559141950',
}
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
_EMOJI_RE = _re.compile(r"[\U0001F000-\U0001FAFF\u2600-\u27BF\u2B00-\u2BFF\u2300-\u23FF\u2190-\u21FF\u2900-\u297F\u00A9\u00AE\u203C\u2049\u2122\u2139\u3030\u303D\u3297\u3299\uFE0F\u200D]")
EMOJI_TOKENS = {
    "[[3MH:e1f440]]": ('👀', '5210956306952758910'),
    "[[3MH:e1f642]]": ('🙂', '5461117441612462242'),
    "[[3MH:e26a1-fe0f]]": ('⚡️', '5456140674028019486'),
    "[[3MH:e2604-fe0f]]": ('☄️', '5224607267797606837'),
    "[[3MH:e1f6cd]]": ('🛍', '5229064374403998351'),
    "[[3MH:e26d4-fe0f]]": ('⛔️', '5260293700088511294'),
    "[[3MH:e1f6ab]]": ('🚫', '5240241223632954241'),
    "[[3MH:e2757-fe0f]]": ('❗️', '5274099962655816924'),
    "[[3MH:e203c-fe0f]]": ('‼️', '5440660757194744323'),
    "[[3MH:e2049-fe0f]]": ('⁉️', '5314504236132747481'),
    "[[3MH:e2753]]": ('❓', '5436113877181941026'),
    "[[3MH:e26a0-fe0f]]": ('⚠️', '5447644880824181073'),
    "[[3MH:e1f310]]": ('🌐', '5447410659077661506'),
    "[[3MH:e1f4ac]]": ('💬', '5443038326535759644'),
    "[[3MH:e1f4ad]]": ('💭', '5467538555158943525'),
    "[[3MH:e1f4ca]]": ('📊', '5231200819986047254'),
    "[[3MH:e1f53c]]": ('🔼', '5449683594425410231'),
    "[[3MH:e1f53d]]": ('🔽', '5447183459602669338'),
    "[[3MH:e1f56f]]": ('🕯', '5451882707875276247'),
    "[[3MH:e1f4c8]]": ('📈', '5244837092042750681'),
    "[[3MH:e1f4c9]]": ('📉', '5246762912428603768'),
    "[[3MH:e2714-fe0f]]": ('✔️', '5206607081334906820'),
    "[[3MH:e274c]]": ('❌', '5210952531676504517'),
    "[[3MH:e1f192]]": ('🆒', '5222079954421818267'),
    "[[3MH:e1f514]]": ('🔔', '5458603043203327669'),
    "[[3MH:e1f978]]": ('🥸', '5391112412445288650'),
    "[[3MH:e1f921]]": ('🤡', '5269531045165816230'),
    "[[3MH:e1fae6]]": ('🫦', '5395444514028529554'),
    "[[3MH:e1f4cc]]": ('📌', '5397782960512444700'),
    "[[3MH:e1f4b5]]": ('💵', '5409048419211682843'),
    "[[3MH:e1f4b8]]": ('💸', '5233326571099534068'),
    "[[3MH:e1f4b1]]": ('💱', '5402186569006210455'),
    "[[3MH:e25b6-fe0f]]": ('▶️', '5264919878082509254'),
    "[[3MH:e1f534]]": ('🔴', '5411225014148014586'),
    "[[3MH:e1f7e2]]": ('🟢', '5416081784641168838'),
    "[[3MH:e27a1-fe0f]]": ('➡️', '5416117059207572332'),
    "[[3MH:e1f525]]": ('🔥', '5424972470023104089'),
    "[[3MH:e1f4a5]]": ('💥', '5276032951342088188'),
    "[[3MH:e1f399]]": ('🎙', '5294339927318739359'),
    "[[3MH:e1f3a4]]": ('🎤', '5224736245665511429'),
    "[[3MH:e1f4e3]]": ('📣', '5424818078833715060'),
    "[[3MH:e1f92b]]": ('🤫', '5431609822288033666'),
    "[[3MH:e1f44e]]": ('👎', '5449875686837726134'),
    "[[3MH:e1f5e3-fe0f]]": ('🗣️', '5460795800101594035'),
    "[[3MH:e1f50d]]": ('🔍', '5231012545799666522'),
    "[[3MH:e1f6e1]]": ('🛡', '5251203410396458957'),
    "[[3MH:e1f517]]": ('🔗', '5271604874419647061'),
    "[[3MH:e1f5a5]]": ('🖥', '5282843764451195532'),
    "[[3MH:ea9]]": ('©', '5323442290708985472'),
    "[[3MH:e2139-fe0f]]": ('ℹ️', '5334544901428229844'),
    "[[3MH:e1f44d]]": ('👍', '5337080053119336309'),
    "[[3MH:e23f8]]": ('⏸', '5359543311897998264'),
    "[[3MH:e1f4af]]": ('💯', '5341498088408234504'),
    "[[3MH:e1f504]]": ('🔄', '5375338737028841420'),
    "[[3MH:e1f51d]]": ('🔝', '5415655814079723871'),
    "[[3MH:e1f195]]": ('🆕', '5382357040008021292'),
    "[[3MH:e1f51c]]": ('🔜', '5440621591387980068'),
    "[[3MH:e1f4cd]]": ('📍', '5391032818111363540'),
    "[[3MH:e2795]]": ('➕', '5397916757333654639'),
    "[[3MH:e1f48e]]": ('💎', '5427168083074628963'),
    "[[3MH:e2b50-fe0f]]": ('⭐️', '5438496463044752972'),
    "[[3MH:e2728]]": ('✨', '5325547803936572038'),
    "[[3MH:e1f451]]": ('👑', '5217822164362739968'),
    "[[3MH:e1f5d1]]": ('🗑', '5445267414562389170'),
    "[[3MH:e1f516]]": ('🔖', '5222444124698853913'),
    "[[3MH:e2709-fe0f]]": ('✉️', '5253742260054409879'),
    "[[3MH:e1f512]]": ('🔒', '5296369303661067030'),
    "[[3MH:e1f62e]]": ('😮', '5303479226882603449'),
    "[[3MH:e1f4ce]]": ('📎', '5305265301917549162'),
    "[[3MH:e2699-fe0f]]": ('⚙️', '5341715473882955310'),
    "[[3MH:e1f3ae]]": ('🎮', '5361741454685256344'),
    "[[3MH:e1f508]]": ('🔈', '5388632425314140043'),
    "[[3MH:e231b]]": ('⌛', '5386367538735104399'),
    "[[3MH:e2b07-fe0f]]": ('⬇️', '5406745015365943482'),
    "[[3MH:e2600-fe0f]]": ('☀️', '5402477260982731644'),
    "[[3MH:e1f327]]": ('🌧', '5399913388845322366'),
    "[[3MH:e1f31b]]": ('🌛', '5449569374065152798'),
    "[[3MH:e2744-fe0f]]": ('❄️', '5449449325434266744'),
    "[[3MH:e1f308]]": ('🌈', '5409109841538994759'),
    "[[3MH:e1f4a7]]": ('💧', '5393512611968995988'),
    "[[3MH:e1f5d3]]": ('🗓', '5413879192267805083'),
    "[[3MH:e1f4a1]]": ('💡', '5422439311196834318'),
    "[[3MH:e1f947]]": ('🥇', '5440539497383087970'),
    "[[3MH:e1f948]]": ('🥈', '5447203607294265305'),
    "[[3MH:e1f949]]": ('🥉', '5453902265922376865'),
    "[[3MH:e1f3b5]]": ('🎵', '5463107823946717464'),
    "[[3MH:e1f193]]": ('🆓', '5406756500108501710'),
    "[[3MH:e270f-fe0f]]": ('✏️', '5395444784611480792'),
    "[[3MH:e1f6a8]]": ('🚨', '5395695537687123235'),
    "[[3MH:e1f3e0]]": ('🏠', '5416041192905265756'),
    "[[3MH:e1f6a9]]": ('🚩', '5460755126761312667'),
    "[[3MH:e1f389]]": ('🎉', '5461151367559141950'),
}
# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
API_BASE = "https://api.telegram.org/bot{}/{}"

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def clean_label(value: str) -> str:
    text = str(value)
    for token in EMOJI_TOKENS:
        text = text.replace(token, "")
    return " ".join(text.split())

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def rich_html(value: str) -> str:
    """Escape plain text, map catalog emoji to custom emoji, and create Rich paragraphs."""
    text = _html.escape(str(value), quote=False)
    replacements = {}
    ordered_tokens = sorted(EMOJI_TOKENS.items(), key=lambda item: len(item[1][0]), reverse=True)
    for index, (token, pair) in enumerate(ordered_tokens):
        emoji, emoji_id = pair
        marker = f"__3MH_CUSTOM_EMOJI_{index}__"
        if token in text or emoji in text:
            text = text.replace(token, marker).replace(emoji, marker)
            replacements[marker] = f'<tg-emoji emoji-id="{emoji_id}">{emoji}</tg-emoji>'
    text = _EMOJI_RE.sub("", text)
    for marker, rich_tag in replacements.items():
        text = text.replace(marker, rich_tag)
    paragraphs = []
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    for line in text.splitlines():
        if line.strip():
            paragraphs.append(f"<p>{line}</p>")
    return "".join(paragraphs) or "<p></p>"

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
def plain_text(value: str) -> str:
    text = str(value)
    for token in EMOJI_TOKENS:
        text = text.replace(token, "")
    for emoji in EMOJI_IDS:
        text = text.replace(emoji, "")
    return _EMOJI_RE.sub("", text)

def legacy_reply_markup(reply_markup):
    """Convert project keyboard dictionaries/objects to PTB markup for classic Bot API.

    Rich API button metadata (style/custom emoji) is deliberately omitted here so
    older Bot API servers receive only standard, portable inline-keyboard fields.
    """
    if reply_markup is None:
        return None
    raw = reply_markup.to_dict() if hasattr(reply_markup, "to_dict") else reply_markup
    if not isinstance(raw, dict) or not isinstance(raw.get("inline_keyboard"), list):
        return reply_markup
    from telegram import InlineKeyboardButton, InlineKeyboardMarkup
    allowed = (
        "url", "callback_data", "web_app", "login_url",
        "switch_inline_query", "switch_inline_query_current_chat",
        "switch_inline_query_chosen_chat", "callback_game", "pay",
    )
    rows = []
    for row in raw["inline_keyboard"]:
        converted = []
        for item in row:
            if not isinstance(item, dict) or not isinstance(item.get("text"), str):
                continue
            kwargs = {key: item[key] for key in allowed if key in item and item[key] is not None}
            converted.append(InlineKeyboardButton(text=item["text"], **kwargs))
        if converted:
            rows.append(converted)
    return InlineKeyboardMarkup(rows) if rows else None

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def _call(bot, method: str, payload: dict):
    url = API_BASE.format(bot.token, method)
    async with httpx.AsyncClient(timeout=30) as client:
        response = await client.post(url, json=payload)
    try:
        data = response.json()
    except Exception:
        data = {"ok": False, "description": response.text[:500]}
    return data

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def send_rich(bot, chat_id, text, reply_markup=None, reply_to_message_id=None, **kwargs):
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    payload = {"chat_id": chat_id, "rich_message": {"html": rich_html(text), "is_rtl": True}}
    if reply_markup is not None:
        payload["reply_markup"] = reply_markup.to_dict() if hasattr(reply_markup, "to_dict") else reply_markup
    if reply_to_message_id:
        payload["reply_parameters"] = {"message_id": reply_to_message_id}
    payload.update(kwargs)
    data = await _call(bot, "sendRichMessage", payload)
    if data.get("ok"):
        return data.get("result")
    desc = str(data.get("description", "")).lower()
    if "method not found" in desc or "unknown method" in desc or "not found" in desc and "sendrichmessage" in desc:
        fallback = {"chat_id": chat_id, "text": plain_text(text)}
        if reply_markup is not None:
            fallback_markup = legacy_reply_markup(reply_markup)
            if fallback_markup is not None:
                fallback["reply_markup"] = fallback_markup
        if reply_to_message_id: fallback["reply_to_message_id"] = reply_to_message_id
        fallback.update(kwargs)
        return await bot.send_message(**fallback)
    raise RuntimeError(f"Telegram sendRichMessage failed: {data}")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def edit_rich(bot, chat_id, message_id, text, reply_markup=None, **kwargs):
    payload = {"chat_id": chat_id, "message_id": message_id, "rich_message": {"html": rich_html(text), "is_rtl": True}}
    if reply_markup is not None:
        payload["reply_markup"] = reply_markup.to_dict() if hasattr(reply_markup, "to_dict") else reply_markup
    payload.update(kwargs)
    data = await _call(bot, "editMessageText", payload)
    # 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
    if data.get("ok"):
        return data.get("result")
    desc = str(data.get("description", "")).lower()
    if "method not found" in desc or "unknown method" in desc or "not found" in desc and "editmessagetext" in desc:
        return None
    raise RuntimeError(f"Telegram editMessageText failed: {data}")

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def rich_reply(update, context, text, **kwargs):
    message = update.effective_message
    return await send_rich(context.bot, update.effective_chat.id, text, reply_to_message_id=message.message_id if message else None, **kwargs)

# 3MH TECHNOLOGIES | t.me/j49_c | 3mh.pages.dev
async def rich_edit_query(query, context, text, **kwargs):
    markup = kwargs.pop("reply_markup", None)
    result = await edit_rich(context.bot, query.message.chat_id, query.message.message_id, text, reply_markup=markup, **kwargs)
    if result is None:
        fallback_markup = legacy_reply_markup(markup)
        return await query.edit_message_text(plain_text(text), reply_markup=fallback_markup, **kwargs)
    return result
