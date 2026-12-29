"""Arabic no-slash command aliases used by Raawi."""
ARABIC_COMMANDS = {
    "حظر": "ban", "طرد": "kick", "كتم": "mute",
    "الغاء_حظر": "unban", "إلغاء_حظر": "unban", "فك_الحظر": "unban", "الغاء حظر": "unban", "إلغاء حظر": "unban",
    "الغاء_كتم": "unmute", "إلغاء_كتم": "unmute", "فك_الكتم": "unmute", "الغاء كتم": "unmute", "إلغاء كتم": "unmute",
    "مسح": "del", "تنظيف": "purge", "تحذير": "warn",
    "التحذيرات": "warns", "تحذيراتي": "warns",
    "الغاء_تحذير": "unwarn", "تصفير_تحذيرات": "resetwarns", "مسح_كل_التحذيرات": "resetallwarns", "قائمة_التحذيرات": "warnlist", "ضبط_حد_التحذيرات": "setwarnlimit", "وضع_التحذيرات": "setwarnmode",
    "رفع_مشرف": "promote", "تنزيل_مشرف": "demote", "رفع مشرف": "promote", "تنزيل مشرف": "demote",
    "تثبيت": "pin", "فك_التثبيت": "unpin", "فك_تثبيت_الكل": "unpinall",
    "المشرفين": "admins", "عدد_الاعضاء": "members", "عدد الأعضاء": "members",
    "رابط_المجموعة": "invitelink", "تقرير": "report",
    "ترقية": "promote", "ترقية_محدودة": "lowpromote", "ترقية_كاملة": "fullpromote",
    "عزل": "demote", "تعيين_لقب": "title", "تغيير_اسم_المجموعة": "setgtitle",
    "تغيير_وصف_المجموعة": "setgdesc",
    "قوانين": "rules", "ضع_قوانين": "setrules",
    "الاوامر": "help", "اوامر": "help", "الأوامر": "help", "مساعدة": "help", "ايدي": "id",
    "معلومات": "info", "قفل": "lock", "فتح": "unlock",
    # Short aliases requested for common commands.
    "ايدي": "id", "ا": "id", "مش": "admins", "ر": "promote",
    "ن": "demote", "ث": "pin", "ف": "unpin", "مس": "purge",
    "ح": "ban", "ط": "kick", "كت": "mute", "كت ويت": "mute", "فك": "unmute",
    "ق": "rules", "اوامر": "help",
    "قفل_الكل": "lockall", "فتح_الكل": "unlockall",
    "قائمة_القفل": "locks", "مميزات": "features",
    "تفعيل_الترحيب": "welcomeon", "تعطيل_الترحيب": "welcomeoff",
    "ترحيب": "welcome", "وداع": "goodbye", "تفعيل الترحيب": "welcomeon", "تعطيل الترحيب": "welcomeoff",
    "تعيين_الترحيب": "setwelcome", "إعادة_الترحيب": "resetwelcome",
    "مساعدة_الترحيب": "welcomehelp", "تعيين_الوداع": "setgoodbye",
    "إعادة_الوداع": "resetgoodbye", "تعيين_القوانين": "setrules",
    "مسح_القوانين": "clearrules",
    "تحديد_الإغراق": "setflood", "حالة_الإغراق": "flood",
    "وضع_الإغراق": "setfloodmode",
    "فلتر": "filter", "الفلاتر": "filters", "حذف_فلتر": "stop",
    "حذف_كل_الفلاتر": "stopall", "حظر_كلمة": "addblacklist",
    "إلغاء_كلمة": "unblacklist", "قائمة_الكلمات": "blacklist",
    "مسح_قائمة_الكلمات": "clearblacklist",
    "ملاحظة": "save", "الملاحظات": "notes", "جلب_ملاحظة": "get",
    "مسح_ملاحظة": "clear", "مسح_الملاحظات": "clearall", "راوي": "raawi",
}
ARABIC_LOCK_TYPES = {
    "الروابط": "url", "الرابط": "url", "الصور": "photo",
    "الفيديو": "video", "الفيديوهات": "video", "الصوت": "audio",
    "الملصقات": "sticker", "الستيكرات": "sticker",
    "الملفات": "document", "الملف": "document", "المتحركة": "gif",
    "التوجيه": "forward", "التوجيهات": "forward", "النص": "text",
    "اللغة العربية": "arabic", "البوتات": "bots", "اللغات الآسيوية": "cjk",
    "الأكواد": "code", "الأوامر": "command", "جهات الاتصال": "contact",
    "الرموز المخصصة": "customemoji", "الأحرف السيريلية": "cyrillic", "النرد": "dice",
    "البريد الإلكتروني": "email", "الألعاب": "game", "الوسوم": "hashtag",
    "بوتات الإنلاين": "inline", "روابط الدعوة": "invitelink", "المواقع": "location",
    "الوسائط": "media", "الإشارات": "mention", "أرقام الهاتف": "phone",
    "الاستفتاءات": "poll", "الإخفاء": "spoiler", "القصص": "story",
    "النصوص": "text", "الأماكن": "venue", "فيديو الدائرة": "videonote",
    "البصمات الصوتية": "voice",
}

