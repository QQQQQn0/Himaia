<?php

flush();

ob_start();

set_time_limit(0);

error_reporting(0);

ob_implicit_flush(1);

date_default_timezone_set('Asia/Damascus');


$url_info = file_get_contents("https://api.telegram.org/botREDACTED_TOKEN/getMe");

$json_info = json_decode($url_info);

$user = $json_info->result->username;

$bot_id = $json_info->result->id;

$Dev = array("1217211733",'809064751');

$API_KEY = "";

define('API_KEY',$API_KEY);


$admin = "1217211733"; 
$HLOOBOT =  "$admin";// ايدي الادمن او متغير يدل على ايديه
$KKYKKN = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$HLOOBOT"))->result->username;
$user_admin = "@".$KKYKKN;
function bot($method,$datas=[]){$gmgome = http_build_query($datas);
$url = "https://api.telegram.org/bot".API_KEY."/".$method."?$gmgome";
$marcus8 = file_get_contents($url); return json_decode($marcus8);}
$token = $API_KEY;
$url_info = file_get_contents("https://api.telegram.org/bot$token/getMe");

$json_info = json_decode($url_info,true);

$usernamebot = $json_info['result']['username'];

$bot_id = $json_info['result']['id'];
$chbot = file_get_contents("ch.txt");
@$channel = "MOHAMME8D";
@$token = API_KEY;
$startphoto = file_get_contents('photostart.txt');
$update = json_decode(file_get_contents('php://input'));
@$message = $update->message;
@$from_id = $message->from->id;
@$chat_id = $message->chat->id;
@$message_id = $message->message_id;
@$first_name = $message->from->first_name;
@$name = $first_name;
@$last_name = $message->from->last_name;
@$username = $message->from->username;
@$text  = $message->text;
@$firstname = $update->callback_query->from->first_name;
@$usernames = $update->callback_query->from->username;
@$chatid = $update->callback_query->message->chat->id;
@$fromid = $update->callback_query->from->id;
@$membercall = $update->callback_query->id;
@$reply = $update->message->reply_to_message->forward_from->id;
/*===== dev ~ @ieoooo =====*/
@$data = $update->callback_query->data;
@$messageid = $update->callback_query->message->message_id;
@$tc = $update->message->chat->type;
@$gpname = $update->callback_query->message->chat->title;
@$namegroup = $update->message->chat->title;
/*===== dev ~ @ieoooo =====*/
@$newchatmemberid = $update->message->new_chat_member->id;
@$newchatmemberu = $update->message->new_chat_member->username;
@$rt = $update->message->reply_to_message;
@$replyid = $update->message->reply_to_message->message_id;
@$tedadmsg = $update->message->message_id;
@$edit = $update->edited_message->text;
@$re_id = $update->message->reply_to_message->from->id;
@$re_user = $update->message->reply_to_message->from->username;
@$re_name = $update->message->reply_to_message->from->first_name;
@$re_msgid = $update->message->reply_to_message->message_id;
@$re_chatid = $update->message->reply_to_message->chat->id;
@$message_edit_id = $update->edited_message->message_id;
@$chat_edit_id = $update->edited_message->chat->id;
@$edit_for_id = $update->edited_message->from->id;
@$edit_chatid = $update->callback_query->edited_message->chat->id;
@$caption = $update->message->caption;
/*===== dev ~ @ieoooo =====*/
@$statjson = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$from_id),true);
@$status = $statjson['result']['status'];
@$statjsonrt = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$re_id),true);
@$statusrt = $statjsonrt['result']['status'];
@$statjsonq = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chatid&user_id=".$fromid),true);
@$statusq = $statjsonq['result']['status'];
@$info = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_edit_id&user_id=".$edit_for_id),true);
@$you = $info['result']['status'];
@$forchannel = json_decode(file_get_contents("https://api.telegram.org/bot".$token."/getChatMember?chat_id=@".$channel."&user_id=".$from_id));
@$tch = $forchannel->result->status;
/*===== dev ~ @ieoooo =====*/
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
@$settings2 = json_decode(file_get_contents("data/$chatid.json"),true);
@$editgetsettings = json_decode(file_get_contents("data/$chat_edit_id.json"),true);
@$user = json_decode(file_get_contents("data/user.json"),true);
@$filterget = $settings["filterlist"];
$start = file_get_contents('start.txt');
$setXIXIJ = file_get_contents("setuserdev.txt");
if($start == null){
file_put_contents('start.txt',"
🎖¦ آهہ‏‏لآ عزيزي آلمـطـور 🍃
💰¦ آنتهہ‏‏ آلمـطـور آلآسـآسـي هہ‏‏نآ 🛠
🚸¦ تسـتطـيع‏‏ آلتحگم بگل آلآوآمـر آلمـمـوجودهہ‏‏ بآلگيبورد
⚖️¦ فقط آضـغط ع آلآمـر آلذي تريد تنفيذهہ‏‏
");
}
/*===== فاكشن =====*/
function SendMessage($chat_id, $text){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$text,
'parse_mode'=>'MarkDown']);
}
 function Forward($berekoja,$azchejaei,$kodompayam)
{
bot('ForwardMessage',[
'chat_id'=>$berekoja,
'from_chat_id'=>$azchejaei,
'message_id'=>$kodompayam
]);
}
function  getUserProfilePhotos($token,$from_id) {
  @$url = 'https://api.telegram.org/bot'.$token.'/getUserProfilePhotos?user_id='.$from_id;
  @$result = file_get_contents($url);
  @$result = json_decode ($result);
  @$result = $result->result;
  return $result;
}
@$statjsonyh = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$chat_id&user_id=".$bot_id),true);
@$statusyh = $statjsonyh['result']['status'];
$namebot = file_get_contents("namebot.txt");
if($tc == 'group' or $tc == 'supergroup'){
if($statusyh == 'member'){
	if($message->new_chat_member->id == $bot_id){
		bot('sendphoto', [
'chat_id'=>$chat_id,
'photo'=>$startphoto,
'caption'=>"
		💯¦ مـرحبآ آنآ بوت آسـمـي $namebot
💰¦ آختصـآصـي حمـآيهہ‌‏ آلمـجمـوعآت
📛¦ مـن آلسـبآم وآلتوجيهہ‌‏ وآلتگرآر وآلخ..."]);
	}
		return false;
	}
	}
	$tv = $chbot;
$tv1 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$tv&user_id=$from_id");
$tv2 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$tv&user_id=".$from_id);
$tvp = str_replace('@','',$tv);
if($message && (strpos($tv1,'"status":"left"') or strpos($tv1,'"Bad Request: USER_ID_INVALID"') or strpos($tv1,'"status":"kicked"') or strpos($tv2,'"status":"left"') or strpos($tv2,'"Bad Request: USER_ID_INVALID"') or strpos($tv2,'"status":"kicked"'))!== false){
bot('DeleteMessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id
]);
bot('sendmessage', [
'chat_id'=>$chat_id,
'text'=>"🔐¦إشترك بالقناة التالية حتى يعمل لديك البوت ✔️
$tv
",'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• اشتراك ♻ ✅','url'=>"https://t.me/$tvp"]
],
]])
]);return false;}
$dev_a = array('اسعدنا انضمامك عزيزي 😻','مرحبا عزيزي نورتنا🤵','اهلا عزيزي نورت الكروب ');
$php_i = array_rand($dev_a, 1);
if($message->new_chat_member){
$dev_i = bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$dev_a[$php_i],
'reply_to_message_id'=>$message->message_id
])->result->message_id;
sleep(10);}
$mid = $message->message_id;

if ($tc == 'private'){  
@$user = json_decode(file_get_contents("data/user.json"),true);
if(!in_array($from_id, $user["userlist"])) {
$user["userlist"][]="$from_id";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
    }
}
elseif ($tc == 'group' | $tc == 'supergroup'){  
@$user = json_decode(file_get_contents("data/user.json"),true);
if(!in_array($chat_id, $user["grouplist"])) {
$user["grouplist"][]="$chat_id";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
    }
}
$re         = $update->message->reply_to_message;
$re_id      = $update->message->reply_to_message->from->id;

// info developers //
$developers_info = file_get_contents("data/developers/developer.txt");
$developer = explode ("\n",$developers_info);
$developers_infos = file_get_contents("data/developers/developers.txt");
$developers = explode("\n",$developers_infos);
$list_developers ="";
$list_developers = $list_developers."*➺*".$developers_infos."\n➖➖➖➖➖➖➖\n📨¦ الٱيـديـٱت :\n" ."*➺*`".$developers_info . "`";
// info mangers //
$mangers_info = file_get_contents("data/manger/$chat_id.txt");
$manger  = explode("\n",$mangers_info);
$mangers_infos = file_get_contents("data/manger/$chat_id/mange.txt");
$mangers = explode ("\n",$mangers_infos);
// info admins //
$admin_users_info = file_get_contents("data/admin_user/$chat_id.txt");
$admin_user  = explode("\n",$admin_users_info);
$admin_users_infos = file_get_contents("data/admin_user/$chat_id/mange.txt");
$admin_users = explode ("\n",$admin_users_infos);
// info mmaz //
$mmyazs_info = file_get_contents("data/mmyaz/$chat_id.txt");
$mmyaz  = explode("\n",$mmyazs_info);
$mmyazs_infos = file_get_contents("data/mmyaz/$chat_id/mange.txt");
$mmyazs = explode ("\n",$mmyazs_infos);
// folders auto //
mkdir("data");
mkdir('alladmin');
mkdir("data/developers");
mkdir("data/manger");
mkdir("data/manger/$chat_id");
mkdir("data/admin_user");
mkdir("data/admin_user/$chat_id");
mkdir("data/mmyaz");
mkdir("data/mmyaz/$chat_id");

if($re and $text == "رفع مطور" and $re_id !=$id_Bot and  in_array($from_id,$Dev) and !in_array($re_id,$developer)){
			file_put_contents("data/developers/developer.txt",$re_id."\n",FILE_APPEND);
			file_put_contents("data/developers/developers.txt",'[@'.$re_user ."]". "\n " , FILE_APPEND);
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$first_name](tg://user?id=$from_id)\n🎫¦ الايدي » `$re_id`\n🛠¦ تم ترقيته ليصبح مطور",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
elseif($re and $text == "رفع مطور"  and $re_id !=$id_Bot and in_array($from_id,$Dev)  and in_array($re_id,$developer)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$first_name](tg://user?id=$from_id)\n🎫¦ الايدي » `$re_id`\n🛠¦ انه مسبقٱ مطور في البوت",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if(in_array($from_id,$Dev)){
if($re and $text == "تنزيل مطور" || $text == "تنزيل المطور"  and in_array($re_id,$developer)){
	$re_id_info = file_get_contents("data/developers/developers.txt");
	$devr = file_get_contents("data/developers/developer.txt");
	$str = str_replace("$re_id\n",'',$devr);
	file_put_contents("data/developers/developer.txt",$str);
	$stra = str_replace('[@'.$re_user ."]". "\n ",'',$re_id_info);
			file_put_contents("data/developers/developers.txt",$stra);
	bot('SendMessage',['chat_id'=>$chat_id,
    'text'=>"
📬┊العضو » [$usew]
👤┊ايديه » {$re_id}
🎖┊تم تنزيله من المطورين
➖
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
if(in_array($from_id,$Dev)){
if($re and $text == "تنزيل المطور" || $text == "تنزيل مطور" || $text == "تنزيل ورديسسس" and !in_array($re_id,$developer)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
📬┊العضو » [$usew]
👤┊ايديه » {$re_id}
🎖┊انه ليس مطور ليتم حذفه !
➖
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
if($text == "مسح المطورين" and   in_array($from_id,$Dev)){
			file_put_contents("data/developers/developer.txt"," ");
			file_put_contents("data/developers/developers.txt"," ");
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"🙋🏼‍♂️¦ أهلا عزيزي [المطور](tg://user?id=$from_id) 👮‍♂\n📛¦ تم مسح المطورين\n✓",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المطورين"  and   in_array($from_id,$Dev) and $developers_info != NULL and $developers_info != " "){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*👨🏽‍💻¦ قائمه الـمـطـوريـن :*\n\n*➺* ❲* معرفك باليز *❳ *»* *❲* `$sudo` *❳*\n➖➖➖➖➖➖➖\n📨¦ الـمعرفـٱت :\n$list_developers\n",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المطورين" and   in_array($from_id,$Dev) and $developers_info == NULL || $developers_info == " "){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*👨🏽‍💻¦ قائمه الـمـطـوريـن :*\n\n*➺* ❲* معرفك باليز *❳ *»* *❲* `$sudo` *❳*\n➖➖➖➖➖➖➖\n📨¦ لٱ يـوجد مطورين حٱليا",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "رتبتي" and in_array($from_id,$developer)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"🎫¦ رتبتك » مطور البوت 👨🏻‍",'reply_to_message_id'=>$message->message_id,
]);
}
$mnchai = file_get_contents("alladmin/$chat_id.txt");
$mnchainu = explode("\n",$mnchai);
if($rt and $text == "رفع منشىء" or $text == "رفع منشئ" ){
	if($status == "creator" or in_array($from_id,$mnchainu) ||  in_array($from_id,$Dev) || in_array($from_id,$developer))
file_put_contents("alladmin/$chat_id.txt",$re_id."\n" , FILE_APPEND);
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"*💘¦ العضو » *( $re_name )
Ⓜ¦ المعرف » *$re_user*
🆔¦ الايدي » *`$re_id`*
تم رفعه منشىء 😎",
'parse_mode'=>'MARKDOWN',
'reply_to_message_id'=>$message->message_id,
]);
bot('promoteChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$re_id,
 'can_change_info'=>True,
  'can_delete_messages'=>True,
  'can_invite_users'=>True,
  'can_restrict_members'=>True,
  'can_pin_messages'=>True,
  'can_promote_members'=>false
]);
}
if($rt and $text == "تنزيل منشىء" or $text == "تنزيل منشئ" ){
	if($status == "creator" or in_array($from_id,$mnchainu) ||  in_array($from_id,$Dev) || in_array($from_id,$developer))
$mnchaitht = str_replace("$re_id/n",'',file_get_contents("alladmin/$chat_id.txt"));
file_put_contents("alladmin.txt",$mnchaitht."\n " , FILE_APPEND);
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"*💘¦ العضو » *( $re_name )
Ⓜ¦ المعرف » *$re_user*
🆔¦ الايدي » *`$re_id`*
تم تنزيله ليصبح عضو عادي ",
'parse_mode'=>'MARKDOWN',
'reply_to_message_id'=>$message->message_id,
]);
bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
}
if($text == "المنشئين" or $text == "المنشىءين"){
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"
😎¦الاعضاء المنشىءين هم 
$mnchai
",
'parse_mode'=>'MARKDOWN',
'reply_to_message_id'=>$message->message_id,
]);
}


if($status == "creator" or in_array($from_id,$mnchainu) ||  in_array($from_id,$Dev) || in_array($from_id,$developer)) {
if($re and $text == "رفع مدير" || $text == "رفع المدير"  and !in_array($re_id,$manger)){
			file_put_contents("data/manger/$chat_id.txt",$re_id . "\n" , FILE_APPEND);
			file_put_contents("data/manger/$chat_id/mange.txt" , " *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ". "\n" , FILE_APPEND);
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت الترقية ليصبح مدير
"
,'parse_mode'=>'markdown',
'reply_to_message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
]);
}
elseif($re and $text == "رفع مدير" || $text == "رفع المدير" || $text == "رفع منشئ" || $text == "رفع المنشئ" and in_array($re_id,$manger)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ انه مسبقٱ مدير في البوت
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "مسح المدراء" ){
			file_put_contents("data/manger/$chat_id.txt","");
			file_put_contents("data/manger/$chat_id.txt","");
			file_put_contents("data/manger/$chat_id/mange.txt" ,"");
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"🙋🏼‍♂️¦ أهلا عزيزي [المنشئ](tg://user?id=$from_id) 👨‍⚕\n📛¦ تم مسح المدراء\n✓",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,  
]);
}

if($re and $text == "تنزيل المدير" || $text == "تنزيل مدير"  and in_array($re_id,$manger)){
	$re_id_info = file_get_contents("data/manger/$chat_id.txt");
	$mdrs = file_get_contents("data/manger/$chat_id/mange.txt");
	$mdrs1 = explode("             \n",$mdrs);
	$str = str_replace($re_id,"",$re_id_info);
	$str2 = str_replace(" *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ","",$mdrs1);
	file_put_contents("data/manger/$chat_id.txt",$str);
	file_put_contents("data/manger/$chat_id/mange.txt",$str2);
	bot('SendMessage',['chat_id'=>$chat_id,
    'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت تنزيله من المدراء
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($re and $text == "تنزيل المدير" || $text == "تنزيل مدير" || $text == "تنزيل منشئ" || $text == "تنزيل المنشئ" and !in_array($re_id,$manger)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت تنزيله من المدراء مسبقاً
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المدراء" || $text == "قائمه المدراء" and $mangers_info != NULL and $mangers_info != " "){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه المدراء :*
$mangers_infos\n",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المدراء" ||  $text == "قائمه المدراء" and $mangers_info == NULL || $mangers_info == " " || $mangers_info == ""){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه المدراء :
📛| Not Director ~⪼ لا يوجد مدراء !*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
if($status == "creator" or in_array($from_id,$mnchainu) ||  $status == "administrator" ||  in_array($from_id,$Dev) || in_array($from_id,$developer)) {
if($re and $text == "رفع ادمن"  and !in_array($re_id,$admin_user)){
			file_put_contents("data/admin_user/$chat_id.txt",$re_id . "\n" , FILE_APPEND);
			file_put_contents("data/admin_user/$chat_id/mange.txt" , " *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ". "\n" , FILE_APPEND);
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تمت ترقيته ليصبح ادمن 
✓️
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
elseif($re and $text == "رفع ادمن" || $text == "رفع ادمن" || $text == "رفع منشئ"  and in_array($re_id,$admin_user)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تمت ترقيته ليصبح ادمن فعلا
✓️
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "مسح الادمنيه" ){
			file_put_contents("data/admin_user/$chat_id.txt","");
			file_put_contents("data/admin_user/$chat_id.txt","");
			file_put_contents("data/admin_user/$chat_id/mange.txt" ,"");
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي $info
📛¦ تم مسح الادمنيه
✓
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,  
]);
}
if($re and $text == "تنزيل ادمن" and in_array($re_id,$admin_user)){
	$re_id_info = file_get_contents("data/admin_user/$chat_id.txt");
	$admn = file_get_contents("data/admin_user/$chat_id/mange.txt");
	$admn1 = explode("             \n",$admn);
	$str = str_replace($re_id,"",$re_id_info);
	$str2 = str_replace(" *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ","",$admn1);
	file_put_contents("data/admin_user/$chat_id.txt",$str);
	file_put_contents("data/admin_user/$chat_id/mange.txt",$str2);
	bot('SendMessage',['chat_id'=>$chat_id,
    'text'=>"
👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تمت تنزيله ليصبح عضوا
✓️
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($re and $text == "تنزيل ادمن"  and !in_array($re_id,$admin_user)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تمت تنزيله ليصبح عضوا فعلا
✓️
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
if($status == "creator" or in_array($from_id,$mnchainu) ||  in_array($from_id,$Dev) || in_array($from_id,$developer) || in_array($from_id,$admin_user) || in_array($from_id,$manger)) {
if($re and $text == "رفع مميز"  and !in_array($re_id,$mmyaz)){
			file_put_contents("data/mmyaz/$chat_id.txt",$re_id . "\n" , FILE_APPEND);
			file_put_contents("data/mmyaz/$chat_id/mange.txt" , " *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ". "\n" , FILE_APPEND);
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت الترقية ليصبح ممیز
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
elseif($re and $text == "رفع مميز"  and in_array($re_id,$mmyaz)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت الترقية ليصبح مميز مسبقاً
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "مسح المميزين" ){
			file_put_contents("data/mmyaz/$chat_id.txt","");
			file_put_contents("data/mmyaz/$chat_id.txt","");
			file_put_contents("data/mmyaz/$chat_id/mange.txt" ,"");
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$from_id](tg://user?id=$from_id) 👨‍⚕
📛¦ تم مسح المميزين
✓
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,  
]);
}

if($re and $text == "تنزيل مميز"   and in_array($re_id,$mmyaz)){
	$re_id_info = file_get_contents("data/mmyaz/$chat_id.txt");
	$mdrs = file_get_contents("data/mmyaz/$chat_id/mange.txt");
	$mdrs1 = explode("             \n",$mdrs);
	$str = str_replace($re_id,"",$re_id_info);
	$str2 = str_replace(" *𓆩* [" . "@". $re_user ."] *𓆪* " . "»" . " *𓆩* `". $re_id ."` *𓆪* ","",$mdrs1);
	file_put_contents("data/mmyaz/$chat_id.txt",$str);
	file_put_contents("data/mmyaz/$chat_id/mange.txt",$str2);
	bot('SendMessage',['chat_id'=>$chat_id,
    'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت تنزيله من المميزين
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($re and $text == "تنزيل مميز" and !in_array($re_id,$mmyaz)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
👤¦ العضو » [$re_id](tg://user?id=$re_id)
🛠¦ تمت تنزيله من المنيزين مسبقاَ
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المميزين" || $text == "قائمه المميزين" and $mmyazs_info != NULL and $mmyazs_info != " "){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه المميزين :*
$mmyazs_infos\n",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
if($text == "المميزين" ||  $text == "قائمه المميزين" and $mmyazs_info == NULL || $mmyazs_info == " " || $mmyazs_info == ""){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه المميزين :
📛| Not Director ~⪼ لا يوجد مميزين !*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
if( $text =="الادمنية"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev)) {
  $up = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatAdministrators?chat_id=".$chat_id),true);
  $result = $up['result'];
  foreach($result as $key=>$value){
    $found = $result[$key]['status'];
    if($found == "creator"){
      $owner = $result[$key]['user']['id'];
	  $owner2 = $result[$key]['user']['username'];
    }
if($found == "administrator"){
if($result[$key]['user']['first_name'] == true){
$innames = str_replace(['[',']'],'',$result[$key]['user']['first_name']);
$msg = $msg."\n"."l "."[{$innames}](tg://user?id={$result[$key]['user']['id']})";
}
  }
		 }
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
المالك  $owner | @$owner2
 ﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎قائمة المشرفين
$msg
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎قائمة الادمنية بالبوت
$admin_users_infos
",
'reply_to_message_id'=>$message_id,

'parse_mode'=>"MarkDown",
 ]);
	}
}

  
if($settings["lock"]["link"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if (strstr($text ,"t.me") == true or strstr($text ,"telegram.me") == true or strstr($caption,"t.me") == true or strstr($caption,"telegram.me")) {   
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
  }
}
}
// lock photo
if($settings["lock"]["photo"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($update->message->photo){  
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
  }
}
}
/*
كود حذف انلاين يعمل لبوتات الحماية
@Bots_Syria
*/
$inline = json_decode(file_get_contents('php://input'),true);
if($settings["lock"]["inline"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if(isset($inline['message']['reply_markup']['inline_keyboard'][0][0]['text'])){
bot('deleteMessage',[
'chat_id'=>$message->chat->id,
'message_id'=>$message->message_id
]);
}}}
// gif
if($settings["lock"]["gif"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($update->message->document){  
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
  }
}
}
// document
if($settings["lock"]["document"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($update->message->document){  
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
  }
}
}
// video
if($settings["lock"]["video"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($update->message->video){  
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
  }
}
}
if ($settings["lock"]["ar"] == "مقفول️"){
if (strstr($text,"ض") == true  or strstr($text,"ص") == true or strstr($text,"ق") == true  or  strstr($text,"ف") == true   or strstr($text,"غ") == true or  strstr($text,"ع") == true  or strstr($text,"ه") == true or strstr($text,"خ") == true  or  strstr($text,"ح") == true   or strstr($text,"ج") == true or strstr($text,"ش") == true  or strstr($text,"س") == true or strstr($text,"ي") == true  or  strstr($text,"ب") == true   or strstr($text,"ل") == true or  strstr($text,"ا") == true  or strstr($text,"ت") == true or strstr($text,"ن") == true  or  strstr($text,"م") == true   or strstr($text,"ك") == true or strstr($text,"ظ") == true or strstr($text,"ط") == true  or  strstr($text,"ذ") == true   or strstr($text,"د") == true or  strstr($text,"ز") == true  or strstr($text,"ر") == true or strstr($text,"و") == true  or  strstr($text,"ة") == true   or strstr($text,"ث") == true or strstr($text,"ؤ") == true  or strstr($text,"ء") == true or strstr($text,"ى") == true  or  strstr($text,"ئ") == true   or strstr($text,"آ") == true or  strstr($text,"إ") == true  or strstr($text,"أ") == true ) {
if ($tc == 'group' | $tc == 'supergroup'){
if( $status != "creator" and !in_array($from_id,$mnchainu) && $status != 'administrator' && !in_array($from_id,$Dev) && !in_array($from_id,$useradmin) && !in_array($from_id,$getCCmember)  && !in_array($from_id,$mmyaz) ){

bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id
]);
}
}
}
}
if ($settings["lock"]["en"] == "مقفول️"){
if (strstr($text,"q") == true  or strstr($text,"w") == true or strstr($text,"e") == true  or  strstr($text,"r") == true   or strstr($text,"t") == true or  strstr($text,"y") == true  or strstr($text,"u") == true or strstr($text,"i") == true  or  strstr($text,"o") == true   or strstr($text,"p") == true or strstr($text,"a") == true  or strstr($text,"s") == true or strstr($text,"d") == true  or  strstr($text,"f") == true   or strstr($text,"g") == true or  strstr($text,"h") == true  or strstr($text,"j") == true or strstr($text,"k") == true  or  strstr($text,"l") == true   or strstr($text,"z") == true or strstr($text,"x") == true or strstr($text,"c") == true  or  strstr($text,"v") == true   or strstr($text,"b") == true or  strstr($text,"n") == true  or strstr($text,"m") == true or strstr($text,"Q") == true  or  strstr($text,"X") == true   or strstr($text,"C") == true or strstr($text,"F") == true  or strstr($text,"G") == true or strstr($text,"H") == true  or  strstr($text,"A") == true   or strstr($text,"L") == true or  strstr($text,"O") == true  or strstr($text,"P") == true ) {
if ($tc == 'group' | $tc == 'supergroup'){
if( $status != "creator" and !in_array($from_id,$mnchainu) && $status != 'administrator' && !in_array($from_id,$Dev) && !in_array($from_id,$useradmin) && !in_array($from_id,$getCCmember)  && !in_array($from_id,$mmyaz) ){
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id
]);
}
}
}
}
// edit 
if($editgetsettings["lock"]["edit"] == "مقفول"){
if ( $you != 'creator' && $you != 'administrator' && $edit_for_id != $Dev && $edit_for_id != $manger && $edit_for_id != $admin_user && $edit_for_id != $mmyaz && $edit_for_id != $developer){
if ($update->edited_message->text){  
bot('deletemessage',[
    'chat_id'=>$chat_edit_id,
    'message_id'=>$message_edit_id
    ]);
  }
}
}

// contact
if ($settings["lock"]["contact"] == "مقفول"){
if($update->message->contact){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
$edit_media  = $update->edited_message->message_id;
$edit_chat_id_media = $update->edited_message->chat->id;
$edit_medias  = $update->edited_message->text;
$video_media = $update->edited_message->video;
$voice_media = $update->edited_message->voice;
$photo_media = $update->edited_message->photo;
$document_media = $update->edited_message->document;
$audio_media = $update->edited_message->audio;
$location_media = $update->edited_message->location;

if ($editgetsettings["lock"]["editmd"] == "مقفول"){
	if ( $you != 'creator' && $you != 'administrator' && $edit_for_id != $Dev && $edit_for_id != $manger && $edit_for_id != $admin_user && $edit_for_id != $mmyaz && $edit_for_id != $developer){
if(edit_medias || $photo_media || $document_media || $video_media || $voice_media || $audio_media || $location_media || preg_match('/^(.*)([Hh]ttp|[Hh]ttps|t.me)(.*)|([Hh]ttp|[Hh]ttps|t.me)(.*)|(.*)([Hh]ttp|[Hh]ttps|t.me)|(.*)[Tt]elegram.me(.*)|[Tt]elegram.me(.*)|(.*)[Tt]elegram.me|(.*)[Tt].me(.*)|[Tt].me(.*)|(.*)[Tt].me/',$edit_medias) ){
bot('deleteMessage',[
'chat_id'=>$edit_chat_id_media,
'message_id'=>$edit_media,
]);
}
}
}

// tag
if ($settings["lock"]["tag"] == "مقفول"){
if (strstr($text ,"#") == true or strstr($caption,"#") == true) {
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}// username 
if ($settings["lock"]["username"] == "مقفول"){
if (strstr($text ,"@") == true or strstr($caption,"@") == true) {
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
// audio
if ($settings["lock"]["audio"] == "مقفول"){
if($update->message->audio){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
// voice 
if ($settings["lock"]["voice"] == "مقفول"){
if($update->message->voice){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
if ($settings["lock"]["markdown"] == "مقفول"){
if($update->message->entities){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}


if($settings["lock"]["bot"] == "مقفول"){
if ($message->new_chat_member->is_bot) {
$hardmodebot = $settings["information"]["hardmodebot"];
if($hardmodebot == "مفتوح"){
 bot('kickChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$update->message->new_chat_member->id
  ]);
  }
else
{
 bot('kickChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$update->message->new_chat_member->id
  ]);
   bot('kickChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$from_id
  ]);
}
}
}
// sticker is_sticker
if ($settings["lock"]["sticker"] == "مقفول"){
if($update->message->sticker){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
if ($settings["lock"]["is_sticker"] == "مقفول"){
if($update->message->sticker->is_sticker){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
// forward
if ($settings["lock"]["forward"] == "مقفول"){
if($update->message->forward_from | $update->message->forward_from_chat){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
}
// fosh 
if ($settings["lock"]["fosh"] == "مقفول"){
if (strstr($text ,"كس") == true  or strstr($text ,"زب") == true or strstr($text ,"اير") == true  or  strstr($text ,"شرموطة") == true   or strstr($text ,"منيوك") == true) {
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
// muteall
if ($settings["lock"]["mute_all"] == "مقفول"){
if($update->message){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
// replay
if ($settings["lock"]["reply"] == "مقفول"){
if($update->message->reply_to_message){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
}
// tg
if ($settings["lock"]["tgservic"] == "مقفول"){
if($update->message->new_chat_member | $update->message->new_chat_photo | $update->message->new_chat_title | $update->message->left_chat_member | $update->message->pinned_message){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
}
// text
if ($settings["lock"]["text"] == "مقفول"){
if($update->message->text){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
}
// video note
if ($settings["lock"]["video_msg"] == "مقفول"){
if($update->message->video_note){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message->message_id
    ]);
 }
}
}
}
if($settings["information"]["add"] == "مقفول") {
if($newchatmemberid == true){
$add = $settings["addlist"]["$from_id"]["add"];
$addplus = $add +1;
$settings["addlist"]["{$from_id}"]["add"]="$addplus";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}

if($settings["information"]["add"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($tc == 'group' | $tc == 'supergroup'){
$youadding = $settings["addlist"]["$from_id"]["add"];
$setadd = $settings["information"]["setadd"];
$addtext = $settings["addlist"]["$from_id"]["addtext"];
$msg = $settings["information"]["lastmsgadd"];
            if($youadding < $setadd){
			if($addtext == false){
            bot('SendMessage',[
                'chat_id'=>$chat_id,
                'text'=>"
🙍‍♂╽❯ العضو [$from_id](tg://user?id=$from_id) 
📡╽❯ قم بإضافة ⊱ $setadd ⊰ للتكلم
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true
            ]);
            bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$message_id
            ]);
			            bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$msg
            ]);
$msgplus = $message_id + 1;
$settings["information"]["lastmsgadd"]="$msgplus";
$settings["addlist"]["$from_id"]["addtext"]="true";
$settings["addlist"]["$from_id"]["add"]=0;
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
          }
		  else
		  {
			              bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$message_id
			 ]);
       }
		}
		  }
		}
		}

  $reply = $update->message->reply_to_message;
$re_id      = $update->message->reply_to_message->from->id;
$API_KEY = API_KEY;
$get = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$re_id);
$info = json_decode($get, true);
$re_rou = $info['result']['status'];
$namesaeedh = $update->message->reply_to_message->from->first_name;
$usersaeedh = $update->message->reply_to_message->from->username;
$idsaeedh = $update->message->reply_to_message->from->id;
$sudo = "$Dev";
if($text == "م5"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  🌝¦اوامر التحشيش 😋✓
  ┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏
😏¦رفع «» لرفع امر ✓
   😼¦تنزيل «» لتزيل امر ✓
┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗
┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏

حمار «» جحش🐺
كلب 🐶«» مطي
بغل 🐽«» فرخ 🐥
زوج «» زوجة 🧖‍♀
قرد 🙉 «» زواحف 🐍
حصان 🐴«»بقره 🐮

┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗
┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏

أوامر أخرة 😋

┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗
┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏

زواج 🙊👄 «» طلاق 😖
خطبة 😜«» مكورن 😷

┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗

للاستفسار » @$KKYKKN
  ",'reply_to_message_id'=>$message_id,
  ]);
}else{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
]);
}
}
}
}
$hloobotkkykkn = array('رفع حمار','رفع جحش','رفع كلب','رفع مطي','رفع بغل','رفع فرخ','رفع زوج','رفع زوجة','رفع قرد','رفع زواحف','رفع حصان','رفع بقرة','رفع بقره','رفع زوجه');
if(in_array($text,$hloobotkkykkn) and $reply){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
if($text == 'رفع بقره' or $text == 'رفع بقرة'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كبقرة 🐮 الجروب
  البقرة جاهزة للحلب 🤤
  "]);
}
if($text == 'رفع حمار' or $text == "رفع جحش"){
$a = str_replace('رفع ','',$text);
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh ك$a الجروب 😌
  تحتاج فقط لعربة 😼
  "]);
}
if($text == 'رفع كلب'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh ككلب الجروب 🐩
  هدية لك على حساب المطور 🦴🤤
  "]);
}
if($text == 'رفع مطي'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كمطي الجروب 🐀
  #مطي_ويفتخر
  "]);
}
if($text == 'رفع بغل'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كبغل الجروب
  🙈
  "]);
}
if($text == 'رفع فرخ') {
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كفرخ 🐥 الجروب
  هديتو 😎 كيس علف من مطوري 😏🐾🤤
  "]);
}
if($text == 'رفع قرد'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كقرد 🐒 الجروب
  هديتو موزة 🍌 من مطوري 😏🤤
  "]);
}
if($text == 'رفع حصان'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كحصان الجروب
  تمت زياد سرعتك يا $namesaeedh لتصبح كسرعة 10 حمير 💪
  "]);
}
if($text == 'رفع زواحف'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كزاحف الجروب 🐌
  🏃🏃🏃
  "]);
}
if($text == 'رفع زوج'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كزوج ل$name 😋
  عيلة تجنن 🤤
  "]);
}
if($text == 'رفع زوجه' or $text == 'رفع زوجة'){
bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تم رفع $namesaeedh كزوجة ل$name 
  عيلة تجنن 🤤
  "]);
}
}else{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
]);
}
}
}
}
if($text == "طلاق" or $text == "زواج" or $text == "خطبة" or $text == "خطبه" or $text == "مكورن" and $reply){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
	if($text == "زواج"){
		bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
تم عقد القران بين $name الذي كان بدور الزوج و $namesaeedh التي كانت بدور الزوجة
تم حجز فندق 5⭐ على شاطىء الاحلام 🤤
  "]);
		}
		if($text == 'طلاق'){
			bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  تمت عملية طلاق جديدة من قبل الزوج $name الذي طلق امرأته $namesaeedh بسبب لعبة البوبجي 😟😹
  "]);
			}
			if($text == 'خطبة'or $text == "خطبه"){
				bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
تمت عملة ال$text من قبل $name للمستورة $namesaeedh الله يتمم على خير 😞😂
  "]);
				}
				if($text == "مكورن"){
					bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
😢😢 الله يشفيه ترا كورونا مرض خطير 
وينتقل عن طريق التوجيه 😔 نرجو لبس الكممات وتعقيم صورة الهاتف 😜
  "]);
					}
	}else{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
]);
}
}
	}
	}
