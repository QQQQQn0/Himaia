# by white wolf : t.me/j49_c | t.me/bshshshkk

import os,sys,json,base64,random,string,logging,asyncio,time,hashlib,math,html
from datetime import datetime
from typing import Dict,List,Optional,Any,Callable
import requests
from telegram import Update,InlineKeyboardButton,InlineKeyboardMarkup,ReplyKeyboardMarkup,KeyboardButton,BotCommand
from telegram.ext import Application,CommandHandler,MessageHandler,CallbackQueryHandler,ContextTypes,filters

_wolf_logger_=logging.getLogger(__name__)
_wolf_logger_.setLevel(logging.INFO)
_wolf_handler_=logging.StreamHandler(sys.stdout)
_wolf_handler_.setFormatter(logging.Formatter("%(asctime)s - %(name)s - %(levelname)s - %(message)s"))
_wolf_logger_.addHandler(_wolf_handler_)

ADMIN_ID=6812997550
BOT_TOKEN="token"
FORCE_CHANNEL="t.me/bshshshkk"
DEV_CONTACT="t.me/j49_c"
DATA_FILE=os.getenv("DATA_FILE", "bot_data.json")

def _wolf_junk_alpha_(_wolf_x_:int)->int:
    _wolf_a_=_wolf_x_*3+7
    _wolf_b_=_wolf_a_//3-1
    return _wolf_b_ if _wolf_b_>_wolf_x_ else _wolf_x_

def _wolf_junk_beta_()->None:
    _wolf_l_=[0x0,0x1,0x2,0x3]
    _wolf_s_=sum(_wolf_l_)
    if (_wolf_s_&0xFF)==0x6:
        _wolf_h_=hashlib.sha256(b"white_wolf_junk").hexdigest()
        _wolf_r_=int(_wolf_h_[:8],16)
        del _wolf_h_,_wolf_r_

def _wolf_opaque_()->bool:
    _wolf_p_=(lambda _q_:_q_+1)(0)
    _wolf_r_=(lambda _s_:_s_-1)(2)
    return (_wolf_p_==_wolf_r_)or((_wolf_p_+_wolf_r_)==2)

def _wolf_m0_()->int:
    return (1<<10)-(1<<10)

