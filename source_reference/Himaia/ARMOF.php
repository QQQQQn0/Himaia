<?php
ob_start();
date_default_timezone_set('Asia/Baghdad');
$API_KEY = "hhhhhhh"; // التوكن البوت
define('API_KEY',$API_KEY);
echo file_get_contents("https://api.telegram.org/bot".API_KEY."/setwebhook?url=".$_SERVER['SERVER_NAME']."".$_SERVER['SCRIPT_NAME']);
function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".API_KEY."/".$method;
$ch = curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
$res = curl_exec($ch);
if(curl_error($ch)){
var_dump(curl_error($ch));
}
else
{
return json_decode($res);}}
$url_info = file_get_contents("https://api.telegram.org/bot$token/getMe");
$json_info = json_decode($url_info,true);
$usernamebot = $json_info['result']['username'];
$bot_id = $json_info['result']['id'];
@$channel = "php_aba";
@$token = API_KEY;
$sudo = 1965297568;
$update = json_decode(file_get_contents('php://input'));
$Dev = array("1965297568"); 
$message = $update->message;
$from_id = $message->from->id;
@$chat_id = $message->chat->id;
@$chat_id2 = $update->callback_query->message->chat->id;
@$message_id = $message->message_id;
@$first_name = $message->from->first_name;
@$last_name = $message->from->last_name;
@$username = $message->from->username;
@$text= $message->text;
@$firstname = $update->callback_query->from->first_name;
@$usernames = $update->callback_query->from->username;
@$chatid = $update->callback_query->message->chat->id;
@$fromid = $update->callback_query->from->id;
@$membercall = $update->callback_query->id;
@$reply = $update->message->reply_to_message->forward_from->id;
@$data = $update->callback_query->data;
@$messageid = $update->callback_query->message->message_id;
@$tc = $update->message->chat->type;
@$gpname = $update->callback_query->message->chat->title;
@$namegroup = $update->message->chat->title;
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
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
@$settings2 = json_decode(file_get_contents("data/$chatid.json"),true);
$my  = file_get_contents("stting.txt");
$sttingsch = json_decode(file_get_contents("DEVER.json"),1);
$re = $update->message->reply_to_message;
$re_id = $update->message->reply_to_message->from->id;
$settingdev = json_decode(file_get_contents("DEVER.json"),true);
@$editgetsettings = json_decode(file_get_contents("data/$chat_edit_id.json"),true);
@$user = json_decode(file_get_contents("data/user.json"),true);
@$group = json_decode(file_get_contents("data/group.json"),true);
$new = json_decode(file_get_contents('data/$chat_id.json'),true);
$filterget = $settings["filterlist"];
$grouplisturl = $user["grouplist"];
$admin_user = $settings["$chat_id"]["admin"];
$manger = $settings["$chat_id"]["manger"];
$mmyaz = $settings["$chat_id"]["mmaiz"];
$filter = $settings["filterlist"];
$bantext =str_replace("منع ","",$text); 
$ubantext =str_replace("الغاء منع ","",$text); 
$developer = $settingdev["developer"];
mkdir("data");
if(!$settingdev["source"]){
$em = "- ";
}
elseif($settingdev["source"]){
$em = $settingdev["source"];
}
if ($message->new_chat_member->is_bot) {
if(!in_array($message->new_chat_member->id,$settings["newbotat"])){
$settings["newbotat"][]=$message->new_chat_member->id;
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);}}
$newbotat = count($settings["newbotat"]);
if($message  and !in_array ($from_id,$Dev)){
bot('forwardMessage', [
'chat_id'=>$Dev[0],
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);
}
if($message and in_array ($from_id,$Dev)){
bot('sendMessage',[
'chat_id'=>$message->reply_to_message->forward_from->id,
'text'=>$text,
]);
}
if($text =="طرد البوتات"){
if($settings["newbotat"] != null){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
$em تم طرد البوتات  
$em المسؤل* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]); 
for($i=0;$i<=count($settings["newbotat"]); $i++){
bot('kickChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$settings["newbotat"][$i]
]);
if($i >= count($settings["newbotat"])){
unset($settings["newbotat"]);
file_put_contents("data/$chat_id.json",json_encode($settings,128|32|256));
}
}
}
}
}

if($text == "البوتات"){
$botat = count($settings["newbotat"]);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em." البوتات $botat  
".$em." المسؤل* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);}

$sttingsch = json_decode(file_get_contents("DEVER.json"),1);
$ch1 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$sttingsch['ch1']."&user_id=".$from_id);
$ch2 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$sttingsch['ch2']."&user_id=".$from_id);
if($text == "رفع مدير" or $text == "رفع منشئ" or $text == "رفع الادامن" or $text == "رفع ادمن" or $text =="تفعيل" or $text =="ايدي" or $text == "رتبتي" or $text =="رسائلي" or $text == "رفع مميز" or $text =="كتم" or $text =="حظر" or $text =="طرد" or $text =="معرفي" or $text =="/start" or $text =="رتبتي"){
if(strpos($ch1,'"status":"left"') or strpos($ch1,'"Bad Request: USER_ID_INVALID"') or strpos($ch1,'"status":"kicked"') !== false){
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$sttingsch['ch1']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
$a = str_replace("@","",$sttingsch['ch1']);
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️: عذراً عزيزي 
⚙: يجب عليك الاشتراك في قنوات السورس أولا
📮: اشترك ثم ارسل $text ⬇️
[$namech](t.me/$a)
 — — — — — — — — —"
,"parse_mode"=>"MarkDown","disable_web_page_preview"=>true,'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>"https://t.me/$a"]]]
])
]);return false;
}}
if($text == "رفع مدير" or $text == "رفع منشئ" or $text == "رفع الادامن" or $text == "رفع ادمن" or $text =="تفعيل" or $text =="ايدي" or $text == "رتبتي" or $text =="رسائلي" or $text == "رفع مميز" or $text =="كتم" or $text =="حظر" or $text =="طرد" or $text =="معرفي" or $text =="/start" or $text =="رتبتي"){
if(strpos($ch2,'"status":"left"') or strpos($ch2,'"Bad Request: USER_ID_INVALID"') or strpos($ch2,'"status":"kicked"')!== false){
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$sttingsch['ch2']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
$a = str_replace("@","",$sttingsch['ch2']);
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️: عذراً عزيزي 
⚙: يجب عليك الاشتراك في قنوات السورس أولا
📮: اشترك ثم ارسل $text ⬇️
[$namech](t.me/$a)
 — — — — — — — — —"
,"parse_mode"=>"MarkDown","disable_web_page_preview"=>true,'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>"https://t.me/$a"]]]
])
]);return false;
}}
if($text== "تفعيل"){
if($tc == 'group' || $tc == 'supergroup'){
$add = $settings["information"]["added"];
$export = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($export, true);
$getlinkde = $jsonlink['result'];
if($add != true){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تفعيل المجموعة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
bot('sendmessage',[
'chat_id'=>$Dev[0],
'text'=>"*تم اضافة مجموعة جديدةبواسطة المنشئ ".$em."*
➖➖➖➖➖
*".$em." رابـط الـمـجـمـوعه :* $export
*".$em." ايدي المجموعة :* [$chat_id]
*".$em." اسم المجموعة :* [$namegroup]
*".$em." توسط :* [ @$username ] 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
$dateadd = date('Y-m-d', time());
$dateadd2 = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$next_date = date('Y-m-d', strtotime($dateadd2 ." +999 day"));
$settings = '{"lock": {
"text": "مفتوح",
"photo": "مفتوح",
"link": "مفتوح",
"getlink": "مفتوح",
"tag": "مفتوح",
"username": "مفتوح",
"sticker": "مفتوح",
"video": "مفتوح",
"voice": "مفتوح",
"editmd": "مفتوح",
"audio": "مفتوح",
"iduser": "مقفول",
"gif": "مفتوح",
"is_sticker": "مفتوح",
"markdown": "مفتوح",
"bot": "مفتوح",
"inline": "مفتوح",
"forward": "مفتوح",
"document": "مفتوح",
"tgservic": "مفتوح",
"edit": "مفتوح",
"reply": "مفتوح",
"en": "مفتوح",
"ar": "مفتوح",
"contact": "مفتوح",
"rdodsg": "مقفول",
"location": "مفتوح",
"game": "مفتوح",
"cmd": "مفتوح",
"mute_all": "مفتوح",
"mute_all_time": "مفتوح",
"fosh": "مفتوح",
"lockauto": "مفتوح",
"lockcharacter": "مفتوح",
"video_msg": "مفتوح",
"sigmidia": "مفتوح",
"downloadmid": "مفتوح",
"tahshish": "مفتوح"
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
"setwarn": "3",
"mmaz": "✘",
"admi": "✘",
"modir": "✘",
"idse": "✘",
"ksh": "✘",
"kik": "✘",
"kout": "✘",
"ktm":"✘",
"tkeed": "✘",
"munsha": "✘",
"tg": "✘",
"tn": "✘",
"textaddid": "",
"kashf": "",
"addurl": ""
}
}';
$settings = json_decode($settings,true);
$settings["information"]["expire"]="$next_date";
$settings["information"]["dataadded"]="$dateadd";
$settings["information"]["msg_id"]="$message_id";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
$dataadd = $settings["information"]["dataadded"];
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تفعيل المجموعة  
".$em."مسبقا* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]); 
}}}
elseif($text== 'تعطيل'){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em." تم تعطيل المجموعة*
*".$em." بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
unlink("data/$chat_id.json");
}
}
$taag = $settings["$chat_id"]["tagusermy"];
$P=count($taag);
if($text and !in_array($from_id,$taag)){
if($tc == 'group' || $tc == 'supergroup'){
if($P<200){
$settings["$chat_id"]["tagusermy"][]="$from_id";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}else{
unset($taag[0]);
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
$settings["$chat_id"]["tagusermy"]=array_values($settings["$chat_id"]["tagusermy"]);
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
$settings["$chat_id"]["tagusermy"][]="$from_id";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}}}
$kingZip14 = "blackhackk.cf/Himaia";///دومينك ومسار الدومين مكان هذا
$Devv = "1965297568";////ايديك
function kingZip($kingZip1, $kingZip2){
$kingZip4 = realpath($kingZip1);
$kingZip = new ZipArchive();
$kingZip->open($kingZip2, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$kingZip3 = new RecursiveIteratorIterator(
new RecursiveDirectoryIterator($kingZip4),
RecursiveIteratorIterator::LEAVES_ONLY);
foreach($kingZip3 as $kingZip5 => $kingZip6){
if(!$kingZip6->isDir()){
$kingZip7 = $kingZip6->getRealPath();
$kingZip8 = substr($kingZip7, strlen($kingZip4) + 1);
$kingZip->addFile($kingZip7, $kingZip8);
}}
$kingZip->close();
}
function kingZip1($kingZip9, $kingZip10 = 2){
$kingZip11=array(' B', ' KB', ' MB', ' GB', ' TB', ' PB', ' EB', ' ZB', ' YB');
$kingZip12=floor((strlen($kingZip9) - 1) / 3);
return sprintf("%.{$kingZip10}f", $kingZip9 / pow(1024, $kingZip12)) . @$kingZip11[$kingZip12];
}
$kingZip15 = json_decode(file_get_contents('php://input'));
$kingZip16 = $kingZip15->message;
$kingZip17 = $kingZip16->text;
$kingZip18 = $kingZip16->message_id;
$mytro = 1965297568;
if($kingZip17 == "نسخه" and $from_id == $mytro){
date_default_timezone_set("Asia/Damascus");
$kingZip13 = date("{h-i-s}");
kingZip('', "Backup-$kingZip13.zip");
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em."تم ارسالها في الخاص ",'reply_to_message_id'=>$message_id,
]);
bot('senddocument',[
'chat_id'=>1965297568,
'document'=>"https://$kingZip14/Backup-$kingZip13.zip",
'caption'=>"Backup. 📦
Today's date : ".date('Y/m/d')." 📆
The Time is : ".date('h:i A')." ⏰
File size : ".kingZip1(filesize("Backup-$kingZip13.zip"))." 🏷",
'reply_to_message_id'=>$kingZip18,
]);
unlink("Backup-$kingZip13.zip");
}
if($kingZip17 == "نسخه" and $from_id != $mytro){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em."نجب",'parse_mode'=>"markdown",'reply_to_message_id'=>$message_id,
]);}
if($tc == 'private'){  
if(!in_array($from_id, $user["userlist"])){
$user["userlist"][]="$from_id";
$user = json_encode($user,128|32|256);
file_put_contents("data/user.json",$user);
}
}
if($tc == 'group' || $tc == 'supergroup'){
if(!in_array($chat_id,$group["grouplist"])){
$group["grouplist"][]="$chat_id";
$group = json_encode($group,128|32|256);
file_put_contents("data/group.json",$group);
}
}

