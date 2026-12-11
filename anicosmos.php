<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');

/*
Ushbu kod  @ITACHI_UCHIHA_SONO_SHARINGAN  tomonidan yozilgan.
Mehnatimni qadrlaysz degan umiddaman. Hammaga raxmat !
*/

define('API_TOKEN',"7821123298:AAFM_5-95Z2SHE7v-K9qVFEm1_jUd92NyxU");
$ITACHI_UCHIHA_SONO_SHARINGAN = "6147283506";  // old 6990072276   // Pain account 6303466947
$admins = file_get_contents("admin/admins.txt");
$admin = explode("\n",$admins);
$studio_name = file_get_contents("admin/studio_name.txt");
array_push($admin,$ITACHI_UCHIHA_SONO_SHARINGAN);
$user = file_get_contents("admin/user.txt");
$bot = bot('getme',['bot'])->result->username;
$soat = date('H:i');
$sana = date("d.m.Y");

require_once ("sql.php");

function getAdmin($chat){
$url = "https://api.telegram.org/bot".API_TOKEN."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function deleteFolder($path){
if(is_dir($path) === true){
$files = array_diff(scandir($path), array('.', '..'));
foreach ($files as $file)
deleteFolder(realpath($path) . '/' . $file);
return rmdir($path);
}else if (is_file($path) === true)
return unlink($path);
return false;
}

function joinchat($userId, $key = null) {
    global $connect, $status, $bot;
    if($userId == 2025400572){
        return true;
    }
    $query = $connect->query("SELECT * FROM `channels`");
    if ($query->num_rows > 0) {
        $noSubs = 0;
        $button = [];
        while ($row = $query->fetch_assoc()) {
            $channelId = $row['channelId'];
            if ($row['channelType'] == "request") {
                $stat = bot('getChatMember', ['chat_id' => $channelId, 'user_id' => $userId])->result->status;
                if ($stat == "left" || $stat == "kicked") {
                    $noSubs++;
                    $button[] = ['text' => "$noSubs - kanal", 'url' => $row['channelLink']];
                }
            } elseif ($row['channelType'] == "lock") {
                $stat = bot('getChatMember', ['chat_id' => $channelId, 'user_id' => $userId])->result->status;
                if ($stat == "left") {
                    $noSubs++;
                    $button[] = ['text' => "$noSubs - kanal", 'url' => $row['channelLink']];
                }
            }
        }
        $keyboard = array_chunk($button, 1);
        if ($key !== null) {
            $keyboard[] = [['text' => "✅Tekshirish", 'url' => "https://t.me/$bot?start=$key"]];
        }
        $reply_markup = json_encode(['inline_keyboard' => $keyboard]);
        if ($noSubs > 0) {
            sms($userId, "<b>Botdan foydalanish uchun quyidagi kanallarga obuna bo'ling yokida zayafka tashlang❗️</b>", $reply_markup);
            exit();
        } else return true;
    } else return true;
}


function accl($d,$s,$j=false){
return bot('answerCallbackQuery',[
'callback_query_id'=>$d,
'text'=>$s,
'show_alert'=>$j
]);
}

function del(){
global $cid,$mid,$cid2,$mid2;
return bot('deleteMessage',[
'chat_id'=>$cid2.$cid,
'message_id'=>$mid2.$mid,
]);
}


function edit($id,$mid,$tx,$m){
return bot('editMessageText',[
'chat_id'=>$id,
'message_id'=>$mid,
'text'=>$tx,
'parse_mode'=>"HTML",
'disable_web_page_preview'=>true,
'reply_markup'=>$m,
]);
}

function editText($id,$message,$message2,$keyboard){
    bot('editMessagetext',[
        'chat_id'=>$id,
        'message_id'=>$message2,
        'text'=>$message,
        'parse_mode'=>'html',
        'reply_markup'=>$keyboard,
        ]);
}

function sms($id,$tx,$m){
return bot('sendMessage',[
'chat_id'=>$id,
'text'=>$tx,
'parse_mode'=>"HTML",
'disable_web_page_preview'=>true,
'reply_markup'=>$m,
]);
}

function smslar($id,$tx, $messid,$m){
return bot('sendMessage',[
'chat_id'=>$id,
'text'=>$tx,
'parse_mode'=>"HTML",
'disable_web_page_preview'=>true,
'reply_to_message_id'=>$messid,
'reply_markup'=>$m,
]);
}

function get($h){
return file_get_contents($h);
}

function put($h,$r){
file_put_contents($h,$r);
}

function bot($method,$datas=[]){
	$url = "https://api.telegram.org/bot".API_TOKEN."/".$method;
	$ch = curl_init();
	curl_setopt($ch,CURLOPT_URL,$url);
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
	curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
	$res = curl_exec($ch);
	if(curl_error($ch)){
		var_dump(curl_error($ch));
	}else{
		return json_decode($res);
	}
}

function containsEmoji($string) {
	// Emoji Unicode diapazonlarini belgilash
	$emojiPattern = '/[\x{1F600}-\x{1F64F}]/u'; // Emotikonlar
	$emojiPattern .= '|[\x{1F300}-\x{1F5FF}]'; // Belgilar va piktograflar
	$emojiPattern .= '|[\x{1F680}-\x{1F6FF}]'; // Transport va xaritalar
	$emojiPattern .= '|[\x{1F700}-\x{1F77F}]'; // Alkimyo belgilar
	$emojiPattern .= '|[\x{1F780}-\x{1F7FF}]'; // Har xil belgilar
	$emojiPattern .= '|[\x{1F800}-\x{1F8FF}]'; // Suv belgilari
	$emojiPattern .= '|[\x{1F900}-\x{1F9FF}]'; // Odatdagilar
	$emojiPattern .= '|[\x{1FA00}-\x{1FA6F}]'; // Qisqichbaqasimon belgilar
	$emojiPattern .= '|[\x{2600}-\x{26FF}]';   // Turli xil belgilar va piktograflar
	$emojiPattern .= '|[\x{2700}-\x{27BF}]';   // Dingbatlar
	$emojiPattern .= '/u';
 
	// Regex orqali tekshirish
	return preg_match($emojiPattern, $string) === 1;
}

function removeEmoji($string) {
	// Emoji Unicode diapazonlarini belgilash
	$emojiPattern = '/[\x{1F600}-\x{1F64F}]/u'; // Emotikonlar
	$emojiPattern .= '|[\x{1F300}-\x{1F5FF}]'; // Belgilar va piktograflar
	$emojiPattern .= '|[\x{1F680}-\x{1F6FF}]'; // Transport va xaritalar
	$emojiPattern .= '|[\x{1F700}-\x{1F77F}]'; // Alkimyo belgilar
	$emojiPattern .= '|[\x{1F780}-\x{1F7FF}]'; // Har xil belgilar
	$emojiPattern .= '|[\x{1F800}-\x{1F8FF}]'; // Suv belgilari
	$emojiPattern .= '|[\x{1F900}-\x{1F9FF}]'; // Odatdagilar
	$emojiPattern .= '|[\x{1FA00}-\x{1FA6F}]'; // Qisqichbaqasimon belgilar
	$emojiPattern .= '|[\x{2600}-\x{26FF}]';   // Turli xil belgilar va piktograflar
	$emojiPattern .= '|[\x{2700}-\x{27BF}]';   // Dingbatlar
	$emojiPattern .= '/u';
 
	// Regex orqali tekshirish
	return preg_replace($emojiPattern, '', $string);
}