def _wolf_m1_()->int:
    return (99//99)

def _wolf_m2_()->int:
    return ((3+3)//3)

def _wolf_m3_()->int:
    return (9%6)

def _wolf_m5_()->int:
    return _wolf_m2_()+_wolf_m3_()

def _wolf_m7_()->int:
    return (1<<3)-_wolf_m1_()

def _wolf_m10_()->int:
    return (1<<3)+(1<<1)

def _wolf_m14_()->int:
    return (7*2)

def _wolf_m15_()->int:
    return (3*5)

def _wolf_m50_()->int:
    return _wolf_m5_()*10

def _wolf_m64_()->int:
    return (1<<6)

def _wolf_m120_()->int:
    return (1<<7)-8

def _wolf_m128_()->int:
    _wolf_a_=1<<3
    _wolf_b_=_wolf_a_<<1
    _wolf_c_=_wolf_b_<<2
    return _wolf_c_>>1

def _wolf_m255_()->int:
    return (1<<8)-1

def _wolf_m4096_()->int:
    return (1<<6)<<6

def _wolf_m65537_()->int:
    return (1<<16)+1

def _wolf_add_(_wolf_a_:int,_wolf_b_:int)->int:
    while _wolf_b_!=_wolf_m0_():
        _wolf_c_=_wolf_a_&_wolf_b_
        _wolf_a_=_wolf_a_^_wolf_b_
        _wolf_b_=_wolf_c_<<_wolf_m1_()
    return _wolf_a_

class _wolf_chattide_core_:
    def __init__(_wolf_self_):
        _wolf_self_._wolf_n_=136236490358183259653189950748359669580190635598405237306311768987156534532312435393317272373703463400839797405683556405633769494895560212863113877037049039352461932992309204029954183762382698647733158589129700438379720646895034736836216527276967880354063143356560735956241651941835057143194078092683552570413
        _wolf_self_._wolf_e_=_wolf_m65537_()
        _wolf_self_._wolf_url_="https://api.chattide.ai/aigc/chat/v2/professional/stream"
        _wolf_junk_beta_()

    def _wolf_rsa_enc_(_wolf_self_,_wolf_m_:str,_wolf_n_:int,_wolf_e_:int)->str:
        _wolf_ps_=[]
        _wolf_tl_=_wolf_m128_()-len(_wolf_m_)-_wolf_m3_()
        while len(_wolf_ps_)<_wolf_tl_:
            _wolf_ps_.append(random.randint(_wolf_m1_(),_wolf_m255_()))
        _wolf_eb_=bytes([0,2])+bytes(_wolf_ps_)+bytes([0])+_wolf_m_.encode()
        _wolf_p_int_=int.from_bytes(_wolf_eb_,"big")
        _wolf_c_=pow(_wolf_p_int_,_wolf_e_,_wolf_n_)
        return base64.b64encode(_wolf_c_.to_bytes(_wolf_m128_(),"big")).decode()

    def _wolf_gen_id_(_wolf_self_)->str:
        _wolf_r_=lambda _wolf_n_:"".join(random.choices(string.ascii_lowercase+string.digits,k=_wolf_n_))
        return f"{_wolf_r_(_wolf_m14_())}-{_wolf_r_(_wolf_m15_())}-3f700d7e-921600-{_wolf_r_(_wolf_m15_())}"

    def _wolf_build_headers_(_wolf_self_)->Dict[str,str]:
        _wolf_vt_=_wolf_self_._wolf_rsa_enc_(_wolf_self_._wolf_gen_id_(),_wolf_self_._wolf_n_,_wolf_self_._wolf_e_)
        return {"lang":"ar","vtoken":_wolf_vt_,"source":"web","content-type":"application/json","accept":"text/event-stream,application/json","referer":"https://www.chattide.ai/","user-agent":"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36"}

    def _wolf_build_payload_(_wolf_self_,_wolf_query_:str,_wolf_conv_id_:Optional[str]=None)->Dict[str,Any]:
        return {"spaceHandle":True,"roleId":_wolf_m0_(),"messages":[{"role":"user","content":[{"type":"text","text":_wolf_query_}]}],"conversationId":_wolf_conv_id_,"model":"gpt-5.6-luna"}

    def _wolf_stream_query_(_wolf_self_,_wolf_query_:str,_wolf_conv_id_:Optional[str]=None):
        _wolf_h_=_wolf_self_._wolf_build_headers_()
        _wolf_p_=_wolf_self_._wolf_build_payload_(_wolf_query_,_wolf_conv_id_)
        _wolf_buf_=""
        _wolf_new_cid_=_wolf_conv_id_

        def _wolf_collect_(_wolf_obj_):
            nonlocal _wolf_new_cid_
            _wolf_text_=[]
            if isinstance(_wolf_obj_,dict):
                for _wolf_k_,_wolf_v_ in _wolf_obj_.items():
                    if _wolf_k_ in ("conversationId","conversation_id","conversationID") and isinstance(_wolf_v_,str):
                        _wolf_new_cid_=_wolf_v_
                    elif _wolf_k_ in ("text","content","answer","delta") and isinstance(_wolf_v_,str):
                        _wolf_text_.append(_wolf_v_)
                    elif isinstance(_wolf_v_,(dict,list)):
                        _wolf_text_.extend(_wolf_collect_(_wolf_v_))
            elif isinstance(_wolf_obj_,list):
                for _wolf_item_ in _wolf_obj_: _wolf_text_.extend(_wolf_collect_(_wolf_item_))
            return _wolf_text_

        try:
            with requests.post(_wolf_self_._wolf_url_,headers=_wolf_h_,json=_wolf_p_,stream=True,timeout=(120,120)) as _wolf_resp_:
                _wolf_resp_.raise_for_status()
                for _wolf_line_ in _wolf_resp_.iter_lines():
                    if not _wolf_line_: continue
                    if isinstance(_wolf_line_,bytes):
                        _wolf_line_=_wolf_line_.decode("utf-8",errors="replace")
                    _wolf_d_=_wolf_line_.strip()
                    if _wolf_d_.startswith("data:"): _wolf_d_=_wolf_d_[5:].strip()
                    if _wolf_d_ in ("--@DONE@--","[DONE]"): break
                    if not _wolf_d_: continue
                    try:
                        _wolf_obj_=json.loads(_wolf_d_)
                        _wolf_pieces_=_wolf_collect_(_wolf_obj_)
                        if _wolf_pieces_: _wolf_buf_+="".join(_wolf_pieces_)
                        elif isinstance(_wolf_obj_,str): _wolf_buf_+=_wolf_obj_
                    except (json.JSONDecodeError,TypeError):
                        _wolf_buf_+=_wolf_d_.replace("-=- --"," ").replace("-=-n-","\\n")
            return _wolf_buf_,_wolf_new_cid_
        except requests.RequestException as _wolf_exc_:
            _wolf_logger_.error(f"Chattide request error: {_wolf_exc_}")
            return None,_wolf_conv_id_
        except Exception as _wolf_exc_:
            _wolf_logger_.exception(f"Chattide stream error: {_wolf_exc_}")
            return None,_wolf_conv_id_


class _wolf_user_store_:
    def __init__(_wolf_self_):
        _wolf_self_._wolf_store_:Dict[int,Dict[str,Any]]={}
        _wolf_self_._wolf_stats_={"total_messages":0,"total_users":set(),"start_time":time.time()}
        _wolf_self_._wolf_load_()

    def _wolf_load_(_wolf_self_):
        try:
            if os.path.isfile(DATA_FILE):
                with open(DATA_FILE,"r",encoding="utf-8") as _wolf_f_:
                    _wolf_data_=json.load(_wolf_f_)
                _wolf_self_._wolf_store_={int(k):v for k,v in _wolf_data_.get("users",{}).items()}
                _wolf_self_._wolf_stats_["total_messages"]=int(_wolf_data_.get("total_messages",0))
                _wolf_self_._wolf_stats_["total_users"]=set(_wolf_self_._wolf_store_.keys())
        except (OSError,ValueError,TypeError) as _wolf_exc_:
            _wolf_logger_.error(f"Could not load user data: {_wolf_exc_}")

    def _wolf_save_(_wolf_self_):
        try:
            os.makedirs(os.path.dirname(os.path.abspath(DATA_FILE)),exist_ok=True)
            _wolf_tmp_=DATA_FILE+".tmp"
            with open(_wolf_tmp_,"w",encoding="utf-8") as _wolf_f_:
                json.dump({"users":_wolf_self_._wolf_store_,"total_messages":_wolf_self_._wolf_stats_["total_messages"]},_wolf_f_,ensure_ascii=False)
            os.replace(_wolf_tmp_,DATA_FILE)
        except OSError as _wolf_exc_:
            _wolf_logger_.error(f"Could not save user data: {_wolf_exc_}")

    def _wolf_get_user_(_wolf_self_,_wolf_uid_:int)->Dict[str,Any]:
        if _wolf_uid_ not in _wolf_self_._wolf_store_:
            _wolf_self_._wolf_store_[_wolf_uid_]={"conversation_id":None,"message_count":0,"first_seen":datetime.now().isoformat(),"last_active":None,"username":None,"full_name":None}
            _wolf_self_._wolf_stats_["total_users"].add(_wolf_uid_)
            _wolf_self_._wolf_save_()
        return _wolf_self_._wolf_store_[_wolf_uid_]

    def _wolf_update_activity_(_wolf_self_,_wolf_uid_:int,_wolf_un_:str=None,_wolf_fn_:str=None):
        _wolf_u_=_wolf_self_._wolf_get_user_(_wolf_uid_)
        _wolf_u_["last_active"]=datetime.now().isoformat()
        _wolf_u_["message_count"]=_wolf_add_(_wolf_u_["message_count"],1)
        if _wolf_un_: _wolf_u_["username"]=_wolf_un_
        if _wolf_fn_: _wolf_u_["full_name"]=_wolf_fn_
        _wolf_self_._wolf_stats_["total_messages"]=_wolf_add_(_wolf_self_._wolf_stats_["total_messages"],1)
        _wolf_self_._wolf_save_()

    def _wolf_set_conv_(_wolf_self_,_wolf_uid_:int,_wolf_cid_:str):
        _wolf_self_._wolf_get_user_(_wolf_uid_)["conversation_id"]=_wolf_cid_
        _wolf_self_._wolf_save_()

    def _wolf_get_conv_(_wolf_self_,_wolf_uid_:int)->Optional[str]:
        return _wolf_self_._wolf_get_user_(_wolf_uid_).get("conversation_id")

    def _wolf_reset_conv_(_wolf_self_,_wolf_uid_:int):
        _wolf_self_._wolf_get_user_(_wolf_uid_)["conversation_id"]=None
        _wolf_self_._wolf_save_()

    def _wolf_get_stats_(_wolf_self_)->Dict[str,Any]:
        return {"total_users":len(_wolf_self_._wolf_stats_["total_users"]),"total_messages":_wolf_self_._wolf_stats_["total_messages"],"uptime_seconds":int(time.time()-_wolf_self_._wolf_stats_["start_time"]),"active_sessions":len(_wolf_self_._wolf_store_)}

    def _wolf_get_all_users_(_wolf_self_)->List[int]:
        return list(_wolf_self_._wolf_stats_["total_users"])

_wolf_store_=_wolf_user_store_()
_wolf_ai_=_wolf_chattide_core_()

def _wolf_main_kb_(_wolf_is_admin_:bool=False)->ReplyKeyboardMarkup:
    _wolf_rows_=[
        [KeyboardButton("💬 بدء المحادثة",api_kwargs={"style":"primary"})],
        [KeyboardButton("🚀 محادثة جديدة",api_kwargs={"style":"success"}),KeyboardButton("📊 معلوماتي",api_kwargs={"style":"primary"})],
        [KeyboardButton("🌐 التواصل مع المطور",api_kwargs={"style":"primary"})]
    ]
    if _wolf_is_admin_:
        _wolf_rows_.append([KeyboardButton("⚙️ لوحة التحكم",api_kwargs={"style":"danger"})])
    return ReplyKeyboardMarkup(_wolf_rows_,resize_keyboard=True)

async def _wolf_start_(_wolf_upd_:Update,_wolf_ctx_:ContextTypes.DEFAULT_TYPE):
    _wolf_u_=_wolf_upd_.effective_user
    _wolf_store_._wolf_get_user_(_wolf_u_.id)
    _wolf_store_._wolf_update_activity_(_wolf_u_.id,_wolf_u_.username,_wolf_u_.full_name)
    _wolf_txt_="👋 أهلاً بك "+html.escape(_wolf_u_.first_name)+" في بوت المحادثة الذكي"+chr(10)+chr(10)+"🤖 نموذج المستخدم: Chat GPT 5.6 Luna"+chr(10)+chr(10)+"✨ يمكنك البدء بالمحادثة مباشرةً عبر الضغط على الأزرار أدناه"
    await _wolf_upd_.message.reply_text(_wolf_txt_,reply_markup=_wolf_main_kb_(_wolf_u_.id==ADMIN_ID),parse_mode="HTML")

async def _wolf_msg_(_wolf_upd_:Update,_wolf_ctx_:ContextTypes.DEFAULT_TYPE):
    _wolf_u_=_wolf_upd_.effective_user
    _wolf_t_=_wolf_upd_.message.text
    _wolf_is_adm_=_wolf_u_.id==ADMIN_ID
    if _wolf_t_=="🚀 محادثة جديدة":
        _wolf_store_._wolf_reset_conv_(_wolf_u_.id)
        await _wolf_upd_.message.reply_text("✅ تم بدء محادثة جديدة بنجاح.",reply_markup=_wolf_main_kb_(_wolf_is_adm_),parse_mode="HTML")
        return
    if _wolf_t_=="📊 معلوماتي":
        _wolf_info_=_wolf_store_._wolf_get_user_(_wolf_u_.id)
        _wolf_st_="📋 معلوماتك الشخصية"+chr(10)+chr(10)+"🆔 المعرف: <code>"+str(_wolf_u_.id)+"</code>"+chr(10)+"💬 عدد الرسائل: "+str(_wolf_info_["message_count"])+chr(10)+"📅 أول دخول: "+html.escape(str(_wolf_info_["first_seen"]))+chr(10)+"🕐 آخر نشاط: "+html.escape(str(_wolf_info_["last_active"] or "غير مسجل"))
        await _wolf_upd_.message.reply_text(_wolf_st_,parse_mode="HTML",reply_markup=_wolf_main_kb_(_wolf_is_adm_))
        return
    if _wolf_t_=="🌐 التواصل مع المطور":
        _wolf_k_=[[InlineKeyboardButton("📩 مراسلة المطور",url="https://t.me/j49_c")]]
        await _wolf_upd_.message.reply_text("🌐 يمكنك التواصل مع المطور عبر الضغط على الزر أدناه:",reply_markup=InlineKeyboardMarkup(_wolf_k_),parse_mode="HTML")
        return
    if _wolf_t_=="⚙️ لوحة التحكم":
        if not _wolf_is_adm_:
            await _wolf_upd_.message.reply_text("⛔️ غير مصرح بالوصول.",reply_markup=_wolf_main_kb_(False),parse_mode="HTML")
            return
        _wolf_ik_=[
            [InlineKeyboardButton("📊 الإحصائيات",callback_data="adm_stats",api_kwargs={"style":"primary"})],
            [InlineKeyboardButton("📢 إذاعة رسالة",callback_data="adm_broad",api_kwargs={"style":"success"})],
            [InlineKeyboardButton("👥 قائمة المستخدمين",callback_data="adm_users",api_kwargs={"style":"primary"})]
        ]
        await _wolf_upd_.message.reply_text("⚙️ لوحة التحكم الإدارية",reply_markup=InlineKeyboardMarkup(_wolf_ik_),parse_mode="HTML")
        return
    if _wolf_t_=="💬 بدء المحادثة":
        await _wolf_upd_.message.reply_text("✅ يمكنك الآن إرسال رسالتك مباشرةً، وسأقوم بالرد عليك فوراً.",reply_markup=_wolf_main_kb_(_wolf_is_adm_),parse_mode="HTML")
        return
    if not _wolf_t_ or not _wolf_t_.strip():
        return
    if _wolf_ctx_.user_data.get("awaiting_broadcast") and _wolf_is_adm_:
        _wolf_ctx_.user_data["broadcast_text"]=_wolf_t_
        _wolf_ctx_.user_data["awaiting_broadcast"]=False
        _wolf_preview_="📢 معاينة الرسالة:"+chr(10)+chr(10)+_wolf_t_+chr(10)+chr(10)+"⚡ اضغط تأكيد للإذاعة أو إلغاء للتراجع."
        _wolf_bk_=[
            [InlineKeyboardButton("✅ تأكيد الإرسال",callback_data="brd_confirm",api_kwargs={"style":"success"})],
            [InlineKeyboardButton("❌ إلغاء",callback_data="brd_cancel",api_kwargs={"style":"danger"})]
        ]
        await _wolf_upd_.message.reply_text(_wolf_preview_,reply_markup=InlineKeyboardMarkup(_wolf_bk_),parse_mode="HTML")
        return
    _wolf_store_._wolf_update_activity_(_wolf_u_.id,_wolf_u_.username,_wolf_u_.full_name)
    _wolf_cid_=_wolf_store_._wolf_get_conv_(_wolf_u_.id)
    _wolf_wait_=await _wolf_upd_.message.reply_text("⏳ جارٍ المعالجة...",parse_mode="HTML")
    try:
        _wolf_resp_,_wolf_ncid_=await asyncio.to_thread(_wolf_ai_._wolf_stream_query_,_wolf_t_,_wolf_cid_)
        if _wolf_ncid_ and not _wolf_cid_:
            _wolf_store_._wolf_set_conv_(_wolf_u_.id,_wolf_ncid_)
        if _wolf_resp_:
            if len(_wolf_resp_)>_wolf_m4096_():
                _wolf_parts_=[_wolf_resp_[_i_:_i_+_wolf_m4096_()] for _i_ in range(_wolf_m0_(),len(_wolf_resp_),_wolf_m4096_())]
                for _wolf_idx_,_wolf_pt_ in enumerate(_wolf_parts_):
                    if _wolf_idx_==_wolf_m0_():
                        await _wolf_wait_.edit_text(_wolf_pt_)
                    else:
                        await _wolf_upd_.message.reply_text(_wolf_pt_)
            else:
                await _wolf_wait_.edit_text(_wolf_resp_)
        else:
            await _wolf_wait_.edit_text("❌ تعذر الحصول على رد. يرجى إعادة المحاولة.",parse_mode="HTML")
    except Exception as _wolf_exc_:
        _wolf_logger_.error(f"Error: {_wolf_exc_}")
        await _wolf_wait_.edit_text("⚠️ حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.",parse_mode="HTML")

async def _wolf_cb_(_wolf_upd_:Update,_wolf_ctx_:ContextTypes.DEFAULT_TYPE):
    _wolf_q_=_wolf_upd_.callback_query
    await _wolf_q_.answer()
    _wolf_uid_=_wolf_upd_.effective_user.id
    if _wolf_uid_ != ADMIN_ID:
        await _wolf_q_.answer("غير مصرح لك باستخدام لوحة التحكم.", show_alert=True)
        return
    _wolf_d_=_wolf_q_.data
    match _wolf_d_:
        case "adm_stats":
            _wolf_st_=_wolf_store_._wolf_get_stats_()
            _wolf_txt_="📊 الإحصائيات التفصيلية"+chr(10)+chr(10)+"👤 إجمالي المستخدمين: "+str(_wolf_st_["total_users"])+chr(10)+"💬 إجمالي الرسائل المرسلة: "+str(_wolf_st_["total_messages"])+chr(10)+"⏱ مدة التشغيل: "+str(_wolf_st_["uptime_seconds"])+" ثانية"+chr(10)+"🟢 الجلسات النشطة: "+str(_wolf_st_["active_sessions"])
            _wolf_kb_=[[InlineKeyboardButton("🔙 رجوع",callback_data="adm_back",api_kwargs={"style":"danger"})]]
            await _wolf_q_.edit_message_text(_wolf_txt_,reply_markup=InlineKeyboardMarkup(_wolf_kb_),parse_mode="HTML")
        case "adm_users":
            _wolf_us_=_wolf_store_._wolf_get_all_users_()
            _wolf_txt_="👥 المستخدمون المسجلون ("+str(len(_wolf_us_))+")"+chr(10)+chr(10)
            for _wolf_id_ in _wolf_us_[:_wolf_m50_()]:
                _wolf_u_=_wolf_store_._wolf_get_user_(_wolf_id_)
                _wolf_nm_=_wolf_u_.get("full_name") or _wolf_u_.get("username") or "مجهول"
                _wolf_txt_+="• <code>"+str(_wolf_id_)+"</code> | "+_wolf_nm_+chr(10)
            if len(_wolf_us_)>_wolf_m50_():
                _wolf_txt_+=chr(10)+"... و "+str(len(_wolf_us_)-_wolf_m50_())+" مستخدمين آخرين"
            _wolf_kb_=[[InlineKeyboardButton("🔙 رجوع",callback_data="adm_back",api_kwargs={"style":"danger"})]]
            await _wolf_q_.edit_message_text(_wolf_txt_,reply_markup=InlineKeyboardMarkup(_wolf_kb_),parse_mode="HTML")
        case "adm_broad":
            _wolf_ctx_.user_data["awaiting_broadcast"]=True
            _wolf_txt_="📢 نظام الإذاعة"+chr(10)+chr(10)+"✏️ يرجى إرسال الرسالة التي ترغب في إذاعتها لجميع المستخدمين."+chr(10)+"⚠️ سيتم إرسال الرسالة فور كتابتها."
            await _wolf_q_.edit_message_text(_wolf_txt_,parse_mode="HTML")
        case "brd_cancel":
            _wolf_ctx_.user_data["awaiting_broadcast"]=False
            _wolf_ctx_.user_data["broadcast_text"]=None
            await _wolf_q_.edit_message_text("❌ تم إلغاء الإذاعة.",parse_mode="HTML")
        case "brd_confirm":
            _wolf_bt_=_wolf_ctx_.user_data.get("broadcast_text")
            if not _wolf_bt_:
                await _wolf_q_.edit_message_text("⚠️ لم يتم تحديد رسالة للإذاعة.",parse_mode="HTML")
                return
            _wolf_us_=_wolf_store_._wolf_get_all_users_()
            _wolf_sent_=_wolf_m0_()
            _wolf_fail_=_wolf_m0_()
            for _wolf_id_ in _wolf_us_:
                try:
                    await _wolf_ctx_.bot.send_message(chat_id=_wolf_id_,text=_wolf_bt_)
                    _wolf_sent_=_wolf_add_(_wolf_sent_,_wolf_m1_())
                    await asyncio.sleep(0.05)
                except Exception:
                    _wolf_fail_=_wolf_add_(_wolf_fail_,_wolf_m1_())
            _wolf_res_="✅ تمت الإذاعة بنجاح"+chr(10)+chr(10)+"📤 تم الإرسال: "+str(_wolf_sent_)+chr(10)+"❌ فشل الإرسال: "+str(_wolf_fail_)
            await _wolf_q_.edit_message_text(_wolf_res_,parse_mode="HTML")
            _wolf_ctx_.user_data["awaiting_broadcast"]=False
            _wolf_ctx_.user_data["broadcast_text"]=None
        case "adm_back":
            _wolf_ik_=[
                [InlineKeyboardButton("📊 الإحصائيات",callback_data="adm_stats",api_kwargs={"style":"primary"})],
                [InlineKeyboardButton("📢 إذاعة رسالة",callback_data="adm_broad",api_kwargs={"style":"success"})],
                [InlineKeyboardButton("👥 قائمة المستخدمين",callback_data="adm_users",api_kwargs={"style":"primary"})]
            ]
            await _wolf_q_.edit_message_text("⚙️ لوحة التحكم الإدارية",reply_markup=InlineKeyboardMarkup(_wolf_ik_),parse_mode="HTML")
        case _:
            pass

async def _wolf_err_(_wolf_upd_:Update,_wolf_ctx_:ContextTypes.DEFAULT_TYPE):
    _wolf_logger_.error(f"Update {_wolf_upd_} caused error {_wolf_ctx_.error}")

def _wolf_run_():
    _wolf_app_=Application.builder().token(BOT_TOKEN).build()
    _wolf_app_.add_handler(CommandHandler("start",_wolf_start_))
    _wolf_app_.add_handler(CallbackQueryHandler(_wolf_cb_))
    _wolf_app_.add_handler(MessageHandler(filters.TEXT & ~filters.COMMAND,_wolf_msg_))
    _wolf_app_.add_error_handler(_wolf_err_)
    _wolf_logger_.info("Bot initialized. Starting polling...")
    _wolf_app_.run_polling(allowed_updates=Update.ALL_TYPES)

if __name__=="__main__":
    _wolf_run_()