def resolve_text(text, bot_username=""):
    """Return (command_name, args) for slash commands or Arabic aliases."""
    raw = (text or "").strip()
    if not raw:
        return None, []
    if raw.startswith("/"):
        first, *args = raw.split()
        name, _, target = first[1:].partition("@")
        if target and target.lower() != (bot_username or "").lower():
            return None, []
        return name.lower(), args
    alias = next((a for a in sorted(ARABIC_COMMANDS, key=len, reverse=True)
                  if raw == a or raw.startswith(a + " ")), None)
    if not alias:
        return None, []
    name = ARABIC_COMMANDS[alias]
    tail = raw[len(alias):].strip()
    args = tail.split() if tail else []
    if name in ("lock", "unlock") and args:
        args[0] = ARABIC_LOCK_TYPES.get(args[0], args[0])
    if name in ("lock", "unlock") and not args:
        lock_alias = next((a for a, target in ARABIC_COMMANDS.items() if target == name and raw == a), None)
        if lock_alias:
            label = lock_alias.split(' ', 1)[1] if ' ' in lock_alias else ''
            reverse = {label: kind for label, kind in ARABIC_LOCK_TYPES.items()}
            if label in reverse:
                args = [reverse[label]]
    if name in ("setfloodmode", "setwarnmode") and args:
        args[0] = {"كتم": "mute", "طرد": "kick", "حظر": "ban"}.get(args[0], args[0])
    return name, args