function adminsAlert($message){
global $admin;
foreach($admin as $adm){
sms($adm,$message,null);
}
}

function delkey(){
global $cid,$cid2;
$elid=sms($cid.$cid2,"⏳",json_encode(['remove_keyboard'=>true]))->result->messgae_id;
bot('deleteMessage',[
'chat_id'=>$cid.$cid2,
'message_id'=>$elid,
]);
}

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$cid = $message->chat->id;
$name = $message->chat->first_name;
$tx = $message->text;
$step = file_get_contents("step/$cid.step");
$mid = $message->message_id;
$type = $message->chat->type;
$text = $message->text;
$uid= $message->from->id;
$name = $message->from->first_name;
$familya = $message->from->last_name;
$bio = $message->from->about;
$username = $message->from->username;
$chat_id = $message->chat->id;
$message_id = $message->message_id;
$reply = $message->reply_to_message->text;
$nameru = "<a href='tg://user?id=$uid'>$name $familya</a>";

$botdel = $update->my_chat_member->new_chat_member; 
$botdelid = $update->my_chat_member->from->id; 
$userstatus= $update->status; 

$joinRequest = $update->chat_join_request;
$joinChatId = $joinRequest->chat->id;
$joinUserId = $joinRequest->from->id;

if(isset($joinRequest) and !empty($joinChatId) and !empty($joinUserId)){
$query = $connect->query("SELECT * FROM `joinRequests` WHERE `channelId` = '$joinChatId' AND `userId` = '$joinUserId'");
if($query->num_rows == 0){
$connect->query("INSERT INTO `joinRequests` (`channelId`, `userId`) VALUES ('$joinChatId', '$joinUserId')");
}
}




//inline uchun metodlar
$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$id = $update->inline_query->id;
$query = $update->inline_query->query;
$query_id = $update->inline_query->from->id;
$cid2 = $update->callback_query->message->chat->id;
$mid2 = $update->callback_query->message->message_id;
$callfrid = $update->callback_query->from->id;
$callname = $update->callback_query->from->first_name;
$calluser = $update->callback_query->from->username;
$surname = $update->callback_query->from->last_name;
$about = $update->callback_query->from->about;
$nameuz = "<a href='tg://user?id=$callfrid'>$callname $surname</a>";
$giveStatus = file_get_contents("admin/giveaway.txt");
$giveText = file_get_contents("admin/giveaway_text.txt");

if(isset($data)){
$chat_id=$cid2;
$message_id=$mid2;
}

$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;


if($connect && $chat_id){
$res = mysqli_query($connect,"SELECT * FROM user_id WHERE user_id='$chat_id'");
while($a = mysqli_fetch_assoc($res)){
$user_id = $a['user_id'];
$status = $a['status'];
$taklid_id = $a['refid'];
$from_id = $a['id'];
$usana = $a['sana'];
}

$res = mysqli_query($connect,"SELECT * FROM kabinet WHERE user_id='$chat_id'");
while($a = mysqli_fetch_assoc($res)){
$k_id = $a['user_id'];
$pul = $a['pul'];
$pul2 = $a['pul2'];
$odam = $a['odam'];
$ban = $a['ban'];
}
}

$test = file_get_contents("step/test.txt");
$test1 = file_get_contents("step/test1.txt");
$test2 = file_get_contents("step/test2.txt");
$turi = file_get_contents("tizim/turi.txt");
$anime_kanal = file_get_contents("admin/anime_kanal.txt");

$kanal = file_get_contents("admin/kanal.txt");
$holat = file_get_contents("admin/holat.txt");

mkdir("tizim");
mkdir("step");
mkdir("admin");

$panel = json_encode([
    'inline_keyboard' => [
        [['text' => "🎥 Dramalar sozlash", 'callback_data' => "editAnimelar"]],
        [['text' => "📊 Statistika", 'callback_data' => "stat"],['text' => "📬 Post yaratish", 'callback_data' => "createPost"]],
        [['text' => "✉ Xabar Yuborish", 'callback_data' => "sendMEssages"]],
        [['text' => "📢 Kanallar", 'callback_data' => "channels"], ['text' => "📋 Adminlar", 'callback_data' => "admins"], ['text' => "🤖 Bot holati", 'callback_data' => "bots"]],
        [['text' => "◀️ Orqaga", 'callback_data' => "backs"]]
    ]
]);


$asosiy = $panel;

$menyu = json_encode([
'inline_keyboard'=>[
    [['text'=>"📝 Bot haqida",'callback_data'=>'about_bot'],['text'=>"🔒 Yopish",'callback_data'=>'dellmess']],
    ],
]);

$daturchiinline = json_encode([
'inline_keyboard'=>[
    [['text'=>"🧑‍💻 Dasturchi",'callback_data'=>'programmer'],['text'=>"🔒 Yopish",'callback_data'=>'dellmess']],
    ],
]);

$help = json_encode([
'inline_keyboard'=>[
    [['text'=>"📝 Yordam",'callback_data'=>'about_bot'],['text'=>"🔒 Yopish",'callback_data'=>'dellmess']],
    ],
]);

if($data == 'dellmess'){
    del();
}