if($text == "المجموعات"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot("senddocument",[
'chat_id'=>$chat_id,
'document'=>new CURLFile("data/group.json"),
]);
bot("senddocument",[
'chat_id'=>$chat_id,
'document'=>new CURLFile("data/user.json"),
]);
}}
if($text == "/start" or $text == "back 🔙"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
if($tc == "private"){
bot('sendmessage',[
'chat_id'=>$chat_id, 
'text' =>"
⚙ هذه لوحة الاوامر الخاصه بك عزيزي الادمن 
",  'reply_to_message_id'=>$message_id,
  'reply_markup'=>json_encode([
'keyboard'=>[
[
['text'=>"الاحصائيات"], 
],
[['text'=>'حذف الاشتراك الاجباري 1 ✖'],['text'=>'تغيير قناة الاشتراك 1 ✏']],
[['text'=>'--------------------------------------']],
[['text'=>'حذف الاشتراك الاجباري 2 ✖'],['text'=>'تغيير قناة الاشتراك 2 ✏']],
[['text'=>'--------------------------------------']],
[['text'=>'معلومات الاشتراك  📜']],
[
['text'=>"تعيين اسم للبوت"],['text'=>"تعيين كليشة مطور"]
], 
[
['text'=>"اذاعه بالخاص"],['text'=>"اذاعه بالمجموعات"]
],
[
['text'=>"توجية بالخاص"],['text'=>"توجيه بالمجموعات"]
], 
[
['text'=>"تفعيل التنبيه"], ['text'=>"تعطيل التنبيه"]
], 
[
['text'=>"نسخه"]
],
],'resize_keyboard'=>true,
])
]);}}}