if($reply and $text ==  "كشف"){
if($re_id == $sudo){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh  }
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » مطور اساسي 👨🏻‍⚕️
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif(in_array($re_id,$developer)){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh  }
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » مطور البوت 👨🏻‍⚕️
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif(in_array($re_id,$manger)){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh  }
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » مدير البوت 👨🏿‍✈️
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif($re_rou == "creator" or in_array($re_id,$mnchainu)){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh } 
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » المنشىء 👷
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif($re_rou == "administrator"){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh } 
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » ادمن في البوت 👨🏼‍🎓
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif(in_array($re_id,$mmyaz)){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh  }
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » عضو مميز 🍨
🕵🏻‍♀️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}elseif($re_rou == "member"){
bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*🤵🏼¦ الاسم » { $namesaeedh }
🎫¦ الايدي » { $idsaeedh  }
🎟¦ المعرف »{ @$usersaeedh }
📮¦ الرتبه » فقط عضو 🙍🏼‍♂️
🕵🏻‍♂️¦ نوع الكشف » بالرد
➖*",
 'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true, 'reply_to_message_id'=>$message->message_id,
]);
}
}

#############################################################################################################################################################################


$reply = $update->message->reply_to_message;
$re_id      = $update->message->reply_to_message->from->id;
$API_KEY = API_KEY;
$get = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$re_id);
$info = json_decode($get, true);
$re_rou = $info['result']['status'];
$namesaeedh = $update->message->reply_to_message->from->first_name;
$usersaeedh = $update->message->reply_to_message->from->username;
$idsaeedh = $update->message->reply_to_message->from->id;


$get             = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$info            = json_decode($get, true);
$JJ117        = $info['result']['status'];
$command = array("id","/id","ايدي");

$get_myid = file_get_contents("data/ids/idset.txt");
$_get_ = file_get_contents("data/ids/id.txt");
$get_ALONE = file_get_contents("data/ids/id_.txt");
$GETGG1ZZ = file_get_contents("data/ids/iBadlz.txt");
$_GG1ZZ_ = explode("\n",$GETGG1ZZ);

if($message and $tc == "supergroup"){
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+1);
file_put_contents('msgs.json', json_encode($msgs));}
$result=json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getUserProfilePhotos?user_id=$from_id"),true);
$file_id=$result["result"]["photos"][0][0]["file_id"];
$count=$result["result"]["total_count"];
$game = json_decode(file_get_contents('game.json'),true);
$from_user = $message->from->username;
$from_name = $message->from->first_name;
$get_game = file_get_contents("game.txt");
$game1 = explode("\n",$get_game);
$gg1zz = array('اســرع واحد يرتب » { ل ، س ، ا ، ق ، ت ، ب ،ا } «','اســرع واحد يرتب » { ه ، ا ، ع ، ر ، ا } «','اســرع واحد يرتب » { ر ، و ، ح ، س } «','اســرع واحد يرتب » { ن ، ف ، ه ، ق } «','اســرع واحد يرتب » { و ، ن ، ي ، ا ، ف } «','اســرع واحد يرتب » { ن ، و ، ه ، ب ، ز } «','اســرع واحد يرتب » { ر ، ك ، و ، س ، ت ، ن ، ا ، ي } «','اســرع واحد يرتب » { ا ، ن ، م ، ل ، ي } «','اســرع واحد يرتب » { و ، ه ، ق ، ه } «','اســرع واحد يرتب » { ف ، ي ، س ، ه ، ن } «','اســرع واحد يرتب » { ج ، ا ، د ، ج ، ه } «','اســرع واحد يرتب » { س ، م ، ر ، د ، ه } «','اســرع واحد يرتب » { ا ، ن ، ا ، و ، ل } «','اســرع واحد يرتب » { ه ، غ ، ف ، ر ، } «','اســرع واحد يرتب » { ج ، ه ، ث ، ل ، ا } «','اســرع واحد يرتب » { خ ، م ، ب ، ط } «');
$get_iBadlz = array_rand($gg1zz, 1);
$fast = array('• اسرع واحد يرسل » { احمد }','• اسرع واحد يرسل » { محمد }','• اسرع واحد يرسل » { قناة }','• اسرع واحد يرسل » { بوت روكي }','• اسرع واحد يرسل » { رمضان }','• اسرع واحد يرسل » { تيم كايدو }','• اسرع واحد يرسل » { العبسي }','• اسرع واحد يرسل » { تلفون }','• اسرع واحد يرسل » { مطبخ }','• اسرع واحد يرسل » { اليمن }','• اسرع واحد يرسل » { سوريا }','• اسرع واحد يرسل » { العراق }','• اسرع واحد يرسل » { السعوديه }','• اسرع واحد يرسل » { مصر }','• اسرع واحد يرسل » { السودان }');
$faster = array_rand($fast, 1);
$mthal = array('• اكمل المثل التالي ؛👇
• { لكل حالة مقاله ولكل .... برع } •','• اكمل المثل التالي ؛👇
• { عادت .... الى عادتها القديمه } •','• اكمل الحكمة التاليه ؛👇
• { من .... العلى سهر الليالي } •','• اكمل المثل التالي ؛👇
• { مخرب .... الف عمار } •','• اكمل المثل التالي ؛👇
• { من .... لقي } •','• اكمل المثل التالي ؛👇
• { ادخلها من ..... واخرجها من الثانيه } •','• اكمل المثل التالي ؛👇
• { ادق من خيط .... } •','• اكمل المثل التالي ؛👇
• { اذا التقت .... هانت الحقوق } •','•  اكمل المثل التالي ؛👇
• { كل .... فيه خير } •',' • اكمل الجمله التالي ؛👇
• { كما تدين .... } •',' • اكمل الجمله التالي ؛👇
• { الصميل خرج من .... } •',' • اكمل المثل التالي ؛👇
• { اللي مايعرف .... يشويه } •',' • اكمل المثل التالي ؛👇
• { الهربات كثير و ..... وحده } •',' • اكمل المثل التالي ؛👇
• { القبيلي .... نفسه } •'
);
$qui1 = array('•| سؤال :/ ماهو اسرع المخلوقات البحريه على الاطلاق؟!','•| سؤال :/ ماهي اقوى انواع الحجارة؟!','•| سؤال :/ ماهي السورة التي ذكر فيها بالعوض؟!','•| سؤال :/ ماهي اول عمله اسلاميه؟!','•| سؤال :/ ماهو الحيوان الذي اذا قطعت احدى اذرعته نمت مره اخرى؟!','•| سؤال :/ ماهو اسرع الحيوان الذي يصاب بالحصبه كالانسان؟!','•| سؤال :/ ماهو العنصر الذي اذا وجد في الحليب اصبح الحليب غذاء كامل؟!','•| سؤال :/ من هو مؤسس علم الجبر؟!','•| سؤال :/ من هو اقوى الحيوانات ذاكرة؟!');
$qui2 = array_rand($qui1,1);
$ope1 = array('
• ماعكس هاذه الكلمه •{ جاوع }•','• ماعكس هاذه الكلمه •{ فارغ }•','• ماعكس هاذه الكلمه •{ سمين }•','• ماعكس هاذه الكلمه •{ بخيل }•','
• ماعكس هاذه الكلمه •{ شجاع }•','
• ماعكس هاذه الكلمه •{ الخوف }•','
• ماعكس هاذه الكلمه •{ عاقل }•','
• ماعكس هاذه الكلمه •{ كن }•','
• ماعكس هاذه الكلمه •{ الذهاب }•','
• ماعكس هاذه الكلمه •{ العودة }•','
• ماعكس هاذه الكلمه •{ مطفئه }•','
• ماعكس هاذه الكلمه •{ الليل }•','
• ماعكس هاذه الكلمه •{ مضلم }•','
• ماعكس هاذه الكلمه •{ حالي }•'
);
$ope2 = array_rand($ope1 ,1);
$mog1 = array('
• ارسل المختلف من الايموجي 👇
{ 😫😫😫😫😩😫😫😫 }','
• ارسل المختلف من الايموجي 👇
{ ✌️✌️🤘✌️✌️✌️✌️✌️ }','
• ارسل المختلف من الايموجي 👇
{ 🧝‍♂🧝‍♂🧝‍♂🧝‍♂🧝‍♀🧝‍♂🧝‍♂🧝‍♂ }','
• ارسل المختلف من الايموجي 👇
{ 😰😰😰😰😥😰😰😰 }','
• ارسل المختلف من الايموجي 👇
{ 💏💏💏👩‍❤️‍💋‍👩💏💏💏💏 }','
• ارسل المختلف من الايموجي 👇
{ 👨‍👦👨‍👧👨‍👦👨‍👦👨‍👦👨‍👦👨‍👦👨‍👦 }','
• ارسل المختلف من الايموجي 👇
{ ❤️❤️❤️❤️🧡❤️❤️❤️️ }','
• ارسل المختلف من الايموجي 👇
{ 💗💗💗💗💗💗💓💗 }');
$mog2 = array_rand($mog1, 1);
$meen1 = array(' أ معنى{ 🐶 }',' أرس معنى{ 🦁 }',' أرس معنى{ 🐳 }',' أرس معنى{ 🐜 }',' أرس معنى{ 📲 }',' أرس معنى{ ❤ }',' أرس معنى{ 🎁 }',' أرس معنى{ 📚 }',' أرس معنى{ ⏰ }',' أرس معنى{ 🐭 }',' أرس معنى{ 🐸 }',' أرس معنى{ 🦉 }',' أرس معنى{ 🐄 }',' أرس معنى{ 🦜 }',' أرس معنى{ 🕊 }',' أرس معنى{ 🐔 }');
$meen2 = array_rand($meen1, 1);
mkdir("game");
mkdir("game/$chat_id");
$level = file_get_contents("game/$chat_id/game.txt");
$mthals = array_rand($mthal, 1);
if($text =="امثله" or $text =="امثلة"){
file_put_contents("game/$chat_id/game.txt","gamem");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$mthal[$mthals],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="كلمات" or $text =="الاسرع"){
file_put_contents("game/$chat_id/game.txt","gamew");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$fast[$faster],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="معاني" or $text =="المعاني"){
file_put_contents("game/$chat_id/game.txt","mana");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt","$chat_id");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$meen1[$meen2],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="اسئله" or $text =="الاسئله" or $text == "الاسئلة"){
file_put_contents("game/$chat_id/game.txt","gameq");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$qui1[$qui2],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="المختلف" or $text =="مختلف"){
file_put_contents("game/$chat_id/game.txt","gamed");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$mog1[$mog2],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="العكس" or $text =="عكس"){
file_put_contents("game/$chat_id/game.txt","gameo");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$ope1[$ope2],
'reply_to_message_id'=>$message->message_id]);
}}
if($text =="الترتيب" or $text =="ترتيب"){
file_put_contents("game/$chat_id/game.txt","gamet");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$gg1zz[$get_iBadlz],
'reply_to_message_id'=>$message->message_id]);
}}
if(in_array($chat_id,$game1) and $text == 'سحور' or $text == 'سياره'  or $text == 'استقبال'  or $text == 'قنفه'  or $text == 'ايفون'  or $text == 'بزونه' or  $text == 'مطبخ' or $text == 'كرستيانو' or $text == 'دجاجه' or $text == 'مدرسه' or $text == 'الوان' or $text == 'غرفه' or $text == 'ثلاجه' or $text == 'قهوه' or $text == 'سفينه' or $text == 'اليمن'){
if($level == "gamet"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("game/$chat_id/game.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == 'كلب' or $text == 'جرو' or $text == 'أسد' or $text == 'اسد' or $text == 'حوت' or $text == 'نمله' or $text == 'نملة' or $text == 'هاتف' or $text == 'جوال' or $text == 'قلب' or $text == 'حب' or $text == 'قلب حب' or $text == 'هدية' or $text == 'كتب' or $text == 'كتاب' or $text == 'ساعة' or $text == 'ساعه' or $text == 'منبه' or $text == 'فأر' or $text == 'فار'or $text == 'فارة'or $text == 'فأرة' or $text == 'فاره' or $text == 'فأره' or $text == 'ضفدع' or $text == 'بومه' or $text == 'بومة' or $text == 'بقره' or $text == 'بقرة' or $text == 'كنار' or $text == 'عصفور' or $text == 'طير' or $text == 'ببغاء' or $text == 'دجاجه' or $text == 'دجاجة'){
if($level == "mana"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("gamess.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == '🧝‍♀' or $text == '👩‍❤️‍💋‍👩'  or $text == '😩'  or $text == '💓'  or $text == '🤘'  or $text == '👨' or  $text == '😥'){
if($level == "gamed"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("gamess.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == 'شابع' or $text == 'ممتلئ'  or $text == 'مليان'  or $text == 'نحيف'  or $text == 'سخي'  or $text == 'خائف' or  $text == 'الشجاعه' or $text == 'مجنون' or $text == 'لاتكن' or $text == 'الاياب' or $text == 'الإياب' or $text == 'الرجوع' or $text == 'منيره' or $text == 'النهار' or $text == 'منير' or $text == 'مضيئ' or $text == "مالح" or $text == "حامض"){
if($level == "gameo"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("gamess.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == 'شقي' or $text == 'دقه'  or $text == 'دقة'  or $text == 'حليمه'  or $text == 'حليمة'  or $text == 'طلب' or  $text == 'غلب' or $text == 'الوجوه' or $text == 'الوجوة' or $text == 'الاوجه' or $text == 'الاوجة' or $text == 'اذن' or $text == 'أذن' or $text == 'الابره' or $text == 'الابرة' or $text == "تاخير" or $text == "تدان" or $text == "الجنه" or $text == "الجنة" or $text == "الصقر" or $text == "الودافه" or $text == "قاتل"){
if($level == "gamem"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("game/$chat_id/game.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == 'نجم البحر' or $text == 'الخوارزمي'  or $text == 'سمك التونه'  or $text == 'سمك التونة'  or $text == 'الالماس'  or $text == 'البقره' or  $text == 'البقرة' or $text == 'الدينار الذهبي' or $text == 'القرد' or $text == 'الحديد' or $text == 'الجمل' or $text == 'الدينار'){
if($level == "gameq"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("game/$chat_id/game.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
file_put_contents("game/$chat_id/game.txt","");
}}
if(in_array($chat_id,$game1) and $text == 'العبسي' or $text == 'احمد'  or $text == 'اليمن'  or $text == 'مصر'  or $text == 'السودان'  or $text == 'سوريا' or  $text == 'العراق' or $text == 'رمضان' or $text == 'تيم كايدو' or $text == 'تلفون' or $text == 'بوت روكي' or $text == 'قناة' or $text == 'محمد' or $text == 'مطبخ'){
if($level == "gamew"){
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);
file_put_contents('game.json', json_encode($game));
file_put_contents("game/$chat_id/game.txt","");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",
'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);
file_put_contents("game.txt","MMoHaMMeD");
}}
$iBadlz_smile = array('🍏','🍎','843578','9755','25677','578866','14589','🍐','🍊','🍋','🍌','🍉','🍇','🍓','🍈','🍒','🍑','🍍','🥥','🥝','🍅','🍆','🥑','🥦','🥒','🌶','🌽','🥕','🥔','🍠','🥐','🍞','🥖','🥨','🧀','🥚','🍳','🥞','🥓','🥩','🍗','🍖','🌭','🍔','🍟','🍕','🥪','🥙','🍼','☕️','🍵','🥤','🍶','🍺','🍻','🏀','⚽️','🏈','⚾️','🎾','🏐','🏉','🎱','🏓','🏸','🥅','🎰','🎮','🎳','🎯','🎲','🎻','🎸','🎺','🥁','🎹','🎼','🎧','🎤','🎬','🎨','🎭','🎪','🎟','🎫','🎗','🏵','🎖','🏆','🥌','🛷','🚕','7643','93289','3457','95439','378865','24568','9976','289','2288','2854','🚗','🚙','🚌','🚎','🏎','🚓','🚑','🚚','🚛','🚜','🇮🇶','⚔','🛡','🔮','🌡','💣','📌','📍','📓','📗','📂','📅','📪','📫','📬','📭','⏰','📺','🎚','☎️','📡');$MOD = array_rand($iBadlz_smile,1);
if($text =="سمايلات" || $text =="سمايل"){
file_put_contents("game/$chat_id/game.txt","games");
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
file_put_contents("game.txt",$chat_id);bot('sendMessage',['chat_id'=>$chat_id,'text'=>"اسرع واحد يدز هذهہٓ ›› `$iBadlz_smile[$MOD]`",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);}}
if(in_array($text,$iBadlz_smile) and in_array($chat_id,$game1) and $level == "games"){file_put_contents("gamess.txt","");$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]+1);file_put_contents('game.json', json_encode($game));bot('sendMessage',['chat_id'=>$chat_id,'text'=>"*🎉¦ مبروك لقد ربحت نقطه🔖¦ اصبح لديك { ".$game['game'][$chat_id][$from_id]." } نقطه 🍃️*",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);file_put_contents("game.txt","MMoHaMMeD");}
if($text == "نقودي" || $text == "عدد نقودي" || $text == "نقاطي" || $text == "عدد نقاطي" and $game['game'][$chat_id][$from_id]  > 0){bot('sendMessage',['chat_id'=>$chat_id,'text'=>"*📮¦ عدد النقود التي ربحتها هي » { ".$game['game'][$chat_id][$from_id]." }*",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);}
if($text == "نقودي" || $text == "عدد نقودي" || $text == "نقاطي" || $text == "عدد نقاطي" and $game['game'][$chat_id][$from_id]  == NULL || $game['game'][$chat_id][$from_id]  == 0){bot('sendMessage',['chat_id'=>$chat_id,
'text'=>"*💬¦ ليس لديك نقود ،
📬¦ للحصول ؏ النقود ،
📮¦ ارسل الالعاب وابدأ اللعب !*",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id]);}
if($text == "بيع نقودي" || $text == "بيع نقاطي" || $text == "بيع النقود" || $text =="بيع النقاط" and $game['game'][$chat_id][$from_id]  >= 19 and $game['game'][$chat_id][$from_id]  != null){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ تم خصم { 20 } من نقودك ،📨¦ وتم اضافة » { 200 } رساله الى رسائلك !*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, ]);
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+200);
file_put_contents('msgs.json', json_encode($msgs));
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]-20);file_put_contents('game.json', json_encode($game));
}
if($text == "بيع نقودي" || $text == "بيع نقاطي" || $text == "بيع النقود" || $text =="بيع النقاط" and $game['game'][$chat_id][$from_id]  > 49 and $game['game'][$chat_id][$from_id]  != null){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ تم خصم { 50 } من نقودك ،📨¦ وتم اضافة » { 600 } رساله الى رسائلك !*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, ]);
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+600);
file_put_contents('msgs.json', json_encode($msgs));
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]-50);file_put_contents('game.json', json_encode($game));
}
if($text == "بيع نقودي" || $text == "بيع نقاطي" || $text == "بيع النقود" || $text =="بيع النقاط" and $game['game'][$chat_id][$from_id]  > 99 and $game['game'][$chat_id][$from_id]  != null){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*🎉¦ تم خصم { 100 } من نقودك ،📨¦ وتم اضافة » { 1000 } رساله الى رسائلك !*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, ]);
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+200);
file_put_contents('msgs.json', json_encode($msgs));
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]-20);file_put_contents('game.json', json_encode($game));
}
if($text == "msg" or $text == "رسائلي"){bot('sendmessage',['chat_id'=>$chat_id,'text'=>"*  💬 ❉ رسائلك »  { ".$msgs['msgs'][$chat_id][$from_id]." } ➺*",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id,]);}
elseif($text == "بيع نقودي" || $text == "بيع نقاطي" || $text == "بيع النقود" || $text =="بيع النقاط" and $game['game'][$chat_id][$from_id]  == NULL || $game['game'][$chat_id][$from_id]  < 19){bot('sendMessage',['chat_id'=>$chat_id,
'text'=>"*⚜¦ لايمكنني بيع نقودك  ،
❗️¦ يجب ان تكون نقودك 20 فما فوق !*",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, ]);}

if($text == "الالعاب" || $text == "قائمه الالعاب"){
$lockgamess = $settings["lock"]["gamess"];
if ($lockgamess == "مفتوح") {
	bot("SendMessage",[
	'chat_id'=>$chat_id,
	'text'=>"👨‍✈️┊اهلا بك عزيزي 🙋🏽‍♂
🔘┊في قائمة الالعاب العامة للبوت !
••┉┉┉┉┉┉┉┉┉┉┉┉┉••
🎮 ¦ سمايلات » لعبه تطابق ايموجي
🎮 ¦ اسئله » لعبة اسئله مباشره
🎮 ¦ المختلف » لعبة استخراج المختلف
🎮 ¦ العكس » لعبة تضاد الكلمات

🎮 ¦ ترتيب » لعبة ترتيب كلمات
🎮 ¦ الاسرع » لعبة السرعة
🎮 ¦ امثله » لعبة اكمال الامثله
🎮 ¦ معاني » لعبة معاني الايموجي
ـــ ـــ ـــ ــــ ـــ ـــ ـــ ــــ
👨🏻‍💻¦ للاستفسار💡↭ ‹$user_admin› 
",
'reply_to_message_id'=>$message->message_id,
'parse_mode'=>"MARKDOWN",
	]);
	}
}

if(in_array($from_id,$Dev)){
$info = "المطور الاساسي";
}elseif(in_array($from_id,$developer) ){
$info = "المطور";
}elseif($status == "creator" or in_array($from_id,$mnchainu)){
$info = "المنشئ";
}elseif($status == "administrator"){
$info = "المشرف";
}elseif(in_array($from_id,$admin_user) ){
$info = "الادمن";
}elseif(in_array($from_id,$manger) ){
$info = "المدير";
}elseif(in_array($from_id,$mmyaz) ){
$info = "عضو مميز 👼";
}
if($text =="قفل الالعاب " ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
🙋🏼‍♂┇اهلا بك عزيزي 
📬 تم قفل الالعاب بنجاح
🖲┇بواسطة » [$info](tg://user?id=$from_id)
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["gamess"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="تفعيل الالعاب" or $text =="فتح الالعاب"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
🙋🏼‍♂┇اهلا بك عزيزي 
📬┇تم تفعيل الالعاب بنجاح
🖲┇بواسطة » [$info](tg://user?id=$from_id)
➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["gamess"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
if($text =="جوائز النقاط" or $text =="جوائز الالعاب"){
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌❉ جوائز ربح النقاط :-
⚜┇┉┉┉┉┉┉┉┉┉┉┉┉┉
• عدد النقاط 💰         الجوائز 🏆
1 - 20 نقطة.     - اضافه 200 رساله لك
2 - 50 نقطة.     - اضافه 600 رساله لك
5 - 100 نقطة.   - اضافه 1000 رساله لك
⚜┇┉┉┉┉┉┉┉┉┉┉┉┉┉

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
}


$gamesText = $update->message->text;
if($gamesText == "الالعاب"){
if ($tc == 'group' | $tc == 'supergroup'){
if ($settings["lock"]["gamess"] == "مقفول"){
	bot('SendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📛 ¦ لايمكنني اللعب معك بامر من المنشئ ☹💔",
    ]);
	}
}
}
if($text == "مسح رسايلي" or $text == "مسح رسائلي"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*📌✣ تم مسح { ".$msgs['msgs'][$chat_id][$from_id]." } من رسائلك ✓*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, ]);
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]=0);
file_put_contents('msgs.json', json_encode($msgs));
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]-20);file_put_contents('game.json', json_encode($game));
}
if ($settings["lock"]["gamess"] == "مقفله"){
$gamesText = $update->message->text;
if($gamesText == "الالعاب"){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('SendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📛 ¦ لايمكنني اللعب معك بامر من المنشئ ☹💔",
    ]);
	}
}
}
}
if($text=="صورتي"){
$photo = "https://t.me/$user";
bot('SendPhoto',[
'chat_id'=>$chat_id,
'photo'=>$photo,
'caption'=>"
صورتك : [@$from_user]
",
'message_id'=>$message->message_id,
'reply_to_message_id' =>$message->message_id, 
]);
}
 