if($data == 'about_bot'){
    editText($cid2,"<b>Botni ishlatishni bilmaganlar uchun!

❏ Botni ishlatish qo'llanmasi:
    1. Kanallarga obuna boling!
    2. Tekshirish Tugmasini bosing ✅
    3. Kanaldagi drama post past qismidagi yuklab olish tugmasini bosing

👨‍💻 Yaratuvchi </b> @anibotservis",$mid2,$daturchiinline);
}


$menus = json_encode([
'inline_keyboard'=>[
    [['text'=>"📝 Bot haqida",'callback_data'=>'about_bot'],['text'=>"🔒 Yopish",'callback_data'=>'dellmess']],
    ],
]);

if($data == 'programmer'){
    editText($cid2,"<b>• Admin: @Aliakxmedov
• Asosiy Kanal: @anicosmosdubbing
• Reklama: @Cosmosdubbingreklama

👨‍💻 Savollar Boʻlsa:</b> @Aliakxmedov",$mid2,$help);
}

if($data && $connect){
$ban = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM kabinet WHERE user_id = '$cid2'"))['ban'];
	if($ban == "ban"){
	exit();
}
}

if(isset($message)){
if(!$connect){
bot('sendMessage',[
'chat_id' =>$cid,
'text'=>"⚠️ <b>Texnik xatolik!</b>

<i>Ma'lumotlar bazasi bilan ulanishda muammo yuz berdi. Birozdan so'ng qayta urinib ko'ring.</i>",
'parse_mode' =>'html',
]);
exit();
}
}

if($text){
 if($holat == "O'chirilgan"){
	if(in_array($cid,$admin)){
}else{
	bot('sendMessage',[
	'chat_id'=>$cid,
	'text'=>"⛔️ <b>Bot vaqtinchalik o'chirilgan!</b>

<i>Botda ta'mirlash ishlari olib borilayotgan bo'lishi mumkin!</i>",
'parse_mode'=>'html',
]);
exit();
}
}
}



// DASTURCHI @ITACHI_UCHIHA_SONO_SHARINGAN \\
if($text == "/admin" or $text == "/panel") {
    if (in_array($cid, $admin)) {
        bot('sendMessage',[
            'chat_id' => $cid,
            'text' => "admin panelga hush kelibsiz",
            'parse_mode' => "html",
            'reply_markup' => $panel,
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "Siz admin emassiz",
        ]);
    }
    exit;
}

if($data){
 if($holat == "O'chirilgan"){
	if(in_array($cid2,$admin)){
}else{
	bot('answerCallbackQuery',[
		'callback_query_id'=>$qid,
		'text'=>"⛔️ Bot vaqtinchalik o'chirilgan!

Botda ta'mirlash ishlari olib borilayotgan bo'lishi mumkin!",
		'show_alert'=>true,
		]);
exit();
}
}
}

if(isset($message)){
$result = mysqli_query($connect,"SELECT * FROM user_id WHERE user_id = $cid");
$row = mysqli_fetch_assoc($result);
if(!$row){
mysqli_query($connect,"INSERT INTO user_id(`user_id`,`status`,`sana`) VALUES ('$cid','Oddiy','$sana')");
}
}

if(isset($message)){
$result = mysqli_query($connect,"SELECT * FROM kabinet WHERE user_id = $cid");
$row = mysqli_fetch_assoc($result);
if(!$row){
mysqli_query($connect,"INSERT INTO kabinet(`user_id`,`pul`,`pul2`,`odam`,`ban`) VALUES ('$cid','0','0','0','unban')");
}
}

//<---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->//

if($text == "/start" && joinchat($cid)==true or $data=="backs" && joinchat($cid2)==true){	
if($data == 'backs'){
    del();
smslar($cid2,"<b>Bu bot orqali kanaldagi dramalarni yuklab olishingiz mumkin \n\n❗️Botga habar yozmang❗️ </b>",$mid,$menyu);
} else {
smslar($cid,"<b>Bu bot orqali kanaldagi dramalarni yuklab olishingiz mumkin \n\n❗️Botga habar yozmang❗️ </b>",$mid,$menyu);
}
unlink("step/$cid.step");
exit();
}

if($data == "result"){
del();
if(joinchat($cid2)==true){
sms($cid2,$start,$menyu);
exit();
}
}

//<---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->//

if (mb_stripos($text, "/start ") !== false && $text != "/start anipass") {
    $id = str_replace('/start ', '', $text);
    $count_equals = substr_count($id, '=');

    // 1. Agar faqat bitta "=" belgisi bo'lsa
    if ($count_equals === 0) {
        if (joinchat($cid, $id) == 1) {
            $rew = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $id"));
            if ($rew) {
                $search = $rew['qidiruv'] + 1;
                mysqli_query($connect, "UPDATE animelar SET qidiruv = $search WHERE id = $id");

                bot('sendPhoto', [
                    'chat_id' => $cid,
                    'photo' => $rew['image'],
                    'caption' => "<b>‣ Nomi: {$rew['name']}</b>\n‣ Qismi: {$rew['seria']}\n‣ Davlati: {$rew['davlat']}\n‣ Qidirishlar soni: $search\n\n‣ $anime_kanal",
                    'parse_mode' => 'html',
                    'reply_markup' => json_encode([
                        'inline_keyboard' => [
                            [['text' => "Tomosha qilish 📥", 'callback_data' => "yuklanolish=$id=1"]]
                        ]
                    ])
                ]);
                exit();
            } else {
                sms($cid, $start, $menyu);
                exit();
            }
        }
    } else {
        $parts = explode('=', $id);
        if (count($parts) >= 1) {
            $id = $parts[0];
            $qism = isset($parts[1]) ? $parts[1] : null;

            if (joinchat($cid, $id) == 1) {
                $rew = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $id"));
                $kanal = $rew['channel'];
                $result = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM anime_datas WHERE id = $id AND qism = $qism"));

                if ($rew) {
                    $search = $rew['qidiruv'] + 1;
                    mysqli_query($connect, "UPDATE animelar SET qidiruv = $search WHERE id = $id");

                    if ($result) {
                        $anime_name = $rew['name'];
                        bot('sendVideo', [
                            'chat_id' => $cid,
                            'video' => $result['file_id'],
                            'caption' => "<b>$anime_name</b>\n\n<i>$qism - Qism</i> \n\n<b>Kanal:</b> $kanal",
                            'parse_mode' => 'html',
                        ]);
                    }
                    exit();
                } else {
                    sms($cid, $start, $menyu);
                    exit();
                }
            }
        }
    }
}




if(mb_stripos($data,"yuklanolish=")!==false){
$n=explode("=",$data)[1];
$nid=explode("=",$data)[2];
$last=explode("=",$data)[3];
del();

$cc = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $n"));
  $cnom = $cc['nom'];

  $rew = mysqli_query($connect, "SELECT * FROM anime_datas WHERE id = $n LIMIT 300");
    while ($a = mysqli_fetch_assoc($rew)) {
        bot('sendVideo', [
            'chat_id' => $cid2,
            'video' => $a['file_id'], // file_id ni olish
            'caption' => "{$a['qism']}-Qism \n Kanal: @cosmosstudiorasmiy", // Captionni qism raqami bilan qo'shish
        ]);
    }

  
  unlink("profil/Playlists/$cid2.name.txt");
  unlink("profil/Playlists/$cid2.image.txt");
  unlink("profil/Playlists/$cid2.id.txt");
  unlink("profil/likes/$cid2.like.txt");
    unlink("profil/likes/$cid2.deslike.txt");

  $rew = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM anime_datas WHERE id = $n AND qism = $nid"));
}


if (mb_stripos($data, "deleteEpisode=") !== false) {
	$n = explode("=", $data)[1];
	$nid = explode("=", $data)[2];
	$res = explode("=", $data)[3];
	if ($res == "1") {
		del();
		sms($cid2, "<b>❗O‘chirishga ishonchingiz komilmi?</b>", json_encode([
			'inline_keyboard' => [
				[['text' => "✅ Tasdiqlash", 'callback_data' => "deleteEpisode=$n=$nid=2"]],
				[['text' => "🔙 Orqaga", 'callback_data' => "yuklanolish=$n=$nid"]]
			]
		]));
	} elseif ($res == "2") {
		mysqli_query($connect, "DELETE FROM anime_datas WHERE id = $n AND qism = $nid");
		del();
		sms($cid2, "<b>Bosh menyuga qaytdingiz,</b> dramaning $nid-qismi o‘chirildi!", null);
	}
}

if (mb_stripos($data, "pagenation=") !== false) {
    $parts = explode("=", $data);
    $anime_id = $parts[1];
    $current_episode = $parts[2];
    $action = $parts[3];

    // Sahifani hisoblash
    $current_page = ceil($current_episode / 100);
    $start_from = ($current_page - 1) * 100;

    if ($action === "back") {
        $start_from = max($start_from - 100, 0);
    } elseif ($action === "next") {
        $start_from += 100;
    }

    $anime = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $anime_id"));
    if (!$anime) {
        accl($qid, " Drama topilmadi.", true);
        exit;
    }

    $anime_name = $anime['nom'];

    $episodes = mysqli_query($connect, "SELECT * FROM anime_datas WHERE id = $anime_id LIMIT $start_from, 100");
    $total_episodes = mysqli_num_rows($episodes);

    if ($total_episodes == 0) {
        accl($qid, " Qismlar topilmadi.", true);
        exit;
    }

    $buttons = [];
    while ($episode = mysqli_fetch_assoc($episodes)) {
        $episode_number = $episode['qism'];
        if ($episode_number == $current_episode) {
            $buttons[] = ['text' => "[\uD83D\uDCC0] - $episode_number", 'callback_data' => "null"];
        } else {
            $buttons[] = ['text' => "$episode_number", 'callback_data' => "yuklanolish=$anime_id=$episode_number=$current_episode"];
        }
    }


    $keyboard = array_chunk($buttons, 3);

    $keyboard[] = [
        ['text' => "⬅️ Orqaga", 'callback_data' => "pagenation=$anime_id=$current_episode=back"],
        ['text' => "❌ Yopish", 'callback_data' => "close"],
        ['text' => "➡️ Keyingi", 'callback_data' => "pagenation=$anime_id=$current_episode=next"]
    ];

    $reply_markup = json_encode(['inline_keyboard' => $keyboard]);

    $current = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM anime_datas WHERE id = $anime_id LIMIT $start_from, 1"));

    if ($current) {
        bot('deleteMessage', [
            'chat_id' => $cid2,
            'message_id' => $message_id
        ]);

if($status == 'VIP'){
      bot('sendVideo', [
            'chat_id' => $cid2,
            'video' => $current['file_id'],
            'caption' => "<b>$anime_name</b>\n\n$current_episode-qism \nKanal: @@cosmosstudiorasmiy",
            'parse_mode' => "html",
            'reply_markup' => $reply_markup
        ]);
} elseif($status == 'Oddiy') {
          bot('sendVideo', [
            'chat_id' => $cid2,
            'video' => $current['file_id'],
            'caption' => "<b>$anime_name</b>\n\n$current_episode-qism \nKanal: @cosmosstudiorasmiy",
            'parse_mode' => "html",
            'protect_content' => true,
            'reply_markup' => $reply_markup
        ]);
}
    } else {
        accl($qid, "Qismlar topilmadi.", true);
    }

    unlink("profil/likes/$cid2.like.txt");
    unlink("profil/likes/$cid2.deslike.txt");
    unlink("profil/Playlists/$cid2.name.txt");
    unlink("profil/Playlists/$cid2.image.txt");
    unlink("profil/Playlists/$cid2.id.txt");
}

if($data=="searchByCode"){
del();
sms($cid2,"<b>📌 Drama kodini kiriting:</b>",$back);
put("step/$cid2.step",$data);
}


if($step=="searchByCode"){
$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM animelar WHERE id = $text"));
if($rew){
$cs = $rew['qidiruv'] + 1;
mysqli_query($connect,"UPDATE animelar SET qidiruv = $cs WHERE id = $text");
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>$rew['rams'],
'caption'=>"<b>🎬 Nomi: $rew[nom]</b>

🎥 Qismi: $rew[qismi]
🌍 Davlati: $rew[davlat]
🇺🇿 Tili: $rew[tili]
📆 Yili: $rew[yili]
🎞 Janri: $rew[janri]

🔍Qidirishlar soni: $cs

🍿 $anime_kanal",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"YUKLAB OLISH 📥",'callback_data'=>"yuklanolish=$text=1"]]
]
])
]);
exit();
}else{
sms($cid,"<b>[ $text ] kodiga tegishli drama topilmadi😔</b>

• Boshqa Kod yuboring",null);
exit();
}
}