if($text == "تغيير قناة الاشتراك 1 ✏"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
file_put_contents("stting.txt","okch121");
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'✔:الآن قم بارسال معرف قناتك مع @','parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'keyboard'=>[ 
[['text'=>'back 🔙']],
],'resize_keyboard'=>true,
]) 
]);
}}
if($text !=="تغيير قناة الاشتراك 1 ✏"and $text !=="الغاء 🔙" and $text !== "back 🔙" and $my == "okch121"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
$sttingsch['ch1'] = "$text";
file_put_contents("DEVER.json",json_encode($sttingsch));
file_put_contents("stting.txt","done");
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>" 📨:تم اضافه القناة [$text]
 ❣:قم برفع البوت ادمن في القناة",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'keyboard'=>[ 
[['text'=>'back 🔙']],
],'resize_keyboard'=>true,
])
]);
}}
if($text == "تغيير قناة الاشتراك 2 ✏"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
file_put_contents("stting.txt","okch244");
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 📨:الآن قم بارسال معرف قناتك مع @",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'keyboard'=>[ 
[['text'=>'back 🔙']],
],'resize_keyboard'=>true,
]) 
]);
}}
if($text and $my == "okch244"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>" 📨:تم اضافه القناة [$text]
 ❣:قم برفع البوت ادمن في القناة",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'keyboard'=>[ 
[['text'=>'back 🔙']],
],'resize_keyboard'=>true,
]) 
]);
$sttingsch['ch2'] = "$text";
file_put_contents("DEVER.json",json_encode($sttingsch));
file_put_contents("stting.txt","done");
}}
if($text =="حذف الاشتراك الاجباري 1 ✖"){
 if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"⚠️:تم حذف القناة الاولى",
]);
unset($sttingsch['ch1']);
file_put_contents("DEVER.json",json_encode($sttingsch));
}}
if($text =="حذف الاشتراك الاجباري 2 ✖"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"⚠️:تم حذف القناة الثانيه",
]);
unset($sttingsch['ch2']);
file_put_contents("DEVER.json",json_encode($sttingsch));
}}
if($text == "معلومات الاشتراك  📜"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em." :هذه قائمة القنوات الأشتراك الاجباري 
⚠️:القناة الاولى ".$sttingsch['ch1']."
📋:القناة الثانية  ".$sttingsch['ch2'],
'reply_markup'=>json_encode([ 
'keyboard'=>[ 
[['text'=>'back 🔙']],
],'resize_keyboard'=>true,
]) 
]);
}}
if($text == "تفعيل التنبيه" and in_array($from_id,$Dev)){
$settingdev["tanbeh"]="on";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*حسنا تم تفعيل التنبيه *",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
]);}
if($text == "تعطيل التنبيه" and in_array($from_id,$Dev)){
$settingdev["tanbeh"]="off";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*حسنا تم تعطيل التنبيه *",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
]);}
if($text == "/start" and $settingdev["tanbeh"]=="on"){
if(!in_array($from_id,$Dev)){
if($tc == "private"){
$name = $message->from->first_name;
$usernmae = $message->from->username;
bot("sendmessage",[
"chat_id"=>$Dev[0],
"text"=>"
 ⚠️:عضو جديد قام بالدخول الى البوت 
 📋:الاسم : [$name](tg://user?id=$from_id) 
 📨:المعرف : [@$username](tg://user?id=$from_id)  
 ⛓:الايدي:  [$from_id](tg://user?id=$from_id)",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
}}}
$grouplisturl = $user["grouplist"];
if($text == "الروابط" or $text == "روابط القروبات" or $text == "قائمة روابط القروبات" or $text == "قائمه روابط القروبات" or $text == "قائمة الروابط" and $user["silentlist"]!== NULL){
if(in_array($from_id,$Dev)){
$grouplisturl = $user["grouplist"];
for($z = 0;$z <= count($grouplisturl)-1;$z++){
$groupinlink = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/exportChatInviteLink?chat_id=$grouplisturl[$z]"));
if($groupinlink->ok==true){
$grouplinkem = $groupinlink->result;
$result = $result."⚠️-$grouplinkem"."\n";
}else{
unset($user["grouplist"][$z]);
file_put_contents("data/user.json",json_encode($user));
$user["grouplist"]=array_values($user["grouplist"]);
file_put_contents("data/user.json",json_encode($user));
}}
file_put_contents("grop.txt",$result);
bot('senddocument',[
'chat_id'=>$chat_id,
'document'=>new CURLFile("grop.txt"),
]);
unlink("grop.txt");
}}
elseif($message and $tc == "supergroup"){
$msgs = json_decode(file_get_contents('data/$chat_id.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]+1);
file_put_contents('data/$chat_id.json', json_encode($msgs));}
$developer = $settingdev["developer"];
if(in_array($from_id,$Dev)){
if($re and $text == "رفع مطور" and !in_array($re_id,$developer)){
$settingdev["developer"][]="$re_id";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
bot('SendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."العضو »* [$re_name](tg://user?id=$re_id)
*".$em."تمت الترقية ليصبح مطور*
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
if(in_array($from_id,$Dev)){
if($re and $text == "رفع مطور" and in_array($re_id,$developer)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*
".$em."العضو »* [$re_name](tg://user?id=$re_id)
*".$em."تمت الترقية ليصبح مطور مسبقاً*
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
if($text == "مسح المطورين"){
if(in_array($from_id,$Dev)){
$add = $settings["information"]["added"];
if($add == true){
$developerin = $settingdev["developer"];
for($z = 0;$z <= count($developerin)-1;$z++){
 bot('restrictChatMember',[
'user_id'=>$developerin[$z],
'chat_id'=>$chat_id,
'can_post_messages'=>true,
'can_add_web_page_previews'=>false,
'can_send_other_messages'=>true,
'can_send_media_messages'=>true,
]);}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."بواسطة* [$first_name](tg://user?id=$id)
*".$em."تم مسح سلة المطورين*
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
unset($settingdev["developer"]);
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}else{
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 

",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
if($rt and $text == "تنزيل مطور" and in_array($re_id,$developer)){
if(in_array($from_id,$Dev)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*
".$em."العضو »* [$re_name](tg://user?id=$re_id)
*".$em."تمت تنزيله من المطورين*
",
'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
$key = array_search($re_id,$settingdev["developer"]);
unset($settingdev["developer"][$key]);
$settingdev["developer"] = array_values($settingdev["developer"]); 
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}}
elseif($rt and $text == "تنزيل مطور" and !in_array($re_id,$developer)){
if(in_array($from_id,$Dev)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*
".$em."العضو »* [$re_name](tg://user?id=$re_id)
*".$em."تمت تنزيله من المطورين مسبقاَ*
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
if($text == "المطورين" and $settingdev["developer"]!= NULL){
if(in_array($from_id,$Dev)){
$developer = $settingdev["developer"];
for($z = 0;$z <= count($developer)-1;$z++){
$Apidev = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$developer[$z]"));
$userdeiv =$Apidev->result->username;
$iddev =$Apidev->result->id;
if($userdeiv){
$userdeiv = $em."↵{@".$userdeiv."}\n";
}
elseif(!$userdeiv){
$userdeiv = null;
}
$result = $result."$userdeiv";
}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"📋¦ قائمه المطورين :
┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉
$result",'reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
 ]);
}
}
elseif($text == "المطورين" || $text == "قائمه المطورين" and  $settingdev["developer"] == NULL){
if(in_array($from_id,$Dev)){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه المطورين :
📛| Not Director ~⪼ لا يوجد مطورين !*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
elseif($text == "المنشئ"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) || in_array($from_id,$developer)){
$up = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatAdministrators?chat_id=".$chat_id),true);
$result = $up['result'];
foreach($result as $key=>$value){
$found = $result[$key]['status'];
if($found == "creator"){
$owner = $result[$key]['user']['id'];
$owner2 = $result[$key]['user']['username'];
}
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
📋¦ منشئ المجموعه
---------------------
".$em."المنشئ $owner ┇ @$owner2 *
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
 ]);
}
}
elseif($text == "المنشئ"){
if(!$found == "creator"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"لايوجد منشئ ⚠️",
]);
}
}
if($text =="قائمة المنع" or $text == "الممنوعات" or $text == "قائمه المنع"){
if($settings["filterlist"]!=NULL){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$filter = $settings["filterlist"];
for($z = 0;$z<=count($filter)-1;$z++){
$result = $result."$z-{$filter[$z]}"."\n";
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
*📋¦ قائمة الممنوعات
---------------------*
$result
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}else{
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*📋¦ قائمه الممنوعات :
📛| Not Director ~⪼ لا يوجد ممنوعات !*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
}
elseif($text == "منع $bantext"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$bantext = str_replace("منع ","",$text); 
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم منع الكلمة $bantext
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
$settings["filterlist"][]="$bantext";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"🔘┋لم يتم تفعيل البوت في مجموعتك⁉️┋ يرجى تفعيل البوت في المجموعة
☑️┋يمكنك تفعيل البوت مجانا م̷ـــِْن خلال ارسال كلمة { • تفعيل • }",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text == "الغاء منع $ubantext"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$text1 = str_replace(['الغاء فلترة'],'',$text );
$ubantext = str_replace("الغاء منع ","",$text); 
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم الغاء منع الكلمة $ubantext
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
$key = array_search($ubantext,$settings["filterlist"]);
unset($settings["filterlist"][$key]);
$settings["filterlist"] = array_values($settings["filterlist"]); 
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
}
if($text == "مسح قائمة المنع" or $text == "مسح الممنوعات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم مسح قائمة المنع 
".$em."بواسطة* [$first_name](tg://user?id=$from_id)
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
@$settings = json_decode(file_get_contents("data/$chat_id.json"),true);
unset($settings["filterlist"]);
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// setrules
if($settings["information"]["step"] == "setrules"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){if($tc == 'group' || $tc == 'supergroup'){
$plus = mb_strlen("$text ");
if($plus < 600){
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
*".$em."تم وضع قوانين *
*".$em."بواسطة *[$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["rules"]="$text";
$settings["information"]["step"]="none";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
❗️ لا يمكنك وضع اكثر من 600 حرف*
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
}
// setwelcome
if($settings["information"]["step"] == "setwelcome"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
if($tc == 'group' || $tc == 'supergroup'){
$plus = mb_strlen("$text ");
if($plus < 200){
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم وضع ترحيب*
*".$em."بواسطة *[$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["textwelcome"]="$text ";
$settings["information"]["step"]="none";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
⁉️¦يجب ان يكون العدد بين *1* إلى *200*  
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,

 ]);
}
}
}
}

if($text== "تفعيل الاعضاء" or $text== "تفعيل اضافة الاعضاء" or $text== "تفعيل لاعضاء"){
if($tc == 'group' || $tc == 'supergroup'){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$setadd = $settings["information"]["setadd"];
 bot('sendMessage',[
'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم تفعيل  الاعضاء  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
]);
$settings["information"]["add"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
} 
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
}
elseif($text== "تعطيل الاعضاء" or $text== "تعطيل اضافة الاعضاء" or $text== "تعطيل لاعضاء"){
if($tc == 'group' || $tc == 'supergroup'){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$setadd = $settings["information"]["setadd"];
 bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تعطيل الاعضاء  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settings["information"]["add"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
}
elseif(strpos($text, '/setadd ') !== false or strpos($text, 'وضع الاعضاء') !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$code = str_replace(['/setadd ','وضع الاعضاء'],'',$text );
if($code <= 20 && $code >= 1){
 bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم وضع $code
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settings["information"]["setadd"]="$code";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
} 
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"⁉️¦ يجب ان يكون العدد بين *1* إلى *20*  ",
'reply_to_message_id'=>$message_id,
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 ]);
}
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
if($text =="قفل الروابط"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الروابط*
*".$em."بواسطة *[$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["link"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الروابط" or $text =="فتح روابط"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الروابط  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["link"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
if($text =="قفل الانلاين"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الانلاين  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["inline"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الانلاين"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الروابط  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["inline"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
if($text =="قفل الانكليزيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الانكليزيه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["en"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الانكليزيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الانكليزيه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["en"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// lock photo
elseif($text =="قفل الصور" or $text =="قفل صور"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الصور  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["photo"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الصور" or $text =="فتح صور"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الصور  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["photo"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل الملصقات المتحركة" or $text =="قفل الملصقات المتحركه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الملصقات المتحركة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["is_sticker"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح االملصقات المتحركة" or $text =="فتح الملصقات المتحركه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح  الملصقات المتحركة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["is_sticker"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="تفعيل الردود" or $text == "فتح الردود"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الردود  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["rdodsg"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
]);
}
}
}
elseif($text =="تعطيل الردود" or $text == "قفل الردود"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الردود 
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["rdodsg"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// gif
elseif($text =="قفل المتحركة" or $text =="قفل المتحركه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل المتحركه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["gif"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" ".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح المتحركة" or $text =="فتح المتحركه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح المتحركه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["gif"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل الماركدوان"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الماركدوان  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["markdown"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" ".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الماركدوان"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح  الماركدوان  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["markdown"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل العربيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل العربية  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["ar"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" ".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح العربيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح العربيه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["ar"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// document
elseif($text =="قفل الملفات" or $text =="قفل ملفات،"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الملفات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["document"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الملفات" or $text =="فتح ملفات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الملفات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["document"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// video
elseif($text =="قفل الفيديو" or $text =="قفل فيديو"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الفيديو
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["video"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الفيديو" or $text =="فتح فيديو"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الفيديو 
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["video"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// edit
elseif($text =="قفل التعديل" or $text =="قفل تعديل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل التعديل  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["edit"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح التعديل" or $text =="فتح تعديل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح التعديل
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["edit"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// game
elseif($text =="قفل الالعاب" or $text =="قفل العاب"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الالعاب
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["game"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الالعاب" or $text =="فتح العاب"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الالعاب  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
 $settings["lock"]["game"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// location
elseif($text =="قفل المواقع" or $text =="قفل الموقع"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل المواقع
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["location"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح المواقع" or $text =="فتح الموقع"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح المواقع  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["location"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// contact
elseif($text =="قفل الجهات" or $text =="قفل جهات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل  الجهات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["contact"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الجهات" or $text =="فتح جهات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الجهات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["contact"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل تعديل الميديا" or $text == "قفل التعديل بالميديا"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الميديا  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["editmd"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح تعديل الميديا"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الميديا  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["editmd"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// tag
elseif($text =="قفل التاك" or $text =="قفل الهاش تاك"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل التاك  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tag"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح التاك" or $text =="فتح الهاش تاك"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح التاك  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tag"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// username 
elseif($text =="قفل المعرفات" or $text =="قفل المعرف"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل المعرفات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["username"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح المعرفات" or $text =="فتح المعرف"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح المعرفات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["username"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// audio
elseif($text =="قفل الصوت" or $text =="قفل الموسيقى"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الصوت  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["audio"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
يجب تفعيل البوت في المجموعة 
قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الصوت" or $text =="فتح صوت"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الصوت  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["audio"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"يجب تفعيل البوت في المجموعة 
قم بإرسال كلمة { • تفعيل • } لتفعيل البوت",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text == "تعطيل الايدي" or $text =="قفل الايدي" or $text == "قفل الايدي بالصوره" or $text == "قفل الايدي بلصوره"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الايدي بالصوره
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["iduser"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text == "تفعيل الايدي" or $text =="فتح الايدي" or $text == "فتح الايدي بالصوره" or $text == "فتح الايدي بلصوره"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الايدي بلصوره
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["iduser"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// replay
elseif($text =="قفل الرد"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الرد
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["reply"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الرد"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الرد  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["reply"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// tgservic
elseif($text =="قفل الاشعارات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الاشعارات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tgservic"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الاشعارات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الاشعارات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tgservic"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// video note
elseif($text =="قفل بصمة الفيديو"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل بصمة الفيديو  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["video_msg"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح بصمة الفيديو"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح بصمة الفيديو  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["video_msg"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// lock bots
elseif($text== "قفل البوتات" or $text== "قفل بوتات" or $text== "قفل البوت"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل البوتات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["bot"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text== "فتح البوتات" or $text== "فتح بوتات"or $text== "فتح البوت"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح البوتات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
 ",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["bot"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
if($text =="قفل البصمات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل البصمات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["voice"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح البصمات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح البصمات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["voice"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// sticker
elseif($text =="قفل الملصقات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الملصقات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["sticker"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الملصقات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الملصقات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["sticker"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
///tahsish😄///
elseif($text =="قفل التحشيش"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل التحشيش  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tahshish"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح التحشيش"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح التحشيش  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["tahshish"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// forward \\
elseif($text =="قفل التوجيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل التوجيه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forward"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح التوجيه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح التوجيه  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["forward"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// fosh \\
elseif($text =="قفل السيئات" or $text =="قفل الممنوعات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل السيئات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["fosh"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح السيئات" or $text =="فتح الممنوعات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح السيئات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["fosh"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل المنشورات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$pluscharacter = $settings["information"]["pluscharacter"];
$downcharacter = $settings["information"]["downcharacter"];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل المنشورات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["lockcharacter"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح المنشورات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح المنشورات  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["lockcharacter"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif(strpos($text, "وضع كلايش") !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$num = str_replace(['وضع كلايش'],'',$text );
$add = $settings["information"]["added"];
if($add == true){
$te = explode(" ",$num);
$startlock = $te[0];
$endlock = $te[1];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
*".$em."تم وضع *$startlock
*".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settings["information"]["downcharacter"]="$startlock";
$settings["information"]["pluscharacter"]="$endlock";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings); 
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text == "قفل التفليش" or $text == "تفعيل الحماية" or $text == "تفعيل الحماية"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تفعيل الحماية الامان100%
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["photo"]="مقفول";
$settings["lock"]["is_sticker"]="مقفول";
$settings["lock"]["gif"]="مقفول";
$settings["lock"]["video"]="مقفول";
$settings["lock"]["edit"]="مقفول";
$settings["lock"]["location"]="مقفول";
$settings["lock"]["editmd"]="مقفول";
$settings["lock"]["username"]="مقفول";
$settings["lock"]["iduser"]="مقفول";
$settings["lock"]["video_msg"]="مقفول";
$settings["lock"]["bot"]="مقفول";
$settings["lock"]["sticker"]="مقفول";
$settings["lock"]["forward"]="مقفول";
$settings["lock"]["fosh"]="مقفول";
$settings["lock"]["lockcharacter"]="مقفول";
$settings["lock"]["getlink"]="مقفول";
$settings["lock"]["link"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text == "فتح التفليش" or $text == "تعطيل الحماية" or $text =="تعطيل الحماية"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تعطيل الحماية الامان0%
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["photo"]="مفتوح";
$settings["lock"]["is_sticker"]="مفتوح";
$settings["lock"]["gif"]="مفتوح";
$settings["lock"]["video"]="مفتوح";
$settings["lock"]["edit"]="مفتوح";
$settings["lock"]["location"]="مفتوح";
$settings["lock"]["editmd"]="مفتوح";
$settings["lock"]["username"]="مفتوح";
$settings["lock"]["iduser"]="مفتوح";
$settings["lock"]["video_msg"]="مفتوح";
$settings["lock"]["bot"]="مفتوح";
$settings["lock"]["sticker"]="مفتوح";
$settings["lock"]["forward"]="مفتوح";
$settings["lock"]["fosh"]="مفتوح";
$settings["lock"]["getlink"]="مفتوح";
$settings["lock"]["link"]="مفتوح";
$settings["lock"]["lockcharacter"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
// farsi
if($text =="قفل الدردشة"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل الدردشة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["text"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح الدردشة"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الدردشة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["text"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="قفل جلب الرابط"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل جلب الرابط  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["getlink"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($text =="فتح جلب الرابط"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح جلب الرابط  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["getlink"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif(strpos($text, "/banall ") !== false or strpos($text, "حظر عام") !== false){
if(in_array($from_id,$Dev)){
$text = str_replace(['/banall ','حظر عام '],'',$text );
$stat = file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$text&user_id=".$text);
$statjson = json_decode($stat, true);
$name = $statjson['result']['user']['first_name'];
$username = $statjson['result']['user']['username'];
$id = $statjson['result']['user']['id'];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم حظر* [$re_name](tg://user?id=$id)  
*".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
 ]);
$user["banlist"][]="$text";
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
}
elseif(strpos($text, "/unbanall ") !== false or strpos($text, "الغاء الحظر العام ") !== false){
if(in_array($from_id,$Dev)){
$text = str_replace(['/unbanall ','الغاء الحظر العام '],'',$text );
$stat = file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$text&user_id=".$text);
$statjson = json_decode($stat, true);
$name = $statjson['result']['user']['first_name'];
$username = $statjson['result']['user']['username'];
$id = $statjson['result']['user']['id'];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم الغاء حظر  [$re_name](tg://user?id=$id)  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
 ]);
$key = array_search($text,$user["banlist"]);
unset($user["banlist"][$key]);
$user["banlist"] = array_values($user["banlist"]); 
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
}
if($text == "تعيين اسم للبوت" or $text == "تعين اسم البوت" ){
if( in_array($from_id,$Dev)){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*حسنا ارسل الاسم الجديد*",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
]);
$settingdev["namebot"]="$from_id";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}}
if($text && $settingdev["namebot"]=="$from_id" and in_array($from_id,$Dev)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "*".$em." تم اضافت اسم للبوت *",'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id
]);
$settingdev["namebot"]="done";
$settingdev["namebotn"]="$text";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}
if($text && $settingdev["rmz"]=="$from_id" and in_array($from_id,$Dev)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "*تم تحديث رموز السورس $text *",'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message_id
]);
$settingdev["rmz"]="done";
$settingdev["source"]="$text";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}
elseif($text == "تعيين رموز السورس" or $text == "تعين رموز السورس"){
if(in_array($from_id,$Dev)){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*ارسل الرمز الجديد*",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
]);
$settingdev["rmz"]="$from_id";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}}
elseif($text == "حذف رموز السورس" or $text == "حذف رموز السورس"){
if(in_array($from_id,$Dev)){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*تم الحذف*",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
]);
unset($settingdev["source"]);
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}}
elseif($text== "المحظورين عام"){
if(in_array($from_id,$Dev)){
$silent = $user["banlist"];
for($z = 0;$z <= count($silent)-1;$z++){
$result = $result.$silent[$z]."\n";
}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."المحظورين عام من البوت
$result",
'reply_to_message_id'=>$message_id,
 ]);
}
}
elseif($text == "بوت" || $text == "شسمك"){
$namebot = $settingdev["namebotn"];
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"*اسمي $namebot *"
,'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id,
]);}
$message = $update->message;
$arr = array('🥺".$em." ها ها جيت 🙄','شكوو🥺','موجود عمري😌','اهوو هم انت 😒','ها يروحي 😍','بيه كرونا 💔🙇‍♂️');
$arr1 = array_rand($arr,1);
$namebot = $settingdev["namebotn"];
if($text == $namebot){
if($tc == 'group' || $tc == 'supergroup'){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*انا $namebot لحماية المجموعات*",
'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id,
]);
} 
}
elseif($text && $settingdev["deveradok"]=="ok" and in_array($from_id,$Dev)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text" => "*⚠️┇تم اضافت كليشة المطور*",'parse_mode'=>"MARKDOWN",
 'reply_to_message_id'=>$message_id
,]);
$settingdev["deveradok"]="done";
$settingdev["deverad"]="$text";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}
elseif($text == "تعيين كليشة مطور" and in_array($from_id,$Dev)){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"*
".$em."اهلا بك * [$first_name](tg://user?id=$from_id)  
*".$em."قم بارسال كليشة المطور الان*  
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settingdev["deveradok"]="ok";
$settingdev = json_encode($settingdev,128|34|256);
file_put_contents("DEVER.json",$settingdev);
}
elseif($text == "المطور"){
if($tc == 'group' || $tc == 'supergroup'){
$devrad = $settingdev["deverad"];
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"$devrad",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
]);}}
if($text=="/start" && $tc == "private"){
if(!in_array($from_id,$Dev) && !in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em." أنا بوت مجاني مرحبا بك [$first_name](tg://user?id=$from_id).
".$em." اسمي $namebot .
".$em." انا مختص بحماية القروبات من الهجمات. 
".$em." فقط قم باضافتي الى المجموعه .
".$em." ثم قم برفعي مشرف  وارسل تفعيل .
".$em." من مميزاتي الحماية والبحث في القرآن والتفاسير والأحاديث    .
".$em." مطور البوت  يوسف لبان.
┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"اضفني الى مجموعتك ".$em." ", 'url'=>"http://t.me/Musliem3bot?startgroup=new"]],
]])
]);
}}
elseif($text =="مغادرة مجموعة"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
 ".$em."  حسننا عزيزي المطور،
".$em." الان ارسل غادر + ايدي مجموعة
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
elseif(strpos($text  , "مغادرة" ) !== false or strpos($text  , "/left " ) !== false){
$text = str_replace(['/left ','مغادرة'],'',$text );
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
تم حظر المجموعة
$text

تم الخروج ✅",
]);
bot('LeaveChat',[
'chat_id'=>$text,
]);
unlink("data/$text.json");
}
}
elseif($text =="الاحصائيات"){
if(in_array($from_id,$Dev) or in_array($from_id,$developer)){
$users = count($user["userlist"]);
$group = count($group["grouplist"]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em." الاحصائيات هي 
".$em."  •عدد المجموعات: $group
".$em." عدد المستخدمين: $users*
------------------------
",'parse_mode'=>"markdown",
'reply_to_message_id'=>$message_id,
]);
}}
if($text== "اذاعة بالخاص" or $text == "اذاعه بالخاص" && in_array($from_id,$Dev)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."  حسننا عزيزي المطور،
".$em." ارسل رسالتك الان
",
'reply_to_message_id'=>$message_id,
]);
$user["userjop"]["$from_id"]["file"]="senduser";
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
if($text== "اذاعة بلمجموعات" or $text == "اذاعه بالمجموعات" && in_array($from_id,$Dev)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."  حسننا عزيزي المطور،
".$em." ارسل رسالتك الان
",
'reply_to_message_id'=>$message_id,
]);
$user["userjop"]["$from_id"]["file"]="sendgroup";
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
if($text== "توجيه بالمجموعات" or $text == "توجية بالمجموعات" && in_array($from_id,$Dev)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."  حسننا عزيزي المطور،
".$em." ارسل رسالتك الان
",
'reply_to_message_id'=>$message_id,
]);
$user["userjop"]["$from_id"]["file"]="forwardgroup";
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
if($text== "توجيه بالخاص" or $text == "توجية بالخاص" && in_array($from_id,$Dev)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."  حسننا عزيزي المطور،
".$em." ارسل رسالتك الان
",
'reply_to_message_id'=>$message_id,
]);
$user["userjop"]["$from_id"]["file"]="forwarduser";
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
}
if($message && $user["userjop"]["$from_id"]["file"] == "forwardgroup"){
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $group["grouplist"];
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" تم ارسال الرسالة بنجاح".$em." ",
'reply_to_message_id'=>$message_id,
]);
for($z = 0;$z <= count($numbers)-1;$z++){
bot('forwardMessage', [
'chat_id'=>$numbers[$z],
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);
}
}
if($message && $user["userjop"]["$from_id"]["file"] == 'sendgroup'){
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $group["grouplist"];
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم ارسال رسالتك بنجاح ".$em." ",
'reply_to_message_id'=>$message_id,
]);
for($z = 0;$z <= count($numbers)-1;$z++){
bot('sendmessage',[
'chat_id'=>$numbers[$z],
'text'=>"$text",
]);
}
}
if($message and $user["userjop"]["$from_id"]["file"] == 'senduser'){
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["userlist"];
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم ارسال رسالتك بنجاح ".$em." ",
'reply_to_message_id'=>$message_id,
 ]);
for($z=0;$z<=count($numbers)-1;$z++){
bot('sendmessage',[
 'chat_id'=>$numbers[$z],
'text'=>"$text",
]);
}
}
if($message and $user["userjop"]["$from_id"]["file"] == "forwarduser"){
$user["userjop"]["$from_id"]["file"]="none";
$numbers = $user["userlist"];
$user = json_encode($user,128|34|256);
file_put_contents("data/user.json",$user);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم ارسال الرسالة بنجاح ".$em." ",
'reply_to_message_id'=>$message_id,
]);
for($z = 0;$z <= count($numbers)-1;$z++){
bot('forwardMessage', [
'chat_id'=>$numbers[$z],
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);
}}
$locklink = $settings["lock"]["link"];
$markdown = $settings["lock"]["markdown"];
$editmd = $settings["lock"]["editmd"];
$lockusername = $settings["lock"]["username"];
$locktag = $settings["lock"]["tag"];
$rdodsg = $settings["lock"]["rdodsg"];
$ar = $settings["lock"]["ar"];
$inline = $settings["lock"]["inline"];
$en = $settings["lock"]["en"];
$is_sticker = $settings["lock"]["is_sticker"]; 
$lockedit = $settings["lock"]["edit"];
$lockfosh = $settings["lock"]["fosh"];
$lockbots = $settings["lock"]["bot"];
$lockforward = $settings["lock"]["forward"];
$locktg = $settings["lock"]["tgservic"];
$lockreply = $settings["lock"]["reply"];
$lockcmd = $settings["lock"]["cmd"];
$lockdocument = $settings["lock"]["document"];
$lockgif = $settings["lock"]["gif"];
$iduser = $settings["lock"]["iduser"];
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
$sigchange = $settings["lock"]["downloadmid"];
$Middown = $settings["lock"]["downloadmid"];
$tahshish = $settings["lock"]["tahshish"];
$getlinkk = $settings["lock"]["getlink"];
if($text =="الاعدادات"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$textoi = str_replace("| فعال |","","📋¦ اعدادات المجموعه : 
┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉
".$em." التاك » { $locktag }
".$em." العربية » { $ar }
".$em." الاتجليزية » { $en }
".$em." المعرفات » { $lockusername }
".$em." التعديل » { $lockedit }
".$em." الروابط » { $locklink }
".$em." المتحركه » { $lockgif }
".$em." الصور » { $lockphoto }
".$em." الايدي » { $iduser }
".$em." الموسيقى » { $lockaudio }
".$em." البصمات » { $lockvoice }
".$em." المنشورات » { $lockcharacter }
".$em." الالعاب » { $lockgame }
".$em." التوجيه » { $lockforward }
".$em." الانلاين » { $inline }
".$em." السيئات » { $lockfosh }
".$em." المنشورات » { $lockcharacter }
".$em." الرد » { $lockreply }
".$em." الاشعارات » { $locktg }
".$em." بصمة الفيديو » { $lockvideo_note }
".$em." الموقع » { $locklocation }
".$em." الملفات » { $lockdocument }
".$em." الجهات » { $lockcontact }
".$em." الماركدوان » { $markdown }
".$em." تعديل الميديا { $locklink }
".$em." الملصقات » { $locksticker }
".$em." التحشيش » { $tahshish }
".$em." الدردشة » { $locktext }
".$em." البوتات » { $lockbots }
".$em." الردود » { $rdodsg }
".$em." تحويل الصيغ » { $sigchange }
".$em." تحميل الميديا » { $Middown }
".$em." الملصقات المتحركة » { $is_sticker }
".$em." جلب الرابط » { $getlinkk }
┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉");
$text2 = str_replace("| غير مفعل |","","$textoi");
bot('sendmessage',[ 
'chat_id'=>$chat_id,
'text'=>"*$text2*",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>". ❎ ." ,'callback_data'=>'zxvhgrs']],
[['text'=>'🔙' ,'callback_data'=>"home"]],
]])
]);
}
}
if($text== 'غادر'){
if(in_array($from_id,$Dev)){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em." تم مغادرة   المجموعة  
".$em." بواسطة [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
bot('LeaveChat',[
'chat_id'=>$chat_id,
]);
}
else
{
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"⚠️عذرا الامر ليس لك عزيزي",
]);
}
}
elseif($text =="القوانين"){
if($status !=creator&& $status !=administrator&& !in_array($from_id,$Dev) && !in_array($from_id,$manger) && !in_array($from_id,$admin_user) && !in_array($from_id,$mmyaz) && !in_array($from_id,$developer)){
if($tc == 'group' || $tc == 'supergroup'){
$lockcmd = $settings["lock"]["cmd"];
if($lockcmd == "مفتوح"){
$text1 = $settings["information"]["rules"];
$quanin = str_replace(["gpname","username","time"],["$namegroup","@$username","$date | $date2"],"$text1");
 bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>"
$quanin
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
]);
}
}
}
else
{
date_default_timezone_set('Asia/Baghdad');
$date = date('Y-m-d');
$date2 = date("H:i");
$text1 = $settings["information"]["rules"];
$quanin = str_replace(["gpname","username","time"],["$namegroup","@$username","$date | $date2"],"$text1");
 bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>"
$quanin
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
 'reply_to_message_id'=>$message_id,
]);
}
}
elseif(strpos($text, '/setrules ') !== false or strpos($text, 'وضع قوانين') !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$code = str_replace(['/setrules ','وضع قوانين'],'',$text );
$plus = mb_strlen("$code");
if($plus < 600){
 bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم وضع قوانين  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settings["information"]["rules"]="$code";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." يجب ان يكون العدد بين 1 إلى 600 ",
'reply_to_message_id'=>$message_id,
 ]);
}
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 

",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
elseif($rt && $text =="تثبيت"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){ bot('pinChatMessage',[
 'chat_id'=>$chat_id,
 'message_id'=>$replyid
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم تثبيت الرسالة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
 }
}
elseif($text =="الغاء التثبيت"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){ bot('unpinChatMessage',[
 'chat_id'=>$chat_id,
 'message_id'=>$replyid,
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم الغاء تثبيت الرسالة  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) ",
'reply_to_message_id'=>$message_id,
 ]);
 }
}
elseif($rt && $text == "الغاء الحظر"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
if($statusrt != 'creator' && $statusrt != 'administrator' && !in_array($re_id,$Dev)){
bot('unbanChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$re_id
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم الغاء حظر* [$re_name](tg://user?id=$re_id)  
*".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
} 
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" لايمكنني الغاء تقييد الادمنية او المدراء او المطورين او المميزين",
'reply_to_message_id'=>$message_id,
 ]);
}
}
}
//del
elseif($rt && $text== "حذف"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){ bot('deletemessage',[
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
elseif(strpos($text, '/rmsg') !== false or strpos($text, 'تنظيف') !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$num = str_replace(['/rmsg ','تنظيف'],'',$text );
if($num <= 300 && $num >= 1){
$add = $settings["information"]["added"];
if($add == true){
for($i=$message_id; $i>=$message_id-$num; $i--){
bot('deletemessage',[
'chat_id' => $chat_id,
'message_id' =>$i,
]);
}
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text' =>"*
".$em." تم مسح $num من الرسائل
".$em." بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعة 
",
'reply_to_message_id'=>$message_id,
 ]);
}
}
else
{
bot('sendmessage',[
 'chat_id' => $chat_id,
 'text'=>"
".$em." يجب ان يكون العدد بين 1 إلى 300",
]);
}
}
}
//setname
if(strpos($text, 'ضع اسم') !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$newname= str_replace('ضع اسم','',$text);
 bot('setChatTitle',[
 'chat_id'=>$chat_id,
 'title'=>$newname
]);
bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"*
".$em."تم وضع اسم للمجموعة
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}}
if(strpos($text, 'ضع وصف')!== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$newdec= str_replace('ضع وصف','',$text);
bot('setChatDescription',[
'chat_id'=>$chat_id,
'description'=>$newdec
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم وضع الوصف  
".$em."بواسطة* [$first_name](tg://user?id=$from_id)
",'parse_mode'=>'MarkDown',
]);
}
}
$armofaddurl = $settings["information"]["addurl"];
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
if($text == "تعيين الرابط" or $text == "تعيين الرابط" or $text =="ضع رابط" or $text == "وضع رابط"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*ارسل رابط المجموعه لطفا".$em." *
",'parse_mode'=>"MARKDOWN",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["addkaddurl"]="$from_id";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}}
if($text and $settings["addkaddurl"] == $from_id){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."المسؤل [$first_name](tg://user?id=$from_id) 
".$em."تم تعين الرابط
",'parse_mode'=>"MARKDOWN",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["information"]["addurl"]="$text";
$settings["addkaddurl"]="done";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}}
elseif($text == "حذف الرابط" or $text == "مسح الرابط"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$developer)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."المسؤل* [$first_name](tg://user?id=$from_id) 
*".$em."تم حذف الرابط*
",
'parse_mode'=>"MARKDOWN",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["information"]["addurl"]="";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
}
$armofaddurl = $settings["information"]["addurl"];
if($text =="الرابط"){
if($tc == 'group' || $tc == 'supergroup'){
$lockcmd = $settings["lock"]["getlink"];
if($lockcmd == "مفتوح"){
$armofaddurl = $settings["information"]["addurl"];
if($armofaddurl ==null){
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
$namegroup = $message->chat->title;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."𝐠𝐫𝐨𝐮𝐩 𝐥𝐢𝐧𝐤𖤍 :
".$em."[$namegroup]($getlinkde)
*••━━━━━━━━━━━━━━••*
",'parse_mode'=>'markdown','disable_web_page_preview'=>false,
'reply_to_message_id'=>$message_id,
]);
}}}}
$armofaddurl = $settings["information"]["addurl"];
if($text =="الرابط"){
if($tc == 'group' || $tc == 'supergroup'){
$lockcmd = $settings["lock"]["getlink"];
if($lockcmd == "مفتوح"){
$armofaddurl = $settings["information"]["addurl"];
if($armofaddurl !=null){
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
$namegroup = $message->chat->title;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."𝐠𝐫𝐨𝐮𝐩 𝐥𝐢𝐧𝐤𖤍 :
".$em."[$namegroup]($armofaddurl)
*••━━━━━━━━━━━━━━••*
",'parse_mode'=>'markdown','disable_web_page_preview'=>false,
'reply_to_message_id'=>$message_id,
]);
}
}
}
}
if($text == "الرابط" and $settings["lock"]["getlink"]=="مقفول"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em." جلب الرابط معطل ۔
••━━━━━━━━━━━━━━•• *
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}
if($text == "التاريخ" or $text == "اليوم" or $text == "الوقت"){
date_default_timezone_set('Asia/Baghdad');
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."• اهلا بك [$first_name](tg://user?id=$from_id)
".$em."• الوقت الأن".date('h:i A') ." 
".$em."• التاريخ الأن.".date('Y/m/d').".
••━━━━━━━━━━━━━━••
",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}

elseif($text== "قفل الكل" or $text== "automatic" or $text== "قفل كل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){if($tc == 'group' || $tc == 'supergroup'){
$add = $settings["information"]["added"];
if($add == true){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."تم قفل الكل  
".$em."بواسطة [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
$settings["lock"]["link"]="مقفول";
$settings["lock"]["username"]="مقفول";
$settings["lock"]["bot"]="مقفول";
$settings["lock"]["forward"]="مقفول";
$settings["lock"]["tgservices"]="مقفول";
$settings["lock"]["contact"]="مقفول";
$settings["lock"]["text"]="مقفول";
$settings["lock"]["is_sticker"]="مقفول";
$settings["lock"]["sticker"]="مقفول";
$settings["lock"]["gif"]="مقفول";
$settings["lock"]["voice"]="مقفول";
$settings["lock"]["fosh"]="مقفول";
$settings["lock"]["lockcharacter"]="مقفول";
$settings["lock"]["inline"]="مقفول";
$settings["lock"]["en"]="مقفول";
$settings["lock"]["photo"]="مقفول";
$settings["lock"]["markdown"]="مقفول";
$settings["lock"]["ar"]="مقفول";
$settings["lock"]["document"]="مقفول";
$settings["lock"]["video"]="مقفول";
$settings["lock"]["edit"]="مقفول";
$settings["lock"]["game"]="مقفول";
$settings["lock"]["location"]="مقفول";
$settings["lock"]["editmd"]="مقفول";
$settings["lock"]["tag"]="مقفول";
$settings["lock"]["audio"]="مقفول";
$settings["lock"]["iduser"]="مقفول";
$settings["lock"]["reply"]="مقفول";
$settings["lock"]["tgservic"]="مقفول";
$settings["lock"]["video_msg"]="مقفول";
$settings["lock"]["bot"]="مقفول";
$settings["lock"]["sigmidia"]="مقفول";
$settings["lock"]["downloadmid"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعه 
",
'reply_to_message_id'=>$message_id,
 ]);
}}}}
elseif($text =="unmute all" or $text =="فتح الكل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح الكل  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["link"]="مفتوح";
$settings["lock"]["username"]="مفتوح";
$settings["lock"]["bot"]="مفتوح";
$settings["lock"]["forward"]="مفتوح";
$settings["lock"]["tgservices"]="مفتوح";
$settings["lock"]["contact"]="مفتوح";
$settings["lock"]["text"]="مفتوح";
$settings["lock"]["is_sticker"]="مفتوح";
$settings["lock"]["sticker"]="مفتوح";
$settings["lock"]["gif"]="مفتوح";
$settings["lock"]["voice"]="مفتوح";
$settings["lock"]["fosh"]="مفتوح";
$settings["lock"]["lockcharacter"]="مفتوح";
$settings["lock"]["inline"]="مفتوح";
$settings["lock"]["en"]="مفتوح";
$settings["lock"]["photo"]="مفتوح";
$settings["lock"]["markdown"]="مفتوح";
$settings["lock"]["ar"]="مفتوح";
$settings["lock"]["document"]="مفتوح";
$settings["lock"]["video"]="مفتوح";
$settings["lock"]["edit"]="مفتوح";
$settings["lock"]["game"]="مفتوح";
$settings["lock"]["location"]="مفتوح";
$settings["lock"]["editmd"]="مفتوح";
$settings["lock"]["tag"]="مفتوح";
$settings["lock"]["audio"]="مفتوح";
$settings["lock"]["iduser"]="مفتوح";
$settings["lock"]["reply"]="مفتوح";
$settings["lock"]["tgservic"]="مفتوح";
$settings["lock"]["video_msg"]="مفتوح";
$settings["lock"]["bot"]="مفتوح";
$settings["lock"]["sigmidia"]="مفتوح";
$settings["lock"]["downloadmid"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
]);
}}}
// setwelcome
if(strpos($text, "ضع ترحيب") !== false){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
$add = $settings["information"]["added"];
if($add == true){
$we = str_replace(['ضع ترحيب'],'',$text);
$plus = mb_strlen("$we");
if($plus < 600){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم وضع ترحيب  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["textwelcome"]="$we";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em."  لقد ارسلت رسالة تحتوي600 حرف لٱ يمكنك ارسال اكثر م̷ـــِْن 600 حرف",
'reply_to_message_id'=>$message_id,
 ]);
}}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعه 
 ",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text == "الترحيب"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$text = $settings["information"]["textwelcome"];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
$text
",'reply_to_message_id'=>$message_id,'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
$settings["information"]["welcome"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}}}
// welcome enbale and disable
elseif($text== "تفعيل الترحيب" or $text == "فتح الترحيب"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
$text = $settings["information"]["textwelcome"];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تفعيل الترحيب  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["welcome"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعه
",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text== "تعطيل الترحيب" or $text == "قفل الترحيب"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم تعطيل الترحيب  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["information"]["welcome"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" 
".$em."خطأ البوت لا يعمل بسبب عدم تفعيل البوت
".$em."ارسل كلمة تفعيل لتفعيل البوت في المجموعه 
",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text =="قفل تحويل الصيغ" or $text =="قفل الصيغ"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل تحويل الصيغ  
".$em."بواسطة *[$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["sigmidia"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text =="فتح تحويل الصيغ" or $text =="فتح الصيغ"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح تحويل الصيغ  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["sigmidia"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text =="قفل تحميل الفديو" or $text =="قفل تحميل الميديا" or $text == "قفل التحميل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم قفل تحميل الميديا  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["downloadmid"]="مقفول";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
 ]);
}}}
elseif($text =="فتح تحميل الفديو" or $text =="فتح تحميل الميديا" or $text == "فتح التحميل"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){$add = $settings["information"]["added"];
if($add == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم فتح تحميل الميديا  
".$em."بواسطة* [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
 ]);
$settings["lock"]["downloadmid"]="مفتوح";
$settings = json_encode($settings,128|32|256);
file_put_contents("data/$chat_id.json",$settings);
}
else
{
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"".$em." عذرا البوت غير مفعل في المجموعة
".$em." ارفع البوت مشرف وارسل كلمة تفعيل",
'reply_to_message_id'=>$message_id,
]);
}}}