#####################################################################################################################################################################



// location
if ($settings["lock"]["location"] == "مقفول"){
if($update->message->location){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
	bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
	}
}
}
}
function check_filter($str){
	global $filterget;
	foreach($filterget as $d){
		if (mb_strpos($str, $d) !== false) {
			return true;
		}
	}
}

// filter
if($settings["filterlist"] != false){
if ($status != "creator" and !in_array($from_id,$mnchainu) && $status != 'administrator' ) {
$check = check_filter("$text");
if ($check == true) {
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id,
    ]);
}
}
}

if( $text =="قائمة المنع"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$filter = $settings["filterlist"];
for($z = 0;$z <= count($filter)-1;$z++){
$result = $result.$filter[$z]."\n";
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
📌¦ قائمة کلمات الممنوعة في مجموعة
〰〰〰〰〰〰〰〰〰〰〰〰
$result",
         'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
elseif (strpos($text , "فلتر ") !== false or strpos($text , "امنع") !== false) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$text1 = str_replace(['فلتر ','امنع'],'',$text);
bot('sendmessage',[
            'chat_id'=>$chat_id,
            'text'=>"
📌┊❯ تم منع الكلمة ⊱ *$text1* ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
         'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
$settings["filterlist"][]="$text1";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"🔘┋لم يتم تفعيل البوت في مجموعتك⁉️┋ يرجى تفعيل البوت في المجموعة
☑️┋يمكنك تفعيل البوت مجانا م̷ـــِْن خلال ارسال كلمة { • تفعيل • }",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
elseif ( strpos($text  , "الغاء فلتر") !== false) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$text1 = str_replace(['الغاء فلترة'],'',$text );
bot('sendmessage',[
            'chat_id'=>$chat_id,
            'text'=>"
📌┊❯ تم الغاء منع الكلمة ⊱ *$text1* ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
         'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
$key = array_search($text1,$settings["filterlist"]);
unset($settings["filterlist"][$key]);
$settings["filterlist"] = array_values($settings["filterlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
elseif( $text =="مسح قائمة المنع"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"⚠️ • تم مسح قائمة المنع • ✅
",
         'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
unset($settings["filterlist"]);
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}


// setrules
if($settings["information"]["step"] == "setrules"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {if ($tc == 'group' | $tc == 'supergroup'){
$plus = mb_strlen("$text ");
if($plus < 600) {
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم وضع ⊱ قوانين ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["rules"]="$text";
$settings["information"]["step"]="none";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
❗️ لا يمكنك وضع اكثر من ⊱ *600* ⊰ حرف
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
}
// lock channel 
if($settings["information"]["lockchannel"] == "مقفول"){
if ($status !==  'creator'  && $status !==  'administrator'  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($tc == 'group' | $tc == 'supergroup'){
$usernamechannel = $settings["information"]["setchannel"];
$forchannel = json_decode(file_get_contents("https://api.telegram.org/bot".$token."/getChatMember?chat_id=".$usernamechannel."&user_id=".$from_id));
$tch = $forchannel->result->status;
if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
$msg = $settings["information"]["lastmsglockchannel"];
$channeltext = $settings["channellist"]["$from_id"]["channeltext"];
			if($channeltext == false){
            bot('SendMessage',[
                'chat_id'=>$chat_id,
                'text'=>"
🙍‍♂╽❯ العضو [$from_id](tg://user?id=$from_id) 
📡╽❯ اشترك هنا للتحدث $usernamechannel

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
            ]);
            bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$message_id
            ]);
			            bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$msg
            ]);
$msgplus = $message_id + 1;
$settings["information"]["lastmsglockchannel"]="$msgplus";
$settings["channellist"]["$from_id"]["channeltext"]="true";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
          }
		  else
		  {
			              bot('deletemessage',[
                'chat_id'=>$chat_id,
            'message_id'=>$message_id
			 ]);
       }
		}
		  }
		}
		}
if($settings["information"]["step"] == "setchannel"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {if ($tc == 'group' | $tc == 'supergroup'){
if(strpos($text  , '@') !== false) {
$plus = mb_strlen("$text ");
if($plus < 25) {
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم وضع ⊱ @$text ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

👮‍♂╽❯ انتبه للبوت ان يكون مشرف
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["setchannel"]="$text ";
$settings["information"]["step"]="none";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
		bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⚠️┇خطا المعرف غير مسموح به",
  'reply_to_message_id'=>$message_id,
      
                     
               
 ]);
}
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
⚠️┇خطأ يجب ان تضع @ للمعرف  
🔰┇مثال • @$channel •√
",
  'reply_to_message_id'=>$message_id,
               
 ]);
}
}
}
}
// setwelcome
if($settings["information"]["step"] == "setwelcome"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {if ($tc == 'group' | $tc == 'supergroup'){
$plus = mb_strlen("$text ");
if($plus < 200) {
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم وضع ⊱ ترحيب ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["textwelcome"]="$text ";
$settings["information"]["step"]="none";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
		bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
⁉️¦ يجب ان يكون العدد بين ⊱ *1* إلى *200* ⊰
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
     
 ]);
}
}
}
}
// banall
elseif ($tc == 'private'){ 
if(in_array($from_id, $user["banlist"])) {
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"🛑 لقد تم حظرك م̷ـــِْن البوت

❇️ ارجو ان لٱ تقوم بارسال رسالة اخرى",
'reply_markup'=>json_encode(['KeyboardRemove'=>[
],'remove_keyboard'=>true
])
]);
    }
}
elseif ($tc == 'group' | $tc == 'supergroup'){ 
if(in_array($from_id, $user["banlist"])) {
		bot('KickChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$from_id
      ]);
}
}
// sup
if($user["userjop"]["$from_id"]["file"] == "sup"&& $tc == "private"){   
if ($text  != "🔙 رجوع") {	
bot('ForwardMessage',[
'chat_id'=>$Dev[0],
'from_chat_id'=>$chat_id,
'message_id'=>$message_id
]);
			bot('sendmessage',[       
			'chat_id'=>$chat_id,
			'text'=>"✔️ تم ارسال اقتراحك شكرا لك",
	]);	
	}
	}


if($text  == "تفعيل الاعضاء" or $text  == "تفعيل اضافة الاعضاء" or $text  == "تفعيل لاعضاء"){
if ($tc == 'group' | $tc == 'supergroup'){  
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$setadd = $settings["information"]["setadd"];
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📌┊❯ تم تفعيل ⊱ الاعضاء ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
	 'reply_to_message_id'=>$message_id,
   ]);
$settings["information"]["add"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   } 
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}   
}
	}
}
if($text == "$namebot غادر" or $text == "غادر $namebot"){
	if ($tc == 'group' | $tc == 'supergroup'){  
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"
📮❉ سيتم مغادرة المجموعة ✓
📬❉ بواسطة » `$info` ➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
bot('LeaveChat',[
  'chat_id'=>$chat_id,
  ]);
	}
	}
	}
	}
elseif($text  == "تعطيل الاعضاء" or $text  == "تعطيل اضافة الاعضاء" or $text  == "تعطيل لاعضاء"){
if ($tc == 'group' | $tc == 'supergroup'){  
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$setadd = $settings["information"]["setadd"];
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📌┊❯ تم تعطيل ⊱ الاعضاء ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
		 'reply_to_message_id'=>$message_id,
   ]);
$settings["information"]["add"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   }
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);   
}	   
}
	}
}
elseif (strpos($text  , '/setadd ') !== false or strpos($text  , 'وضع الاعضاء') !== false ) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$code = str_replace(['/setadd ','وضع الاعضاء'],'',$text );
if($code <= 20 && $code >= 1){
 bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم وضع ⊱ *$code* ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["setadd"]="$code";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   } 
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️¦ يجب ان يكون العدد بين ⊱ *1* إلى *20* ⊰",
  'reply_to_message_id'=>$message_id,
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 ]);  
}
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);   
}	   
}
}
if($text =="قفل الروابط" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الروابط ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["link"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الروابط" or $text =="فتح روابط"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الروابط ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["link"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
if($text =="قفل الانكليزيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الانكليزيه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["en"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الانكليزيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الانكليزيه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["en"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// lock photo
elseif($text =="قفل الصور" or $text =="قفل صور"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {	
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الصور ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["photo"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الصور" or $text =="فتح صور"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الصور ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["photo"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}

// gif
elseif($text =="قفل المتحركة" or $text =="قفل المتحركه"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ المتحركه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["gif"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح المتحركة" or $text =="فتح المتحركه"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ المتحركه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["gif"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="قفل الماركدوان" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الماركدوان ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["markdown"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الماركدوان" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الماركدوان ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["markdown"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="قفل العربيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ العربية ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["ar"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح العربيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ العربيه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["ar"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// document
elseif($text =="قفل الملفات" or $text =="قفل ملفات،"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الملفات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["document"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الملفات" or $text =="فتح ملفات"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الملفات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["document"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// video
elseif($text =="قفل الفيديو" or $text =="قفل فيديو"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الفيديو ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["video"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الفيديو" or $text =="فتح فيديو"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الفيديو ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["video"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// edit
elseif($text =="قفل التعديل" or $text =="قفل تعديل"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ التعديل ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["edit"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح التعديل" or $text =="فتح تعديل"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ التعديل ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["edit"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// game

elseif($text =="قفل المواقع" or $text =="قفل الموقع"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ المواقع ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["location"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح المواقع" or $text =="فتح الموقع"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
??┊❯ تم فتح ⊱ المواقع ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["location"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// contact
elseif($text =="قفل الجهات" or $text =="قفل جهات"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الجهات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["contact"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الجهات" or $text =="فتح جهات"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الجهات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["contact"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="قفل تعديل الميديا" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الميديا ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["editmd"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح تعديل الميديا" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الميديا ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["editmd"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// tag
elseif($text =="قفل التاك" or $text =="قفل الهاش تاك"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ التاك ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["tag"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح التاك" or $text =="فتح الهاش تاك"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ التاك ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["tag"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// username 
elseif($text =="قفل المعرفات" or $text =="قفل المعرف"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ المعرفات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["username"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح المعرفات" or $text =="فتح المعرف"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ المعرفات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["username"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// audio
elseif($text =="قفل الصوت" or $text =="قفل الموسيقى"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الصوت ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["audio"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الصوت" or $text =="فتح صوت"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الصوت ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["audio"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif( $text =="تعطيل الايدي"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم تعطيل ⊱ الايدي ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["yhyauser"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
file_put_contents("data/$chat_id/$chat_id.txt", "null");
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="تفعيل الايدي"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم تفعيل ⊱ الايدي ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["yhyauser"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
file_put_contents("data/$chat_id/$chat_id.txt", "notset");
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// replay
elseif($text =="قفل الرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"
📌┊❯ تم قفل ⊱ الرد ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["reply"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الرد ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["reply"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// tgservic
elseif($text =="قفل الاشعارات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الاشعارات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["tgservic"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الاشعارات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الاشعارات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["tgservic"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// video note
elseif($text =="قفل بصمة الفيديو" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ بصمة الفيديو ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["video_msg"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح بصمة الفيديو" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ بصمة الفيديو ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["video_msg"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// lock bots
elseif ($text  == "قفل البوتات" or $text  == "قفل بوتات" or $text  == "قفل البوت") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ البوتات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["bot"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif ($text  == "فتح البوتات" or $text  == "فتح بوتات"  or $text  == "فتح البوت") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ البوتات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

 ",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["bot"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
 elseif($text =="قفل السيئات" or $text =="قفل الممنوعات"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"🙋🏼‍♂┊اهلا عزيزي [$info](tg://user?id=$from_id)
📬┊تم قفل السيئات
➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["fosh"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح السيئات" or $text =="فتح الممنوعات"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"🙋🏼‍♂┊اهلا عزيزي [$info](tg://user?id=$from_id)
📬┊تم فتح السيئات
➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["fosh"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
} 
  
  if($text  == "تفعيل اشتراك الاجباري" or $text  == "/channel on" or $text  == "تفعيل الاشتراك الاجباري"){
if ($tc == 'group' | $tc == 'supergroup'){  
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📌┊❯ تم تفعيل ⊱ الاشتراك الاجباري ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
		 'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["lockchannel"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
   }   
}
elseif($text  == "/channel off" or $text  == "تعطيل اشتراك اجباري" or $text  == "تعطيل الاشتراك الاجباري"){
if ($tc == 'group' | $tc == 'supergroup'){  
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📌┊❯ تم تعطيل ⊱ الاشتراك الاجباري ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

 ",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
		 'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["lockchannel"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
   }   
}
elseif ( strpos($text  , 'وضع قناة ') !== false ) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$code = $num = str_replace(['وضع قناة'],'',$text );
 bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم وضع ⊱ *$code* ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["setchannel"]="$code";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
   }  
if($text =="قفل البصمات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ البصمات ⊰
??‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["voice"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح البصمات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ البصمات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["voice"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// sticker
elseif($text =="قفل الملصقات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الملصقات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["sticker"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح الملصقات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الملصقات ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["sticker"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// forward
elseif($text =="قفل التوجيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ التوجيه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["forward"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif($text =="فتح التوجيه" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ التوجيه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["forward"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
// fosh
elseif( $text =="قفل الكلايش"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {	
$pluscharacter = $settings["information"]["pluscharacter"];
$downcharacter = $settings["information"]["downcharacter"];
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الكلايش ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["lockcharacter"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif( $text =="فتح الكلايش"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الكلايش ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["lockcharacter"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif ( strpos($text  , "وضع كلايش") !== false) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	$num = str_replace(['وضع كلايش'],'',$text );
$add = $settings["information"]["added"];
if ($add == true) {
$te = explode(" ",$num);
$startlock = $te[0];
$endlock = $te[1];
			  bot('sendmessage',[
            'chat_id'=>$chat_id,
            'text'=>"
📌┊❯ تم وضع ⊱ *$startlock* ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["downcharacter"]="$startlock";
$settings["information"]["pluscharacter"]="$endlock";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings); 
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
// farsi
if( $text =="قفل الدردشه"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم قفل ⊱ الدردشه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["text"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
elseif( $text =="فتح الدردشه"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الدردشه ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["text"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}
############################################################################################################################

if(in_array($from_id,$Dev)){
$info = "المطور";
}elseif(in_array($from_id,$developer) ){
$info = "المطور";
}elseif($status == "creator" or in_array($from_id,$mnchainu)){
$info = "المنشئ";
}elseif($status == "administrator"){
$info = "المشرف";
}elseif(in_array($from_id,$admin_user) ){
$info = "الادمن";
}elseif(in_array($from_id,$manger) ){
$info = "المدير";
}elseif(in_array($from_id,$mmyaz) ){
$info = "عضو مميز ";
}
if($settings["lock"]["botk"] == "✔️"){
if ($message->new_chat_member->is_bot) {
 bot('kickChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$update->message->new_chat_member->id
  ]);
}
}
if($settings["lock"]["linkr"] == "✔️"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if (strstr($text,"t.me") == true or strstr($text,"telegram.me") == true or strstr($text,"https://") == true or strstr($text,"://") == true or strstr($text,"wWw.") == true or strstr($text,"WwW.") == true or strstr($text,"T.me/") == true or strstr($text,"WWW.") == true or strstr($caption,"t.me") == true or strstr($caption,"telegram.me")) {   
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
bot('restrictChatMember',[
   'user_id'=>$from_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>
"🙋🏼‍♂┇عزيزي [$name](tg://user?id=$from_id)
📬┇تم تعطيل الروابط وتم تقييدك
🖲┇بواسطة » البوت
➺" ,
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
}
}
if($settings["lock"]["linkk"] == "✔️"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if (strstr($text,"t.me") == true or strstr($text,"telegram.me") == true or strstr($text,"https://") == true or strstr($text,"://") == true or strstr($text,"wWw.") == true or strstr($text,"WwW.") == true or strstr($text,"T.me/") == true or strstr($text,"WWW.") == true or strstr($caption,"t.me") == true or strstr($caption,"telegram.me")) {   
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
bot('kickChatMember',[
   'user_id'=>$from_id,   
   'chat_id'=>$chat_id,
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>
"🙋🏼‍♂┇عزيزي [$name](tg://user?id=$from_id)
📬┇تم تعطيل الروابط وتم طردك
🖲┇بواسطة » البوت
➺" ,
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
}
}

if($settings["lock"]["linkw"] == "✔️"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if (strstr($text,"t.me") == true or strstr($text,"telegram.me") == true or strstr($text,"https://") == true or strstr($text,"://") == true or strstr($text,"wWw.") == true or strstr($text,"WwW.") == true or strstr($text,"T.me/") == true or strstr($text,"WWW.") == true or strstr($text,"https://") == true or strstr($caption,"t.me") == true or strstr($caption,"telegram.me")) {   
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>
"🙋🏼‍♂┇عزيزي [$name](tg://user?id=$from_id)
📬┇تم تعطيل الروابط بنجاح
🖲┇بواسطة » الإدارة 
➺ ",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
}
}
if ($settings["lock"]["forwardr"] == "✔️"){
if($update->message->forward_from || $update->message->forward_from_chat || $update->message->forward_from_chat->is_bot){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message->message_id,
]);
bot('restrictChatMember',[
   'user_id'=>$from_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
]);
 }
}
}
}
if ($settings["lock"]["forwardw"] == "✔️"){
if($update->message->forward_from || $update->message->forward_from_chat || $update->message->forward_from_chat->is_bot){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message->message_id,
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
🙋🏼‍♂┇عزيزي [$name](tg://user?id=$from_id)
📬┇تم تعطيل توجيه الرسائل
🖲┇بواسطة » الادارة
➺ ",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
 }
}
}
}
if ($settings["lock"]["userr"] == "✔️"){
if (strstr($text,"@") == true or strstr($caption,"@") == true) {
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id
]);
bot('restrictChatMember',[
   'user_id'=>$from_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
  ]);
}
}
}
if ($settings["lock"]["userw"] == "✔️"){
if (strstr($text,"@") == true or strstr($caption,"@") == true) {
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
🙋🏼‍♂┇عزيزي [$name](tg://user?id=$from_id)
📬┇تم تعطيل المعرفات بنجاح
🖲┇بواسطة » الادارة
➺ ",
'parse_mode'=>"markdown",
'disable_web_page_preview'=>true,
]);
}
}
}
}
if($text== "قفل التوجيه بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
????‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل التوجيه بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardr"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل التوجيه بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "فتح التوجيه بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح التوجيه بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardr"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح التوجيه بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "قفل الروابط بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل الروابط بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkr"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل الروابط بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "فتح الروابط بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح الروابط بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkr"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح الروابط بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}

if($text== "قفل الروابط بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل الروابط بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkw"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح الروابط بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح الروابط بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkw"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل التوجيه بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل التوجيه بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardw"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح التوجيه بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح التوجيه بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardw"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل المعرفات بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل المعرفات بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userw"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح المعرفات بالتحذير" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [info](tg://user?id=$from_id) ????
📡¦ تم فتح المعرفات بالتحذير
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userw"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل المعرفات بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل المعرفات بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userr"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل المعرفات بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "فتح المعرفات بالتقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح المعرفات بالتقييد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userr"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح المعرفات بالتقييد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
//-------//
if($text== "قفل البوتات بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل البوتات بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["botk"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل البوتات بالطرد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "فتح البوتات بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح البوتات بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["botk"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح البوتات بالطرد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}

if($text== "قفل الروابط بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل الروابط بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkk"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل الروابط بالطرد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "فتح الروابط بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح الروابط بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["linkk"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح الروابط بالطرد" ){
if ($tc == 'group' | $tc == 'supergroup'){  
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📡¦ هذا الامر يخص الادمنيه فقط  🚶
",'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text== "قفل التوجيه بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل التوجيه بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardk"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح التوجيه بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح التوجيه بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forwardk"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "قفل المعرفات بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم قفل المعرفات بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userk"]="✔️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if($text== "فتح المعرفات بالطرد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🙋🏼‍♂️¦ أهلا عزيزي [$info](tg://user?id=$from_id) 👷🏽
📡¦ تم فتح المعرفات بالطرد
✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["userk"]="✖️";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}
}
if( $text =="اعدادات التقييد" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
 $linkr= $settings["lock"]["linkr"];
$linkkick = $settings["lock"]["linkk"];
$botk = $settings["lock"]["botk"];
$userres = $settings["lock"]["userr"];
$forwardr = $settings["lock"]["forwardr"];
$forwardk = $settings["lock"]["forwardk"];
$forwardw = $settings["lock"]["forwardw"];
$linkw = $settings["lock"]["linkw"];
$userw = $settings["lock"]["userw"];
$userkick = $settings["lock"]["userk"];
$welcom= $settings["information"]["welcome"];
$byee = $settings["information"]["bye"];
$add = $settings["information"]["add"];
$kickk = $settings["lock"]["kickme"];
$setwarn = $settings["information"]["setwarn"];
$charge = $settings["information"]["charge"];
$lockauto = $settings["lock"]["lockauto"];
$add = $settings["information"]["add"];
$zhr = $settings["lock"]["zhr"];
$photoshop = $settings["lock"]["photoshop"];
$lockgamess = $settings["lock"]["gamess"];
$getlinks = $settings["lock"]["getlink"];
$gamess = $settings["lock"]["gamess"];

$text = str_replace("| فعال |","","
👨‍✈️┊اهلا بك عزيزي 🙋🏽‍♂
🔘┊في اوامر اعدادات التقييد !
📭┊قفل » فتح » الاوامر في الاسفل
❕┊علامات ‹√› مقفول ‹✖️› مفتوح 
••┉┉┉┉┉┉┉┉┉┉┉┉┉•• 
⚜¦ الروابط بالتقييد » {$linkr}
⚜¦ المعرفات بالتقييد » {$userres}
⚜¦ التوجيه بالتقييد » {$forwardr}
⚜¦ الروابط بالطرد » {$linkkick}
⚜¦ المعرفات بالطرد » {$userkick}

⚜¦ البوتات بالطرد » {$botk}
⚜¦ التوجيه بالطرد » {$forwardk}
⚜¦ الروابط بالتحذير » {$linkw}
⚜¦ المعرفات بالتحذير » {$userw}
⚜¦ التوجيه بالتحذير » {$forwardw}
🔅¦ـ➖➖➖➖➖
🗯¦ راسلني للاستفسار 💡↭ $user_admin
");
$text2 = str_replace("| غير مفعل |","","$text");
	bot('sendmessage',[ 
 'chat_id'=>$chat_id,
 'text'=>"$text2",
'reply_to_message_id'=>$message_id,
   ]);
}
}
// lock character
// lock photo
 elseif($text  == "/silent"&& $rt or $text  == "silent" && $rt or $text  == "تقييد" && $rt){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
$add = $settings["information"]["added"];
if ($add == true){
   bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
         ]);
  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📌┊❯ تم تقييد ⊱ [$re_id](tg://user?id=$re_id)  ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$re_msgid,
]);
$settings["silentlist"][]="$re_id";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" لايمكنني تقييد الادمنية او المدراء او المطورين او المميزين",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
elseif (strpos($text  , "/silent ") !== false && $rt or strpos($text  , "تقييد مدة") !== false && $rt) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
$add = $settings["information"]["added"];
$we = str_replace(['/silent ','تقييد مدة'],'',$text );
if ($we <= 1000 && $we >= 1){
if ($add == true) {
$weplus = $we + 0;
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم تقييد ⊱ [$re_id](tg://user?id=$re_id)  ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 
⌚️╽❯ لمدة ⊱ *$we* ⊰ دقيقة

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
   'until_date'=>time()+$weplus*60,
         ]);
$settings["silentlist"][]="$re_id";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"خطا⚠️
➖➖➖➖➖➖
يجب اختيار عدد بين 1 الى 1000",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text'=>"لايمكنني تقييد الادمنية او المدراء او المطورين او المميزين",
'reply_markup'=>$inlinebutton,
   ]);
}
}
}
elseif($text  == "/unsilent" && $rt or $text  == "unsilent" && $rt or $text  == "الغاء التقييد" && $rt){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📌┊❯ تم الغاء تقييد ⊱ [$re_id](tg://user?id=$re_id)  ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$re_msgid,
]);
$key = array_search($re_id,$settings["silentlist"]);
unset($settings["silentlist"][$key]);
$settings["silentlist"] = array_values($settings["silentlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
elseif( $text  == "قائمة المقيدين") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$silent = $settings["silentlist"];
for($z = 0;$z <= count($silent)-1;$z++){
$result = $result."[$silent[$z]](tg://user?id=$silent[$z])"."\n";
}
	  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
$result
",
'parse_mode'=>"MarkDown",
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
elseif( $text  == "مسح المقيدين") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$silent = $settings["silentlist"];
for($z = 0;$z <= count($silent)-1;$z++){
 bot('restrictChatMember',[
   'user_id'=>$silent[$z],   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
}
	  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"  
 📌┊❯ تم مسح ⊱ المقيدين ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
unset($settings["silentlist"]);
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
// promote
elseif($rt && $text =="رفع مشرف"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or in_array($from_id,$Dev)) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
📌┊❯ تم رفعه مشرف ⊱ [$re_id](tg://user?id=$re_id) ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 bot('promoteChatMember',[
 'chat_id'=>$chat_id,
  'user_id'=>$re_id,
 'can_change_info'=>True,
  'can_delete_messages'=>True,
  'can_invite_users'=>True,
  'can_restrict_members'=>True,
  'can_pin_messages'=>True,
  'can_promote_members'=>false
]);
	}
}
elseif($rt && $text =="تنزيل مشرف"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or in_array($from_id,$Dev)) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
📌┊❯ تم تنزيله مشرف ⊱ [$re_id](tg://user?id=$re_id) ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
	}
}
// admin list

if ($settings["information"]["welcome"] == "مقفول"){
if($update->message->new_chat_member){
if ($tc == "group" | $tc == "supergroup"){
$text1 = $settings["information"]["textwelcome"];
$newmemberuser = $update->message->new_chat_member->username;
$name = $update->message->new_chat_member->first_name;
date_default_timezone_set('Asia/Damascus');
$date = date('Y-m-d');
$date2 = date("H:i");
$text = str_replace(["gpname","username","time"],["$namegroup","@$newmemberuser","$date | $date2"],"$text1");
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"$text",
'reply_to_message_id'=>$message_id,
	]);
}
}
}
// lock character
if($settings["lock"]["lockcharacter"] == "مقفول"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
$plus = mb_strlen("$text ");
$pluscharacter = $settings["information"]["pluscharacter"];
$downcharacter = $settings["information"]["downcharacter"];
if ($pluscharacter < $plus or $plus < $downcharacter) {   
bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
]);
}
}
}
$setnamebot = file_get_contents("setname.txt");
$namebot = file_get_contents("namebot.txt");
if ($text == "🤖 تعيين اسم للبوت 🤖" and in_array($from_id,$Dev)){
file_put_contents("setname.txt","nam");
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"📭¦ حسننا عزيزي المطور،
🗯¦ الان ارسل الاسم  للبوت 
√",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);}
if($text and $setnamebot =="nam" and in_array($from_id,$Dev)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "✓ تم اضافت اسم للبوت 🚀 
 -",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);
unlink("setname.txt");
file_put_contents("namebot.txt",$text); 
}


$kdeveloper = file_get_contents("kdevelopers.txt");
$kdevelopers = file_get_contents("kdeveloper.txt");
if ($text == "👮‍♂ تعيين كليشة مطور" and in_array($from_id,$Dev)){
file_put_contents("kdevelopers.txt","namdev");
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"📭¦ حسننا عزيزي المطور،
🗯¦ الان ارسل كليشة المطور
√",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);}
if($text && $kdeveloper =="namdev" and in_array($from_id,$Dev)){
file_put_contents("kdeveloper.txt",$text); 
file_put_contents("kdevelopers.txt","");
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "✓ تم اضافت كليشة المطور 🚀 
 -",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);}
if($text == "المطور" ){
if ($tc == 'group' | $tc == 'supergroup'){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"$kdevelopers",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
]);}}
if ($text == "👤 تعيين معرف المطور 👤" and in_array($from_id,$Dev)){
file_put_contents("setuserdev.txt","user");
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"📭¦ حسننا عزيزي المطور،
🗯¦ الان ارسل معرف المطور فقط بدون @
√",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);}
if($text && $setXIXIJ =="user" and in_array($from_id,$Dev)){
file_put_contents("userdev.txt",$text); 
file_put_contents("setuserdev.txt","");
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "✓ تم اضافة معرف للمطور? 
 -",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);}
if( $text=="/start" &&  $tc == "private" or $text=="🔙  رجوع" &&  $tc == "private" ){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
 $start
",
     'reply_to_message_id'=>$message_id,
  'reply_markup'=>json_encode([
'keyboard'=>[
[
['text'=>"🤖 تعيين اسم للبوت 🤖"],['text'=>"👮‍♂ تعيين كليشة مطور"]
],
[
['text'=>"👤 تعيين معرف المطور 👤"]
],
[
['text'=>"🔊 اضف رد عام 🔊"],['text'=>"🔊 حذف رد عام 🔊♂"]
],
[
['text'=>"اشتراك اجباري 😈"]
],
[
['text'=>"🔉 الردود العامة 🔉"],['text'=>"🔉 مسح الردود 🔉"]
],
[
['text'=>"المطورين 👮"]
],
[
['text'=>"❗️حظر مجموعة❗️"],['text'=>"📊 الاحصائيات 📊"]
],
[
['text'=>"المجموعات 💠"]
],
[
['text'=>"🔈 اذاعة بالمجموعات🔈"],['text'=>"🔈 اذاعة بالخاص🔈"]
],
[
['text'=>"تعين صورة الترحيب 🌇"]
],
[
['text'=>"🔊 توجيه بالمجموعات"],['text'=>"توجيه بالخاص 🔊"]                            
],
[
['text'=>'كليشة خاص للمطور 👮']
],
],
  'resize_keyboard'=>true
])
]);
}
}
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
	if($text == "اشتراك اجباري 😈"){
		bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
أهلا بك عزيزي الأدمن 👮
ارسل معرف القناة الان
"]);
file_put_contents("ch.txt",'ok');
		}
		if($text and $chbot == "ok"){
			bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
تم حفظ معرف القناة تاكد اذا ان البوت مشرف في قناة $text
"]);
file_put_contents("ch.txt",$text);
			}
	}
	if($text == "اذاعة"){
if (in_array($from_id,$Dev) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
	أهلا بك عزيزي $name 
	ارسل اي شي لارسله بكافة المجموعات
	فقط كتابة 😚
	"]);
	file_put_contents("send$from_id.txt",'ok');
	}
	}
	}
	$senddev = file_get_contents("send$from_id.txt");
	if($senddev == 'ok' and $text != "اذاعة"){
	if (in_array($from_id,$Dev) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$numbers = explode("\n",file_get_contents("group.txt"));
	for($z = 0;$z <= count($numbers);$z++){
     bot('sendmessage',[
          'chat_id'=>$numbers[$z],        
		  'text'=>"$text ",
        ]);
}
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
	تم الارسال 😌
	"]);
	unlink("send$from_id.txt");
	}
	}
	}
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
	if($text == "المطورين 👮"){
		$b = count($developer)-1;
	for($i=0;$i<$b;$i++){
		$de .= "[$developer[$i]](tg://user?id=$developer[$i])\n";
		}
		bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
أهلا بك عزيزي الأدمن 👮
هذه قائمة المطورين
$de
",'disable_web_page_preview'=>'true',
  'parse_mode'=>"MarkDown",
]);
		}
	}
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
	if($text == "تعين صورة الترحيب 🌇"){
		bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
أهلا بك عزيزي الأدمن 👮
أرسل الصورة الان لوضعها في الترحيب 
",'reply_to_message_id'=>$message_id,
]);
file_put_contents('stting.txt','photo');
		}
		$ggett = file_get_contents('stting.txt');
		if($message->photo and $ggett){
			bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
تم حفظ صورة الترحيب ⛲👌
",'reply_to_message_id'=>$message_id,]);
file_put_contents('stting.txt','');
file_put_contents('photostart.txt',$update->message->photo[0]->file_id);
			}
	}
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
	if($text == "المجموعات 💠"){
		$kkkmgroup = explode("\n",file_get_contents("group.txt"));
		foreach($kkkmgroup as $yhya){
			$ok = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$yhya"))->ok;
			if($ok == true){
				$id = $yhya;
				}
 $export = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$id"))->result;
$namegroup = $export->title;
$usergroup = $export->username;
$url = $export->invite_link;
if($url){
	$linkgroup .= "\n  \n الرابط هو \n $url";
}else{
	$linkgroup .= "\n  \n الرابط هو \n https://t.me/$usergroup";
	}
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"أهلا بك عزيزي الادمن 👮
اليك التقرير التالي 👌👇
$linkgroup",
'reply_to_message_id'=>$message_id,
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
	  'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	],
   ],
      'resize_keyboard'=>true
   ])
]);
		}
		}
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
if($text == 'كليشة خاص للمطور 👮'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
ارسل الكليشة
"]);
file_put_contents('start.txt','ok');
}
if($text and $start == 'ok'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
تم حفظ الكليشة هي 
$text
",'reply_to_message_id'=>$message_id,
	  'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	],
   ],
      'resize_keyboard'=>true
   ])
 ]);
 file_put_contents('start.txt',$text);
}
}

if($text=="/start" &&  $tc == "private"){
if( !in_array($from_id,$Dev) && !in_array($from_id,$developer)){
	
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
💯¦ مـرحبآ آنآ بوت آسـمـي $namebot 🎖
💰¦ آختصـآصـي حمـآيهہ‌‏ آلمـجمـوعآت
📛¦ مـن آلسـبآم وآلتوجيهہ‌‏ وآلتگرآر وآلخ...
🚸¦ البوت خدمي ومتاح للكل 
👷🏽¦ فقط اضف البوت لمجموعتك وارفعه مشرف  
  ثم ارسل تفعيل
 معرف المطور ✴$user_admin
",
]);
}
}
elseif($text =="❗️حظر مجموعة❗️" or $text =="اعدادات المجموعات" or $text =="اعدادات مجموعات"){
if ($tc == "private") {
if (in_array($from_id,$Dev) or in_array($from_id,$developer)) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"🚦اهلا بك عزيزي المطور في قسم اعدادات المجموعات
➖➖➖➖
 قم بإختيار احد الاوامر✅",
         'reply_to_message_id'=>$message_id,
	  'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"❗️ حظر مجموعة"]
	],
	[
	['text'=>"🔙  رجوع"] 
	]
   ],
      'resize_keyboard'=>true
   ])
 ]);
}
}
}
/* elseif($text =="📜 عرض المجموعات" ){
if ($tc == "private") {
if (in_array($from_id,$Dev) or in_array($from_id,$developer)) {
	bot('senddocument',[
	'chat_id'=>$chat_id,
	'document'=>new CURLFile("data/group.txt"),
	'caption'=>"🚥 قائمة المجموعات هي",
	'reply_to_message_id'=>$message_id,
	]);
}
}
} */ 
elseif($text =="❗️ حظر مجموعة" ){
if ($tc == "private") {
if (in_array($from_id,$Dev) or in_array($from_id,$developer)) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
 📭¦ حسننا عزيزي المطور،
🗯¦ الان ارسل غادر + ايدي مجموعة
√
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="📊 الاحصائيات 📊"){
	if (in_array($from_id,$Dev) or in_array($from_id,$developer)) {
$users = count($user["userlist"]);
$group = count($user["grouplist"]);
				bot('sendmessage',[
		'chat_id'=>$chat_id,
		'text'=>"
🤖 الاحصائيات هي :

👥 عدد المجموعات: $group

👤 عدد المستخدمين: $users
",
                'hide_keyboard'=>true,
		]);
		}}
elseif ($text  == '🔈 اذاعة بالخاص🔈' && in_array($from_id,$Dev)) {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📭¦ حسننا عزيزي المطور،
🗯¦ ارسل رسالتك الان
√",
	  'reply_to_message_id'=>$message_id,
	   'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	]
   ],
      'resize_keyboard'=>true
   ])
 ]);
$user["userjop"]["$from_id"]["file"]="senduser";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
}
elseif ($text  == '🔈 اذاعة بالمجموعات🔈' && in_array($from_id,$Dev)) {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📭¦ حسننا عزيزي المطور،
🗯¦ ارسل رسالتك الان
√",
	  'reply_to_message_id'=>$message_id,
	   'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	]
   ],
      'resize_keyboard'=>true
   ])
 ]);
