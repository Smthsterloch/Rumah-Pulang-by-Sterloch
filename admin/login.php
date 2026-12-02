<?php require '../config/helpers.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){$ip=$_SERVER['REMOTE_ADDR'];
$c=db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip=? AND created_at>NOW()-INTERVAL 15 MINUTE');$c->execute([$ip]);
if($c->fetchColumn()>=5)$err='Terlalu banyak percobaan. Coba lagi 15 menit lagi.';else{
$s=db()->prepare('SELECT * FROM users WHERE username=?');$s->execute([$_POST['u']??'']);$u=$s->fetch();
if($u&&password_verify($_POST['p']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['admin']=$u['id'];header('Location: index.php');exit;}
db()->prepare('INSERT INTO login_attempts(ip) VALUES(?)')->execute([$ip]);$err='Username atau password salah.';}}
head('Masuk admin');?>
<section class="wrap narrow"><h1>Masuk admin</h1><?=$err?'<p class="note bad">'.e($err).'</p>':''?>
<form method="post" class="adopt"><input type="hidden" name="t" value="<?=csrf()?>"><label>Username<input name="u" required></label><label>Password<input type="password" name="p" required></label><button>Masuk</button></form></section><?php foot();
