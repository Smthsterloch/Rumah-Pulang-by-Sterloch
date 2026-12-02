<?php require 'config/helpers.php';
$s=db()->prepare('SELECT * FROM pets WHERE id=?');$s->execute([(int)($_GET['id']??0)]);$p=$s->fetch();
if(!$p){http_response_code(404);head('Tidak ditemukan');echo '<section class="wrap"><h1>Hewan tidak ditemukan</h1><a href="/hewan.php">Lihat semua hewan</a></section>';foot();exit;}
$msg='';if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()&&$p['status']==='tersedia'){
$n=trim($_POST['nama']??'');$k=trim($_POST['kontak']??'');$al=trim($_POST['alasan']??'');
if($n&&$k&&strlen($al)>=20){db()->prepare('INSERT INTO adoption_requests(pet_id,nama,kontak,alasan) VALUES(?,?,?,?)')->execute([$p['id'],$n,$k,$al]);$msg='ok';}else $msg='err';}
head($p['nama']);$ic=$p['jenis']==='kucing'?'🐱':'🐶';?>
<section class="wrap detail"><div><?=$p['foto']?'<img class="big" src="/assets/uploads/'.e($p['foto']).'" alt="Foto '.e($p['nama']).'">':'<div class="ph big '.e($p['jenis']).'">'.$ic.'</div>'?></div>
<div><h1><?=e($p['nama'])?></h1><ul class="facts"><li>Jenis: <?=e($p['jenis'])?>, <?=e($p['ras'])?></li><li>Umur: <?=umur($p['umur_bulan'])?></li><li>Kelamin: <?=e($p['kelamin'])?></li><li>Ukuran: <?=e($p['ukuran'])?></li><li>Steril: <?=$p['steril']?'ya':'belum'?></li><li>Vaksin: <?=$p['vaksin']?'lengkap':'belum'?></li><li>Lokasi: <?=e($p['kota'])?></li></ul>
<p><?=nl2br(e($p['deskripsi']))?></p>
<?php if($p['status']!=='tersedia')echo '<p class="note">'.e($p['nama']).' sedang '.e($p['status']).'.</p>';
elseif($msg==='ok')echo '<p class="note">Pengajuan terkirim. Pengelola akan menghubungimu.</p>';else{
if($msg==='err')echo '<p class="note bad">Lengkapi semua kolom. Alasan minimal 20 karakter.</p>';?>
<form method="post" class="adopt"><h2>Ajukan adopsi <?=e($p['nama'])?></h2><input type="hidden" name="t" value="<?=csrf()?>">
<label>Nama<input name="nama" required></label><label>WhatsApp atau email<input name="kontak" required></label>
<label>Mengapa kamu ingin mengadopsi?<textarea name="alasan" rows="4" required></textarea></label><button>Kirim pengajuan</button></form><?php }?></div></section>
<?php foot();