elseif($status == "creator" || $status == "administrator" or in_array($from_id,$Dev) || in_array($from_id,$developer) || in_array($from_id,$admin_user) || in_array($from_id,$manger)){
if($text == "المجموعه" or $text == "معلومات المجموعه" or $text == "معلومات المجموعة"){
$mem = bot('getchatmemberscount',['chat_id'=>$chat_id])->result;
$cmg = file_get_contents("data/count/$chat_id.txt");
$cmssg = explode("\n",$cmg);
$cmsg = count($cmssg);
$getlink = file_get_contents("https://api.telegram.org/bot$token/exportChatInviteLink?chat_id=$chat_id");
$jsonlink = json_decode($getlink, true);
$getlinkde = $jsonlink['result'];
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"*
".$em." معلومات المجموعة :*
*————————————————*
".$em."ايدي المجموعة : `".$chat_id."`
".$em."اسم المجموعة : [$namegroup]
".$em."رابط المجموعة :[$getlinkde]
".$em."عدد الاعضاء : $mem
".$em."عدد الرسائل : $message->message_id",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>$inlinebutton,]);}}
elseif($text == "صورتي"){
$username = $message->from->username;
$photo = "http://telegram.me/$username";
bot('SendPhoto',[
'chat_id'=>$chat_id,
'photo'=>$photo,
'caption'=>"*".$em." عزيزي هاذه صورتك*",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
if($text =="السورس" || $text =="سورس"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
..

".$em."سورس php
".$em."[قناة السورس](https://t.me/yousef_labban1)
".$em."[معرف المطور](https://t.me/yousef_labban1)
..
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>" •قناة الملفات• ",'url'=>"https://telegram.me/yousef_labban1"]]],
])
]);
}
$ti = explode("وضع لقب",$text);
if($ti[1] && $rt){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) || in_array($from_id,$developer)){
bot('promoteChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$re_id,
'can_change_info'=>false,
'can_restrict_members'=>false,
'can_pin_messages'=>false,
'can_delete_messages'=>false,
'can_invite_users'=>true,
'can_promote_members'=>false,
]);
bot('setChatAdministratorCustomTitle',[
'chat_id'=>$chat_id,
'user_id'=>$re_id,
'custom_title'=>$ti[1],
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em." العضو » [$re_name](tg://user?id=$re_id)
".$em." تم وضع ($ti[1]) كلقب له .
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}else{
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
*".$em." الامر ليس لك عزيزي ،*
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
elseif($rt and $text == "لقبه"){
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) || in_array($from_id,$developer)){
$a = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$chat_id&user_id=$re_id"));
$b = $a->result->custom_title;
if($b){
$b = "$b";}
elseif(!$b){
$b = "بلا لقب";}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*".$em." العضو »* [$re_name](tg://user?id=$re_id)
*".$em."لقبه ($b).*
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}else{
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
*".$em." الامر ليس لك عزيزي ،*
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
elseif($text == "لقبي"){
$a = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$chat_id&user_id=$from_id"));
$b = $a->result->custom_title;
if($b){
$b = "$b";}
elseif(!$b){
$b = "بلا لقب";}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*".$em." العضو »* [$first_name](tg://user?id=$from_id)
*".$em."لقبك ($b).*
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}
elseif($text == "رابط حذف" or $text == "رابط الحذف" or $text == "اريد احذف الحساب" or $text == "ححذف"){
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>" ⸨ رابط حذف التلكرام ⸩ 🗑
➧https://telegram.org/deactivate
••━━━━━━━━━━━━━━••
",
'reply_to_message_id'=>$message->message_id, 
]);
}

if($message->new_chat_member){
$new['new'][$chat_id][$from_id] = ($new['new'][$chat_id][$from_id]+1);
file_put_contents('data/$chat_id.json', json_encode($new,128|32|256));
}
if($new['new'][$chat_id][$from_id] == null){
$new = 0;
}else{
$new = $new['new'][$chat_id][$from_id];
}
if($text == 'جهاتي'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
".$em."انت » [$first_name](tg://user?id=$from_id)
".$em." جهاتك » $new",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
]);
}
if($status == 'creator' or in_array($from_id,$mosha)or in_array($from_id,$Dev) or in_array($from_id,$manger) or in_array($from_id,$admin_user) or in_array($from_id,$developer)){
if($rt && strpos($text, 'اضف رسائل') !== false){
$num= str_replace('اضف رسائل','',$text);
if($num <= 300000000 && $num >= 1){ 
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*
".$em."تم اضافة $num رساله ،
".$em."الى العضو »* [$re_name](tg://user?id=$re_id)
",
'parse_mode'=>"MARKDOWN",'disable_web_page_preview'=>true,'reply_to_message_id'=>$message->message_id,
]);
$msgs = json_decode(file_get_contents('data/$chat_id.json'),true);
$update = json_decode(file_get_contents('php://input'));
$msgs['msgs'][$chat_id][$re_id] = ($msgs['msgs'][$chat_id][$re_id]+$num);
file_put_contents('data/$chat_id.json', json_encode($msgs,128|32|256));
}}}
if($text == "msg" or $text == "رسائلي" or $text == "رسائلي"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*".$em."❉ رسائلك »{ ".$msgs['msgs'][$chat_id][$from_id]." } ➺*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id,
]);}
if($text == "مسح رسايلي" or $text == "مسح رسائلي"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*".$em."✣ تم مسح { ".$msgs['msgs'][$chat_id][$from_id]." } من رسائلك ✓*",
'parse_mode'=>"MARKDOWN",
'reply_to_message_id'=>$message->message_id, ]);
$msgs = json_decode(file_get_contents('data/$chat_id.json'),true);
$msgs['msgs'][$chat_id][$from_id] = ($msgs['msgs'][$chat_id][$from_id]=0);
file_put_contents('data/$chat_id.json', json_encode($msgs));
$game['game'][$chat_id][$from_id] = ($game['game'][$chat_id][$from_id]-20);file_put_contents('game.json', json_encode($game,128|32|256));
}
###hadith###
$g = str_replace('حديث ','',$text);
if($text == "حديث $g"){
$a = file_put_contents("$from_id.txt",
Strip_tags(file_get_contents("https://musliem-bot.ml/Hadith/Index.php?k=".$g)));
$get = file_get_contents("$from_id.txt");
$ex = explode("--------------",$get);
for($i=0;$i<count($ex);$i++){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$ex[$i]
]);
}
if($i <= count($ex)){
bot('senddocument',[
'chat_id'=>$chat_id,
'document'=>new CURLFile("$from_id.txt"),
'caption'=>"النتائج بالكامل داخل الملف",
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
تم البحث واظهار النتائج بنجاح ✅
للبحث مجددا ارسل حديث + نص الحديث
—————
",
]);
unlink("$from_id.txt");
}
}
###