if($data=="searchByGenre"){
if($status=="VIP"){
del();
sms($cid2,"<b>🔍 Qidirish uchun drama janrini yuboring.</b>
📌Namuna: Syonen",$back);
put("step/$cid2.step",$data);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"Ushbu funksiyadan foydalanish uchun $key2 sotib olishingiz zarur!",
'show_alert'=>true,
]);
}
}

if($step=="searchByGenre"){
if(isset($text)){
$text = mysqli_real_escape_string($connect,$text);
$rew = mysqli_query($connect,"SELECT * FROM animelar WHERE janri LIKE '%$text%' LIMIT 0,10");
$c = mysqli_num_rows($rew);
$i = 1;
while($a = mysqli_fetch_assoc($rew)){
$k[]=['text'=>"$i. $a[nom]",'callback_data'=>"loadAnime=".$a['id']];
$i++;
}
$keyboard2=array_chunk($k,1);
$kb=json_encode([
'inline_keyboard'=>$keyboard2,
]);
if(!$c){
sms($cid,"<b>[ $text ] janriga tegishli drama topilmadi😔</b>

• Boshqa janrni alohida yuboring",null);
exit();
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"<b>⬇️ Qidiruv natijalari:</b>",
'parse_mode'=>"html",
'reply_markup'=>$kb
]);
exit();
}
}
}



//<----- Admin Panel ------>

if($text == "🗄 Boshqarish"){
if(in_array($cid,$admin)){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Admin paneliga xush kelibsiz!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel,
]);
unlink("step/$cid.step");
unlink("step/test.txt");
unlink("step/$cid.txt");
exit();
}
}

if($data == "boshqarish"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Admin paneliga xush kelibsiz!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel,
	]);
	exit();
}

if($data == "createPost" and in_array($cid, $admin)) {
    sms($cid2, "<b>🆔 Drama kodini kiriting:</b>", $boshqarish);
    put("step/$cid2.step", 'createPost');
    exit();
}

if($step == "createPost" and in_array($cid, $admin)) {
    $rew = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $text"));
    
    if($rew) {
        bot('sendPhoto', [
            'chat_id' => $cid,
            'photo' => $rew['image'],
            'caption' => "<b>🔍 Yangi qism qo'shildi</b>
•——————————————•
📂 <b>Nomi :</b> $rew[name]
📃 <b>Qism :</b> $rew[seria]
👁 <b>Ko'rish :</b> <a href='https://t.me/$bot?start=$text'>Tomosha qilish</a>",
            'parse_mode' => "html",
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [['text' => "▷Tomosha qilish◁", 'url' => "https://t.me/$bot?start=$text"]],
                    [['text' => "$anime_kanal'ga yuborish", 'callback_data' => "smstoanime_kanal=$text"]]
                ]
            ])
        ]);
        
        sms($cid, "<b>Postingiz yaratildi !</b>", $boshqarish);
        unlink("step/$cid.step");
        exit();
    } else {
        sms($cid, "<b>[ $text ] kodiga tegishli drama topilmadi😔</b>\n\n• Boshqa Kod yuboring", null);
        exit();
    }
}

if(mb_stripos($data, "smstoanime_kanal=") !== false) {
    $text = explode("=", $data)[1];
    $rew = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM animelar WHERE id = $text"));
    
    bot('sendPhoto', [
        'chat_id' => $anime_kanal,
        'photo' => $rew['image'],
        'caption' => "<b>🔍 Yangi qism qo'shildi</b>
•——————————————•
📂 <b>Nomi :</b> $rew[name]
📃 <b>Qism :</b> $rew[seria]
👁 <b>Ko'rish :</b> <a href='https://t.me/$bot?start=$text'>Tomosha qilish</a>",
        'parse_mode' => "html",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "▷Tomosha qilish◁", 'url' => "https://t.me/$bot?start=$text"]]
            ]
        ])
    ]);
    
    sms($cid2, "<b>✅ Postingiz kanalga yuborildi!</b>", $boshqarish);
    exit();
}


if($text == "🔎 Foydalanuvchini boshqarish"){
if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Kerakli foydalanuvchining ID raqamini kiriting:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish
	]);
file_put_contents("step/$cid.step",'iD');
exit();
}
}