# Arabic names for every registered command. These aliases are added after
# maya.modules has registered the full command catalogue.
_AR_WORDS = {
 'ban':'حظر','sban':'حظر صامت','dban':'حظر ومسح','tban':'حظر مؤقت',
 'kick':'طرد','skick':'طرد صامت','dkick':'طرد ومسح','mute':'كتم','smute':'كتم صامت','dmute':'كتم ومسح','tmute':'كتم مؤقت',
 'unban':'فك الحظر','unmute':'فك الكتم','kickme':'مغادرة الكروب','del':'مسح','purge':'تنظيف الرسائل',
 'warn':'تحذير','dwarn':'تحذير ومسح','swarn':'تحذير صامت','unwarn':'إلغاء تحذير','warns':'التحذيرات','resetwarns':'تصفير تحذيرات','resetallwarns':'تصفير كل التحذيرات','warnlist':'قائمة التحذيرات','setwarnlimit':'تحديد حد التحذيرات','warnlimit':'حد التحذيرات','setwarnmode':'وضع التحذيرات','warnmode':'نوع إجراء التحذيرات',
 'lock':'قفل','unlock':'فتح','lockall':'قفل الكل','unlockall':'فتح الكل','locks':'الأقفال الحالية','locktypes':'أنواع القفل',
 'welcomeon':'تفعيل الترحيب','welcomeoff':'تعطيل الترحيب','goodbyeon':'تفعيل الوداع','goodbyeoff':'تعطيل الوداع','antifloodon':'تفعيل منع التكرار','antifloodoff':'تعطيل منع التكرار','antiboton':'تفعيل منع البوتات','antibotoff':'تعطيل منع البوتات','cleanserviceon':'تفعيل تنظيف رسائل الخدمة','cleanserviceoff':'تعطيل تنظيف رسائل الخدمة','cleanwelcomeon':'تفعيل تنظيف الترحيب','cleanwelcomeoff':'تعطيل تنظيف الترحيب','antichannelon':'تفعيل منع رسائل القنوات','antichanneloff':'تعطيل منع رسائل القنوات','reportson':'تفعيل البلاغات','reportsoff':'تعطيل البلاغات','features':'حالة الحماية','setflood':'ضبط التكرار','flood':'إعدادات التكرار','setfloodmode':'إجراء التكرار',
 'promote':'رفع مشرف','lowpromote':'رفع مشرف محدود','fullpromote':'رفع مشرف كامل','demote':'تنزيل مشرف','title':'تعيين لقب المشرف','admins':'المشرفين','pin':'تثبيت','unpin':'فك التثبيت','unpinall':'فك تثبيت الكل','setgtitle':'تغيير اسم الكروب','setgdesc':'تغيير وصف الكروب','invitelink':'رابط الكروب','report':'تبليغ للمشرفين','members':'عدد الأعضاء','leave':'إخراج راوي من الكروب',
 'save':'حفظ ملاحظة','get':'جلب ملاحظة','notes':'الملاحظات','clear':'مسح ملاحظة','clearall':'مسح كل الملاحظات','filter':'إضافة رد تلقائي','stop':'حذف رد تلقائي','filters':'قائمة الردود التلقائية','stopall':'حذف كل الردود التلقائية','addblacklist':'حظر كلمة','unblacklist':'إلغاء حظر كلمة','blacklist':'الكلمات المحظورة','clearblacklist':'مسح الكلمات المحظورة',
 'setwelcome':'تعيين الترحيب','resetwelcome':'استعادة الترحيب','welcome':'عرض الترحيب','setgoodbye':'تعيين الوداع','resetgoodbye':'استعادة الوداع','goodbye':'عرض الوداع','welcomehelp':'مساعدة الترحيب','setrules':'تعيين القوانين','rules':'القوانين','clearrules':'مسح القوانين',
 'start':'ابدأ','raawi':'راوي','help':'المساعدة','commands':'الأوامر','cmdcount':'عدد الأوامر','search':'بحث الأوامر','ping':'فحص البوت','uptime':'مدة التشغيل','id':'ايدي','info':'معلومات المستخدم','chatinfo':'معلومات الكروب','botinfo':'معلومات البوت','about':'حول البوت','source':'المصدر','privacy':'الخصوصية',
 'time':'الوقت','zones':'المناطق الزمنية','date':'التاريخ','unix':'توقيت يونكس','daysuntil':'الأيام المتبقية','age':'العمر','weekday':'يوم الأسبوع','calendar':'التقويم','calc':'احسب','convert':'تحويل','units':'الوحدات',
 'coin':'رمي عملة','roll':'رمي النرد','rand':'رقم عشوائي','choose':'اختيار عشوائي','shuffle':'خلط الكلمات','uuid':'معرف عشوائي','password':'إنشاء كلمة مرور','pincode':'رمز سري عشوائي','token':'رمز عشوائي','randomcolor':'لون عشوائي','yesno':'نعم أم لا','lottery':'أرقام القرعة',
 'sqrt':'جذر تربيعي','cbrt':'جذر تكعيبي','square':'تربيع','cube':'تكعيب','abs':'قيمة مطلقة','factorial':'مضروب العدد','fib':'متتالية فيبوناتشي','isprime':'فحص العدد الأولي','nextprime':'العدد الأولي التالي','log10':'لوغاريتم عشري','ln':'لوغاريتم طبيعي','log2':'لوغاريتم ثنائي','exp':'أسّي','sin':'جيب','cos':'جيب تمام','tan':'ظل','floor':'تقريب للأسفل','ceil':'تقريب للأعلى','trunc':'حذف الكسور','inverse':'مقلوب العدد','half':'نصف','double':'ضعف','triple':'ثلاثة أضعاف','negate':'عكس الإشارة','divisors':'قواسم العدد','collatz':'متتالية كولاتز','digitsum':'مجموع الأرقام','parity':'زوجي أم فردي','isperfect':'فحص العدد الكامل','sum':'مجموع','product':'حاصل الضرب','avg':'المعدل','median':'الوسيط','max':'الأكبر','min':'الأصغر','range':'المدى','gcd':'القاسم المشترك الأكبر','lcm':'المضاعف المشترك الأصغر','pow':'القوة','percent':'النسبة المئوية','pctchange':'تغير النسبة','mod':'باقي القسمة','hypot':'وتر المثلث','stdev':'الانحراف المعياري','variance':'التباين','discount':'الخصم','taxadd':'إضافة الضريبة','tip':'الإكرامية','roman':'تحويل إلى روماني','unroman':'تحويل من روماني',
 'upper':'تحويل إلى أحرف كبيرة','lower':'تحويل إلى أحرف صغيرة','titlecase':'تنسيق العناوين','capitalize':'تكبير أول حرف','swapcase':'عكس حالة الأحرف','reverse':'عكس النص','reversewords':'عكس الكلمات','mock':'كتابة ساخرة','spaced':'تباعد الحروف','stutter':'تلعثم النص','morse':'تحويل مورس','unmorse':'فك مورس','binary':'تحويل ثنائي','unbinary':'فك الثنائي','hex':'تحويل سداسي عشري','unhex':'فك السداسي عشري','b64':'ترميز قاعدة ٦٤','unb64':'فك قاعدة ٦٤','urlenc':'ترميز الرابط','urldec':'فك ترميز الرابط','md5':'بصمة ام دي ٥','sha1':'بصمة شا ١','sha256':'بصمة شا ٢٥٦','sha512':'بصمة شا ٥١٢','charcount':'عدد الأحرف','wordcount':'عدد الكلمات','linecount':'عدد الأسطر','sortwords':'ترتيب الكلمات','sortlines':'ترتيب الأسطر','unique':'حذف التكرار','nospace':'حذف المسافات','snake':'تنسيق سنيك','kebab':'تنسيق كياب','camel':'تنسيق كاميل','slug':'تنسيق رابط','palindrome':'فحص النص المعكوس','strike':'شطب النص','underline':'تسطير النص','ascii':'تحويل اسكي','unascii':'فك اسكي','fliptext':'قلب النص','shout':'صيحة','whisper':'همس','trim':'تنظيف الفراغات','bold':'خط عريض','italic':'خط مائل','mono':'خط ثابت',
 'guess':'خمن الرقم','rps':'حجر ورقة مقص','crc32':'بصمة سي آر سي ٣٢','dice':'رمي النرد','football':'كرة القدم',
 'hug':'عناق','pat':'تربيت','slap':'صفعة','kiss':'قبلة','poke':'نغزة','tickle':'دغدغة','cuddle':'احتضان','bite':'عضة','punch':'لكمة','highfive':'كف','wave':'تلويح','wink':'غمزة','boop':'لمسة أنف','bonk':'ضربة خفيفة','throw':'رمي','toss':'قذف','tackle':'إسقاط','shove':'دفعة','nudge':'تنبيه','salute':'تحية','bow':'انحناءة','clap':'تصفيق','cheer':'تشجيع','thank':'شكر','praise':'مدح','congratulate':'تهنئة','applaud':'تصفيق حار','tease':'ممازحة','feed':'إطعام','carry':'حمل','protect':'حماية','guard':'حراسة','rescue':'إنقاذ','adopt':'تبني','hire':'توظيف','fire':'فصل','ignore':'تجاهل','glare':'نظرة غضب','stare':'تحديق','facepalm':'ضرب الجبهة','shrug':'هز الكتفين','dance':'رقص','sing':'غناء','cook':'طبخ','bake':'خبز','serve':'تقديم','gift':'هدية','challenge':'تحدي','duel':'مبارزة','race':'سباق','scare':'تخويف','annoy':'إزعاج','miss':'اشتياق','trust':'ثقة','joke':'نكتة','fact':'معلومة','quote':'اقتباس','truth':'صراحة','dare':'جرأة','compliment':'مجاملة','roast':'سخرية','advice':'نصيحة','fortune':'حظ','riddle':'لغز','twister':'جملة صعبة','proverb':'مثل','motivate':'تحفيز','movie':'فيلم','activity':'نشاط','animal':'حيوان','color':'لون','emoji':'رمز تعبيري','ship':'توافق اسمين','rate':'تقييم',
}

