<?php
# кодування UTF-8

version_compare(PHP_VERSION, '7.0', '>=') or die('PHP >= 7.0 required');

##### ВНИМАНИЕ
// Этот файл для того, чтобы можно было в форме заносить пользователей с токенами
// Спрячьте этот файл в папку, где требуется особый доступ
/////upd:2026/12/04,10 (вернув пока не забув)
ini_set("display_errors" , 1);
error_reporting(E_ALL);
ini_set('display_startup_errors', 1);

@ob_end_clean();
ob_start();

header('Cache-Control: no-store, no-cache, must-revalidate', true);
header('Content-Type: text/html; charset=utf-8', true);
header('X-UA-Compatible: IE=edge', true); /* 4 MSIE */

	require_once("classes/base.php");
	require_once(CLASSES_PATH . "Ub/DbUtil.php");
	require_once(CLASSES_PATH . 'Ub/VkApi.php');
	require_once(CLASSES_PATH . "Ub/Util.php");

	function passgen($len = 32) {
	$password = '';
	$small = 'abcdefghijklmnopqrstuvwxyz';
	$large = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$numbers = '1234567890';
	$password .= (mt_rand(0, 1) ? $large[mt_rand(0, 25)] : $small[mt_rand(0, 25)]);
	for ($i = 1; $i < $len; $i++) {
        switch (mt_rand(1, 3)) {
            case 3 :
                $password .= $large [mt_rand(0, 25)];
                break;
            case 2 :
                $password .= $small [mt_rand(0, 25)];
                break;
            case 1 :
                $password .= $numbers [mt_rand(0, 9)];
                break;
        }
	}
	return $password;
	}

	function token($data = ''){
	$token = false;
	if (preg_match('#([a-z0-9_\-\.]{85,220})#ui', $data, $t)) {
	$token = (string)$t[1]; }
	return $token ? $token:'';
	}
	
	function secret($data = ''){
	$scode = false;
	if (preg_match('#([a-z][a-z0-9]{7,50})#ui', $data, $s)) {
	$scode = (string)$s[1]; }
	return $scode ? $scode:passgen(mt_rand(8,20));
	}
	
	$allowedApps = [
		6463690 => 'Маруся',
		2274003 => 'VK Android',
		3140623 => 'VK iPhone',
		3682744 => 'VK iPad',
		3502557 => 'VK Windows Phone',
		3697615 => 'VK Windows Desktop'
	];

	$bptime = (int)time();
	$clubID = -115944550;//github.com/S1S13AF7/iris_cm_api_emulator
	$secret = secret((string)@$_POST['secret']);
	
	$token  = token((string)@$_POST ['token']);
	$mtoken = token((string)@$_POST['mtoken']);
	$btoken = token((string)@$_POST['btoken']);
	$ctoken = token((string)@$_POST['ctoken']);
	
	$text4u ='';
	$userId = 0;
	$_u=Array();
	