$user["userjop"]["$from_id"]["file"]="sendgroup";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
}
elseif ($text  == '🔊 توجيه بالمجموعات' && in_array($from_id,$Dev)) {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📭¦ حسننا عزيزي المطور،
🗯¦ ارسل رسالتك الان
√
",
	  'reply_to_message_id'=>$message_id,
	   'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	]
   ],
      'resize_keyboard'=>true
   ])
 ]);
$user["userjop"]["$from_id"]["file"]="forwardgroup";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
}
elseif ($text  == 'توجيه بالخاص 🔊' && in_array($from_id,$Dev)) {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📭¦ حسننا عزيزي المطور،
🗯¦ ارسل رسالتك الان
√
",
				  'reply_to_message_id'=>$message_id,
				   'reply_markup'=>json_encode([
    'keyboard'=>[
	[
	['text'=>"🔙  رجوع"] 
	]
   ],
      'resize_keyboard'=>true
   ])
    		]);
$user["userjop"]["$from_id"]["file"]="forwarduser";
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);
}


elseif ($user["userjop"]["$from_id"]["file"] == 'forwarduser') {
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["userlist"];
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);	
if ($text  != "رجوع  🔙") {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"تم ارسال الرسالة بنجاح ✔️",
	  'reply_to_message_id'=>$message_id,
 ]);
for($z = 0;$z <= count($numbers)-1;$z++){
Forward($numbers[$z], $chat_id,$message_id);
}
}
}
elseif ($user["userjop"]["$from_id"]["file"] == 'forwardgroup') {
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["grouplist"];
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);	
if ($text  != "رجوع  🔙") {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>" تم ارسال الرسالة بنجاح✔️",
	  'reply_to_message_id'=>$message_id,
 ]);
for($z = 0;$z <= count($numbers)-1;$z++){
Forward($numbers[$z], $chat_id,$message_id);
}
}
}
elseif ($user["userjop"]["$from_id"]["file"] == 'sendgroup') {
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["grouplist"];
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);	
if ($text  != "رجوع  🔙") {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"تم ارسال رسالتك بنجاح ✔️",
	  'reply_to_message_id'=>$message_id,
 ]);
for($z = 0;$z <= count($numbers)-1;$z++){
     bot('sendmessage',[
          'chat_id'=>$numbers[$z],        
		  'text'=>"$text ",
        ]);
}
}
}
elseif ($user["userjop"]["$from_id"]["file"] == 'senduser') {
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["userlist"];
$user = json_encode($user,true);
file_put_contents("data/user.json",$user);	
if ($text  != "رجوع  🔙") {
         bot('sendmessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"تم ارسال رسالتك بنجاح ✔️",
	  'reply_to_message_id'=>$message_id,
 ]);
for($z = 0;$z <= count($numbers)-1;$z++){
     bot('sendmessage',[
          'chat_id'=>$numbers[$z],        
		  'text'=>"$text ",
        ]);
}
}
}
$message_id = $update->message->message_id;
$user          = $update->message->from->username;

/*
الاوامر كتٱلي : 
- اضف رد ، مسح رد ، الردود ، مسح الردود 
- اضف رد عام ، مسح رد عام ، الردود العامه ، مسح الردود العامه
*/

mkdir("data");
mkdir("data/addrd");

$opption = file_get_contents("data/addrd/$chat_id/opption.txt");
$get_from_id = file_get_contents("data/addrd/$chat_id/from_id.txt");
$get_rd = file_get_contents("data/addrd/$chat_id/getrd.txt");
$opption_ = file_get_contents("data/addrd/opption.txt");
$get_from_id1_ = file_get_contents("data/addrd/from_id.txt");
$I_get_rd = file_get_contents("data/addrd/getrd.txt");
$get_from_id_1 = explode("\n",$get_from_id1_);
$get_from_id_ = explode("\n",$get_from_id);