# Additional semantic names for the extended games, text tools and utilities.
_AR_WORDS.update({
 '8ball':'الكرة السحرية','acos':'قوس جيب التمام','acronym':'اختصار الحروف','asin':'قوس الجيب','atan':'قوس الظل',
 'banish':'إبعاد','basket':'كرة السلة','bin2dec':'تحويل ثنائي إلى عشري','bin2hex':'تحويل ثنائي إلى سداسي عشري',
 'blake2b':'بصمة بلايك ٢ بي','bmi':'مؤشر كتلة الجسم','bolditalic':'خط عريض مائل','bother':'إزعاج',
 'bowling':'البولينغ','bubble':'فقاعات النص','cagr':'معدل النمو السنوي','ci':'فاصل الثقة','clapify':'تصفيق',
 'constcase':'تنسيق الأحرف الثابت','cosh':'جيب التمام الزائدي','crown':'تاج','dart':'رمي السهام','dec2bin':'تحويل عشري إلى ثنائي',
 'dec2hex':'تحويل عشري إلى سداسي عشري','dec2oct':'تحويل عشري إلى ثماني','deg2rad':'تحويل درجات إلى راديان',
 'dub':'دبلجة النص','emi':'حساب القسط','excuse':'عذر','gmtlondon':'توقيت لندن','haunt':'مطاردة',
 'hex2bin':'تحويل سداسي عشري إلى ثنائي','hex2dec':'تحويل سداسي عشري إلى عشري','howbrave':'مستوى الشجاعة',
 'howchill':'مستوى الهدوء','howcool':'مستوى الروعة','howfunny':'مستوى الفكاهة','howkind':'مستوى الطيبة',
 'howlazy':'مستوى الكسل','howlucky':'مستوى الحظ','hownerdy':'مستوى حب المعرفة','howpro':'مستوى الاحتراف',
 'howsmart':'مستوى الذكاء','howsus':'مستوى الشك','howvibes':'مستوى الانسجام','htmlesc':'ترميز HTML','htmlunesc':'فك ترميز HTML',
 'hum':'همهمة','knight':'فارس','leet':'تحويل إلى لغة ليت','lick':'لعق','nuzzle':'ملاطفة','oct2dec':'تحويل ثماني إلى عشري',
 'outsmart':'تحدي الذكاء','owo':'تحويل أووو','pascal':'تنسيق باسكال','pickup':'جملة تعارف','protip':'نصيحة سريعة',
 'rad2deg':'تحويل راديان إلى درجات','rot13':'تشفير روت ١٣','rot47':'تشفير روت ٤٧','sans':'خط سانس',
 'sansbold':'خط سانس عريض','sansitalic':'خط سانس مائل','serenade':'غناء رومانسي','sha224':'بصمة شا ٢٢٤',
 'sha384':'بصمة شا ٣٨٤','shower':'استحمام','si':'فاصل الثقة','sinh':'الجيب الزائدي','slot':'آلة الحظ',
 'spook':'إخافة','squeeze':'عصر','summon':'استدعاء','tag':'وسم','tanh':'الظل الزائدي','trip':'رحلة',
 'tuck':'لفافة','vaporwave':'نمط فايبورويف','vowels':'عد الحروف المتحركة','whateat':'ماذا نأكل','wyr':'هذا أم ذاك','yeet':'رمي مرح','zalgo':'نص زالغو'
})