if($step == "iD"){
if(in_array($cid,$admin)){
$result = mysqli_query($connect,"SELECT * FROM user_id WHERE user_id = '$text'");
$row = mysqli_fetch_assoc($result);
if(!$row){
bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Foydalanuvchi topilmadi.</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
exit();
}else{
$pul = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $text"))['pul'];
$odam = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $text"))['odam'];
$ban = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $text"))['ban'];
$status = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM status WHERE user_id = $text"))['status'];
if($status == "Oddiy"){
	$vip = "💎 VIP ga qo'shish";
}else{
	$vip = "❌ VIP dan olish";
}
if($ban == "unban"){
	$bans = "🔔 Banlash";
}else{
	$bans = "🔕 Bandan olish";
}
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Qidirilmoqda...</b>",
'parse_mode'=>'html',
]);
bot('editMessageText',[
        'chat_id'=>$cid,
        'message_id'=>$mid + 1,
        'text'=>"<b>Qidirilmoqda...</b>",
       'parse_mode'=>'html',
]);
bot('editMessageText',[
      'chat_id'=>$cid,
     'message_id'=>$mid + 1,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$text'>$text</a>
<b>Balans: $pul $valyuta
Takliflar: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban-$text"]],
[['text'=>"$vip",'callback_data'=>"addvip-$text"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus-$text"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus-$text"]]
]
])
]);
unlink("step/$cid.step");
exit();
}
}
}

if(mb_stripos($data, "foyda-")!==false){
$id = explode("-", $data)[1];
$pul = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['pul'];
$odam = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['odam'];
$ban = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['ban'];
$status = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM status WHERE user_id = $id"))['status'];
if($status == "Oddiy"){
	$vip = "💎 VIP ga qo'shish";
}else{
	$vip = "❌ VIP dan olish";
}
if($ban == "unban"){
	$bans = "🔔 Banlash";
}else{
	$bans = "🔕 Bandan olish";
}
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>Foydalanuvchi topildi!

ID:</b> <a href='tg://user?id=$id'>$id</a>
<b>Balans: $pul $valyuta
Takliflar: $odam ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"$bans",'callback_data'=>"ban-$id"]],
[['text'=>"$vip",'callback_data'=>"addvip-$id"]],
[['text'=>"➕ Pul qo'shish",'callback_data'=>"plus-$id"],['text'=>"➖ Pul ayirish",'callback_data'=>"minus-$id"]]
]
])
]);
exit();
}

//<---- @AlijonovUz ---->//

if(mb_stripos($data, "plus-")!==false){
$id = explode("-", $data)[1];
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<a href='tg://user?id=$id'>$id</a> <b>ning hisobiga qancha pul qo'shmoqchisiz?</b>",
'parse_mode'=>"html",
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"◀️ Orqaga",'callback_data'=>"foyda-$id"]]
]
])
]);
file_put_contents("step/$cid2.step","plus-$id");
}

if(mb_stripos($step, "plus-")!==false){
$id = explode("-", $step)[1];
if(in_array($cid,$admin)){
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"<b>Adminlar tomonidan hisobingiz $text $valyuta to'ldirildi!</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobiga $text $valyuta qo'shildi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
$pul = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['pul'];
$pul2 = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['pul2'];
$a = $pul + $text;
$b = $pul2 + $text;
mysqli_query($connect,"UPDATE kabinet SET pul = $a WHERE user_id = $id");
mysqli_query($connect,"UPDATE kabinet SET pul2 = $b WHERE user_id = $id");
if($cash == "Yoqilgan"){
$refid = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM user_id WHERE user_id = $id"))['refid'];
$pul3 = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $refid"))['pul'];
$c = $cashback / 100 * $text;
$jami = $pul3 + $c;
mysqli_query($connect,"UPDATE kabinet SET pul = $jami WHERE user_id = $refid");
}
bot('SendMessage',[
	'chat_id'=>$refid,
    'text'=>"💵 <b>Do'stingiz hisobini to'ldirganligi uchun sizga $cashback% cashback berildi!</b>",
	'parse_mode'=>'html',
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}

if(mb_stripos($data, "minus-")!==false){
$id = explode("-", $data)[1];
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>"<a href='tg://user?id=$id'>$id</a> <b>ning hisobiga qancha pul ayirmoqchisiz?</b>",
'parse_mode'=>"html",
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"◀️ Orqaga",'callback_data'=>"foyda-$id"]]
]
])
]);
file_put_contents("step/$cid2.step","minus-$id");
}

if(mb_stripos($step, "minus-")!==false){
$id = explode("-", $step)[1];
if(in_array($cid,$admin)){
if(is_numeric($text)=="true"){
bot('sendMessage',[
'chat_id'=>$id,
'text'=>"<b>Adminlar tomonidan hisobingizdan $text $valyuta olib tashlandi!</b>",
'parse_mode'=>"html",
]);
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Foydalanuvchi hisobidan $text $valyuta olib tashlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
$pul = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['pul'];
$a = $pul - $text;
mysqli_query($connect,"UPDATE kabinet SET pul = $a WHERE user_id = $id");
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
]);
exit();
}
}
}

if(mb_stripos($data, "ban-")!==false){
$id = explode("-", $data)[1];
$ban = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM kabinet WHERE user_id = $id"))['ban'];
if($ITACHI_UCHIHA_SONO_SHARINGAN != $id){
	if($ban == "ban"){
		$text = "<b>Foydalanuvchi ($id) bandan olindi!</b>";
		mysqli_query($connect,"UPDATE kabinet SET ban = 'unban' WHERE user_id = $id");
}else{
	$text = "<b>Foydalanuvchi ($id) banlandi!</b>";
	mysqli_query($connect,"UPDATE kabinet SET ban = 'ban' WHERE user_id = $id");
}
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>$text,
'parse_mode'=>"html",
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"◀️ Orqaga",'callback_data'=>"foyda-$id"]]
]
])
]);
}else{
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"Asosiy adminlarni blocklash mumkin emas!",
'show_alert'=>true,
]);
}
}

if(mb_stripos($data, "addvip-")!==false){
$id = explode("-", $data)[1];
$status = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM status WHERE user_id = $id"))['status'];
if($status == "VIP"){
	$text = "<b>Foydalanuvchi ($id) VIP dan olindi!</b>";
	mysqli_query($connect,"UPDATE status SET kun = '0' WHERE user_id = $id");
	mysqli_query($connect,"UPDATE status SET status = 'Oddiy' WHERE user_id = $id");
}else{
	$text = "<b>Foydalanuvchi ($id) VIP ga qo'shildi!</b>";
	mysqli_query($connect,"UPDATE status SET kun = '30' WHERE user_id = $id");
	mysqli_query($connect,"UPDATE status SET status = 'VIP' WHERE user_id = $id");
}
bot('editMessageText',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'text'=>$text,
'parse_mode'=>"html",
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"◀️ Orqaga",'callback_data'=>"foyda-$id"]]
]
])
]);
}

if($data == "sendMEssages" and in_array($cid,$admin)){
$result = mysqli_query($connect, "SELECT * FROM send");
$row = mysqli_fetch_assoc($result);
if(!$row){
sms($cid2,"<b>📤 Foydalanuvchilarga yuboriladigan xabarni botga yuboring!</b>",$aort);
put("step/$cid2.step","sends");
exit;
}else{
xabar($cid,"<b>📑 Hozirda botda xabar yuborish jarayoni davom etmoqda. Yangi xabar yuborish uchun eski yuborilayotgan xabar barcha foydalanuvchilarga yuborilishini kuting!</b>");
exit;
}
}

if($step== "sends" and in_array($cid,$admin)){
     unlink("step/$cid.step");
     sms($cid, "<b>✅ Xabar yuborish boshlandi!</b>", $aort);

     $query = $connect->query("SELECT * FROM kabinet");
     $delay = 0;
     
     while ($row = $query->fetch_assoc()) {
         $user_id = $row['user_id'];

         bot('forwardMessage', [
             'chat_id' => $user_id,
             'from_chat_id' => $cid,
             'message_id' => $mid
         ]);
     
         $delay++;
         if ($delay >= 30) {
             sleep(1);
             $delay = 0;
         }
     }

     sms($cid,"<b>✅ Xabar yuborish tugallandi!</b>",null);
     exit();     
}