if($status == "creator" or in_array($from_id,$mnchainu) || $status == "administrator" || in_array($from_id,$Dev) || in_array($from_id,$useradmin) || in_array($from_id,$getCCmember) ) {
if($text == "اضف رد"){
	
mkdir("data/addrd/$chat_id");
mkdir("data/addrd/$chat_id/media");
mkdir("data/addrd/$chat_id/media/sticker");
mkdir("data/addrd/$chat_id/media/video");
mkdir("data/addrd/$chat_id/media/videonote");
mkdir("data/addrd/$chat_id/media/document");
mkdir("data/addrd/$chat_id/media/photo");
mkdir("data/addrd/$chat_id/media/audio");
mkdir("data/addrd/$chat_id/media/contact");

 file_put_contents("data/addrd/$chat_id/from_id.txt",$from_id);
 file_put_contents("data/addrd/$chat_id/opption.txt","GG1ZZ");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"📭¦ حسننا , الان ارسل كلمه الرد 
-",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 if($text and in_array($from_id,$get_from_id_) and $opption == "GG1ZZ"){
 	file_put_contents("data/addrd/$chat_id/opption.txt","IBADLZ");
     file_put_contents("data/addrd/$chat_id/mod.txt",$text);
     file_put_contents("data/addrd/$chat_id/media/media.txt",$text);
     file_put_contents("data/addrd/$chat_id/getrd.txt", "- ". $text . "\n" , FILE_APPEND);
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
📜¦ جيد , يمكنك الان ارسال جواب الرد 
🔛¦ [ نص,صوره,فيديو,متحركه,بصمه,اغنيه ] ✓
- 
",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 if($message and in_array($from_id,$get_from_id_) and $opption == "IBADLZ"){
  file_put_contents("data/addrd/$chat_id/opption.txt","");
  $IB_3ADLZ = file_get_contents("data/addrd/$chat_id/mod.txt");
  $IB_4ADLZ = file_get_contents("data/addrd/$chat_id/media/media.txt");

  $IB_2ADLZ = fopen("data/addrd/$chat_id/mod.txt", "a") or die("Unable to open file!"); 
   fwrite($IB_2ADLZ, "$IB_3ADLZ\n");
   fclose($IB_2ADLZ);
   
   $IB_5ADLZ = fopen("data/addrd/$chat_id/media/media.txt", "a") or die("Unable to open file!"); 
   fwrite($IB_5ADLZ, "$IB_4ADLZ\n");
   fclose($IB_5ADLZ);
   
   file_put_contents("data/addrd/$chat_id/$IB_3ADLZ.txt",$text);
   file_put_contents("data/addrd/$chat_id/mod.txt","");
   file_put_contents("data/addrd/$chat_id/media/media.txt","");
   file_put_contents("data/addrd/$chat_id/media/$IB_4ADLZ.txt",$message->voice->file_id);
   file_put_contents("data/addrd/$chat_id/media/sticker/$IB_4ADLZ.txt",$message->sticker->file_id );
   file_put_contents("data/addrd/$chat_id/media/document/$IB_4ADLZ.txt",$message->document->file_id);
   file_put_contents("data/addrd/$chat_id/media/videonote/$IB_4ADLZ.txt",$message->video_note->file_id);
   file_put_contents("data/addrd/$chat_id/media/contact/$IB_4ADLZ.txt",$message->contact->phone_number);
   file_put_contents("data/addrd/$chat_id/media/video/$IB_4ADLZ.txt",$message->video->file_id);
   file_put_contents("data/addrd/$chat_id/media/photo/$IB_4ADLZ.txt",$message->photo[0]->file_id);
   file_put_contents("data/addrd/$chat_id/media/audio/$IB_4ADLZ.txt",$message->audio->file_id );
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*️ تم ٱضافة الرد بنجٱح ،*",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 if($text == "مسح رد"){
 file_put_contents("data/addrd/$chat_id/from_id.txt",$from_id);
 file_put_contents("data/addrd/$chat_id/opption.txt","delete");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*📭¦ حسننا عزيزي  ✋🏿
🗯¦ الان ارسل الرد لمسحها من  للمجموعه 🍃*",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 if(file_exists("data/addrd/$chat_id/$text.txt") and in_array($from_id,$get_from_id_) and $opption == "delete"){
 	$str = str_replace("- $text","",$get_rd);
     file_put_contents("data/addrd/$chat_id/getrd.txt",$str);
      file_put_contents("data/addrd/$chat_id/from_id.txt","");
      file_put_contents("data/addrd/$chat_id/opption.txt","");
 	unlink("data/addrd/$chat_id/$text.txt");
     unlink("data/addrd/$chat_id/media/$text.txt");
     unlink("data/addrd/$chat_id/media/sticker/$text.txt");
     unlink("data/addrd/$chat_id/media/video/$text.txt");
     unlink("data/addrd/$chat_id/media/videonote/$text.txt");
     unlink("data/addrd/$chat_id/media/document/$text.txt");
     unlink("data/addrd/$chat_id/media/photo/$text.txt");
     unlink("data/addrd/$chat_id/media/audio/$text.txt");
     unlink("data/addrd/$chat_id/media/contact/$text.txt");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*($text)
  ✓ تم مسح الرد 🚀* ",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
elseif(!file_exists("data/addrd/$chat_id/$text.txt") and in_array($from_id,$get_from_id_) and $opption == "delete"){
	file_put_contents("data/addrd/$chat_id/from_id.txt","");
    file_put_contents("data/addrd/$chat_id/opption.txt","");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*💬¦ هذا الرد ليس مضاف في قائمه الردود 📛*",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }

if($text == "مسح الردود"){
$links = __DIR__ . "/data/addrd/$chat_id";
$media = __DIR__ . "/data/addrd/$chat_id/media";
$media_contact = __DIR__ . "/data/addrd/$chat_id/media/contact";
$media_document = __DIR__ . "/data/addrd/$chat_id/media/document";
$media_video = __DIR__ . "/data/addrd/$chat_id/media/video";
$media_videonote = __DIR__ . "/data/addrd/$chat_id/media/videonote";
$media_photo = __DIR__ . "/data/addrd/$chat_id/media/photo";
$media_sticker = __DIR__ . "/data/addrd/$chat_id/media/sticker";
$media_audio = __DIR__ . "/data/addrd/$chat_id/media/audio";


$files = scandir($links);
$files_media = scandir($media);
$files_media_contact = scandir($media_contact);
$files_media_document = scandir($media_document);
$files_media_video = scandir($media_video);
$files_media_videonote = scandir($media_videonote);
$files_media_photo = scandir($media_photo);
$files_media_sticker = scandir($media_sticker);
$files_media_audio = scandir($media_audio);

foreach ($files as $file) {
if(is_file($links . "/" . $file)){
	unlink ($links . "/" .$file);
}
}
foreach ($files_media as $filemedia) {
if(is_file($media . "/" . $filemedia)){
	unlink ($media . "/" .$filemedia);
}
}
foreach ($files_media_contact as $file_media_contact) {
if(is_file($media_contact . "/" . $file_media_contact)){
	unlink ($media_contact . "/" .$file_media_contact);
}
}
foreach ($files_media_document as $file_media_document) {
if(is_file($media_document . "/" . $file_media_document)){
	unlink ($media_document . "/" .$file_media_document);
}
}
foreach ($files_media_video as $file_media_video) {
if(is_file($media_video . "/" . $file_media_video)){
	unlink ($media_video . "/" .$file_media_video);
}
}
foreach ($files_media_videonote as $file_media_videonote) {
if(is_file($media_videonote . "/" . $file_media_videonote)){
	unlink ($media_videonote . "/" .$file_media_videonote);
}
}
foreach ($files_media_photo as $file_media_photo) {
if(is_file($media_photo . "/" . $file_media_photo)){
	unlink ($media_photo . "/" .$file_media_photo);
}
}
foreach ($files_media_sticker as $file_media_sticker) {
if(is_file($media_sticker . "/" . $file_media_sticker)){
	unlink ($media_sticker . "/" . $file_media_sticker);
}
}
foreach ($files_media_audio as $file_media_audio) {
if(is_file($media_audio . "/" . $file_media_audio)){
	unlink ($media_audio . "/" . $file_media_audio);
}
}
bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"*✓ تم مسح كل الردود 🚀*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
file_put_contents("data/addrd/$chat_id/getrd.txt", "");
}


if($text == "الردود" and $get_rd != NULL and $get_rd != "" and $get_rd != " " and $get_rd != "\n\n" and $get_rd != "\n" and $get_rd != "\n\n\n" and $get_rd != "\n\n\n\n" and $get_rd != "\n\n\n\n\n" and $get_rd != "\n\n\n\n\n\n"){
	bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"*💬¦ ردود البوت في المجموعه  :

$get_rd

➖➖➖*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
}
if($text == "الردود" and $get_rd == NULL || $get_rd == "" || $get_rd == " " || $get_rd == "\n\n" || $get_rd == "\n" || $get_rd == "\n\n\n" || $get_rd == "\n\n\n\n" || $get_rd == "\n\n\n\n\n" || $get_rd == "\n\n\n\n\n\n"){
	bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"*🚸¦ لا يوجد ردود مضافه حاليا 
❕*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
}
}
if(in_array($from_id,$Dev)){
if($text == "اضف رد عام" || $text == "🔊 اضف رد عام 🔊"){
mkdir("data/addrd/media");
mkdir("data/addrd/$chat_id/media");
mkdir("data/addrd/media/sticker");
mkdir("data/addrd/media/video");
mkdir("data/addrd/media/videonote");
mkdir("data/addrd/media/document");
mkdir("data/addrd/media/photo");
mkdir("data/addrd/media/audio");
mkdir("data/addrd/media/contact");

 file_put_contents("data/addrd/from_id.txt",$from_id);
 file_put_contents("data/addrd/opption.txt","I_GG1ZZ");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"📭¦ حسننا , الان ارسل كلمه الرد 
-",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 if($text and in_array($from_id,$get_from_id_1) and $opption_ == "I_GG1ZZ"){
 	file_put_contents("data/addrd/opption.txt","I_BADLZ");
     file_put_contents("data/addrd/mod.txt",$text);
     file_put_contents("data/addrd/media/media.txt",$text);
     file_put_contents("data/addrd/getrd.txt", "- ". $text . "\n" , FILE_APPEND);
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"📜¦ جيد , يمكنك الان ارسال جواب الرد 
🔛¦ [ نص,صوره,فيديو,متحركه,بصمه,اغنيه ] ✓
-",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 
 if($message and in_array($from_id,$get_from_id_1) and $opption_ == "I_BADLZ"){
  file_put_contents("data/addrd/opption.txt","");
  $IB_3ADLZ = file_get_contents("data/addrd/mod.txt");
  $IB_4ADLZ = file_get_contents("data/addrd/media/media.txt");

  $IB_2ADLZ = fopen("data/addrd/mod.txt", "a") or die("Unable to open file!"); 
   fwrite($IB_2ADLZ, "$IB_3ADLZ\n");
   fclose($IB_2ADLZ);
   
   $IB_5ADLZ = fopen("data/addrd/media/media.txt", "a") or die("Unable to open file!"); 
   fwrite($IB_5ADLZ, "$IB_4ADLZ\n");
   fclose($IB_5ADLZ);
   
   file_put_contents("data/addrd/$IB_3ADLZ.txt",$text);
   file_put_contents("data/addrd/mod.txt","");
   file_put_contents("data/addrd/media/media.txt","");
   file_put_contents("data/addrd/media/$IB_4ADLZ.txt",$message->voice->file_id);
   file_put_contents("data/addrd/media/sticker/$IB_4ADLZ.txt",$message->sticker->file_id );
   file_put_contents("data/addrd/media/document/$IB_4ADLZ.txt",$message->document->file_id);
   file_put_contents("data/addrd/media/videonote/$IB_4ADLZ.txt",$message->video_note->file_id);
   file_put_contents("data/addrd/media/contact/$IB_4ADLZ.txt",$message->contact->phone_number);
   file_put_contents("data/addrd/media/video/$IB_4ADLZ.txt",$message->video->file_id);
   file_put_contents("data/addrd/media/photo/$IB_4ADLZ.txt",$message->photo[0]->file_id);
   file_put_contents("data/addrd/media/audio/$IB_4ADLZ.txt",$message->audio->file_id );
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*️ تم ٱضافة الرد بنجٱح ،*",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 if($text == "مسح رد عام" || $text == "🔊 حذف رد عام 🔊♂" ){
 file_put_contents("data/addrd/from_id.txt",$from_id);
 file_put_contents("data/addrd/opption.txt","I_delete");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*📭¦ حسننا عزيزي  ✋🏿
🗯¦ الان ارسل الرد لمسحها من  للمجموعه 🍃*",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 if(file_exists("data/addrd/$text.txt") and in_array($from_id,$get_from_id_1) and $opption_ == "I_delete"){
 	$str = str_replace("- $text","",$I_get_rd);
     file_put_contents("data/addrd/getrd.txt",$str);
      file_put_contents("data/addrd/from_id.txt","");
      file_put_contents("data/addrd/opption.txt","");
 	unlink("data/addrd/$text.txt");
     unlink("data/addrd/media/$text.txt");
     unlink("data/addrd/media/sticker/$text.txt");
     unlink("data/addrd/media/video/$text.txt");
     unlink("data/addrd/media/videonote/$text.txt");
     unlink("data/addrd/media/document/$text.txt");
     unlink("data/addrd/media/photo/$text.txt");
     unlink("data/addrd/media/audio/$text.txt");
     unlink("data/addrd/media/contact/$text.txt");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*($text)
  ✓ تم مسح الرد 🚀* ",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 elseif(!file_exists("data/addrd/$text.txt") and in_array($from_id,$get_from_id_1) and $opption_ == "I_delete"){
	file_put_contents("data/addrd/from_id.txt","");
    file_put_contents("data/addrd/opption.txt","");
 bot("SendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"*🚸¦ لا يوجد ردود مضافه حاليا *",
 'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message->message_id, 
 ]);
 }
 
 if($text == "مسح الردود العامه" || $text == "🔉 مسح الردود 🔉"){
$links = __DIR__ . "/data/addrd";
$media = __DIR__ . "/data/addrd/media";
$media_contact = __DIR__ . "/data/addrd/media/contact";
$media_document = __DIR__ . "/data/addrd/media/document";
$media_video = __DIR__ . "/data/addrd/media/video";
$media_videonote = __DIR__ . "/data/addrd/media/videonote";
$media_photo = __DIR__ . "/data/addrd/media/photo";
$media_sticker = __DIR__ . "/data/addrd/media/sticker";
$media_audio = __DIR__ . "/data/addrd/media/audio";


$files = scandir($links);
$files_media = scandir($media);
$files_media_contact = scandir($media_contact);
$files_media_document = scandir($media_document);
$files_media_video = scandir($media_video);
$files_media_videonote = scandir($media_videonote);
$files_media_photo = scandir($media_photo);
$files_media_sticker = scandir($media_sticker);
$files_media_audio = scandir($media_audio);

foreach ($files as $file) {
if(is_file($links . "/" . $file)){
	unlink ($links . "/" .$file);
}
}
foreach ($files_media as $filemedia) {
if(is_file($media . "/" . $filemedia)){
	unlink ($media . "/" .$filemedia);
}
}
foreach ($files_media_contact as $file_media_contact) {
if(is_file($media_contact . "/" . $file_media_contact)){
	unlink ($media_contact . "/" .$file_media_contact);
}
}
foreach ($files_media_document as $file_media_document) {
if(is_file($media_document . "/" . $file_media_document)){
	unlink ($media_document . "/" .$file_media_document);
}
}
foreach ($files_media_video as $file_media_video) {
if(is_file($media_video . "/" . $file_media_video)){
	unlink ($media_video . "/" .$file_media_video);
}
}
foreach ($files_media_videonote as $file_media_videonote) {
if(is_file($media_videonote . "/" . $file_media_videonote)){
	unlink ($media_videonote . "/" .$file_media_videonote);
}
}
foreach ($files_media_photo as $file_media_photo) {
if(is_file($media_photo . "/" . $file_media_photo)){
	unlink ($media_photo . "/" .$file_media_photo);
}
}
foreach ($files_media_sticker as $file_media_sticker) {
if(is_file($media_sticker . "/" . $file_media_sticker)){
	unlink ($media_sticker . "/" . $file_media_sticker);
}
}
foreach ($files_media_audio as $file_media_audio) {
if(is_file($media_audio . "/" . $file_media_audio)){
	unlink ($media_audio . "/" . $file_media_audio);
}
}
bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"*✓ تم مسح كل الردود 🚀*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
file_put_contents("data/addrd/getrd.txt", "");
}


if($text == "الردود العامه" || $text == "🔉 الردود العامة 🔉" and $I_get_rd != NULL and $I_get_rd != "" and $I_get_rd != " " and $I_get_rd != "\n\n" and $I_get_rd != "\n" and $I_get_rd != "\n\n\n" and $I_get_rd != "\n\n\n\n" and $I_get_rd != "\n\n\n\n\n" and $I_get_rd != "\n\n\n\n\n\n"){
	bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"*💬¦ الردود العامه في البوت :

$I_get_rd

➖➖➖*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
}
if($text == "الردود العامه" || $text == "🔉 الردود العامة 🔉" and $I_get_rd == NULL || $I_get_rd == "" || $I_get_rd == " " || $I_get_rd == "\n\n" || $I_get_rd == "\n" || $I_get_rd == "\n\n\n" || $I_get_rd == "\n\n\n\n" || $I_get_rd == "\n\n\n\n\n" || $I_get_rd == "\n\n\n\n\n\n"){
	bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"🚸¦ لا يوجد ردود مضافه حاليا ❕*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);
}
}


if($message->text and file_exists("data/addrd/$text.txt")) {
    $MoStaFa = file_get_contents("data/addrd/$text.txt");
   bot('SendMessage',[
    'chat_id'=>$chat_id,
    'text'=>$MoStaFa,
    'parse_mode'=>"MARKDOWN",
    'disable_web_page_preview'=>true,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }
 if($message->text and file_exists("data/addrd/media/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/$text.txt");
   bot('Sendvoice',[
    'chat_id'=>$chat_id,
    'voice'=>$MoStaFa,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }
 if($message->text and file_exists("data/addrd/media/audio/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/audio/$text.txt");
 bot('SendAudio',[
    'chat_id'=>$chat_id,
    'audio'=>$MoStaFa,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }
 if($message->text and file_exists("data/addrd/media/sticker/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/sticker/$text.txt");
 bot('sendsticker',[
'chat_id'=>$chat_id,
'sticker'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}
if($message->text and file_exists("data/addrd/media/video/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/video/$text.txt");
bot('Sendvideo',[
'chat_id'=>$chat_id,
'video'=>$MoStaFa,
'caption'=>$message->caption,
'reply_to_message_id'=>$message->message_id,
]);
}
if($message->text and file_exists("data/addrd/media/photo/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/photo/$text.txt");
bot('Sendphoto',[
'chat_id'=>$chat_id,
'photo'=>$MoStaFa,
'caption'=>$message->caption,
'reply_to_message_id'=>$message->message_id,
]);
}
if($message->text and file_exists("data/addrd/media/videonote/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/videonote/$text.txt");
 bot('Sendvideonote',[
'chat_id'=>$chat_id,
'video_note'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}
if($message->text and file_exists("data/addrd/media/document/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/media/document/$text.txt");
 bot('SendDocument',[
'chat_id'=>$chat_id,
'document'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}
if($message->text and file_exists("data/addrd/media/contact/$text.txt")) {
 $MoStaFa = file_get_contents("data/addrd/media/contact/$text.txt");
bot('SendContact',[
'chat_id'=>$chat_id,
'phone_number'=>$MoStaFa,
'first_name'=>$message->from->first_name,
'last_name'=>$message->from->last_name,
'reply_to_message_id'=>$message->message_id,
]);
 }
 //♥
 if($settings["lock"]["rdodsg"] == "مقفول"){
 if($message->text and file_exists("data/addrd/$chat_id/$text.txt")) {
    $MoStaFa = file_get_contents("data/addrd/$chat_id/$text.txt");
   bot('SendMessage',[
    'chat_id'=>$chat_id,
    'text'=>$MoStaFa,
    'parse_mode'=>"MARKDOWN",
    'disable_web_page_preview'=>true,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }}
  if($settings["lock"]["rdodsg"] == "مقفول"){
 if($message->text and file_exists("data/addrd/$chat_id/media/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/$text.txt");
   bot('Sendvoice',[
    'chat_id'=>$chat_id,
    'voice'=>$MoStaFa,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }}
  if($settings["lock"]["rdodsg"] == "مقفول"){
 if($message->text and file_exists("data/addrd/$chat_id/media/audio/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/audio/$text.txt");
 bot('SendAudio',[
    'chat_id'=>$chat_id,
    'audio'=>$MoStaFa,
    'reply_to_message_id'=>$message->message_id,
 ]);
 }}
  if($settings["lock"]["rdodsg"] == "مقفول"){
 if($message->text and file_exists("data/addrd/$chat_id/media/sticker/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/sticker/$text.txt");
 bot('sendsticker',[
'chat_id'=>$chat_id,
'sticker'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}}
 if($settings["lock"]["rdodsg"] == "مقفول"){
if($message->text and file_exists("data/addrd/$chat_id/media/video/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/video/$text.txt");
bot('Sendvideo',[
'chat_id'=>$chat_id,
'video'=>$MoStaFa,
'caption'=>$message->caption,
'reply_to_message_id'=>$message->message_id,
]);
}}
 if($settings["lock"]["rdodsg"] == "مقفول"){
if($message->text and file_exists("data/addrd/$chat_id/media/photo/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/photo/$text.txt");
bot('Sendphoto',[
'chat_id'=>$chat_id,
'photo'=>$MoStaFa,
'caption'=>$message->caption,
'reply_to_message_id'=>$message->message_id,
]);
}}
 if($settings["lock"]["rdodsg"] == "مقفول"){
if($message->text and file_exists("data/addrd/$chat_id/media/videonote/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/videonote/$text.txt");
 bot('Sendvideonote',[
'chat_id'=>$chat_id,
'video_note'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}}
 if($settings["lock"]["rdodsg"] == "مقفول"){
if($message->text and file_exists("data/addrd/$chat_id/media/document/$text.txt")) {
  $MoStaFa = file_get_contents("data/addrd/$chat_id/media/document/$text.txt");
 bot('SendDocument',[
'chat_id'=>$chat_id,
'document'=>$MoStaFa,
'reply_to_message_id'=>$message->message_id,
]);
}}
 if($settings["lock"]["rdodsg"] == "مقفول"){
if($message->text and file_exists("data/addrd/$chat_id/media/contact/$text.txt")) {
 $MoStaFa = file_get_contents("data/addrd/$chat_id/media/contact/$text.txt");
bot('SendContact',[
'chat_id'=>$chat_id,
'phone_number'=>$MoStaFa,
'first_name'=>$message->from->first_name,
'last_name'=>$message->from->last_name,
'reply_to_message_id'=>$message->message_id,
]);
 }
}

if( $text =="الاعدادات" ){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$locklink = $settings["lock"]["link"];
$markdown = $settings["lock"]["markdown"];
$editmd = $settings["lock"]["editmd"];
$lockusername = $settings["lock"]["username"];
$locktag = $settings["lock"]["tag"];
$rdodsg = $settings["lock"]["rdodsg"];
$ar = $settings["lock"]["ar"];
$en = $settings["lock"]["en"];
$lockedit = $settings["lock"]["edit"];
$lockfosh = $settings["lock"]["fosh"];
$lockbots = $settings["lock"]["bot"];
$lockforward = $settings["lock"]["forward"];
$locktg = $settings["lock"]["tgservic"];
$lockreply = $settings["lock"]["reply"];
$lockcmd = $settings["lock"]["cmd"];
$lockdocument = $settings["lock"]["document"];
$lockgif = $settings["lock"]["gif"];
$yhyauser = $settings["lock"]["yhyauser"];
$lockvideo_note = $settings["lock"]["video_msg"];
$locklocation = $settings["lock"]["location"];
$lockphoto = $settings["lock"]["photo"];
$lockcontact = $settings["lock"]["contact"];
$lockaudio = $settings["lock"]["audio"];
$lockvoice = $settings["lock"]["voice"];
$locksticker = $settings["lock"]["sticker"];
$lockgame = $settings["lock"]["game"];
$lockvideo = $settings["lock"]["video"];
$locktext = $settings["lock"]["text"];
$mute_all = $settings["lock"]["mute_all"];
$welcome = $settings["information"]["welcome"];
$add = $settings["information"]["add"];
$setwarn = $settings["information"]["setwarn"];
$charge = $settings["information"]["charge"];
$lockauto = $settings["lock"]["lockauto"];
$lockcharacter = $settings["lock"]["lockcharacter"];
$startlock = $settings["information"]["timelock"];
$endlock = $settings["information"]["timeunlock"];
$startlockcharacter = $settings["information"]["pluscharacter"];
$endlockcharacter = $settings["information"]["downcharacter"];
$text = str_replace("| فعال |","","👮🏾¦ اعدادات المجموعه : 

#️⃣¦ التاك » { $locktag }
©¦ المعرفات » { $lockusername }
📝¦ التعديل » { $lockedit }
🔗¦ الروابط » { $locklink }
📹¦ المتحركه » { $lockgif }
📷¦ الصور » { $lockphoto }
🆔¦ الايدي » { $yhyauser }
🔊¦ الموسيقى » { $lockaudio }
🔈¦ البصمات » { $lockvoice }
📑¦ الكلايش » { $lockcharacter }
🕹¦ الالعاب » { $lockgame }
🔂¦ التوجيه » { $lockforward }
®¦ السيئات » { $lockfosh }
⌦¦ الكلايش » { $lockcharacter }
↩️¦ الرد » { $lockreply }
👤¦ الاشعارات » { $locktg }
📽¦ بصمة الفيديو » { $lockvideo_note }
🚩¦ الموقع » { $locklocation }
📑¦ الملفات » { $lockdocument }
👁‍🗨¦ الجهات » { $lockcontact }
⚜️¦ الماركدوان » { $markdown }
🔖¦ تعديل الميديا { $locklink }
🎑¦ الملصقات » { $locksticker }
🅰¦ العربية » { $ar }
🈵¦ الاتجليزية » { $en }
💤¦ الدردشة » { $locktext }
🤖¦ البوتات » { $lockbots }
☠¦ الردود » { $rdodsg }
");
$text2 = str_replace("| غير مفعل |","","$text");
	bot('sendmessage',[ 
 'chat_id'=>$chat_id,
 'text'=>"$text2",
'reply_to_message_id'=>$message_id,
   ]);
}
}
if($text  == '/leave'  or $text  == 'leave'  or $text  == 'بوت غادر'){
if (in_array($from_id,$Dev) and in_array($from_id,$developer)){
bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"
📮❉ سيتم مغادرة المجموعة ✓
📬❉ بواسطة » `$from_id` ➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
bot('LeaveChat',[
  'chat_id'=>$chat_id,
  ]);
  }
}
  elseif($text  == 'تعطيل' ){
	  if (in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"
📌┊❯ تم تعطيل ⊱ المجموعة ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
unlink("data/$chat_id.json");
   }  
  }   
 // tools and cmd
 //rules
elseif( $text =="القوانين"){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
if ($tc == 'group' | $tc == 'supergroup'){  
$lockcmd = $settings["lock"]["cmd"];
if ($lockcmd == "مفتوح") {
$text1 = $settings["information"]["rules"];
$text = str_replace(["gpname","username","time"],["$namegroup","@$username","$date | $date2"],"$text1");
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
$text
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
		 
		 'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
   }   
}
}
else
{
date_default_timezone_set('Asia/Damascus');
$date = date('Y-m-d');
$date2 = date("H:i");
$text1 = $settings["information"]["rules"];
$text = str_replace(["gpname","username","time"],["$namegroup","@$username","$date | $date2"],"$text1");
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
$text
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
		 
		 'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
}
}
elseif (strpos($text  , '/setrules ') !== false or strpos($text  , 'وضع قوانين') !== false) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$code = str_replace(['/setrules ','وضع قوانين'],'',$text );
$plus = mb_strlen("$code");
if($plus < 600) {
 bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📌┊❯ تم وضع ⊱ قوانين ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
$settings["information"]["rules"]="$code";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
	}
else
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"⁉️┇يجب ان يكون العدد بين 1 إلى 600 ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة
",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);	
}
}
}
elseif( $rt && $text =="تثبيت"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) { bot('pinChatMessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$replyid
      ]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم تثبيت ⊱ الرسالة ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
elseif(  $text =="الغاء التثبيت"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) { bot('unpinChatMessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$replyid
      ]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم الغاء تثبيت ⊱ الرسالة ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}

 $idp == file_get_contents("data/$chat_id/bans.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$hzr = str_replace("حظر ", "$hzr", $text);
if($text == "حظر $hzr" and preg_match('/([0-9])/i',$hzr)){
file_put_contents("data/$chat_id/bans.txt",$sef);
$idp == file_get_contents("data/$chat_id/bans.txt");
$statusidd = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$hzr),true);
$statusid = $statusidd['result']['status'];
if($statusid != 'creator' && $statusid != 'administrator' && !in_array($hzr,$Dev) && !in_array($hzr,$manger) && !in_array($hzr,$admin_user) && !in_array($hzr,$mmyaz) && !in_array($hzr,$developer)) {
if ($statusid == "member"){
	  bot('banChatMember',[
   'user_id'=>$hzr,   
   'chat_id'=>$chat_id,
         ]);
          bot('kickChatMember',[
   'user_id'=>$hzr,   
   'chat_id'=>$chat_id,
   ]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » {$hzr}
👤┊تم حظره
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
$settings["banlist"][]="$hzr";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   } 
else
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📛¦ العضو لا يوجد
❕",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
   }
}
   else
   {
   bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📛¦ العضو من المستحيل علي حظره
❕",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
}
 //----//
$idp == file_get_contents("data/$chat_id/bans.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$hzrr = str_replace("الغاء حظر ", "$hzrr", $text);
if($text == "الغاء حظر $hzrr" and preg_match('/([0-9])/i',$hzrr)){
file_put_contents("data/$chat_id/bans.txt",$sef);
$idp == file_get_contents("data/$chat_id/bans.txt");
$statusidd = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$hzrr),true);
$statusid = $statusidd['result']['status'];
	  bot('unbanChatMember',[
   'user_id'=>$hzrr,   
   'chat_id'=>$chat_id,
         ]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » {$hzrr}
👤┊تم الغاء حظره
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
$key = array_search($hzrr,$settings["banlist"]);
unset($settings["banlist"][$key]);
$settings["banlist"] = array_values($settings["banlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
}

 if( $rt && $text == "حظر"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
	bot('banChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$re_id
      ]);
      bot('kickChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$re_id
]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » [$usew] 
🎫┊الايدي » {$re_id}
👤┊تم حظره من المجموعه
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
   } 
else	
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" لايمكنني تقييد الادمنية او المدراء او المطورين او المميزين",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
   }
}
 }
 if( $rt && $text == "الغاء الحظر"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev)) {
	bot('unbanChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$re_id
      ]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"🙍🏼‍♂┊العضو » [$usew] 
🎫┊الايدي » {$re_id}
👤┊تم الغاء حظره
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
   } 
else	
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" لايمكنني الغاء تقييد الادمنية او المدراء او المطورين او المميزين",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
   }
}
 }
	if($text == "ابلع" || $text == "طرد"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
	bot('kickChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$re_id
      ]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » [$usew] 
🎫┊الايدي » {$re_id}
👤┊تم طرده من المجموعه
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
   } 
else	
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>" لايمكنني طرد الادمنية او المدراء او المطورين او المميزين",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
   }
}
 }
$idp == file_get_contents("data/$chat_id/bans.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$trd = str_replace("طرد ", "$trd", $text);
if($text == "طرد $trd" and preg_match('/([0-9])/i',$trd)){
file_put_contents("data/$chat_id/bans.txt",$trd);
$idp == file_get_contents("data/$chat_id/bans.txt");
$statusidd = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$trd),true);
$statusid = $statusidd['result']['status'];
if($statusid != 'creator' && $statusid != 'administrator' && !in_array($sef,$Dev) && !in_array($sef,$manger) && !in_array($sef,$admin_user) && !in_array($sef,$mmyaz) && !in_array($sef,$developer)) {
if ($statusid == "member"){
	  bot('kickChatMember',[
   'user_id'=>$trd,   
   'chat_id'=>$chat_id,
         ]);
bot('sendmessage',[
	'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » {$trd}
👤┊تم طرده
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
	 'reply_markup'=>$inlinebutton,
   ]);
   } 
else
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📛¦ العضو لا يوجد
❕",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
   }
}
   else
   {
   bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📛¦ العضو من المستحيل علي طرده
❕",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
}
if( $rt && $text == "كتم"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
 
$add = $settings["information"]["added"];
if ($add == true){
   bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
         ]);
  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تم كتمه/تقييده
✓️
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$re_msgid,
]);
$settings["silentlist"][]="$re_id";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>" لايمكنني تقييد الادمنية او المدراء او  او المميزين",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
elseif (strpos($text  , "كتم لمدة ") !== false && $rt or strpos($text  , "تقييد لمدة ") !== false && $rt) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if ( $statusrt != 'creator' and !in_array($re_id,$mnchainu) && $statusrt != 'administrator' && !in_array($re_id,$Dev) && !in_array($re_id,$manger) && !in_array($re_id,$admin_user) && !in_array($re_id,$mmyaz) && !in_array($re_id,$developer)) {
$add = $settings["information"]["added"];
$we = str_replace(['كتم لمدة ',' تقييد لمدة'],'',$text );
if ($we <= 1000 && $we >= 1){
if ($add == true) {
$weplus = $we + 0;
 bot('sendmessage',[
 'chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تم كتمه لمدة $we دقيقه
✓️
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>false,
   'until_date'=>time()+$weplus*60,
         ]);
$settings["silentlist"][]="$re_id";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"خطا⚠️
➖➖➖➖➖➖
يجب اختيار عدد بين 1 الى 1000",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text'=>"لايمكنني تقييد الادمنية او المدراء او المطورين او المميزين",
'reply_markup'=>$inlinebutton,
   ]);
}
}
}
$idp == file_get_contents("data/$chat_id/bans.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$tq = str_replace("الغاء تقييد ", "$tq", $text);
if($text == "الغاء تقييد $tq" and preg_match('/([0-9])/i',$tq)){
file_put_contents("data/$chat_id/bans.txt",$tq);
$idp == file_get_contents("data/$chat_id/bans.txt");
$statusidd = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$tq),true);
$statusid = $statusidd['result']['status'];
  bot('restrictChatMember',[
   'user_id'=>$tq,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » {
$tq}
👤┊تم الغاء تقييده
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
  'reply_markup'=>$inlinebutton,
   ]);
$key = array_search($tq,$settings["silentlist"]);
unset($settings["silentlist"][$key]);
$settings["silentlist"] = array_values($settings["silentlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   } 
}
$idp == file_get_contents("data/$chat_id/bans.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
$ktmm= str_replace("الغاء كتم ", "$ktmm", $text);
if($text == "الغاء كتم $ktmm" and preg_match('/([0-9])/i',$ktmm)){
file_put_contents("data/$chat_id/bans.txt",$ktmm);
$idp == file_get_contents("data/$chat_id/bans.txt");
$statusidd = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$ktmm),true);
$statusid = $statusidd['result']['status'];
  bot('restrictChatMember',[
   'user_id'=>$ktmm,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
'text'=>"🙍🏼‍♂┊العضو » {$ktmm}
👤┊تم الغاء كتمه
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
  'reply_markup'=>$inlinebutton,
   ]);
$key = array_search($ktmm,$settings["silentlist"]);
unset($settings["silentlist"][$key]);
$settings["silentlist"] = array_values($settings["silentlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
   } 
}
if($text  == "الغاء تقييد" && $rt or $text  == "الغاء كتم" && $rt or $text  == "الغاء التقييد" && $rt){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('restrictChatMember',[
   'user_id'=>$re_id,   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
  bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"👤¦ العضو » [$usew]
🎫¦ الايدي » {[$re_id]}
🛠¦ تم الغاء كتمه/تقييده
✓️
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$re_msgid,
]);
$key = array_search($re_id,$settings["silentlist"]);
unset($settings["silentlist"][$key]);
$settings["silentlist"] = array_values($settings["silentlist"]); 
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}

if( $text  == "قائمة المقيدين" or $text == "المقيدين") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$silent = $settings["silentlist"];
for($z = 0;$z <= count($silent)-1;$z++){
$result = $result."[$silent[$z]](tg://user?id=$silent[$z])"."\n";
}
   bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📮┇قائمة المقيدين :
$result",
'parse_mode'=>"MarkDown",
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
if( $text  == "قائمة المكتومين" or $text == "المكتومين") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$silent = $settings["silentlist"];
for($z = 0;$z <= count($silent)-1;$z++){
$result = $result."[$silent[$z]](tg://user?id=$silent[$z])"."\n";
}
   bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
📮┇قائمة المكتومين :
$result",
'parse_
mode'=>"MarkDown",
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
if( $text  == "مسح المكتومين" or $text == "مسح المكاتيم") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$silent = $settings["silentlist"];
for($z = 0;$z <= count($silent)-1;$z++){
 bot('restrictChatMember',[
   'user_id'=>$silent[$z],   
   'chat_id'=>$chat_id,
   'can_post_messages'=>true,
   'can_add_web_page_previews'=>false,
   'can_send_other_messages'=>true,
   'can_send_media_messages'=>true,
         ]);
}
   bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"  
📬┊بواسطة $keees
👤┊تم تنظيف سلة المكتومين
➖
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
unset($settings["silentlist"]);
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
🔘┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}

###################################################################
if($text == "صيح للادمنيه" or $text == "تاك الادمنية"){
$up = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatAdministrators?chat_id=".$chat_id),true);
  $result = $up['result'];
  foreach($result as $key=>$value){
    $found = $result[$key]['status'];
    if($found == "creator"){
      $owner = $result[$key]['user']['id'];
   $owner2 = $result[$key]['user
   ']['username'];
    }
if($found == "administrator"){
if($result[$key]['user']['first_name'] == true){
$innames = str_replace(['[',']'],'',$result[$key]['user']['username']);
$msg = $msg.""."❉"."[@$innames]";
}
  }
   }
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
• ياأدمنيه تعالو في واحد محتاج لكم 🙀 :-
@[".$result[$key]['user']['username']."]
$msg
",
'reply_to_message_id'=>$message_id,
'parse_mode'=>"MarkDown",
 ]);
 }

 //del
elseif( $rt && $text  == "حذف"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) { bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$re_msgid
    ]);
	 bot('deletemessage',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id
    ]);
 }
}
// rmsg
elseif ( strpos($text  , '/rmsg ') !== false or strpos($text  , 'تنظيف') !== false  ) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$num = str_replace(['/rmsg ','تنظيف'],'',$text );
if ($num <= 300 && $num >= 1){
$add = $settings["information"]["added"];
if ($add == true) {
for($i=$message_id; $i>=$message_id-$num; $i--){
bot('deletemessage',[
 'chat_id' => $chat_id,
 'message_id' =>$i,
              ]);
}
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text' =>"
📌┊❯ تم مسح ⊱*$num*⊰ من الرسائل
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_markup'=>$inlinebutton,
   ]);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
⁉️┇خطأ البوت لا يعمل بسبب عدم تفعيل البوت
??┇ارسل كلمة تفعيل لتفعيل البوت في المجموعة
",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text'=>"
⁉️┇يجب ان يكون العدد بين 1 إلى 300 ",
'reply_markup'=>$inlinebutton,
   ]);
}
}
}
//  setname
elseif (  strpos($text  , 'ضع اسم') !== false  ) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$newname= str_replace(['ضع اسم '],'',$text );
 bot('setChatTitle',[
    'chat_id'=>$chat_id,
    'title'=>$newname
      ]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
📌┊❯ تم وضع ⊱ اسم للمجموعة ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
 }
}

// link
 elseif( $text =="الرابط"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {if ($tc == 'group' | $tc == 'supergroup'){  
$lockcmd = $settings["lock"]["cmd"];
if ($lockcmd == "مفتوح") {
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>"
🔖¦ رابـط الـمـجـمـوعه 💯
📌¦ $namegroup :

$getlinkde
",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
 }
 }
 }
else
{
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
bot('sendmessage',[
   'chat_id'=>$chat_id,
   'text'=>"
🔖¦ رابـط الـمـجـمـوعه 💯
📌¦ $namegroup :

$getlinkde
",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
   ]);
 }
 }

if($text  == "تفعيل مجاني" ) {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator'){
$url = file_get_contents("https://api.telegram.org/bot$token/getChatMembersCount?chat_id=$chat_id");
$getchat = json_decode($url, true);
$howmember = $getchat["result"];
$add = $settings["information"]["added"];
$dataadd = $settings["information"]["dataadded"];
if ($add == true) {
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
        📌┊❯ تم تفعيل ⊱ المجموعة ⊰
👨‍✈️╽❯  بواسطة [$from_id](tg://user?id=$from_id) 
سابقا 
",
  'reply_to_message_id'=>$message_id,
		  	  'reply_markup'=>json_encode([
    'inline_keyboard'=>[
 	[
['text'=>"🎉تابع جديدنا",'url'=>"https://t.me/MOHAMME8D"],['text'=>"$dataadd",'callback_data'=>"text"]
	  ],
   ]
   ])
     ]); 
}
else
{
if($howmember >= 1){
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"📌┊❯ تم تفعيل ⊱ المجموعة ⊰
👨‍✈️╽❯  بواسطة [$from_id](tg://user?id=$from_id) 

",
'reply_to_message_id'=>$message_id,
		
 ]); 
		        bot('sendmessage',[
            'chat_id'=>$Dev[0],
            'text'=>" تم اضافة المجموعة إلى قائمة المجموعات ✅
➖➖➖➖➖
🚩معلومات المجموعة :

🔅ايدي المجموعة : [$chat_id]

💭اسم المجموعة : [$namegroup]

", 
        ]); 
$dateadd = date('Y-m-d', time());
$dateadd2 = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$next_date = date('Y-m-d', strtotime($dateadd2 ." +999 day"));
        $settings = '{"lock": {
                "text": "مفتوح",
                "photo": "مفتوح",
                "link": "مفتوح",
                "tag": "مفتوح",
				"username": "مفتوح",
				"yhyauser": "مفتوح",
                "sticker": "مفتوح",
                "video": "مفتوح",
                "voice": "مفتوح",
                "audio": "مفتوح",
                "gif": "مفتوح",
                "bot": "مفتوح",
                "forward": "مفتوح",
                "document": "مفتوح",
                "tgservic": "مفتوح",
				"edit": "مفتوح",
				"reply": "مفتوح",
				"contact": "مفتوح",
				"location": "مفتوح",
				"gamess": "مفتوح",
				"editmd": "مفتوح",
				"cmd": "مفتوح",
				"mute_all": "مفتوح",
				"mute_all_time": "مفتوح",
				"fosh": "مفتوح",
				"lockauto": "مفتوح",
				"lockcharacter": "مفتوح",
				"video_msg": "مفتوح"
			},
			"information": {
            "added": "true",
			"welcome": "مفتوح",
			"add": "مفتوح",
			"rdodsg": "مقفول",
	        "markdown": "مفتوح",
			"lockchannel": "مفتوح",
			"hardmodebot": "مفتوح",
			"hardmodewarn": "كتم العضو ♨️",
			"charge": "999 يوم",
			"setadd": "3",
			"dataadded": "",
			"en": "مفتوح",
				"ar": "مفتوح",
			"expire": "",
			"textwelcome": "اهلا بك عزيزي",
			"rules": "غير مسجل",
			"msg": "",
			"timelock": "00:00",
			"timeunlock": "00:00",
			"pluscharacter": "300",
			"downcharacter": "0",
			"setwarn": "3"
			}
}';
        $settings = json_decode($settings,true);
		$settings["information"]["expire"]="$next_date";
		$settings["information"]["dataadded"]="$dateadd";
		$settings["information"]["msg_id"]="$message_id";
        $settings = json_encode($settings,true);
        file_put_contents("data/$chat_id.json",$settings);