_UNIT_AR = {'m':'متر','km':'كيلومتر','cm':'سنتيمتر','mm':'مليمتر','mi':'ميل','yd':'ياردة','ft':'قدم','inch':'إنج','kg':'كيلوغرام','g':'غرام','mg':'ملغرام','lb':'رطل','oz':'أونصة','ton':'طن','l':'لتر','ml':'ملليلتر','gal':'غالون','qt':'كوارت','pt':'باينت','cup':'كوب','kmh':'كم بالساعة','mph':'ميل بالساعة','mps':'متر بالثانية','kn':'عقدة','b':'بايت','kb':'كيلوبايت','mb':'ميغابايت','gb':'غيغابايت','tb':'تيرابايت','sec':'ثانية','min':'دقيقة','hr':'ساعة','day':'يوم','wk':'أسبوع','sqm':'متر مربع','sqkm':'كيلومتر مربع','sqft':'قدم مربع','sqmi':'ميل مربع','acre':'فدان','ha':'هكتار','c':'مئوي','f':'فهرنهايت','k':'كلفن'}

def _auto_arabic_alias(name):
    if name in _AR_WORDS:
        return _AR_WORDS[name]
    import re
    m = re.fullmatch(r'([a-z]+)2([a-z]+)', name)
    if m and m.group(1) in _UNIT_AR and m.group(2) in _UNIT_AR:
        return 'تحويل ' + _UNIT_AR[m.group(1)] + ' الى ' + _UNIT_AR[m.group(2)]
    if name in ('d4','d6','d8','d10','d12','d20','d100'):
        return 'رمي نرد ' + name[1:]
    if name in ('utc','gmt','ist','est','cst','mst','pst','cet','eet','msk','jst','kst','sgt','hkt','gst','pkt','aest','nzst','brt','wat','eat','sast','art','npt','bdt','ict','wib','pht','irst'):
        return 'توقيت ' + name.upper()
    # Lock/unlock variants are generated from the same human-readable
    # Arabic labels used in the group lock menu.
    lock_types = {
        'arabic':'اللغة العربية','audio':'الصوت','bots':'البوتات','cjk':'اللغات الآسيوية',
        'code':'الأكواد','command':'الأوامر','contact':'جهات الاتصال','customemoji':'الرموز المخصصة',
        'cyrillic':'الأحرف السيريلية','dice':'النرد','document':'الملفات','email':'البريد الإلكتروني',
        'forward':'التوجيه','game':'الألعاب','gif':'المتحركة','hashtag':'الوسوم','inline':'بوتات الإنلاين',
        'invitelink':'روابط الدعوة','location':'المواقع','media':'الوسائط','mention':'الإشارات',
        'phone':'أرقام الهاتف','photo':'الصور','poll':'الاستفتاءات','spoiler':'الإخفاء','sticker':'الملصقات',
        'story':'القصص','text':'النصوص','url':'الروابط','venue':'الأماكن','video':'الفيديو','videonote':'فيديو الدائرة','voice':'البصمات الصوتية'
    }
    if name.startswith('lock') and name[4:] in lock_types:
        return 'قفل ' + lock_types[name[4:]]
    if name.startswith('unlock') and name[6:] in lock_types:
        return 'فتح ' + lock_types[name[6:]]
    # Never invent a phonetic Arabic spelling for an unknown English command.
    return ''