// <---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->


// <---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->

if($text == "📋 Adminlar"){
if(in_array($cid,$admin)){
	if($cid == $ITACHI_UCHIHA_SONO_SHARINGAN){
	bot('SendMessage',[
	'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"➕ Yangi admin qo'shish",'callback_data'=>"add"]],
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
	[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}else{	
bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}
}
}

if($data == "admins"){
if($cid2 == $ITACHI_UCHIHA_SONO_SHARINGAN){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);	
bot('SendMessage',[
	'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"➕ Yangi admin qo'shish",'callback_data'=>"add"]],
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"],['text'=>"🗑 O'chirish",'callback_data'=>"remove"]],
	[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}else{
bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);	
bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
   [['text'=>"📑 Ro'yxat",'callback_data'=>"list"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
	]
	])
	]);
	exit();
}
}

if($data == "list"){
$add = str_replace($ITACHI_UCHIHA_SONO_SHARINGAN,"",$admins);
if($admins == $ITACHI_UCHIHA_SONO_SHARINGAN){
	$text = "<b>Yordamchi adminlar topilmadi!</b>";
}else{
		$text = "<b>👮 Adminlar ro'yxati:</b>
$add";
}
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>$text,
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"Orqaga",'callback_data'=>"admins"]],
]
])
]);
}

if($data == "add"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
'text'=>"<b>Kerakli foydalanuvchi ID raqamini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid2.step",'add-admin');
exit();
}
if($step == "add-admin" and $cid == $ITACHI_UCHIHA_SONO_SHARINGAN){
$result = mysqli_query($connect,"SELECT * FROM user_id WHERE user_id = '$text'");
$row = mysqli_fetch_assoc($result);
if(!$row){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

Boshqa ID raqamni kiriting:",
'parse_mode'=>'html',
]);
exit();
}elseif((mb_stripos($admins, $text)!==false) or ($text != $ITACHI_UCHIHA_SONO_SHARINGAN)){
file_put_contents("admin/admins.txt","\n".$text,FILE_APPEND);
bot('SendMessage',[
'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
'text'=>"<code>$text</code> <b>adminlar ro'yxatiga qo'shildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi adminlari ro'yxatida mavjud!</b>

Boshqa ID raqamni kiriting:",
'parse_mode'=>'html',
]);
exit();
}
}

if($data == "remove"){
bot('deleteMessage',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
]);
bot('SendMessage',[
'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
'text'=>"<b>Kerakli foydalanuvchi ID raqamini yuboring:</b>",
'parse_mode'=>'html',
'reply_markup'=>$boshqarish
]);
file_put_contents("step/$cid2.step",'remove-admin');
exit();
}
if($step == "remove-admin" and $cid == $ITACHI_UCHIHA_SONO_SHARINGAN){
$result = mysqli_query($connect,"SELECT * FROM user_id WHERE user_id = '$text'");
$row = mysqli_fetch_assoc($result);
if(!$row){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

Boshqa ID raqamni kiriting:",
'parse_mode'=>'html',
]);
exit();
}elseif((mb_stripos($admins, $text)!==false) or ($text != $ITACHI_UCHIHA_SONO_SHARINGAN)){
$files = file_get_contents("admin/admins.txt");
$file = str_replace("\n".$text."","",$files);
file_put_contents("admin/admins.txt",$file);
bot('SendMessage',[
'chat_id'=>$ITACHI_UCHIHA_SONO_SHARINGAN,
'text'=>"<code>$text</code> <b>adminlar ro'yxatidan olib tashlandi!</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi adminlari ro'yxatida mavjud emas!</b>

Boshqa ID raqamni kiriting:",
'parse_mode'=>'html',
]);
exit();
}
}

//<---- @AlijonovUz ---->//

if($text == "🤖 Bot holati"){
	if(in_array($cid,$admin)){
	if($holat == "Yoqilgan"){
		$xolat = "O'chirish";
	}
	if($holat == "O'chirilgan"){
		$xolat = "Yoqish";
	}
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Hozirgi holat:</b> $holat",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"$xolat",'callback_data'=>"bot"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}
}

if($data == "xolat"){
	if($holat == "Yoqilgan"){
		$xolat = "O'chirish";
	}
	if($holat == "O'chirilgan"){
		$xolat = "Yoqish";
	}
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Hozirgi holat:</b> $holat",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"$xolat",'callback_data'=>"bot"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]
]
])
]);
exit();
}

if($data == "channels"){
	if(in_array($cid,$admin)){
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	[['text'=>"📌 Qo'shimcha kanalar",'callback_data'=>"qoshimchakanal"]],
	]
	])
	]);
	exit();
}
}

if($data == "kanallar"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	'text'=>"<b>Quyidagilardan birini tanlang:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	[['text'=>"📌 Qo'shimcha kanalar",'callback_data'=>"qoshimchakanal"]],
]
	])
	]);
	exit();
}

if($data == "qoshimchakanal"){	
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
'text'=>"<b>Qo'shimcha kanallar sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🎥 Drama kanal",'callback_data'=>"anime-kanal"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]
]
])
]);
}

if($data == "anime-kanal"){
	bot('deleteMessage',[
		'chat_id'=>$cid2,
		'message_id'=>$mid2,
		]);
		bot('SendMessage',[
		'chat_id'=>$cid2,
	'text'=>"<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>
	
📢 <b>Kerakli kanalni manzilini yuboring:
	
Namuna:</b> <code>@username</code>",
	'parse_mode'=>'html',
	'reply_markup'=>$boshqarish,
	]);
	file_put_contents("step/$cid2.step","anime-kanal");
	exit();
}

if($step == "anime-kanal"){
if(in_array($cid,$admin)){
if(isset($text)){		
if(mb_stripos($text, "@")!==false){
$get = bot('getChat',[
'chat_id'=>$text
]);
$types = $get->result->type;
$ch_name = $get->result->title;
$ch_user = $get->result->username;
if(getAdmin($ch_user)== true){
file_put_contents("admin/anime_kanal.txt",$text);
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>✅ Drama kanal $text.</b>",
'parse_mode'=>'html',
'reply_markup'=>$panel
]);
unlink("step/$cid.step");
exit();
}else{
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Bot ushbu kanalda admin emas!</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
]);
exit();
}
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kanal manzilini to'g'ri yuboring:</b>
Namuna: <code>@username</code>",
'parse_mode'=>'html',
]);
exit();
}
}
}
}

if($data == "majburiy"){	
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
'text'=>"<b>🔐Majburiy obunalarni sozlash bo'limidasiz:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Qo'shish",'callback_data'=>"qoshish"]],
[['text'=>"📑 Ro'yxat",'callback_data'=>"royxat"],['text'=>"🗑 O'chirish",'callback_data'=>"ochirish"]],
[['text'=>"🔙Ortga",'callback_data'=>"kanallar"]]
]
])
]);
}

if($data=="cancel" and in_array($cid2,$admin)){
del();
sms($cid2,"<b>✅Bekor qilindi !</b>",$panel);
}

if($data == "qoshish"){
del();
sms($cid2,"<b>💬Kanal idsini yuboring !</b>",$boshqarish);
file_put_contents("step/$cid2.step","addchannel=id");
exit();
}

