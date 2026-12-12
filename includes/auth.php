<?php session_start();date_default_timezone_set('Asia/Manila');
$f=__DIR__.'/../config.php';require file_exists($f)?$f:__DIR__.'/../config.example.php';
mysqli_report(MYSQLI_REPORT_OFF);$db=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);
if($db->connect_error)die('Database error: import database/foodie_bot.sql in phpMyAdmin first.');
$db->set_charset('utf8mb4');$db->query("SET time_zone='+08:00'");
function q($sql,$t='',...$a){global $db;$s=$db->prepare($sql);if(!$s)die($db->error);if($t)$s->bind_param($t,...$a);$s->execute();$r=$s->get_result();return $r?$r->fetch_all(MYSQLI_ASSOC):$s;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function peso($n){return '₱'.number_format((float)$n,2);}
function flash($m,$ok=true){$_SESSION['f']=[$m,$ok];}
function go($u){header("Location: $u");exit;}
function need(){if(empty($_SESSION['uid']))go('login.php');}
function st($w=''){return q("SELECT COALESCE(SUM(revenue),0) r,COALESCE(SUM(capital),0) c,COALESCE(SUM(profit),0) p,COALESCE(SUM(qty),0) n,COUNT(*) t FROM transactions $w")[0];}
function tbl($rows,$cols){echo"<div class='wrap'><table><tr>";foreach($cols as $c)echo"<th>$c</th>";echo"</tr>";foreach($rows as $r){echo"<tr>";foreach($r as $v)echo"<td>$v</td>";echo"</tr>";}echo"</table></div>";}
function head($t,$app=true){$b='';if($app){need();$b=q("SELECT business_name FROM users WHERE id=?",'i',$_SESSION['uid'])[0]['business_name']??go('logout.php');}
$f=$_SESSION['f']??null;unset($_SESSION['f']);?><!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($t)?> - FOODIE BOT</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="<?=$app?'app':'gate'?>" <?php if($f)echo'data-flash="'.h($f[0]).'" data-ok="'.(int)$f[1].'"'?>>
<?php if($app){?><nav><h2>🤖 FOODIE BOT</h2><small><?=h($b)?></small><?php
foreach(['dashboard'=>'📊 Dashboard','products'=>'🍔 Food Management','transactions'=>'🧾 New Transaction','finances'=>'💰 Profit & Revenue / Reports','sales-history'=>'📜 Sales History','settings'=>'⚙️ Settings','logout'=>'🚪 Logout'] as $k=>$v)echo"<a href='$k.php' class='".(basename($_SERVER['PHP_SELF'],'.php')==$k?'on':'')."'>$v</a>";?></nav><main><h1><?=h($t)?></h1><?php }}
function foot(){?></main><div id="robot"></div><div id="toast"></div><script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script><script src="assets/js/script.js"></script></body></html><?php }