$update = json_decode(file_get_contents("php://input"));
$message = $update->message;
$id = $message->from->id;
$chat_id = $message->chat->id;
$text = $message->text;
$message_id = $message->message_id;

$json = json_decode(file_get_contents("save.txt"),true);
$getjson = json_decode(file_get_contents("save.txt"));

$user = $getjson->$id;
$save = $user->save;

$sour = array("عودة","الفاتحة","البقرة","ال عمران","النساء","المائدة","الأنعام","الأعراف","الأنفال","التوبة","يونس","هود","يوسف","الرعد","ابراهيم","الحجر","النحل","الإسراء","الكهف","مريم","طه","الأنبياء","الحج","المؤمنون","النور","الفرقان","الشعراء","النمل","القصص","العنكبوت","الروم","لقمان","السجدة","الأحزاب","سبإ","فاطر","يس","الصافات","ص","الزمر","غافر","فصلت","الشورى","الزخرف","الدخان","الجاثية","الأحقاف","محمد","الفتح","الحجرات","ق","الذاريات","الطور","النجم","القمر","الرحمن","الواقعة","الحديد","المجادلة","الحشر","الممتحنة","الصف","الجمعة","المنافقون","التغابن","الطلاق","التحريم","الملك","القلم","الحاقة","المعارج","نوح","الجن","المزمل","المدثر","القيامة","الانسان","المرسلات","النبإ","النازعات","عبس","التكوير","الإنفطار","المطففين","الإنشقاق","البروج","الطارق","الأعلى","الغاشية","الفجر","البلد","الشمس","الليل","الضحى","الشرح","التين","العلق","القدر","البينة","الزلزلة","العاديات","القارعة","التكاثر","العصر","الهمزة","الفيل","قريش","الماعون","الكوثر","الكافرون","النصر","المسد","الإخلاص","الفلق","الناس");