def install_all_arabic_aliases(commands):
    used = set(ARABIC_COMMANDS)
    added = 0
    for name, cmd in commands.items():
        alias = _auto_arabic_alias(name)
        if not alias:
            continue
        if alias in used:
            alias = 'أداة ' + alias
        suffix = 2
        base_alias = alias
        while alias in used:
            alias = f'{base_alias} {str(suffix).translate(str.maketrans("0123456789", "٠١٢٣٤٥٦٧٨٩"))}'
            suffix += 1
        if len(alias) <= 64:
            target = 'lock' if name.startswith('lock') and name[4:] in ('arabic','audio','bots','cjk','code','command','contact','customemoji','cyrillic','dice','document','email','forward','game','gif','hashtag','inline','invitelink','location','media','mention','phone','photo','poll','spoiler','sticker','story','text','url','venue','video','videonote','voice') else 'unlock' if name.startswith('unlock') and name[6:] in ('arabic','audio','bots','cjk','code','command','contact','customemoji','cyrillic','dice','document','email','forward','game','gif','hashtag','inline','invitelink','location','media','mention','phone','photo','poll','spoiler','sticker','story','text','url','venue','video','videonote','voice') else name
            ARABIC_COMMANDS[alias] = target
            used.add(alias)
            added += 1
    return added

try:
    from .registry import COMMANDS as _REGISTERED_COMMANDS
    install_all_arabic_aliases(_REGISTERED_COMMANDS)
except Exception:
    pass