$gpadd = fopen("data/group.txt",'a') or die("Unable to open file!");  
fwrite($gpadd, "اسم المجموعة : [$namegroup] | ايدي المجموعة : [$chat_id]\n");
fclose($gpadd);
}
else
{
if ($add != true) {
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"📍 عدد الاعضاء قليل جدا
➖➖
📌ليس لديك مايكفي م̷ـــِْن الاعضاء على. الاقل عضو واحد 
",
  'reply_to_message_id'=>$message_id,
		  	  'reply_markup'=>json_encode([
    'inline_keyboard'=>[
	 	[
['text'=>"📢 تابع جديدنا 📢",'url'=>"https://t.me/MOHAMME8D"]
	  ],
   ]
   ])
     ]); 
}
}
}
}
}
//add
elseif ( $text  == "تفعيل"){
if ($status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator'){
if ($tc == 'group' | $tc == 'supergroup'){
$add = $settings["information"]["added"];
if ($add != true) {
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📮¦ تـم تـفـعـيـل الـمـجـمـوعـه ✓️ 
👨🏽‍🔧¦ وتم رفع جمـيع آلآدمـنيهہ‌‌‏ آلگروب بآلبوت 
 ✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
		
 ]);  
 		        bot('sendmessage',[
            'chat_id'=>$Dev[0],
            'text'=>"تم اضافة مجموعة جديدةبواسطة المشرف ✅
➖➖➖➖➖
🚩معلومات المجموعة  :

🔅ايدي المجموعة : [$chat_id]

💭اسم المجموعة : [$namegroup]

🔖توسط : [ @$username ] 
", 
        ]); 
file_put_contents('group.txt',$chat_id."\n",FILE_APPEND);
$dateadd = date('Y-m-d', time());
$dateadd2 = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$next_date = date('Y-m-d', strtotime($dateadd2 ." +999 day"));
        $settings = '{"lock": {
                "text": "مفتوح",
                "photo": "مفتوح",
                "link": "مفتوح",
                "tag": "مفتوح",
				"username": "مفتوح",
                "sticker": "مفتوح",
                "video": "مفتوح",
                "voice": "مفتوح",
                "editmd": "مفتوح",
                "audio": "مفتوح",
                "yhyauser":"مفتوح",
                "gif": "مفتوح",
                "markdown": "مفتوح",
                "bot": "مفتوح",
                "forward": "مفتوح",
                "document": "مفتوح",
                "tgservic": "مفتوح",
				"edit": "مفتوح",
				"reply": "مفتوح",
				"en": "مفتوح",
				"ar": "مفتوح",
				"contact": "مفتوح",
				"rdodsg": "مفتوح",
				"location": "مفتوح",
				"gamess": "مفتوح",
				"cmd": "مفتوح",
				"mute_all": "مفتوح",
				"mute_all_time": "مفتوح",
				"fosh": "مفتوح",
				"lockauto": "مفتوح",
				"lockcharacter": "مفتوح",
				"video_msg": "مفتوح"
			},
			"information": {
            "added": "true",
			"welcome": "مفتوح",
			"add": "مفتوح",
			"lockchannel": "مفتوح",
			"hardmodebot": "مفتوح",
			"hardmodewarn": "كتم العضو ♨️",
			"charge": "999 يوم",
			"setadd": "3",
			"dataadded": "",
			"expire": "",
			"msg": "",
			"timelock": "00:00",
			"timeunlock": "00:00",
			"pluscharacter": "300",
			"downcharacter": "0",
			"textwelcome": "اهلا بك عزيزي",
			"rules": "غير مسجل",
			"setwarn": "3"
			}
}';
        $settings = json_decode($settings,true);
		$settings["information"]["expire"]="$next_date";
		$settings["information"]["dataadded"]="$dateadd";
		$settings["information"]["msg_id"]="$message_id";
        $settings = json_encode($settings,true);
        file_put_contents("data/$chat_id.json",$settings);
$gpadd = fopen("data/group.txt",'a') or die("Unable to open file!");  
fwrite($gpadd, "اسم المجموعة : [$namegroup] | ايدي المجموعة : [$chat_id]\n");
fclose($gpadd);
}
else
{
$dataadd = $settings["information"]["dataadded"];
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📮¦ تـم تـفـعـيـل الـمـجـمـوعـه ✓️ 
👨🏽‍🔧¦ وتم رفع جمـيع آلآدمـنيهہ‌‌‏ آلگروب بآلبوت 
 ✓
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
     ]); 
}
}
}
}
//automatic
elseif ($text  == "قفل الكل"  or $text  == "automatic" or $text  == "قفل كل") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {if ($tc == 'group' | $tc == 'supergroup'){
$add = $settings["information"]["added"];
if ($add == true) {
bot('sendMessage',[
        	'chat_id'=>$chat_id,
        	'text'=>"
📌┊❯ تم قفل ⊱ الكل ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
		$settings["lock"]["link"]="مقفول";
		$settings["lock"]["username"]="مقفول";
		$settings["lock"]["bot"]="مقفول";
		$settings["lock"]["forward"]="مقفول";
		$settings["lock"]["tgservices"]="مقفول";
		$settings["lock"]["contact"]="مقفول";
        $settings = json_encode($settings,true);
        file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 يجب تفعيل البوت في المجموعة

ℹ️ يمكنك تفعيل البوت في مجموعة مع امر تفعيل مجاني",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
}

elseif( $text =="unmute all" or $text =="فتح الكل"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم فتح ⊱ الكل ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["lock"]["mute_all"]="مفتوح";
$settings["lock"]["mute_all_time"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
	}
}
}

// setwelcome
if (strpos($text  , "وضع ترحيب ") !== false  ) {
if ($status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev)) {
$add = $settings["information"]["added"];
if ($add == true) {
$we = str_replace(['وضع ترحيب '],'',$text );
$plus = mb_strlen("$we");
if($plus < 600) {
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم وضع ⊱ ترحيب ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 

",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["information"]["textwelcome"]="$we";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
	}
else
{
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لقد ارسلت رسالة تحتوي600 حرف لٱ يمكنك ارسال اكثر م̷ـــِْن 600 حرف",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 يجب تفعيل البوت في المجموعة

ℹ️ يمكنك تفعيل البوت في مجموعة مع امر تفعيل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);	
}
}
}
elseif ($text == "الترحيب") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
	$text = $settings["information"]["textwelcome"];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
$text
",  'reply_to_message_id'=>$message_id,'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 ]);
$settings["information"]["welcome"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}

}
}
// welcome enbale and disable
elseif ( $text  == "تفعيل الترحيب") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
$text = $settings["information"]["textwelcome"];
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📌┊❯ تم تفعيل ⊱ الترحيب ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["information"]["welcome"]="مقفول";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 يجب تفعيل البوت في المجموعة

ℹ️ يمكنك تفعيل البوت في مجموعة مع امر تفعيل مجاني",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}
elseif ( $text  == "تعطيل الترحيب") {
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
📌┊❯ تم تعطيل ⊱ الترحيب ⊰
👨‍✈️╽❯ بواسطة [$from_id](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
$settings["information"]["welcome"]="مفتوح";
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 يجب تفعيل البوت في المجموعة

ℹ️ يمكنك تفعيل البوت في مجموعة مع امر تفعيل مجاني",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
}
}
}

if($text =="الاوامر" or $text =="مساعدة" or $text =="مساعده"){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
🔘¦ مـسـآرت آلآوآمـر آلعآمـهہ‌‏

🔐¦ آوآمـر آلـقـفـل ↜م1↝
👮‍♂¦ آوآمـر آلآدآرهہ‌‏ ↜م2↝
⚙¦ آوآمـر آعدآدآت ↜م3↝
📟¦ آوآمـر آلرفع و آلتنزيل ↜م4↝
😹¦اوامر التحشيش 😂 ↜م5↝
💤¦ اوامر الرد ↜لـعرض آعدادات الردود↝
-----
مطور البوت  $user_admin

",      
    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}

if($text =="م1" ){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  🛡¦ ٱوٱمـر ٱلحمـٱيۿ ✓
┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏
   🔐¦ قفـل «» لقفـل امر ✓
   🔓¦ فتـح «» لفتـح امر ✓
┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗
┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏
💥¦ الـروابـط       «» الـمـعـرفات •
   💥¦ الـبـوتـات       «» الـتـوجـيـه •
   💥¦ المتحركه       «» الــمـلـفـات •
   💥¦ الــصــور        «» الـملـصقات •
   💥¦ الفيـديـو       «» الالــعـــــاب • 
   💥¦ الدردشـه       «» الـتـوجــيـه •
   💥¦ الموسيقى     «» الـبـصــمـات •
   💥¦ الـجـهــات     «» الـمـاركداون •
   💥¦ الـعـربـيـه      «» الانـكـلـيـزيه •
   💥¦ الاعـضــاء     «» الـــتــكــــرار •
   💥¦ تعديل الميديا «» الـتـعـديــــل •
   💥¦ الكـلايـش      «» الاشــعــارات •
   💥¦ الـكـل           «» الـــمــواقــــع •
   💥¦ الاشعارات     «» الـــــــــــــــرد •
   💥¦ السيئات       «» الــــــكــــــــل •  
┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗

┓ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┏
  💥¦ تقييد مدة + عدد الدقائق 
┛ـ⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯⋯ـ┗
مطور البوت  $user_admin

",
    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}

if($text =="م2"  ){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
- اهـلا بـك فـي اوامـر الأعدادات المتقدمة
🔰¦ تفعيل الايدي  ⊱ لتفعيل الايدي  ⊰
🔰¦ تعطيل الايدي  ⊱ لتعطيل الايدي  ⊰
🔰¦ تعين الايدي ⊰ لتعين الايدي    ⊱
🔰¦ مسح الايدي ⊰ لمسح الايدي    ⊱
🔰¦ تفعيل الزخرفة  ⊱ لتفعيل الزخرفة  ⊰
🔰¦ تعطيل الزخرفة  ⊱ لتعطيل الزخرفة  ⊰
🔰¦ تفعيل اطردني  ⊱ لتفعيل اطردني  ⊰
🔰¦ تعطيل اطردني  ⊱ لتعطيل اطردني  ⊰
🔰¦ تفعيل الترحيب  ⊱ لتشغل ترحيب مجموعة ⊰
🔰¦ تعطيل الترحيب ⊱لتعطيل ترحيب مجموعة ⊰
🔰¦ وضع ترحيب + نص ⊱ لوضع ترحيب ⊰
👨‍🎤¦ الترحيب ⊱ لعرض ترحيب مجموعة ⊰
⚠️¦ تفعيل الاشتراك الاجباري  ⊱ لجبر بالاشتراك ⊰
⚠️¦ تعطيل الاشتراك الاجباري ⊱ للسماح بالتكلم ⊰
⚠️¦ وضع قناة + المعرف ⊱ لضبط قناة جديدة ⊰
🚸¦ تقييد ⊱ بالرد ⊰ 
🚸¦ الغاء تقييد ⊱ بالرد ⊰ 
🚸¦ قائمة المقيدين  ⊱ لعرض المقيدين ⊰ 
🚸¦ مسح المقيدين  ⊱ لمسح المقيدين ⊰ 
🚸¦ حظر ⊱ بالرد  الايدي  المعرف ⊰ 
🚸¦ الغاء الحظر ⊱ بالرد  الايدي  المعرف ⊰ 
🚸¦ المحظورين  ⊱ لعرض المحظورين ⊰ 
🚸¦ مسح المحظورين  ⊱ لمسح محظورين ⊰ 
مطور البوت  $user_admin

",                                
    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}
if($text =="م3"  ){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
📝¦ وضع قوانين + نص ⊱ لوضع قوانين ⊰ 
📝¦ وضع الاعضاء + العدد ⊱ لتحدد عدد لاضافة ⊰ 
📝¦ وضع كلايش + العدد  ⊱ لتحدد رسالة ⊰ 

🔞¦ فلتر  + الكلمة ⊱ لمنع ارسالها ⊰ 
🔞¦ الغاء فلتر + الكلمة ⊱ لالغاء منعها ⊰ 
🔞¦ قائمة المنع ⊱ لاظهار الممنوعات ⊰ 
🔞¦ مسح قائمة المنع ⊱ لحذف قائمة المنع ⊰ 

📌¦ تثبيت ⊱ بالرد على الرسالة لتثبيتها ⊰ 
📌¦ الغاء التثبيت ⊱ لالغاء تثبيت الرسالة ⊰ 
👮‍♂¦ رفع مشرف ⊱ بالرد على عضو لرفعه مشرف ⊰ 
👮‍♂¦ تنزيل مشرف ⊱ بالرد على العضو لتنزيله ⊰
👮‍♂¦ الادمنية ⊱ لإظهار الأدمنية في المجموعة ⊰
🦁¦الاعضاء⊰ لعرض الاعضاء ⊰المجموعه⊰
🤷‍♂️¦تاك⊰بالرد على العضو⊰
مطور البوت  $user_admin

",
    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}
if($text =="م4"  ){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
📋¦ قوانين  ⊱ لعرض قوانين ⊰ 
〽️¦ المطورين ⊱ لعرض المطورين ⊰ 
〽️¦ الادمنية ⊱ لعرض الادمنية ⊰ 
〽️¦ المدراء  ⊱ لعرض المدراء ⊰ 
〽️¦ المميزين  ⊱ لعرض المميزين ⊰ 
〽️¦ ⊰ مسح المطورين لمسح المطورين⊰ 
🗑¦ مسح المدراء  ⊱ لمسح المدراء ⊰ 
🗑¦ مسح الادمنيه ⊱ لمسح الادمنية ⊰ 
🗑¦ مسح المميزين ⊱ لمسح المميزين ⊰ 

💢¦ ⊰ رفع مطور لرفع العضو مطور ⊰ 
💢¦ ⊰ تنزيل  مطور لتنزيل  العضو   ⊰ 
💢¦ رفع ادمن ⊱ لرفع العضو ادمن في البوت ⊰ 
💢¦ تنزيل ادمن ⊱ لتنزيله من الادمنيه ⊰ 
💢¦ رفع مدير ⊱ لرفعه مدير في البوت ⊰ 
💢¦ تنزيل مدير ⊱ لتنزيله من المدراء  ⊰
💢¦ رفع مميز ⊱ لرفعه مميز في البوت ⊰ 
💢¦ تنزيل مميز ⊱ لتنزيله من المميزين  ⊰
💯¦ تنظيف  ⊱ + العدد لتنظيف المجموعه ⊰
💯¦ حذف ⊱ بالرد على رسالة لمسحها ⊰
💯¦ الاعدادات ⊱ لعرض الاعدادات ⊰
مطور البوت  $user_admin
",

    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}
if($text =="اوامر الرد"  ){
	if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {	if ($tc == 'group' | $tc == 'supergroup'){  
	$add = $settings["information"]["added"];
if ($add == true) {
  	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
  🔊¦ تفعيل الردود  ⊱ لتفعيل الردود ⊰ 
🔊¦ تعطيل الردود ⊱ لتعطيل الردود ⊰ 
🔉¦ الردود  ⊱ لعرض الردود ⊰ 
🔉¦ مسح الردود  ⊱ لمسح الردود ⊰ 

📢¦ اضف رد   ⊱ لاضافة الرد بجميع الميديا ⊰ 
📢¦ حذف الرد  ⊱ لحذف رد معين ⊰ 
مطور البوت  $user_admin

",
    'reply_to_message_id'=>$message_id,
  	]);
  	}
else
{
bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"📍 لم يتم تفعيل البوت في المجموعة ! م̷ـــِْن فضلك قم بتفغيل البوت بإرسال
ℹ️ `تفعيل ` البوت يتم تفعيله بشكل مجاني ",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
    }	
  }
	}
}

$user          = $update->message->from->username;
$s = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$bot_id);
$ss = json_decode($s, true);
$bot = $ss['result']['status'];


mkdir("banduser");
$get_Busers = file_get_contents("banduser/$chat_id.txt");
$get_Buser = explode("\n",$get_Busers);

$kick = explode(" " ,$text);

if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if($kick[0] == "طرد" || $kick[0] == "حظر" and isset($kick[1])){
$text = str_replace(['حظر ','طرد '],'',$text);
$stat = file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$text&user_id=".$text);
$statjson = json_decode($stat, true);
$name = $statjson['result']['user']['first_name'];
$username = $statjson['result']['user']['username'];
$id = $statjson['result']['user']['id'];

if($text != $sudo && $text != $user_admin && !in_array($text,$Dev) and !in_array($text,$manger) and !in_array($text,$developer) and !in_array($text,$mmyaz) and !in_array($text,$admin_user) and !in_array($text,$Dev)){
if(strpos($text ,"@") !== false and !in_array($text,$get_Buser)){
file_put_contents("banduser/$chat_id.txt","\n" . $text ."\n" , FILE_APPEND);}
if($stat !== false and !in_array("@$username",$get_Buser)){
file_put_contents("banduser/$chat_id.txt","\n" . "@$username" ."\n" , FILE_APPEND);}

bot('KickChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$id
  ]);
bot('sendmessage', [
 'chat_id' => $chat_id,
 'text'=>"
💬┇العضو ~⪼ *$text*
☑┇تم حظره بنجاح
",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id,
'disable_web_page_preview'=>true,
   ]);
}
}
}


if(in_array("@$user",$get_Buser)){
bot('KickChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$from_id,
]);
}


if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if($kick[0] == "الغاء" and $kick[1] == "حظر" and isset($kick[2])){
$text = str_replace('الغاء حظر ','',$text);

$stat = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$text&user_id=".$text);
$statjson = json_decode($stat, true);
$name = $statjson['result']['user']['first_name'];
$username = $statjson['result']['user']['username'];
$id = $statjson['result']['user']['id'];

if($stat != false and in_array("@$username",$get_Buser)){
$str2 = str_replace("@$username",'',$get_Busers);
$ex2 = explode("\n",$str2);
file_put_contents("banduser/$chat_id.txt",$ex2);}

if(strpos($text ,"@") !== false and in_array($text,$get_Buser)){
$str = str_replace("$text",'',$get_Busers);
$ex = explode("\n",$str);
file_put_contents("banduser/$chat_id.txt",$ex);}

bot('promoteChatMember',[
        'chat_id'=>$chat_id,
        'user_id'=>$id,
        'can_send_messages'=>true,
  ]);
bot('sendmessage', [
 'chat_id' => $chat_id,
 'text'=>"
💬┇العضو ~⪼ $text
☑┇تم الغاء حظره بنجاح
",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id,
'disable_web_page_preview'=>true,
   ]);
}
if($text == "مسح المحظورين"){
file_put_contents("banduser/$chat_id.txt","");
bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"🌤¦ تم مسحّ قائمه المحظورين ،🦄'",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id,
'disable_web_page_preview'=>true,
]);
}
}


if($text == "المحظورين" and $get_Busers != NULL || $get_Busers != ""){
bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"☑️¦ قائمه الاعضاء المحظورين :
[$get_Busers]",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id,
'disable_web_page_preview'=>true,
]);
}
if($text == "المحظورين" and $get_Busers == NULL || $get_Busers == ""){
bot("SendMessage",[
'chat_id'=>$chat_id,
'text'=>"🔰¦ لٱيوجد محظورين ،💘💘''",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id,
'disable_web_page_preview'=>true,
]);
}
if($text == "رابط حذف" or $text == "رابط الحذف" or $text == "اريد احذف الحساب" or $text == "ححذف"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ⸨ رابط حذف التلكرام ⸩ 🗑
➧  https://telegram.org/deactivate
⸺⸺⸺⸺⸺⸺⸺
",
'reply_to_message_id'=>$message->message_id, 
]);
}
if( !in_array($from_id,$admin_user) and !in_array($from_id,$manger) and  !in_array($from_id,$developer)  and !in_array($from_id,$mmyaz) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" ){
if (in_array($from_id,$Dev) ){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » مطور اساسي 🎖",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$admin_user) and  !in_array($from_id,$developer)  and !in_array($from_id,$mmyaz) ){
if($text=="رتبتي" ){
if ( $status == "creator" or in_array($from_id,$mnchainu)){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » المنشئ 🎖",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$admin_user) and  !in_array($from_id,$developer)  and !in_array($from_id,$mmyaz) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" ){
if ( in_array($from_id,$manger)){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » مدير في البوت 🎖",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$developer) and  !in_array($from_id,$admin_user) and !in_array($from_id,$manger) and !in_array($from_id,$mmyaz) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" ){
if ($status == "administrator"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » مشرف 🎖",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$developer) and !in_array($from_id,$manger) and !in_array($from_id,$mmyaz) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" ){
if ( in_array($from_id,$admin_user)){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » ادمن في البوت 🎖",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$developer) and !in_array($from_id,$manger) and !in_array($from_id,$admin_user) and !in_array($from_id,$mmyaz) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" and  $status == "member"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » فقط عضو 🙍🏼‍♂️",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
if( !in_array($from_id,$Dev) and !in_array($from_id,$developer) and !in_array($from_id,$manger) and !in_array($from_id,$admin_user) and !in_array($from_id,$mnchainu)){
if($text=="رتبتي" ){
if (in_array($from_id,$mmyaz)){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"🎫¦ رتبتك » عضو مميز 🙍🏼‍♂️",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
}
if($text =="السورس" || $text =="سورس"){
	bot('sendmessage',[
	'chat_id'=>$chat_id,
	'text'=>"
👨‍✈️❉ اهلا بك عزيزي في سورس ابو كمال 💢❉ السورس الاول بلغه php 💢❉ السورس الاول اكتمالا في سوريا و الشرق الأوسط 💢❉ لايحتاج سرفرات او VPS 💢❉ سريع جدا ومميزات خياليه👮❉ لشراء بوت راسلني @$KKYKKN
",
            ]);
        }
//------------ كود ايديي وايديه اضافتي الدوعني ----------//
if ($text== 'ايديي' ){
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"ايديك » {`$from_id`}",
    'parse_mode'=>'markdown',
'reply_to_message_id'=>$message_id,
    ]);
}
if ($rt && $text== 'ايديه' ){
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"ايديه » {`$re_id`}",
    'parse_mode'=>'markdown',
'reply_to_message_id'=>$message_id,
    ]);
}
$id = file_get_contents('id.txt');
if($id == "✓"){
$namw = $message->new_chat_member->first_name;
$nam = $message->new_chat_member->last_name;
$idw = $message->new_chat_member->id;
$usw = $message->new_chat_member->username;
$Datauser = $update->callback_query->from->username;
$Dataid = $update->callback_query->from->id;
$chat_id2 = $update->callback_query->message->chat->id;
mkdir("Ali");
mkdir("Ali/$chat_id");
$get = file_get_contents("Ali/$chat_id2/$Dataid.txt");
if($message->new_chat_member){
bot('restrictChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$idw,
]);
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
*👤¦ العضو » *[@$usw]*
🎫¦ الايدي » *[$idw](tg://user?id=$idw)*
🛠¦ تمت تقييدك بواسطة البوت اضغط على زر انا لست روبوت
✓️
*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[["text"=>"انا لست ربوت.","callback_data"=>"unban-$idw"]],
]
])
]);
file_put_contents("Ali/$chat_id/$from_id.txt",$idw);
}
$Ali = explode('-', $data);
if($data == "unban-$Ali[1]" and $get == $Dataid){
bot('promoteChatMember',[
'chat_id'=>$chat_id2,
'user_id'=>$Ali[1],
'can_send_messages'=>true,
]);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$update->callback_query->message->message_id,
'text'=>"⚜️¦ عزيزي » [@$Datauser] ؛ [$Dataid](tg://user?id=$Dataid).
💘¦ تم الغاء تقيدك بنجاح انت لست روبوت بالفعل.",
'parse_mode'=>"MarkDown",
]);
unlink("Ali/$chat_id2/$Dataid.txt");
}}
elseif( $text =="تفعيل التحقق"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"🙋🏼‍♂┊اهلا عزيزي [$info](tg://user?id=$from_id)
📬┊تم تفعيل التحقق بنجاح
➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
file_put_contents('id.txt',✓);
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
}
if( $text =="تعطيل التحقق"){
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {$add = $settings["information"]["added"];
if ($add == true) {
 bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"🙋🏼‍♂┊اهلا عزيزي [$info](tg://user?id=$from_id)
📬┊تم تعطيل التحقق بنجاح
➺
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 file_put_contents('id.txt',✘);
$settings = json_encode($settings,true);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"يجب تفعيل البوت في المجموعة قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
  'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,
 ]);
 }
}
}



if($text == "تحديث السورس"  || $text == "تحديث" || $text == "تحديث البوت" || $text == "تحديث سورس" and in_array($from_id,$Dev) or in_array($from_id,$devlopers)){
 bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>'⬜️⬜️⬜️⬜️⬜️⬜️⬜️⬜️0%
Open Games.php ...
• Updateing ...',
'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id,
 'text'=>'⬛️⬜️⬜️⬜️⬜️⬜️⬜️⬜️10%
• Updateing ...
Open kickme.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬜️⬜️⬜️⬜️⬜️⬜️20%
• Updateing ...
Open Orders.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(10);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬜️⬜️⬜️⬜️⬜️30%
• Updateing ...
Open bot.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️🔳⬜️⬜️⬜️⬜️40%
• Updateing ...
Open id.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬜️⬜️⬜️⬜️50%
• Updateing ...
Open photoshop.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬜️⬜️⬜️60%
• Updateing ...
Open Hello.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️▪️⬜️⬜️70%
• Updateing ...
Open welcome.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬛️⬜️⬜️80%
• Updateing ...
Open replys.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬛️⬛️⬜️90%
• Updateing ...
Open fun.php ...',
 'reply_to_message_id'=>$message->message_id, 

 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬛️⬛️⬛️100%
• Updateing ...
..',
 'reply_to_message_id'=>$message->message_id, 
 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬛️⬛️⬛️100%
• Updateing ...
...',
 'reply_to_message_id'=>$message->message_id, 
 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>'⬛️⬛️⬛️⬛️⬛️⬛️⬛️⬛️100%
• Updateing ...
....',
 'reply_to_message_id'=>$message->message_id, 
 ]);
 sleep(1);
 bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id + 1,
 'text'=>
 "*👨‍✈️ ❉تم تحديث البوت🔱*",
  'parse_mode'=>"MARKDOWN",
  'reply_to_message_id'=>$message->message_id, 

 ]);
 }
//*******************//
$update     = json_decode(file_get_contents('php://input'));
$message = $update->message;
$message_id = $update->message->message_id;
$text           = $message->text;
$chat_id     = $message->chat->id;
$user          = $update->message->from->username;
$sudo         = $Dev; // ايديك .
$user_admin  = "@$XIXIJ"; // حط معرفك
$re         = $update->message->reply_to_message;
$re_id      = $update->message->reply_to_message->from->id;
$re_user    = $update->message->reply_to_message->from->username;
$re_msgid   = $update->message->reply_to_message->message_id;
$type       = $update->message->chat->type;
$from_id     = $message->from->id;
$from_user = $message->from->username;
$id   = $message->from->id; 
$_user = $message->from->username; 
$user = "[$_user]";
$name = $message->from->first_name; 
$get             = file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$info            = json_decode($get, true);
$JJ117        = $info['result']['status'];
if($message){
$msgs = json_decode(file_get_contents('msgs.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+1);}
 if($text == "موقعي" || $text =="معلوماتي" and $from_id == $sudo){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"*👨🏽‍🔧¦ اهـلا بـك عزيزي في معلوماتك 🥀 
ـ.——————————
🗯¦ الاســم •⊱{ $name }⊰•
💠¦ المعرف •⊱* @$user *⊰•
⚜️¦ الايـدي •⊱ {* `$from_id` *} ⊰•
🚸¦ رتبتــك •⊱ مطور اساسي 👨🏻‍✈️  ⊰•
🔰¦ ايدي المجموعة •⊱ {* `$chat_id` *} ⊰•
ـ.——————————
 •⊱ { الاحـصـائـيـات الـرسـائـل } ⊰•
💬¦ رسائلك ~ {* ".$msgs['msgs'][$chat_id][$from_id]." *}

ـ.——————————
👨🏻‍💻¦ مـطـور البوت •⊱* $user_admin *⊰•*",
"parse_mode"=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, 
]);
}
if($text == "موقعي" || $text =="معلوماتي" and in_array($from_id,$dev)){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"*👨🏽‍🔧¦ اهـلا بـك عزيزي في معلوماتك 🥀 
ـ.——————————
🗯¦ الاســم •⊱{ $name }⊰•
💠¦ المعرف •⊱* @$user *⊰•
⚜️¦ الايـدي •⊱ {* `$from_id` *} ⊰•
🚸¦ رتبتــك •⊱ مطور البوت 👨🏻‍  ⊰•
🔰¦ ايدي المجموعة •⊱ {* `$chat_id` *} ⊰•
ـ.——————————
 •⊱ { الاحـصـائـيـات الـرسـائـل } ⊰•
💬¦ رسائلك ~ {* ".$msgs['msgs'][$chat_id][$from_id]." *}

ـ.——————————
👨🏻‍💻¦ مـطـور البوت •⊱* $user_admin *⊰•*",
"parse_mode"=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, 
]);
}
if($from_id != $sudo and !in_array($from_id,$dev)){
if($text=="موقعي" || $text =="معلوماتي" and $JJ117 == "creator"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"*👨🏽‍🔧¦ اهـلا بـك عزيزي في معلوماتك 🥀 
ـ.——————————
🗯¦ الاســم •⊱{ $name }⊰•
💠¦ المعرف •⊱* @$user *⊰•
⚜️¦ الايـدي •⊱ {* `$from_id` *} ⊰•
🚸¦ رتبتــك •⊱ المنشئ 🏌🏾‍♂ ⊰•
🔰¦ ايدي المجموعة •⊱ {* `$chat_id` *} ⊰•
ـ.——————————
 •⊱ { الاحـصـائـيـات الـرسـائـل } ⊰•
💬¦ رسائلك ~ {* ".$msgs['msgs'][$chat_id][$from_id]." *}

ـ.——————————
👨🏻‍💻¦ مـطـور البوت •⊱* $user_admin *⊰•*",
"parse_mode"=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, 
]);
}
if($text == "موقعي" || $text =="معلوماتي" and  $JJ117 == "administrator"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"*👨🏽‍🔧¦ اهـلا بـك عزيزي في معلوماتك 🥀 
ـ.——————————
🗯¦ الاســم •⊱{ $name }⊰•
💠¦ المعرف •⊱* @$user *⊰•
⚜️¦ الايـدي •⊱ {* `$from_id` *} ⊰•
🚸¦ رتبتــك •⊱ ادمن البوت 🤺 ⊰•
🔰¦ ايدي المجموعة •⊱ {* `$chat_id` *} ⊰•
ـ.——————————
 •⊱ { الاحـصـائـيـات الـرسـائـل } ⊰•
💬¦ رسائلك ~ {* ".$msgs['msgs'][$chat_id][$from_id]." *}

ـ.——————————
👨🏻‍💻¦ مـطـور البوت •⊱* $user_admin *⊰•*",
"parse_mode"=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, 
]);
}
if($text == "موقعي" || $text =="معلوماتي" and  $JJ117 == "member"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"*👨🏽‍🔧¦ اهـلا بـك عزيزي في معلوماتك 🥀 
ـ.——————————
🗯¦ الاســم •⊱{ $name }⊰•
💠¦ المعرف •⊱* @$user *⊰•
⚜️¦ الايـدي •⊱ {* `$from_id` *} ⊰•
🚸¦ رتبتــك •⊱ عضو فقط 👶?? ⊰•
🔰¦ ايدي المجموعة •⊱ {* `$chat_id` *} ⊰•
ـ.——————————
 •⊱ { الاحـصـائـيـات الـرسـائـل } ⊰•
💬¦ رسائلك ~ {* ".$msgs['msgs'][$chat_id][$from_id]." *}

ـ.——————————
👨🏻‍??¦ مـطـور البوت •⊱* $user_admin *⊰•*",
"parse_mode"=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, 
]);
}
}
//============@ALDOANY===========//
$new = json_decode(file_get_contents('new.json'),true);
if($message->new_chat_member){
$new['new'][$chat_id][$from_id] = ($new['new'][$chat_id][$from_id]+1);
file_put_contents('new.json', json_encode($new));
}