if(stripos($step,"addchannel=")!==false and in_array($cid,$admin)){
$ty=str_replace("addchannel=",'',$step);
if($ty=="id" and (is_numeric($text) or stripos($text,"-100")!==false)){
if(stripos($text,"-100")!==false) $text=str_replace("-100",'',$text);
$text="-100".$text;
file_put_contents("step/addchannel.txt",$text);
sms($cid,"<b>🔗Kanal havolasini kiriting !</b>",null);
file_put_contents("step/$cid2.step","addchannel=link");
exit();
}elseif(stripos($text,"https://")!==false){
if(stripos($text,"https://t.me/")!==false or stripos($text,"https://telegram.dog/")!==false or stripos($text,"https://telegram.me/")!==false){
file_put_contents("step/addchannelLink.txt",$text);
delkey();
sms($cid,"<b>⚠️Ushbu kanal zayafka kanal sifatiga qo'shilsinmi ?</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"✅Ha",'callback_data'=>"addChannel=request"],['text'=>"❌Yo‘q",'callback_data'=>"addChannel=lock"]],
[['text'=>"🚫Bekor qilish",'callback_data'=>"cancel"]]
]]));
unlink("step/$cid2.step");
exit();
}else{
sms($cid,"<b>📍Faqat telegram uchun ishlaydi !</b>",null);
exit();
}
}
}

if(stripos($data,"addChannel=")!==false and in_array($cid2,$admin)){
$ty=str_replace("addChannel=",'',$data);
$channelId=file_get_contents("step/addchannel.txt");
$channelLink=file_get_contents("step/addchannelLink.txt");
$sql = "INSERT INTO `channels`(`channelId`,`channelType`,`channelLink`) VALUES ('$channelId','$ty','$channelLink')";
if($connect->query($sql)){
del();
sms($cid2,"<b>✅Majburiy obunaga kanal ulandi !</b>",$panel);
unlink("step/addchannel.txt");
unlink("step/addchannelLink.txt");
}else accl($qid,"⚠️Tizimda xatolik!\n\n".$connect->error,1);
}


if($data == "ochirish"){
$query=$connect->query("SELECT * FROM `channels`");
if($query->num_rows>0){
$soni=$query->num_rows;
$text="<b>✂️Kanalni uzish uchun kanal raqami ustiga bosing !</b>\n";
$co=1;
while($row=$query->fetch_assoc()){
$text .="\n<b>$co.</b> ".$row['channelLink']." | ".$row['channelType'];
$uz[]=['text'=>"🗑️".$co,'callback_data'=>"channelDelete=".$row['id']];
$co++;
}
$e=array_chunk($uz,5);
$e[]=[['text'=>"🔙Ortga",'callback_data'=>"majburiy"]];
$json=json_encode(['inline_keyboard'=>$e]);
$text .= "\n\n<b>Ulangan kanallar soni:</b> $soni ta";
edit($cid2,$mid2,$text,$json);
}else accl($qid,"Hech qanday kanallar ulanmagan!",1);
}

if(stripos($data,"channelDelete=")!==false and in_array($cid2,$admin)){
$ty=str_replace("channelDelete=",'',$data);
$sql = "DELETE FROM `channels` WHERE `id` = '$ty'";
if($connect->query($sql)){
accl($qid,"Kanal uzildi✔️");
$query=$connect->query("SELECT * FROM `channels`");
if($query->num_rows>0){
$soni=$query->num_rows;
$text="<b>✂️Kanalni uzish uchun kanal raqami ustiga bosing !</b>\n";
$co=1;
$uz=[];
while($row=$query->fetch_assoc()){
$text .="\n<b>$co.</b> ".$row['channelLink']." | ".$row['channelType'];
$uz[]=['text'=>"🗑️".$co,'callback_data'=>"channelDelete=".$row['id']];
$co++;
}
$e=array_chunk($uz,5);
$e[]=[['text'=>"🔙Ortga",'callback_data'=>"majburiy"]];
$json=json_encode(['inline_keyboard'=>$e]);
$text .= "\n\n<b>Ulangan kanallar soni:</b> $soni ta";
edit($cid2,$mid2,$text,$json);
}else{
del();
sms($cid2,"<b>☑️Majburiy obuna ulangan kanallar qolmadi !</b>",$panel);
}
}else accl($qid,"⚠️Tizimda xatolik!\n\n".$connect->error,1);
}

if($data == "royxat"){
$query=$connect->query("SELECT * FROM `channels`");
if($query->num_rows>0){
$soni=$query->num_rows;
$text="<b>📢 Kanallar ro'yxati:</b>\n";
$co=1;
while($row=$query->fetch_assoc()){
$text .="\n<b>$co.</b> ".$row['channelLink']." | ".$row['channelType'];
}
$text .= "\n\n<b>Ulangan kanallar soni:</b> $soni ta";
edit($cid2,$mid2,$text,json_encode([
'inline_keyboard'=>[
[['text'=>"🔙Ortga",'callback_data'=>"majburiy"]],
]]));
}else accl($qid,"Hech qanday kanallar ulanmagan!",1);
}

if($data == "bot"){
if($holat == "Yoqilgan"){
file_put_contents("admin/holat.txt","O'chirilgan");
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"xolat"]],
]
])
]);
}else{
file_put_contents("admin/holat.txt","Yoqilgan");
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"xolat"]],
]
])
]);
}
}


// <---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->

if($data == "editAnimelar" and in_array($cid2,$admin)){
del();
sms($cid2,"<b>Quyidagilardan birini tanlang:</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Drama qo'shish",'callback_data'=>"add-anime"]],
[['text'=>"📥 Qism qo'shish",'callback_data'=>"add-episode"]],
[['text'=>"📝 Drama tahrirlash",'callback_data'=>"edit-anime"]],
]]));
exit();
}

if($data == "add-anime"){
del();
sms($cid2,"<b>🍿 Drama nomini kiriting:</b>",$boshqarish);
put("step/$cid2.step","anime-name");
}

if($step == "anime-name" and in_array($cid,$admin)){
if(isset($text)){
$text = $connect->real_escape_string($text);
put("step/matn1.txt",$text);
sms($cid,"<b>🎥 Jami qismlar sonini kiriting:</b>",$boshqarish);
put("step/$cid.step","anime-episodes");
exit();
}
}

if($step == "anime-episodes" and in_array($cid,$admin)){
if(isset($text)){
$text = $connect->real_escape_string($text);
put("step/matn2.txt",$text);
bot('sendMessage',[
    'chat_id'=>$cid,
    'text'=>"Kerakli statusni tanlag",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"✍️ Ongoing",'callback_data'=>'ongoing'],['text'=>"🪭 Tugallangan",'callback_data'=>'theend']]
            ],
        ]),
    ]);
exit();
}
}

if($step == 'anime-stat' || $data == 'ongoing' || $data == 'theend' && in_array($cid,$admin)){
    if($data == 'ongoing'){
    del();
put("step/matn3.txt",'Ongoing');
    } elseif($data == 'theend') {
    del();
put("step/test3.txt",'Tugallangan');
    }
    if($step == 'anime-stat'){
sms($cid,"<b>📢 Qaysi kanalga drama qismi yuborilishini yuboring @ bilan username:</b>\n<i>Masalan:@Vibexe_Studio</i>",$boshqarish);
    } else {
sms($cid2,"<b>📢 Qaysi kanalga drama qismi yuborilishini yuboring @ bilan username:</b>\n<i>Masalan:@Vibexe_Studio</i>",$boshqarish);
    }
put("step/$cid2.step","anime-genre");
exit();
}