//الباحث النصي

$write = array(
  "بحث",
  "الميسر",
  "الجلالين",
  "شرح بالإنجليزية",
  "عودة",
  );
$writeafter = array(
  "search",
  "tafser2",
  "tafser1",
  "english"
  );
$writemessage = array(
  "حسنا ، أرسل ما تذكره من الاية ليتم البحث عنها",
  "حسنا ، أرسل ما تذكره من الاية ليتم تفسيرها -تفسير الميسر-",
  "حسنا ، أرسل ما تذكره من الاية ليتم تفسيرها -تفسير الجلالين-",
  "حسنا ، أرسل ما تذكره من الاية ليتم شرحها باللغة الإنجليزية",
  );
$writesave = str_replace($write, $writeafter, $text);
$writemessage = str_replace($write, $writemessage, $text);


//الباحث الصوتي

$sound = array(
  "عبد الباسط عبد الصمد",
  "عبد الله المطرود",
  "عبد الرحمن العوسي",
  "أبو بكر الشاطري",
  "أحمد العجمي",
  "فارس عباد",
  "محمود خليل الحصري",
  "ماهر المعيقلي",
  "محمد صديق المنشاوي",
  "عودة",
  );

$soundafter = array(
  "abdul_basit",
  "al_matrood",
  "al_ausi",
  "al_shatri",
  "al_ajmi",
  "abbad",
  "al_husori",
  "al_mueaqly",
  "sddeq",
  );
  