if($new['new'][$chat_id][$from_id] == null){
$new = 0;
}else{
$new = $new['new'][$chat_id][$from_id];
}
if($text == 'جهاتي'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'جهاتك : '.$new,
]);
}
if($text == "اسمي" || $text == "اسميي"){
	bot("SendMessage",[
	'chat_id'=>$chat_id,
	'text'=>"
📮❉  اسمك » { $first_name }
",
'reply_to_message_id'=>$message->message_id,
	]);
	}
if(!$username){
$userd = "لايوجد يوزر 😐";
}elseif($username){
$userd = "@$username";
}
	if($text == "معرفي" || $text == "يوزري"){
	bot("SendMessage",[
	'chat_id'=>$chat_id,
	'text'=>"
📮❉  يوزرك » { $userd }
",
'reply_to_message_id'=>$message->message_id,
	]);
	}
 $Bots_Syria = str_replace("كشف ","$Bots_Syria",$text); 
if($text == "كشف $Bots_Syria"){
$Data_Syria = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$Bots_Syria"));
$Name_Syria =$Data_Syria->result->first_name;
$Id_Syria =$Data_Syria->result->id;
$user_Syria =$Data_Syria->result->username;
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
*• 👮‍♀ الأسم $Name_Syria
• 👥 المعرف @$user_Syria
• 🗣 الأيدي $Id_Syria*
",
'parse_mode'=>'MarkDown',
]);
}
mkdir("tag");
$user = $message->from->username;
$ftag = file_get_contents("tag/$chat_id.txt");
$tags = explode("\n",$ftag);
$chtag = $chat_id ."a";
if ( $text  and !in_array($id,$tags)){
file_put_contents("tag/$chat_id.txt","\n$id",FILE_APPEND);
file_put_contents("tag/$chtag.txt","\n𓆩 @$user 𓆪",FILE_APPEND);
}
$tagss = file_get_contents("tag/$chtag.txt");
if ( $text == "تاك" ){
bot ('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"📋¦قائمه الاعضاء :
 $tagss",
]);
}
$rep = $message->reply_to_message;

if(preg_match('/^(تاق)(.*)/',$text)){

 if($rep){

 $text = str_replace('سويتله تاك','',$text);

 bot('sendmessage',[

 'chat_id'=>$chat_id,

 'text'=>"[ تعال يصيحوك](tg://user?id=".$rep->from->id.")",

 'parse_mode'=>'markdown'

 ]);

}

}
$up = json_decode(file_get_contents("https://api.telegram.org/bot$API_KEY/getChatAdministrators?chat_id=".$chat_id),true);
  $result = $up['result']; 
$admins = "";
  foreach($result as $key=>$value){
    $found = array_search("administrator",$result[$key]);
    $found2 = array_search("creator",$result[$key]);
    if($found !== false or $found2 !== false){
      $admins = $admins."* ❲* @[".$result[$key]['user']['username']."] *❳* *»* *❲* ".$result[$key]['user']['id']." *❳*\n";
    }
  }


if ($settings["lock"]["kickme"] == "مقفول"){
$KickmeText = $update->message->text;
if($KickmeText == "اطردني"){
if ($tc == 'group' | $tc == 'supergroup'){
if ($status !=  creator and !in_array($from_id,$mnchainu)  && $status !=  administrator  && !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer) ){
 bot('SendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
📛❉ لايمكنني طردك بسبب تعطيل المدير لهاذا الامر !! ",
    ]);
 }
}
}
}
$text = $message->text;
mkdir("data/kickme");
mkdir("data/kickmelist");
$TTKTT = "$admmm";
$TTK       = $message->message_id;
$Kickmetxt = file_get_contents("data/$chat_id/kickme.txt");
$koin = file_get_contents("data/$chat_id/Kio.txt");
if ($text =="اطردني" or $text == "ادفرني" or $text == "مغادره" and $from_id != $TTKTT){
if ($settings["lock"]["kickme"] == "مفتوح"){
file_put_contents("data/$chat_id/kickme.txt","yes");
file_put_contents("data/$chat_id/Kio.txt",$from_id);
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• ارسل ( نعم ) ليتم طردك •
• ارسل ( لا ) لكي لايتم طردك •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
 }
 if($text == "نعم" && $Kickmetxt =="yes" and $from_id == $koin){ file_put_contents("kickme.txt","");
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
bot('KickChatMember',[
    'chat_id'=>$chat_id,
    'user_id'=>$from_id,
]);
bot('sendmessage',[
    'chat_id'=>$from_id,
    'text'=>
"
رابط المحموعه اللي طردت منها 👀
$getlinkde
",
]);
  bot("sendmessage",[
  "chat_id"=>$chat_id,
  "text" => "
📛❉ يلا مع اللسلامه
  ", 'parse_mode'=>"HTML",
  "reply_to_message_id"=>$TTK,
  ]);
file_put_contents("data/kickme/$chat_id.txt",$from_id . "\n" , FILE_APPEND);
file_put_contents("data/kickmelist/$chat_id.txt",".» @$username.". "\n" , FILE_APPEND);
  }
  if($text == "لا" && $Kickmetxt =="yes" and $from_id == $koin){ 
file_put_contents("kickme.txt","");
  bot("sendmessage",[
  "chat_id"=>$chat_id,
  "text" => "
• تم الغاء الامر •
  ", 'parse_mode'=>"HTML",
  "reply_to_message_id"=>$TTK,
  ]);
}
if ($text =="اطردني" and $from_id == $TTKTT){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك مطوري •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
if ($text =="اطردني" and $status == 'administrator'){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك لانك مشرف •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
if($from_id != $TTKTT){
if ($text =="اطردني" and $status == 'craetor'){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك لانك منشئ •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
 }
if($status == "member"){
if ($text =="اطردني" and in_array($from_id,$mmyaz)){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك لانك مميز •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
 }
if ($text =="اطردني" and in_array($from_id,$admin_user)){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك لانك ادمن •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }
 if ($text =="اطردني" and in_array($from_id,$manger)){
 bot("sendMessage",[
 "chat_id"=>$chat_id,
 "text"=>"
• لااستطيع طردك لانك مشرف •
 ",
 'parse_mode'=>"HTML",
 'reply_to_message_id'=>$TTK,
 ]);
 }



if($text == "تيست" or $text == "test" ){
if ( in_array($from_id,$Dev)){
if ($tc == 'group' | $tc == 'supergroup'){  
$add = $settings["information"]["added"];
if ($add == true) {
bot ('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
💯 البوت شـغــال 🚀
",
'reply_to_message_id'=>$message_id,
    ]);
    }

  }
}
}

#############################################################################################################################################################################
mkdir("data/$chat_id");
 if( $text=="مسح الايدي"){
  if ( in_array($from_id,$asase) or in_array($from_id,$cret) or in_array($from_id,$mnchainu) or in_array($from_id,$devs3) or in_array($from_id,$Dev)  or in_array($from_id,$developer)) {
  bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
🔰┇ تم مسح الايدي",
'reply_to_message_id'=>$message->message_id,
]);
file_put_contents("data/$chat_id/$chat_id.txt", "notset");
unlink("data/$chat_id/id.txt");
}
}
if(in_array($from_id,$Dev)){
$Tshakex_DVS = "مطور اساسي";
}elseif(in_array($from_id,$developer) ){
$Tshakex_DVS = "مطور البوت";
}elseif(in_array($from_id,$devs3) ){
$Tshakex_DVS = " مطور رتبه ثالثه  ";
}elseif(in_array($from_id,$asase)){
$Tshakex_DVS = "منشى اساسي";
}elseif(in_array($from_id,$cret) or in_array($from_id,$mnchainu)){
$Tshakex_DVS = "منشئ المجموعة";
}elseif(in_array($from_id,$manger) ){
$Tshakex_DVS = "مدير المجموعة";
}elseif(in_array($from_id,$admin_user) ){
$Tshakex_DVS = "ادمن في مجموعة";
}elseif(in_array($from_id,$mmyaz) ){
$Tshakex_DVS = "عضو مميز";
}elseif(!in_array($from_id,$Dev) or !in_array($from_id,$developer) or !in_array($from_id,$cret) or !in_array($from_id,$mnchainu) or $status !== "creator" or !in_array($from_id,$manger) or !in_array($from_id,$admin_user) or !in_array($from_id,$mmyaz)){
$Tshakex_DVS = "فقط عضو";
}
if(!$username){
$usr = "لا يوجد يوزر";
}elseif($username){
$usr = "@$username";
}
$p_pppp12 = file_get_contents("data/$chat_id/$chat_id.txt");
$tshake_id_set = file_get_contents("data/$chat_id/$from_id.txt");
if ( in_array($from_id,$asase) or in_array($from_id,$cret) or in_array($from_id,$mnchainu) or in_array($from_id,$devs3) or in_array($from_id,$Dev)  or in_array($from_id,$developer)) {
if($text == "تعين الايدي"){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" =>"
☑️┇ ارسل الان النص
☑️┇ يمكنك اضافه :
اسم المستخدم < { الاسم }
يوزر المستخدم < { اليوزر }
عدد الرسائل < { الرسائل }
ايدي المسخدم < { الايدي }
تفاعل المستخدم < { التفاعل }
نسبة التفاعل < { نسبةالتفاعل }
تقيم الصورة < { الصورة }
رتبة المستخدم < { الرتبة }
سكحات المستخدم < { السكحة }
مجوهرات المستخدم < { المجوهرات }
عدد صور المستخدم < { الصور }
",
'reply_to_message_id'=>$message_id

]);
file_put_contents("data/$chat_id/$from_id.txt", "set");
file_put_contents("data/$chat_id/$chat_id.txt", "set");
}}
if($text and $tshake_id_set == "set"){
  bot("sendmessage",[
  "chat_id"=>$chat_id,
  "text" =>"
  ☑️┇ تم حفض الايدي
  ",
  'reply_to_message_id'=>$message_id

  ]);
  unlink("data/$chat_id/$from_id.txt");
  file_put_contents("data/$chat_id/newid.txt", $text);
  file_put_contents("data/$chat_id/id.txt",'ok');
  }
if(in_array($from_id,$Dev)){
$Tshakex_DVS = "مطور اساسي";
}elseif(in_array($from_id,$developer) ){
$Tshakex_DVS = "مطور البوت";
}elseif(in_array($from_id,$devs3) ){
$Tshakex_DVS = " مطور رتبه ثالثه  ";
}elseif(in_array($from_id,$asase)){
$Tshakex_DVS = "منشى اساسي";
}elseif(in_array($from_id,$cret) or in_array($from_id,$mnchainu)){
$Tshakex_DVS = "منشئ المجموعة";
}elseif(in_array($from_id,$manger) ){
$Tshakex_DVS = "مدير المجموعة";
}elseif(in_array($from_id,$admin_user) ){
$Tshakex_DVS = "ادمن في مجموعة";
}elseif(in_array($from_id,$mmyaz) ){
$Tshakex_DVS = "عضو مميز";
}elseif(!in_array($from_id,$Dev) or !in_array($from_id,$developer) or !in_array($from_id,$cret) or !in_array($from_id,$mnchainu) or $status !== "creator" or !in_array($from_id,$manger) or !in_array($from_id,$admin_user) or !in_array($from_id,$mmyaz)){
$Tshakex_DVS = "فقط عضو";
}
if(!$username){
$usr = "لا يوجد يوزر";
}elseif($username){
$usr = "@$username";
}
  $edit = "0";
  $newid = file_get_contents("data/$chat_id/newid.txt");
  $count = count($newid); 
  $msgss = "".$msgs['msgs'][$chat_id][$from_id]."";
  $coin = "".$game['game'][$chat_id][$from_id]."";
  if($msgss > 3000){
$Free3 = array("1000% ","999% ","100% ",);
$tfa = array_rand($Free3,1);
}elseif($msgss > 500){
$Free3 = array('80% ','84% ',);
$tfa = array_rand($Free3,1);
}elseif($msgss > 1){
$Free3 = array('18% ','20% ','6% ',);
$tfa = array_rand($Free3,1);
}elseif($msgss > 200){
$Free3 = array("40% ","43% ",);
$tfa = array_rand($Free3,1);
}
if($msgss >= 500){
$tfa4 = array(
"ملك التفاعل 😱","اسطورة التفاعل 👏","تفاعل اسطوووووري 🎉"
);
$tfaarray = array_rand($tfa4, 1);
}elseif($msgss >= 300){
$tfa4 = array(
"تفاعل جيد 💖","متفاعل جدا 😌","تفاعل شبه جيد"
);
$tfaarray = array_rand($tfa4, 1);
}
elseif($msgss >= 200){
$tfa4 = array(
"تفاعل عادي 😢","تفاعلك يحتاج للتحسين","تفاعل متوسط 💔"
);
$tfaarray = array_rand($tfa4, 1);
}elseif($msgss >= 100){
$tfa1 = array(
"تفاعل tfa4 😬","تفاعل شبه زفت 👌","تحسن ملحوظ بتفاعلك 🚶"
);
$tfaarray = array_rand($tfa4, 1);
}
elseif($msgss <= 100){
$tfa4 = array(
"تفاعل زفت 👿","تفاعل يعبر عن صاحبه 😌","تفاعلك كتفاعل الاطفال👶"
);
$tfaarray = array_rand($tfa4, 1);
}
$photos = array(
"صورة تجنن 🤤","احلى من القمر 😍","نورك للسمااااا 💫","مو حلوة غيرها 😔","عجبتني الصورة 👍","غيرها ما حلوة 😖","ممكن خاص 🥺","منظر يجنن 🤤","صورة تجنن 🤤","احلى من القمر 😍","نورك للسمااااا 💫","مو حلوة غيرها 😔","عجبتني الصورة 👍","غيرها ما حلوة 😖","ممكن خاص 🥺","منظر يجنن 🤤"
);
$photos1 = array_rand($photos,1);
  $p_pppp = str_replace("الاسم","$name",$newid);
  $p_pppp = str_replace("اليوزر","@$username",$p_pppp);
  $p_pppp = str_replace("الايدي","$from_id",$p_pppp);
  $p_pppp = str_replace("الرتبة","$Tshakex_DVS",$p_pppp);
  $p_pppp = str_replace("الرسائل","$msgss",$p_pppp);
  $p_pppp = str_replace("المجوهرات","$coin",$p_pppp);
  $p_pppp = str_replace("السكحة","$edit",$p_pppp);
$p_pppp = str_replace("الصورة","$photos[$photos1]",$p_pppp);
  $p_pppp = str_replace("الصور","$count",$p_pppp);
  $p_pppp = str_replace("التفاعل","$tfa4[$tfaarray]",$p_pppp);
  $p_pppp = str_replace("نسبة التفاعل","$Free3[$tfa]",$p_pppp);
  $p_pppp12 = file_get_contents("data/$chat_id/$chat_id.txt");
if(!$rep && !$re  and $text == "ايدي" or $text == "الايدي" or $text == "/id" or $text == "/Id" or $text == "/ID" or $text == "/ld" or $text == 'id' or $text == "Id" or $text == "ld"  and $newid == null){
$yhyauser = $settings["lock"]["yhyauser"];
if ($yhyauser == "مفتوح") {
	if($okyhya != "ok"){
    $ss1aa = array_rand($active,1);
var_dump(
bot("sendphoto",[
  "chat_id"=>$chat_id,
  "caption"=>"
  🎢❉ صورتك » $photos[$photos1]
⚜️❉ اسمك »  ❨ [$first_name](tg://user?id=$from_id) ❩
🚸❉ معرفك »  ❨ @$username ❩
🏌️‍♂️❉ صورك »  ❨ $count ❩
🥇❉ رتبتك »  ❨  $Tshakex_DVS 👨🏻‍💻 ❩
🎗❉ تفاعلك » ( $tfa4[$tfaarray] )
📩🎗❉ نسبة تفاعلك » $Free3[$tfa]
🎲❉ ايديك »  ❨ $from_id  ❩
💰❉ نقاطك » ❨ ".$game['game'][$chat_id][$from_id]." ❩",
"photo"=>"$file_id",
'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message->message_id,
  ]));
  }else{
  	var_dump(
bot("sendphoto",[
  "chat_id"=>$chat_id,
  "caption"=>"$p_pppp",
"photo"=>"$file_id",
'parse_mode'=>'MarkDown', 'disable_web_page_preview'=>true,
  'reply_to_message_id'=>$message->message_id,
  ]));
  }
   }
}
if(!$rep && !$re  and $text == "ايدي" or $text == "الايدي" or $text == "/id" or $text == "/Id" or $text == "/ID" or $text == "/ld" or $text == 'id' or $text == "Id" or $text == "ld"  and $newid != "null"){
$yhyauser = $settings["lock"]["yhyauser"];
if ($yhyauser == "مفتوح") {
}else{
	$add = $settings["information"]["added"];
if ($add == true)
	bot('sendmessage',[
  	'chat_id'=>$chat_id,
  	'text'=>"
عذرا 😢 أمر الايدي معطل 
  "]);
	}
}

##################################################################################
$remsg = file_get_contents("rdod.txt");
if($text == "تفعيل الردود" ){
file_put_contents("rdod.txt","on");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"تم تفعيل الردود",
]); 
}
if($text == "تعطيل الردود" ){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"تم تعطيل الردود",
]); 
unlink("rdod.txt");
}


if($text == "دي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يمشوك بيهة هاي مطي"
]);
}
if($text == "🚶🐕"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دربالك ليعضك "
]);
}
if($text == "هه" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" ھہآيِٰہ ھہمٰ̲ہ تَہَٰسٰٰٓمٰ̲ہئ ضۜہٰٰحہٰٰڪٰྀہٰٰٖھہ☹️ " ,

]);
}
if($text == "جوعان" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" شِٰہٰٰبّہيِٰہڪٰྀہٰٰٖ شِٰہٰٰڪٰྀہٰٰٖد تَہَٰآڪٰྀہٰٰٖوِل وِمٰ̲ہآتَہَٰشِٰہٰٰبّہ؏ۤـہٰٰ😒 " ,

]);
}
if($text == "باي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" سلمنه ع اهلك كلهم😹 "
]);
}
if($text == "جكجاو" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" خٰ̐ہليِٰہنَِٰہٰة نَِٰہٰآخٰ̐ہوِذِ رآحہٰٰتَہَٰنَِٰہٰآ 😹🙊 " ,

]);
}
if($text == "جاوو" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" تَہََٰ؏ۤـہٰٰآّإآّإلّ آڪٰྀہٰٰٖلڪٰྀہٰٰٖ شِٰہٰٰيِٰہ قྀ̲ہٰٰٰبّہل لٱ تَہَٰروِحہٰٰ 🌝💛ِٰٰٰٰྀ " ,

]);
}
if($text == "كولي" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"آنَِٰہٰيِٰہ ضۜہٰٰآيِٰہجْۧھہ آبّہقྀ̲ہٰٰٰى ھہنَِٰہٰآ ☹️🚶‍♀ " ,

]);
}
if($text == "🙂" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" ؏ۤـہٰٰوِد صۛہٰٰآيِٰہر ثہٰٰڪٰྀہٰٰٖيِٰہل 😕 " ,

]);
}
if($text == "😕" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"ليِٰہشِٰہٰٰ ڪٰྀہٰٰٖآلبّہڪٰྀہٰٰٖ شِٰہٰٰڪٰྀہٰٰٖلڪٰྀہٰٰٖ مٰ̲ہوِ ؏ۤـہٰٰليِٰہنَِٰہٰھہ 🌝🎋 " ,

]);
}
if($text == "جوعانة" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" ٰٰ😒 تَہََٰ؏ۤـہٰٰآّإآّإلّيِٰہ آڪٰྀہٰٰٖليِٰہنَِٰہٰيِٰہ 😹🙄   " ,

]);
}
if($text == "ها وينج ها عفتيني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لا بس ضايجههه😔"
]);
}
if($text == "هلاوين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هلا خالتي😊😉☺️🥰😔"
]);
}
if($text == "??😔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك ضايج"
]);
}
if($text == "😔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبي الحلو ضايج"
]);
}
if($text ==   "حبيبتي" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" منو هاي 😱 تخوني 😔☹️"  ,

]);
}
if($text == "💔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبي كلبك مكسور يعمري ♥"
]);
}
if($text == "ضوجه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كٰ̲ۛكۛلٰشۢ ،🍿ֆۦ "
]);
}
if($text == "شبيكك 😕"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ضوجه "
]);
}
if($text == "نجبي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"احترم عزيزي"
]);
}
if($text == "احبج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"حبتك حيه ام راسين نشالله"
]);
}
if($text == "مخنوكة"and $remsg == "on"){
bot( sendaudio ,[
 chat_id =>$chat_id, 
 audio =>"شنو الخانكج",
 reply_to_message_id =>$message->message_id]);
}
if($text == "شكو ماكو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سلامتك",
'reply_to_message_id'=>$message->$message_id
]);
}
if($text == "شلونك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تمام",
'reply_to_message_id'=>$message->$message_id
]);
}
if($text == "انجب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكيد"
]);
}
if($text == "جذاب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لا"
]);
}
if($text == "ولي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اول شي اني مكاعد ببيتك "
]);
}
if($text == "😱"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خير خوفتني "
]);
}
if($text == "منو اكثر واحد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خالتك"
]);
}
if($text == "منو اكثر واحد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وك اسف 🙁"
]);
}
if($text == "كواد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عيب 😨�🔥"
]);
}
if($text == "قندره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😂بحلكك😂"
]);
}
if($text == "هههههه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دوم פـٍـٍبيبي"
]);
}
if($text == "☺️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكعد راحه سمير"
]);
}
if($text == "منور"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لا مو منور بومة "
]);
}
if($text == "🚶" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" مٰ̲ہتَہَٰڪٰྀہٰٰٖليِٰہ شِٰہٰٰ؏ۤـہٰٰنَِٰہٰدڪٰྀہٰٰٖ تَہَٰمٰ̲ہشِٰہٰٰيِٰہ لخٰ̐ہآطر آللھہ 🤔" ,

]);
}
if($text == "هلو" or $text == "هلاو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هلاوات نورت ❤️"
]);
}
if($text == "🙈"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خطيه اشكد يستحي 😉😉"
]);
}
if($text == "😐"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كبر لفك"
]);
}
if($text == "🚶"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وين جاي وين مولي"
]);
}
if($text == "😻"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ع شنو فرحان😒"
]);
}
if($text == "😞"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يمه فدوه ضايج الحلو🙊"
]);
}
if($text == "بمكن علاقه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دي😹سؤي ؤيه خالتك "
]);
}
if($text == "حبيتك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شنو من اول رد حبيتني😹😹"
]);
}
if($text == "مشتاقلك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انته ليش اجذب؟😹"
]);
}
if($text == "مشتاقلج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😹بدء الزحف😹"
]);
}
if($text == "شكد عمرك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اسف مرتبط😹"
]);
}
if($text == "🙄"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عدل عيؤنك لصير احول😐"
]);
}
if($text == "خره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بـحـلكڪ😒💦 "
]);
}

if($text == "تعال"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وين اجي😕 "
]);
}
if($text == "مساء الخير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" مساء النؤر حياتي "
]);
}

if($text == "تصبحون ع خير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وانته من اهلو "
]);
}
if($text == "هاي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" هايات يرؤحي🙈😻"
]);
}
if($text == "احم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اسـم الله😧اشربـ/ي دوة😓 "
]);
}
if($text == "وينك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" موجود حبي☺️"
]);
}
if($text == "اكلك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" لتكول تره صطرتنه😹"
]);
}
if($text == "اتفل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" خووووختف💦💦"
]);
}
if($text == "اموت عليك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" 😻me to love🙈"
]);
}
if($text == "شكو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" لتدخل بما لا يعنيك😹🐸"
]);
}
if($text == "اكلكم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😹لتكول😹"
]);
}
if($text == "اوف"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" سلامتك من ال اوف"
]);
}
if($text == "شونك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ع خودا😹 وانته"
]);
}
if($text == "احجي عربي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" لك بابا العربي ميرادله شي بس اقراه انكليزي😹"
]);
}
if($text == "تسلم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" عياتو ولو😹🙈"
]);
}
if($text == "شكرا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ولو😹"
]);
}
if($text == "اجه العيد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😹 لعد متسبح😹"
]);
}
if($text == "🌺"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وانته عطرهه😻❤️"
]);
}
if($text == "🐸"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ساحف😹"
]);
}
if($text == "??"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" متولي تنام لعد😒😹"
]);
}
if($text == "👳‍♀️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" استر علينه شيخ😹😹"
]);
}
if($text == "🤔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" 😹بشنو دتفكر 😕"
]);
}
if($text == "💦"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بوجهك ياكلب بن الكلب"
]);
}
if($text == "🤓"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" شدتحس😜"
]);
}
if($text == "😏"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" عدل حلكك يول😂"
]);
}
if($text == "انته بتحبني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" 😹ولله ما ادري بس افكر😕"
]);
}
if($text == "خاص"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اجي وياكم😻"
]);
}
if($text == "تكرهني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"موووووت"
]);
}
if($text == "اضحك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هههههههههههههه"
]);
}
if($text == "ابجي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اهئ اهئ اهئ اهئ"
]);
}
if($text == "من وين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بغداد"
]);
}
if($text == "ع راسي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سالم راسك"
]);
}
if($text == "فدوه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لخشمك يرؤحي"
]);
}
if($text == "شنو احسن مسرح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كرياتين ووويلي يخبل"
]);
}
if($text == "كرياتين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يخبل احسن نوعيه للشعر"
]);
}
if($text == "موهير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يخلونه ما بعد الكرياتين حته الشعر يخبل يصير وسرح ولمعه بي "
]);
}
if($text == "عسل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" مثلك😻"
]);
}
if($text == "فديتك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" فداك الي بالي😻"
]);
}
if($text == "منو بالك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" عباس ابو الغاز شبيك😻"
]);
}
if($text == "استغفرلله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بركاتك مولاي♡♥️"
]);
}
if($text == "راح اكفر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اشك حلكك اذا اسؤيهه"
]);
}
if($text == "امداك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اجاوزك بسرعتي امري لله😻"
]);
}
if($text == "امك شلونهه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مو البارحه جانت يم امك"
]);
}
if($text == "ابوك شلونه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" الحمدلله بخير😻"
]);
}
if($text == "اكلج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"داحسك دتزحف"
]);
}
if($text == "تخليني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وانته وين عدك😻"
]);
}
if($text == "مطي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" حسن اخلاقك حب"
]);
}
if($text == "نعل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بحلكك كبد"
]);
}
if($text == "بخير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" عساك دوم انشالله"
]);
}
if($text == "احبك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"واني هم حبي"
]);
}
if($text == "ليش احبك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"♥️لان انته عشقي♥️"
]);
}
if($text == "ليش اكرهك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" لان ما احترمك😻"
]);
}
if($text == "ضيف جديد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"*اهلا وسهلا~♡"
]);
}
if($text == "هلوو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" يممممه هلا ب نبضي♡♥️😻"
]);
}
if($text == "تعبان"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" كواك الله❤"
]);
}
if($text == "شكد تحبني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بكد هوه الله بكد الكائنات"
]);
}
if($text == "موال"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"☝🏿شكولي مال تحشيش ماخربها بلموال 😹❤️"
]);
}
if($text == "صاكه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وينها خلي اكفش شعرها 😹😍 "
]);
}
if($text == "عشق"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" يمه اذوبــن 😌❤️ "
]);
}
if($text == "مرتي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يمه اذوبــن ♡♥️"
]);
}
if($text == "ملابس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" 🌚☝🏿 تريدهن من المول لو من باله ؟ "
]);
}