if($step == "anime-genre" and in_array($cid,$admin)){
if(isset($text)){
$text = $connect->real_escape_string($text);
if (strpos($text, '@') !== false) { 
put("step/matn4.txt",$text);
put("step/$cid.step","anime-picture");
sms($cid,"<b>🏞 Rasmini yuboring:</b>",$boshqarish);
} else {
sms($cid,"<b>Iltimos kanal userini @ bilan kiriting !</b>",$boshqarish);
put("step/$cid.step","anime-stat");
}
exit();
}
}

if($step == "anime-picture" and in_array($cid,$admin)){
if(isset($message->photo)){
$file_id = $message->photo[count($message->photo)-1]->file_id;
$name = get("step/matn1.txt");
$seria = get("step/matn2.txt");
$status = get("step/matn3.txt");
$channel = get("step/matn4.txt");
$date = date('H:i d.m.Y');
if($connect->query("INSERT INTO `animelar` (`name`, `image`, `seria`, `searches`, `date`, `channel`) VALUES ('$name', '$file_id', '$seria', '0', '$date', '$channel')")==TRUE){
$code = $connect->insert_id;
sms($cid,"<b>✅ Drama qo'shildi!</b>

<b>Drama kodi:</b> <code>$code</code>",$boshqarish);
unlink("step/$cid.step");
unlink("step/test.txt");
unlink("step/test2.txt");
unlink("step/test3.txt");
unlink("step/test4.txt");
unlink("step/test5.txt");
unlink("step/test6.txt");
exit();
}else{
sms($cid,"<b>⚠️ Xatolik!</b>\n\n<code>$connect->error</code>",$panel);
unlink("step/$cid.step");
unlink("step/test.txt");
unlink("step/test2.txt");
unlink("step/test3.txt");
unlink("step/test4.txt");
unlink("step/test5.txt");
unlink("step/test6.txt");
exit();
}
}
}

if($data == "add-episode"){
del();
sms($cid2,"<b>🔢 Drama kodini kiriting:</b>",$boshqarish);
put("step/$cid2.step","episode-code");
}

if($step == "episode-code" and in_array($cid,$admin)){
if(is_numeric($text)){
$text = $connect->real_escape_string($text);
put("step/test.txt",$text);
sms($cid,"<b>🎥 Ushbu kodga tegishli drama qismini yuboring:</b>",$boshqarish);
put("step/$cid.step","episode-video");
exit();
}
}

if($step == "episode-video" and in_array($cid,$admin)){
if(isset($message->video)){
$file_id = $message->video->file_id;
$id = get("step/test.txt");
$qism = $connect->query("SELECT * FROM anime_datas WHERE id = $id")->num_rows;
$qismi = $qism+1;
$sana = date('H:i:s d.m.Y');
if($connect->query("INSERT INTO anime_datas(id,file_id,qism,sana) VALUES ('$id','$file_id','$qismi','$sana')")==TRUE){
$code = $connect->insert_id;
sms($cid,"<b>✅ $id raqamli dramaga $qismi-qism yuklandi!</b>

<i>Yana yuklash uchun keyingi qismni yuborsangiz bo'ldi</i>",null);

$yuklash = $connect->query("SELECT * FROM animelar WHERE id = $id");
if ($yuklash && $row = $yuklash->fetch_assoc()) { 
        $nomi = $row['name'];
    bot('sendMessage', [
        'chat_id' => $row['channel'],
        'text' => "<b>$nomi</b> [$qismi-Qism]",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "• Yuklab olish •", 'url' => "https://t.me/$bot?start=$id=$qismi"]],
            ],
        ]),
    ]);
}
exit();
}else{
sms($cid,"<b>⚠️ Xatolik!</b>\n\n<code>$connect->error</code>",$panel);
unlink("step/$cid.step");
unlink("step/test.txt");
unlink("step/test2.txt");
exit();
}
}
}

if($data=="edit-anime"){
edit($cid2,$mid2,"<b>Tahrirlamoqchi bo'lgan dramani tanlang:</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"Drama ma'lumotlarini",'callback_data'=>"editType-animes"]],
[['text'=>"Drama qismini",'callback_data'=>"editType-anime_datas"]]
]]));
}

if(mb_stripos($data,"editType-")!==false){
$ex = explode("-",$data)[1];
put("step/$cid2.tip",$ex);
del();
sms($cid2,"<b>Drama kodini kiriting:</b>",$boshqarish);
put("step/$cid2.step","edit-anime");
}

if($step == "edit-anime"){
$tip=get("step/$cid.tip");
if($tip=="animes"){
$result=mysqli_query($connect,"SELECT * FROM animelar WHERE id = $text");
$row=mysqli_fetch_assoc($result);
if($row){
$kb=json_encode([
'inline_keyboard'=>[
[['text'=>"Nomini tahrirlash",'callback_data'=>"editAnime-nom-$text"]],
[['text'=>"Qismini tahrirlash",'callback_data'=>"editAnime-qismi-$text"]],
[['text'=>"Davlatini tahrirlash",'callback_data'=>"editAnime-davlat-$text"]],
[['text'=>"Tilini tahrirlash",'callback_data'=>"editAnime-tili-$text"]],
[['text'=>"Yilini tahrirlash",'callback_data'=>"editAnime-yili-$text"]],
[['text'=>"Janrini tahrirlash",'callback_data'=>"editAnime-janri-$text"]],
]]);
sms($cid,"<b>❓ Nimani tahrirlamoqchisiz?</b>",$kb);
unlink("step/$cid2.step");
exit();
}else{
sms($cid,"<b>❗ Drama mavjud emas, qayta urinib ko'ring!</b>",null);
exit();
}
}else{
$result=mysqli_query($connect,"SELECT * FROM animelar WHERE id = $text");
$row=mysqli_fetch_assoc($result);
if($row){
sms($cid,"<b>Qism raqamini yuboring:</b>",$boshqarish);
put("step/$cid.step","anime-epEdit=$text");
exit();
}else{
sms($cid,"<b>❗ Drama mavjud emas, qayta urinib ko'ring!</b>",null);
exit();
}
}
}


if(mb_stripos($data,"editEpisode-")!==false){
del();
sms($cid2,"<b>Yangi qiymatini kiriting:</b>",$boshqarish);
put("step/$cid2.step",$data);
}

if(mb_stripos($step,"editEpisode-")!==false){
$ex = explode("-",$step);
$tip = $ex[1];
$id = $ex[2];
$qism_raqami = $ex[3];
if($tip=="file_id"){
if(isset($message->video)){
$file_id = $message->video->file_id;
mysqli_query($connect,"UPDATE anime_datas SET `file_id`='$file_id' WHERE id = $id AND qism = $qism_raqami");
sms($cid,"<b>✅ Saqlandi.</b>",null);
unlink("step/$cid.step");
exit();
}else{
sms($cid,"<b>❗Faqat videodan foydalaning.</b>",null);
exit();
}
}else{
if(is_numeric($text)){
mysqli_query($connect,"UPDATE anime_datas SET `$tip`='$text' WHERE id = $id AND qism = $qism_raqami");
sms($cid,"<b>✅ Saqlandi.</b>",null);
unlink("step/$cid.step");
exit();
}else{
sms($cid,"<b>❗Faqat raqamlardan foydalaning.</b>",null);
exit();
}
}
}

//<---- @ITACHI_UCHIHA_SONO_SHARINGAN ---->//