$soundsave = str_replace($sound, $soundafter, $text);

//start
if( $text == "عودة"){
  $json ["$id"]["save"] = "start";
  file_put_contents("save.txt",json_encode($json));
  bot("sendMessage",[
    "chat_id"=>$chat_id,
    "text"=>"*
🗳 اهلا بك في قائمة الاوامر :
—————*
۝  بحث ~ للبحث عن اية
۝  الميسر ~ لتفسير اية
۝  الجلالين ~ لتفسير اية
۝  شرح بالإنجليزية ~ لترجمة اية 
۝  بحث صوتي ~ للبحث الصوتي 
۝  عودة ~ للرجوع الى القائمة 
*۝  اللهم صل على محمدا وال محمد ♡*
*—————*",'parse_mode'=>'markdown',
    "reply_to_message_id"=>$message_id,
  ]);
  return;
}


if(in_array($text,$write)){
  $json ["$id"]["save"] = "$writesave";
  file_put_contents("save.txt",json_encode($json));
  bot("sendMessage",[
    "chat_id"=>$chat_id,
    "text"=>$writemessage,
    "reply_to_message_id"=>$message_id,
  ]);
  return;
}

if(in_array($save,$writeafter)){
  $get = json_decode(file_get_contents("https://api-quran.cf/quransql/index.php?text=".urlencode($text)."&type=".$save))->result;
  $count = count($get);
  if($count > 10)
    $l = 10;
  else
    $l = $count;
  for( $i=0; $i <= $l; $i++){
    bot("sendMessage",[
      "chat_id"=>$chat_id,
      "text"=>$get[$i],
'reply_markup'=>json_encode([
'remove_keyboard'=>true
])
    ]);
$json["$id"]["save"] = "done";
  file_put_contents("save.txt",json_encode($json));
  }
}