if($text == "باله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" 😹☝🏿 موحلوات عليك هم ماشتريلك
"
]);
}
if($text == "اشو ماكو احد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"موجودين حياتي-_-♥️"
]);
}
if($text == "بعدك لو بطلت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بربك اكو واحد يعوف شغله -_-"
]);
}
if($text == "ديي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انته اكبر زربه وبطل هاي اخلاقك زباله"
]);
}
if($text == "اشو مختفي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وين مختفي بنلخرا غير موجود-_-"
]);
}
if($text == "علو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اول شي كولهه عدل؟ثاني شي احجي"
]);
}
if($text == "زوجي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"ولك هاذا واحد سافل وسخيف لتحجي وياهه نصيحه مني ولله ع مودك -_-"
]);
}
if($text == "😐💔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك كال خلقتك"
]);
}
if($text == "حبك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اعشقك يروح الروح"
]);
} 
if($text == "اكرهك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بس مو بكدي ههه"
]);
} 
if($text == "😴"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ولي نام اذا هيج نعسان😹😹"
]);
} 
if($text == "حبيتج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لي اجذب انته وشبسرعه حبيتهه بن الزاحف😹😹"
]);
}
if($text == "بوسه قويه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ٲٳمٌممممممممممممممممممـۧ﴿🌝💋﴾ـۛويِّحًهٍہ💕⇣ֆ "
]);
} 
if($text == "تحب روجي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لاع خلي ولي وصخ😹"
]);
} 
if($text == "شغل ضوه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ميحتاج اشغله هوه انته شمعه "
]);
}
if($text == "علي المنصوري"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"الدنيا وش الدنيا لو شح الحبيب وويلي😍😍"
]);
}
if($text == "تحبيني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ها بده الزحف مو😹😕"
]);
}
if($text == "شغل مولده"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بانزين مابيهه ولي جيب واشغلهه "
]);
}
if($text == "جبت بانزين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تدلل هسه اشغله بس لم من كل عضو الف مال بانزين😹😹"
]);
}
if($text == "ايفون"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وويلي كون عدي بس ولو زباله يرادله ايتونز😹😕"
]);
}
if($text == "شكد متابعينج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مليارات قابل مثلك فاشل"
]);
}
if($text == "اشكرك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ولو😍😹"
]);
}
if($text == "شغل ثلاجه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شغلتهه ولدزني بعد تريد كوم انته فتهمت😡😹 "
]);
}
if($text == "شغل بلازما"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تعبت ولرب كوم انته فدوه😹😻😻"
]);
}
if($text == "شغل المروحه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😻شغلتهه استادي🙈😻"
]);
}
if($text == "رتب الكروب راح يجي خطار"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"رتبته من الصبح كعدت ب 6😹😹🙈"
]);
}
if($text == "زباله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لشبهني بيك فدوه"
]);
}
if($text == "شسمج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"✧ دّلّـﮩﮧـؤٰ୭شـۿﮧّ😻🌸 ℡"
]);
}
if($text == "حروح اسبح"  and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" واخيراً 😹🌝"  ,

]);
}
if($text ==  "حروح اغسل" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" واخيراً 😹🌝"  ,

]);
}
if($text ==   "حروح اطب للحمام" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" واخيراً 😹🌝"  ,

]);
}
if($text ==  "كبلت" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" بلخير 😂💔" ,

]);
}
if($text == "حفلش"  and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=> " افلش راسك"  ,

]);
}
if($text == "كردي"  and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=> "والنعم منك ❤️" ,

]);
}

if($text == "انت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيه ماعاجبك "
]);
}
if($text == "حبق"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شدتحس"
]);
}
if($text == "صدك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"والله شبيك"
]);
}
if($text == "اتفل عل هاذ"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ووين سويله رد وكلي اتفل علي"
]);
}

if($text == "نلعب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دنجب انجب"
]);
}
if($text == "اكلك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كول موو صطرتنه"
]);
}
if($text == "سطر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"10000"
]);
}
if($text == "تدرس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شيدرس هوه هاذ فاهي"
]);
}
if($text == "صدوك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عدل حجيك تره بل شسمه"
]);
}
if($text == "من وين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"من العراق"
]);
}
if($text == "حياك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كملهه كول حياك الله"
]);
}
if($text == "اخوي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"والنعم"
]);
}
if($text == "اصخونه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"احترم"
]);
}
if($text == "مقابل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كلشي صاار بمقابل"
]);
}
if($text == "صح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صحات"
]);
}
if($text == "يله جاوو" or $text== "جاوو"or $text=="يله جااوو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك ضجت لوو وين رايح"
]);
}

if($text == "عود"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مال شخاط"
]);
}
if($text == "وينك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ها"
]);
}
if($text == "تهي بهي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاا شبيك"
]);
}
if($text == "لوكي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" جب لك احترم نفسك🐰❤"
]);
}
if($text == "اكلكم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكلــنه🌝😂"
]);
}
if($text == "شيعي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لتمسلت بالطائفيه الكل اخوه"
]);
}
if($text == "سني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لتمسلت بالطائفيه الكل اخوه"
]);
}

if($text == "شلونكم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تمــام وانت🐣"
]);
}
if($text == "احبج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"زاحــف🐍🐍"
]);
}
if($text == "ههههه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ئووف شهالضحكه😻"
]);
}
if($text == "هههه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك تضحك☹️♥️"
]);
}
if($text == "شكوماكو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ـ﴿🌚﴾ـٌّـٌاْٰكو شـي💔"
]);
}
if($text == "طيط"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عراسك"
]);
}
if($text == "ابوسك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" بـﯛسهۂ منڪ ﺂانسى الآلي ۈلـﻣﯛ ﺂلـي,🤤😻ֆ"
]);
}
if($text == "صعدني ادمن"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ضيف 50 عضو ونصعدك"
]);
}
if($text == "اني منو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شمدريني متكلي تره اني بوت مو شخص 😹😕"
]);
}
if($text == "بوت عاوي" and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" اطردك ؟ 😒"  ,

]);
}
if($text == "كيف اضيف البوت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انسخ المعرف وروح اضافة مشرفين وتم🙂"
]);
}
if($text == 'منو حذف رسايلي'and $remsg == "on"){
$rand = array('محد 🌚💗' , 'البوت 😹💚' , 'معرف 😹🌿');
$ra = array_rand($rand ,1);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$rand[$ra],
'reply_to_message_id'=>$message_id
]);
}
if($text == 'البوت عاوي'and $remsg == "on"){
$rand = array('مضغوط 🌚😹 ', 'اهينك 🌚😹 ؟');
$ra = array_rand($rand ,1);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$rand[$ra],
'reply_to_message_id'=>$message_id
]);
}
if($text == "😹😹😹"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دايمه"
]);
}
if($text == "😂😂"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ضحكنه وياك"
]);
}
if($text == "🙃🙃"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك كالب خلقتك"
]);
}
if($text == "كافي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ﺈّشـہﹻۧـشۦ˛⁽ ☻✋🏾"
]);
}
if($text == "شكو ماكو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"✘مْْـْـِْMâkøـ﴿🌚﴾ـٌّـٌاْٰكو شـي💔"
]);
}
if($text == "شلوني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نص ونص🤪🤪"
]);
}

if($text == "تحبني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عشقي الوحيد♡♥️"
]);
}
if($text == "هلو😍"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هلاوات نورت/ي ❤️😍"
]);
}
if($text == "هلواات"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكتب عدلللللللللللللللللللللل"
]);
}
if($text == "راح اكفر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اشك حلكك اذا اسؤيهه"
]);
}
if($text == "صباحو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صباح الورد🌸🌸"
]);
}
if($text == "انته بتحبني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اموت فيك♡♥️"
]);
}
if($text == "اخوي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"  احلاهم شو تريد"
]);
}
if($text == "ممكن طلب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اتفظل بس لاتطلب حسابات🙂"
]);
}
if($text == "فهمت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اكييد😌كيف مفهم وانا العبقري"
]);
}
if($text == "احم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" اسـم الله😧اشربـ/ي دوة😓"
]);
}
if($text == "تصبحون ع خير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وانته من اهلو"
]);
}
if($text == "حسن"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عيونه وسنونه"
]);
}
if($text == "بعدك لو بطلت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بربك اكو واحد يعوف شغله "
]);
}
if($text == "اشو ماكو احد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"موجودين حياتي-_-♥️"
]);
}
if($text == "مول"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يريد يقطني ماشتريلك لوتموت"
]);
}
if($text == "ملابس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🌚☝🏿 تريدهن من المول لو من باله "
]);
}
if($text == "ضيف جديد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اهلا وسهلا~♡ "
]);
}
if($text == "بخير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عساك دوم انشالله~♡ "
]);
}
if($text == "اريد ملف انستا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"احجيلك ويا "
]);
}
if($text == "اكلج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"داحسك دتزحف "
]);
}
if($text == "ابوك شلونه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"الحمدلله بخير😻 "
]);
}
if($text == "امك شلونهه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مو البارحه جانت يم امك "
]);
}
if($text == "اوك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تمام "
]);
}
if($text == "دومهه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🤗😊☺️😉 "
]);
}
if($text == "❤️❤️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🤗️😉 "
]);
}
if($text == "مداك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اجاوزك بسرعتي امري لله😻 "
]);
}
if($text == "سلامات"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"زين انو في ناس تسئلني🚶‍♂️ "
]);
}
if($text == "نورت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نورك السابق??','حبيبي ❤️ "
]);
}
if($text == "ممكن رقم امريكي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"فطلك يزيييد☺️🌷','الله يتفظل عليك بالخير🌸','رَبّـ❤️ـيٌ يزيدك فظل💋"
]);
}
if($text == "منو عده رقم امريمي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"فطلك يزيييد☺️🌷','الله يتفظل عليك بالخير🌸','رَبّـ❤️ـيٌ يزيدك فظل💋"
]);
}
if($text == "ههه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دوم פـٍـٍبيبي"
]);
}
if($text == "صباح العافيه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صۢبٰاζ النور"
]);
}
if($text == "ا شبهني بيك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خــ๋͜͡‏ـﻶقڱ مہا اشہبه حہيوان🐸"
]);
}
if($text == "عليكم السلام ورحمه الله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"حي الله من يانه نورتنا"
]);
}
if($text == "اشبهك بي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"♯آℓخــ๋͜͡‏ـﻶقڱ مہا اشہبه حہيوان ۦ🐸⇣ֆ"
]);
}
if($text == "ونته شعليك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" [بـــيہۢۦ😹⇣"
]);
}
if($text == "توني كعدت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صۢبٰاζـۢوٰﯟ ،☀️ عسل"
]);
}
if($text == "علي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ﺎخٰٰ̲خྀـٓربٰ ﯛ୭ات̲كھٰربْ ♥️"
]);
}
if($text == "تدرس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شيدرس هوه هاذ فاهي"
]);
}
if($text == "تروح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اي ليش لا"
]);
}
if($text == "حياك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كملهه كول حياك الله"
]);
}
if($text == "اخوي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"والنعم"
]);
}
if($text == "من وين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"من العراق"
]);
}
if($text == "لاا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"والرب"
]);
}
if($text == "ابجي مدري اضحك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شويه اضحك وشويه ابجي"
]);
}
if($text == "خنفوس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاا شتريد"
]);
}

if($text == "الفين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مصرفك هاذ"
]);
}
if($text == "اضحك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هههههه"
]);
}
if($text == "حبي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صارت قديمه هسه الجديد كله حبق "
]);
}
if($text == "يب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يبات"
]);
}
if($text == "اكلك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كول موو صطرتنه"
]);
}
if($text == "تفليش"or $text=="فلش"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ماا افلش وبكيفي"
]);
}
if($text == "اريد يوزر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اصيرلك يوزر"
]);
}
if($text == "🙂"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عود ثكيل"
]);
}
if($text == "🙄"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نزل عـــ⌣̴͡͡د̲⌣̴͡͡ ــيونگ يول"
]);
}
if($text == "😍"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كبر يل غرم"
]);
}
if($text == "😂"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"فطير ماصيرلك جارة"
]);
}
if($text == "نور الكروب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرا ورده♥️"
]);
}
if($text == "نورتي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرا ورده♥️"
]);
}
if($text == "هسه كعدت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صۢبٰاζـۢوٰﯟ ،☀️ عسل"
]);
}
if($text == "ماعدي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"جذاب عدك☹️💦"
]);
}
if($text == "مححه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ﻋٰافيٰۛـۢھٰهۃ ؛💜ֆ"
]);
}
if($text == "محح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ﺄموﯟعنَ ،😞💓."
]);
}
if($text == "عادي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عادي لوصيني☺️"
]);
}
if($text == "اشلونك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مــﮫـمـ❥ـوﯢمـ۾"
]);
}
if($text == "شلونج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢنٰـۛتهہ شعليك بيهة"
]);
}
if($text == "هلا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢهــلآۄات ⁽💗₎ۦ❥"
]);
}
if($text == "السلام عليكم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" وعليكم السلام ورحمه  الله "
]);
}
if($text == "سيارة"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢماعہدنه مشي ولي هع"
]);
}
if($text == "رايح باي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢلا حٰـٰ̲بـﺂﺂب۶،انہهضہم خطہيہه😻♥️ֆ⇣"
]);
}
if($text == "رايحه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢلا بعد وكت😻♥️ֆ⇣"
]);
}
if($text == "جكساره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢطہكو بہعد شتہردون جہكساره وكہذا"
]);
}
if($text == "اموت بيك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢبہرب جہذاب ههههه"
]);
}
if($text == "كيف حالك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢبخير"
]);
}
if($text == "اخجل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢفـٰ̲ـٌـديـِْـتك يزمالَُ ۦالخجولٰ،🍋💛ֆ⇣"
]);
}
if($text == "هه يسلمو عطرههه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دللي خالتي"
]);
}
if($text == "هه خالتج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اي لعد عمي "
]);
}
if($text == "وين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢكدامك "
]);
}

if($text == "مرتبطه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ۢمـٌرتـٰٚبـَ͢ـِۢطـٖۧۿہ بـٓالـٌدَرُاسَـُِۿہ♥️📚ᵛ͢ᵎᵖ⌯﴾❥"
]);
}
if($text == "مالي خلكك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سـہﹻۧـاْℓلميـِْט ☻✋🏾"
]);
}
if($text == "مالي خلك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سـہﹻۧـاْℓلميـِْט ☻✋🏾"
]);
}

if($text == "زاحف"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"زاحف عله حبيبتك الشكره 🌝"
]);
}
if($text == "خاص"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شتســوون🐵"
]);
}
if($text == "خاصج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اهوو هم زحف"
]);
}
if($text == "ولله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لتحلف انت جذاب"
]);
}
if($text == "سايبه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خــرب ربهــا سيارهــ تنكه🌝😂"
]);
}
if($text == "شتشتغل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سايــق سايــبه وتعبــان محدق ماكو عبــريه🐸💔"
]);
}
if($text == "12:00"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🙈باقــي دقيقــه ع الســنه الجديده🌝"
]);
}
if($text == "2021"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اللﮭم اجعلهه سنــة خير ع كل العراقييــن❤"
]);
}
if($text == "منو يطلع باجر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وين مولــين استشهاد الزهراء😪💔"
]);
}
if($text =="شسمج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نوشــه🙈🐰"
]);
}
if($text =="صباح الخير"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صباح الورد🙈🐰"
]);
}
if($text == "عمرج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"١٧🐣"
]);
}
if($text == "بيتكم وين"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بغداد"
]);
}
if($text == "😞"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ليــش الحلو ضايج😤😤"
]);
}
if($text == "اها"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ــيب قابــﮧل اغشك شســالفه ضلع😟💔"
]);
}
if($text == "😎"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شعــدك اليــوم لابس نضاره مواعد🌝😂"
]);
}
if($text == "🌚"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ها العبــد"
]);
}
if($text == "خاصك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مشغول ولله"
]);
}
if($text == "شنــو اني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وانــي شمدريني🌝😂"
]);
}
if($text == "اجنن"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بس لتحمه😊😊"
]);
}
if($text == "مح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لتبــوس حبيصي ميقبــل🐸"
]);
}
if($text == "تبادل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كــافي مو ملــينه من التبادلــ😤"
]);
}
if($text == "ببجي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عہُيونٍه ﯝسہنونٍه ٳل بہوُبجُہي لادكليہ العہب ويہاي مالہي خلہكك •|• 😌❤️"
]);
}
if($text == "عطرها انت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🥰🥰"
]);
}
if($text == "🥰🥰🙊"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🥰🥰"
]);
}

if($text == "حلو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انت الاحلا"
]);
}
if($text == "بالضبط😂💔🤷🏻‍♀️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاي شنو"
]);
}
if($text == "اي لتدخل اوكي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اسفين حب"
]);
}
if($text == "شكو ماكو بل لعراق"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"حمد لله عايشين"
]);
}
if($text == "عطرها انت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🥰🥰"
]);
}
if($text == "🌚"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اضلمت يل قمر 🌚🙈😍"
]);
}
if($text == "والله افضل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هيه هم  هيج"
]);
}
if($text == "عافيه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ثكرن ثكرن"
]);
}
if($text == "♥️🧸ليش"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"افضللللللللللللللللللل"
]);
}
if($text == "هلؤؤ😌"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هلؤؤ😌"
]);
}
if($text == "احله منك🙈🙈"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكيددددد🙈🙈"
]);
}

if($text == "والله تعودت حجي وياج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مشكلتكككككككككككككك"
]);
}
if($text == "تصبحون على خير 😴🚬"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بعد وكتتتتتتتتتتتتتتتتتت"
]);
}

if($text == "نكبل 😹"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اشتغل الزحففففففففففف🙈"
]);
}
if($text == "دومكك تمامم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ثانكس"
]);
}
if($text == "اريد اتعرف عله ولد يجي خاص"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خ يولن هو انته ولد ومستخنث🙈🙈"
]);
}
if($text == "والله جذب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اي لتحلف🙈🙈"
]);
}
if($text == "79"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😍♥️"
]);
}
if($text == "مشترك جديد اكو ترحيب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كل الهلا نورت♥️"
]);
}
if($text == "كل الهلا نورت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شون يعني🙈😍♥️"
]);
}

if($text == "حلاتج اول سنه الج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شوكرااااااااااااااا"
]);
}
if($text == "جاااااو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاي وين بعد وكت خالووووو"
]);
}
if($text == "اجكم اريدك خاص"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"استحيييي🙊🙊"
]);
}
if($text == "اترخص لان تعبان وربي جااو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بسلامه"
]);
}
if($text == "بعد كلبي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يسلم كلبك"
]);
}
if($text == "راح كفر محد رد عليه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شنووووو"
]);
}
if($text == "بس داباوع واتابع بصمت والله كريم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ههههه احسن"
]);
}
if($text == "نورت غلا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نورك ورده"
]);
}
if($text == "محضور"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"والله🤗"
]);
}
if($text == "دااقره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"جاي نسولف 🤷‍♂️"
]);
}
if($text == "باجر دوام"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هف دوام"
]);
}
if($text == "التلي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شي كلش خوش برنامج اني استعمله"
]);
}
if($text == "منوسادس"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نانيييي"
]);
}
if($text == "تع حب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نعممممم"
]);
}
if($text == "لا مو عيب"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كيفكككك"
]);
}
if($text == "اي احد يدخل خاص احظره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سدي وخلصي🙊🙊"
]);
}
if($text == "مغادر"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هسه وذا غادرت"
]);
}
if($text == "تستاهل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ثكرن ثكرن"
]);
}
if($text == "😒😒"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك"
]);
}
if($text == "😒😒😒"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مريض"
]);
}
if($text == "🤗🤗"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🤗🤗🤗🤗"
]);
}
if($text == "😘😘"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😘😘😘😘"
]);
}
if($text == "😘"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😘😘"
]);
}
if($text == "🥺🥺💔😬"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🥺🥺"
]);
}
if($text == "هلا بيك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرااا🤗🤗"
]);
}
if($text == "والله شويه واحد يرتاح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكيدددد🤗"
]);
}
if($text == "عفيه بلحبابه🌚"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شعبالك"
]);
}
if($text == "شخطبله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"حمديه ام الكيمر😂🤗😂"
]);
}
if($text == "عرفينه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ازحف ولا جن احد موجود🙈"
]);
}
if($text == "اشش كافي سد الموضوع"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خيولي"
]);
}
if($text == "اه والله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سلاببببببببب"
]);
}
if($text == "اي وعلي 😂😂"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سلاب😂😂"
]);
}
if($text == "وربي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صادك😉"
]);
}
if($text == "عله كيفكم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ميستحونننن😉😂"
]);
}
if($text == "😕💔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيج ورده 🤔"
]);
}
if($text == "🧐"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"نزع نضاراتك 🥺😂😂"
]);
}
if($text == "موبيدي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عادي اعرف نفسي مجنونه اني😂"
]);
}
if($text == "ولااشي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكيددددددددددد🤔"
]);
}
if($text == "انا جيت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خربت😂😂"
]);
}
if($text == "صباحوو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"‹ صصۧباححَو ♥️ツۦٰ‏!"
]);
}
if($text == "صباحووو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"‹ صصۧباححَو ♥️ツۦٰ‏!"
]);
}
if($text == "شي اكيد"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مظبوط😂"
]);
}
if($text == "فدوا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاي الي😂 😂"
]);
}
if($text == "خطا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ليش"
]);
}
if($text == "اي والله كلش"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"الله اليستر"
]);
}
if($text == "تهي بهي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاا شبيك"
]);
}
if($text == "ياالله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اللهم امين"
]);
}
if($text == "عود"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مال شخاط"
]);
}
if($text == "يله جاوو"or $text== "جاوو"or $text=="يله جااوو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيك ضجت لوو وين رايح"
]);
}
if($text == "البنات"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شبيهن"
]);
}
if($text == "ام كرش"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"🥺💔بـٍْـٍْـٍْـٍْ؏ـٍْـٍْـٍْـْْد بعدد شبقه محجيته والله ضعيفه 🥺💔"
]);
}
if($text == "ام كفشه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كفشه بعينك😂😂"
]);
}
if($text == "لا ولله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اكيدددددددددد😂😂"
]);
}
if($text == "ولله صحيح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اييييييي"
]);
}
if($text == "اكول مسيطره"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لعد شبالك😂😂"
]);
}
if($text == "😢"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ليــش يبجــي حبيبي😪"
]);
}
if($text == "انطلق"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انطلقت"
]);
}

if($text == "منو حبيبك"or $text=="منو حبيبج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"محد قابل مثلك/ج"
]);
}
if($text == "اخ يقلبي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اعصابك"
]);
}
if($text == "منو عنده انستا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شسوي بي"
]);
}
if($text == "صاكه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"عيب ابني"
]);
}
if($text == "فضول"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شسوي بي"
]);
}
if($text == "شعليك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انجب"
]);
}
if($text == "وف"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"من يانــوع هاي🌚"
]);
}
if($text == "الله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"الله"
]);
}
if($text == "مححح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يححح"
]);
}
if($text == "محح "and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يححح "
]);
}
if($text == "براحتك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تعذزني"
]);
}
if($text == "مقابل"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كلشي صاار بمقابل"
]);
}
if($text == "يهلا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هلا خالووو"
]);
}
if($text == "ههههههه والله صحيح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دايمههههه"
]);
}
if($text == "😩"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هــا راح زايــد😞"
]);
}
if($text == "انا"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"انت لاتدخل 😂"
]);
}
if($text == "خجلتني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"موووواح😴"
]);
}
if($text == "⭕-⭕"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هاــذ ستيــانج وف🙈❤"
]);
}
if($text == "العب بي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"مـٌضـٰٚـ͢ر بـٓاﭑلـٌصـّحـُِۿہ 😿💔ᵛ͢ᵎᵖ⌯﴾❥"
]);
}
if($text == "🌝💔"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صارت قديــمه ئبن ئلسطل😌😂"
]);
}
if($text == "شو هم جيتي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"يعجبني😊😊 "
]);
}
if($text == "تشرفت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرا خالووو "
]);
}
if($text == "شبييج احجي خوفتيني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"استحييييييييي😂😂"
]);
}
if($text == "دوم"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرا خالوووو🤗🤗"
]);
}
if($text == "تسلمي عيوني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😊😊😊 "
]);
}
if($text == "تعبني 🥺"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كلشششش "
]);
}
if($text == "شمدريني انتي سألتي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"قابل كفرنه "
]);
}
if($text == "هلا بالخبله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"خبله بعينك خالو😊 "
]);
}
if($text == "جم قمرر عدنهبس ناني🧚‍♂️🧚‍♂️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بس "
]);
}
if($text == "هااا صدوك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ولحمزه🧚‍♂️🧚‍♂️ "
]);
}
if($text == "ليش انتي شنو مخلصه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"طماطه😂😂"
]);
}
if($text == "ليش انتي مخلصه شنو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بصل😂😂"
]);
}
if($text == "الله يساعدك"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ربي يحفظك"
]);
}
if($text == "مثلك😊"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صدووووووك"
]);
}
if($text == "نورك🙋🏻‍♀"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"تعجبني"
]);
}
if($text == "يومه ساره يومه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"صدوككككككككككك"
]);
}
if($text == "زينه يعني"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"دايمه خالتي"
]);
}
if($text == "هابطلت😂😂"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اييييي"
]);
}
if($text == "رايح"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"الله ويااك"
]);
}
if($text == "عندك موضوع نسولف بي😕"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"سولفو هنا😉"
]);
}
if($text == "فين الرابط"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بالصندوق"
]);
}
if($text == "نبضك☺️"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"☺️"
]);
}
if($text == "ها شبيج زعلتي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كتلك ضايجه"
]);
}
if($text == "بيك غلا ??💕"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"😊😉"
]);
}
if($text == "فديت"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"شكرا خالووو🤗🤗🤗"
]);
}
if($text == "مو كلنه نور"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اسفه ممنتبه🥰"
]);
}
if($text == "هيلاو"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"هيلاوات🤗🤗"
]);
}
if($text == 'المدرسه'and $remsg == "on"){
$rand = array('اشش خلينه ناسينها 😹🌚' , 'الله لا يشوفنه 😒💗' , 'حزوع 😹😹🌚');
$ra = array_rand($rand ,1);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$rand[$ra],
'reply_to_message_id'=>$message_id
]);
}
if($text == 'يعني شكد'and $remsg == "on"){
$rand = array('فوك متتوقع 😻💗' , 'حد الموت 🙊🌼' , 'حد الجنون 😻🙊');
$ra = array_rand($rand ,1);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$rand[$ra],
'reply_to_message_id'=>$message_id
]);
}
if($text=="انجب" and $you == "member"and $remsg == "on"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text'=>"انجب انته لا تندفر 😒"
]);
}
if($text == "دزي الي"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"ليش عيني الك"
]);
}
if($text == "محتاجه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"اني هم محتاجته"
]);
}
if($text == "لويش"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"بالخاص اكلج"
]);
}
if($text == "بالخاص اكلج"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"لع اهنا احجي"
]);
}
if($text == "لصيرين عصبيه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"معليك بيه"
]);
}
if($text == "انتي ليش عصبيه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"معليك انته"
]);
}
if($text == "ولكم يالله"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"حمه"
]);
}
if($text == "حمه"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"كلشش"
]);
}
if($text == "😇"and $remsg == "on"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"وجهــك عاقــل وانته كلك بلاوي😏"
]);
}
$JzzzJ=file_get_contents("$chat_id_zzz.txt");
if ( $status == 'creator' or in_array($from_id,$mnchainu) or $status == 'administrator' or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)) {
if($text=="تفعيل الزخرفة"){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم تفعيل الزخرفه"
]);
file_put_contents("$chat_id_zzz.txt","on");
}
if($text=="تعطيل الزخرفة"){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم تعطيل الزخرفه"
]);
file_put_contents("$chat_id_zzz.txt","");}}
if($JzzzJ=="on"){
if($text == "زخرفه" or $text == "زخرفة" or $text == "زخرفلي"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"👨🏻‍🏭| آهـهـلآ لـ زخرفـة اسـمك ارسل {زخرفه + الكلمة } ✓
كمثال ← { زخرفه النيزك } 👨‍🔧
وسيتم زخرفته لك باقصى سرعة 🏃‍♂️",
'reply_to_message_id'=>$message->message_id, 
]);
}
$ZhName = str_replace("زخرفه ","",$text);
if($text == "زخرفه $ZhName"){
$GetZh = json_decode(file_get_contents("https://api-mustafa.ml/zkrfi/z.php?text=".urlencode($ZhName)),true);
$Zh = $GetZh["result"];
$k = ""; 
foreach($Zh as $key => $value){
$k = $k."$key -  `$value`\n\n"; }
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=> "$k تم الزخرفه اضغط ليتم النسخ",
'parse_mode'=>"MarkDown"
]);
}}
if($text == "بوت"){
if($namebot == null){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"
محد سماني 😢😖
",'reply_to_message_id'=>$message_id,
]);
}else{
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"
اسمي 😎 $namebot
",'reply_to_message_id'=>$message_id,
]);
}
}
###################################################################