echo '<?xml version="1.0" encoding="utf-8"?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="ru"><head>
<meta http-equiv="X-UA-Compatible" content="IE=edge;chrome=1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1,width=device-width" />
<style type="text/css">
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;outline:none}
html{line-height:1.15;-webkit-text-size-adjust:100%}
@supports (color-scheme: dark light){
	:root{--bg:#fafafa;--fg:#050505;--lnk:#0000ee}
	@media (prefers-color-scheme: dark){
		:root{--bg:#050505;--fg:#fafafa;--lnk:#808080}
	}
	body[style]{background:var(--bg) !important;color:var(--fg) !important}
	a[style]{color:var(--lnk) !important}
}
	html, body, table, * { margin: 0 auto; text-align: center; }
	body { background:transparent; margin: auto; padding: 8px; }
	a:link, a:visited { color: darkblue; text-decoration:none; } 
	a:hover { color: Green; } 
	.err, h1, h1 + p { color: #c00 !important; }
	@media (prefers-color-scheme: dark) {
		.err, h1, h1 + p { color: #ff6b6b !important; }
	}
</style></head><body style="margin:0px auto;max-width:800px;min-widht:100px;">
<div style="margin: 0 auto; max-width: 600px; padding: 4% 0; border:#911 solid; opacity:0.9; background: WhiteSmoke;"/>
';

if (isset($_POST['token']) || isset($_POST['mtoken']) || isset($_POST['btoken']) || isset($_POST['ctoken'])) {

	$d = Array(); /* $_POST data */

	foreach($_POST as $k => $v){
	/* перебираем всю форму*/
	if (preg_match('#token#ui', $k) && $v=token($v)){
	$d["$k"]=token($v);
	}//токены
	}//перебор

	if (count($d) == 0) {
		echo '<h1>Ошибище</h1>';
		echo '<p>Введенные вами данные не похожи на токены</p>';
		//return;
	} elseif(!isset($d['token'])){
		echo '<h1>Ошибище</h1>';
		echo '<p>Введите основной</p>';
		//return;
	} else {

	$vk = new UbVkApi($d['token']);
	$me = $vk->usersGet();
	if (isset($me['error'])) {
		echo '<h1>Ошибище</h1>';
		echo '<p>' . $me['error']['error_msg'] . ' (' . $me['error']['error_code'] . ')</p>';
		//return;
	}
	$userId = (int)@$me['response'][0]['id'];
	if(!$userId) {
		echo '<h1>Ошибище</h1>';
		echo '<p>id не получен</p>';
		//return;
	} elseif ($userId > 0) {
	
		usleep(420000);
		$app = $vk->vkRequest('apps.get', '');
		$appId = (int)@$app['response']['items'][0]['id'];
		$appTitle = (string)@$app['response']['items'][0]['title'];
		if (!isset($allowedApps[$appId])) {
			echo '<h1>Ошибище</h1>';
			echo '<p>Неподходящий клиент (' . htmlspecialchars($appTitle ?: ('app:' . $appId)) . '). Нужен токен Маруси или официального ВК.</p>';
		} else {
			usleep(420000);
			$permRes = $vk->vkRequest('account.getAppPermissions', '');
			$perms = (int)@$permRes['response'];
			$needPerms = [
				2 => 'friends',
				4096 => 'messages',
				65536 => 'offline'
			];
			$missPerms = [];
			foreach ($needPerms as $bit => $label) {
				if (($perms & $bit) !== $bit) {
					$missPerms[] = $label;
				}
			}
			if (isset($permRes['error']) || $missPerms) {
				echo '<h1>Ошибище</h1>';
				if (isset($permRes['error'])) {
					echo '<p>Не удалось проверить права токена ('
						. (int)@$permRes['error']['error_code'] . ').</p>';
				} else {
					echo '<p>Не хватает прав токена: '
						. implode(', ', $missPerms) . '.</p>';
				}
			} else {
			usleep(420000);
			$colsRes = UbDbUtil::select("SHOW COLUMNS FROM `userbot_data`");
			$colsMap = [];
			foreach ($colsRes as $c) {
				$colsMap[$c['Field']] = true;
			}
			if (!isset($colsMap['token1'])) {
				try {
					UbDbUtil::query("ALTER TABLE `userbot_data` ADD `token1` varchar(250) NOT NULL DEFAULT '' AFTER `" . (isset($colsMap['token']) ? 'token' : 'id_user') . "`");
					$colsMap['token1'] = true;
				} catch (\Throwable $e) {
				}
			}

			$query = "SELECT * FROM `userbot_data` WHERE `id_user` = '{$userId}';";
			$u = UbDbUtil::selectOne($query);
			if ($u){
			if (preg_match('/^[a-z][a-z0-9]{7,}$/i', (string)@$u["secret"])) $secret = (string)@$u['secret'];
			}
			
			$q = 'INSERT INTO userbot_data SET id_user = ' . UbDbUtil::intVal($userId);
			$q.= ', access = ' . UbDbUtil::stringVal(($u && !empty($u['access'])) ? $u['access'] : (string)$userId);
			if ($token=token($token)) {
			if (isset($colsMap['token'])) {
			$q.= ', token = ' . UbDbUtil::stringVal($token);
			}
			$q.= ', token1 = ' . UbDbUtil::stringVal($token);
			}
			if ($btoken=token($btoken)) {
			$q.= ', btoken = ' . UbDbUtil::stringVal($btoken);
			}
			if ($ctoken=token($ctoken)) {
			$q.= ', ctoken = ' . UbDbUtil::stringVal($ctoken);
			}
			if ($mtoken=token($mtoken)) {
			$q.= ', mtoken = ' . UbDbUtil::stringVal($mtoken);
			}
			$q.=', bptime = ' . UbDbUtil::intVal($bptime)
				. ', secret = ' . UbDbUtil::stringVal($secret);
			if (isset($colsMap['info'])) {
			$q.= ', info = ' . UbDbUtil::stringVal('ОК (' . $allowedApps[$appId] . ')');
			}
			$q.= ' ON DUPLICATE KEY UPDATE ';
			if ($token=token($token)) {
			if (isset($colsMap['token'])) {
			$q.= 'token = VALUES(token),';
			}
			$q.= 'token1 = VALUES(token1),';
			}
			if ($btoken=token($btoken)) {
			$q.= 'btoken = VALUES(btoken),';
			}
			if ($ctoken=token($ctoken)) {
			$q.= 'ctoken = VALUES(ctoken),';
			}
			if ($mtoken=token($mtoken)) {
			$q.= 'mtoken = VALUES(mtoken),';
			}

			$q.= ' bptime = VALUES(bptime)'
				. ', secret = VALUES(secret)';
			if (isset($colsMap['info'])) {
			$q.= ', info = VALUES(info)';
			}
			
			UbDbUtil::query("$q;");		unset($q);
			$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]".str_replace('adduser', 'callback', $_SERVER['SCRIPT_NAME']);
			$msg = '+api ' . htmlspecialchars($secret) . ' ' . $actual_link ; usleep(420000);
			if (preg_match('#(ngrok|local|trycloudflare)#ui',@$_SERVER['HTTP_HOST'])){
			$actual_link = 'http://localhost' . str_replace('adduser', 'callback', $_SERVER['SCRIPT_NAME']);
			$msg = '+api ' . htmlspecialchars($secret) . ' ' . $actual_link;
			$reg = []; /* через ngrok пише отличный от 200 ответ. (307) */ } else 
			$reg = $vk->vkRequest('messages.send', 'random_id=' . mt_rand(0, 2000000000) . '&user_id=' . -174105461 . "&message=".urlencode($msg)); usleep(420000);
			if ((int)@$clubID < 0) {
			$Alt = $vk->vkRequest('messages.send', 'random_id=' . mt_rand(0, 2000000000) . '&user_id=' . $clubID . "&message=".urlencode($msg)); usleep(420000);//://github.com
			} //отправка +api секрет сервер модулю эмулятору (LP4CB)
		if (isset($reg['error'])) {
			echo '<h1>Ошибище</h1>';
			echo '<p>' . $reg['error']['error_msg'] . ' (' . $reg['error']['error_code'] . ')</p>';
			//return;
		} else {
			echo UB_ICON_SUCCESS . ' Добавлено!?//но это не точно.<br />'/*
		. 'Теперь в лс бота введите "+api ' . htmlspecialchars($_POST['secret']) . ' ' . $actual_link . '"'*/
		;
		echo '</div></body></html>';
		@ob_end_flush();
		exit();
		}//ok!?
		}//perms
		}//allowedApps
	}//userid
	}//$d

}//POST


?>
<h5 style="color:RoyalBlue;margin:2px auto;padding:1px;text-align:center;">
добавление пользователя или обновление данных займёт время. 
дождитесь ответа.
</h5><br/>
<form action="" method="post">
<table>
<tr title="Основной токен.">
	<td>1й Токен</td>
	<td><input type="text" name="token" value="<?php echo $token; ?>" placeholder="Токен" style="max-width:200px">
	<a href="https://vkhost.github.io/" 
	  target="_blank" rel="external">»</a>
	</td>
</tr>
<tr title="Нужен только для переключения оффлайна. Можно оставить пустым.">
	<td>ME Токен</td>
	<td><input type="text" name="mtoken" value="<?php echo $mtoken; ?>" placeholder="Токен" style="max-width:200px">
	<a href="https://oauth.vk.com/token?grant_type=password&display=mobile&client_id=6146827&client_secret=qVxWRF1CwHERuIrKBnqe&username=login&password=password&v=5.131&scope=messages,offline&redirect_uri=https://oauth.vk.com/blank.html"
	  target="_blank" rel="external">»</a>
	</td>
</tr>
<tr title="Нужен только для добавления группботов. Можно оставить пустым.">
	<td>БП Токен</td>
	<td><input type="text" name="btoken" value="<?php echo $btoken; ?>" placeholder="Токен" style="max-width:200px">
	<a href="https://oauth.vk.com/authorize?client_id=6441755&redirect_uri=https://oauth.vk.com/blank.html&display=mobile&response_type=token&revoke=1"
	  target="_blank" rel="external">»</a>
	</td>
</tr>
<!-- <tr title="Нужен только для ковид статуса. Можно оставить пустым.">
	<td>Covid-19</td>
	<td><input type="text" name="ctoken" value="<?php echo $ctoken; ?>" placeholder="Токен" style="max-width:200px">
	<a href="https://oauth.vk.com/authorize?client_id=7362610&redirect_uri=https://oauth.vk.com/blank.html&display=mobile&response_type=token&revoke=1"
	  target="_blank" rel="external">»</a>
	</td>
</tr> -->
<tr title="Секретный код">
	<td>Секретка</td>
	<td><input type="text" name="secret" value="<?php echo $secret; ?>" placeholder="Секретная фраза" style="max-width:200px">
	<u title="Секретный код может содержать только латинские буквы и цифры.">?</u>
	</td>
</tr>
<tr>
	<td></td>
	<td><input type="submit" value="Добавить" /></td>
</tr>
</table>
</form>
</div>
</body>
</html><?php
@ob_end_flush();
exit();
#EOF