//أوامر الباحث الصوتي


if($text == "بحث صوتي"){
  foreach($sound as $key){
    $keyboard[] = [$key];
  }
  bot("sendMessage",[
    "chat_id"=>$chat_id,
    "text"=>"
حسنا ، اختر أحد القراء
    ",
    "reply_to_message_id"=>$message_id,
    "reply_markup"=>json_encode([
      'keyboard'=>$keyboard
    ])
  ]);
}
if($text){
if(in_array($text,$sound)){
  $json["$id"]["save"] = "$soundsave";
  file_put_contents("save.txt",json_encode($json));
  foreach($sour as $key){
    $keyboard[] = [$key];
  }
  bot("sendMessage",[
    "chat_id"=>$chat_id,
    "text"=>"تم إختيار القارئ ، قم الان بكتابة اسم السورة أو قم بالإختيار من الكيبورد في الاسفل..",
    "reply_to_message_id"=>$message_id,
    "reply_markup"=>json_encode([
      'keyboard'=>$keyboard
    ])
  ]);
}
}
if($text){
if(in_array($save,$soundafter)){
  $get = json_decode(file_get_contents("https://api-quran.cf/quransql/mp3.php?text=".urlencode($text)."&reader=".$save));
  bot('sendaudio',[
    'chat_id' => $chat_id,
    'audio' => $get->url,
    'caption'=>$get->caption,
    "reply_to_message_id"=>$message_id,
'reply_markup'=>json_encode([
'remove_keyboard'=>true
])
 ]);
  $json["$id"]["save"] = "done";
  file_put_contents("save.txt",json_encode($json));
}
}

 $ex = explode("صفحة ",$text);
if($ex[1] < 10){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-00$ex[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"- الانتقال الى الموقع - ❤",'url'=>"https://www.daily-quran.com/quran/page/$ex[1].jpg"]]]
])
]);
}
if($ex[1] >= 10 and $ex[1] <100){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-0$ex[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/0$ex[1].jpg"]]]
])
]);
}
if($ex[1] >= 100){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-$ex[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/$ex[1].jpg"]]]
])
]);
}

