<?php require '../config/helpers.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){$i=(int)$_POST['id'];$a=$_POST['a']??'';
if($a==='del'){$s=db()->prepare('SELECT foto FROM pets WHERE id=?');$s->execute([$i]);$f=$s->fetchColumn();
db()->prepare('DELETE FROM pets WHERE id=?')->execute([$i]);if($f)@unlink(__DIR__.'/../assets/uploads/'.basename($f));}
if($a==='pet'&&in_array($_POST['v'],['tersedia','diproses','teradopsi']))db()->prepare('UPDATE pets SET status=? WHERE id=?')->execute([$_POST['v'],$i]);
if($a==='req'&&in_array($_POST['v'],['baru','dihubungi','selesai']))db()->prepare('UPDATE adoption_requests SET status=? WHERE id=?')->execute([$_POST['v'],$i]);
header('Location: index.php');exit;}
head('Admin');$pets=db()->query('SELECT * FROM pets ORDER BY id DESC')->fetchAll();
$rq=db()->query('SELECT r.*,p.nama pet FROM adoption_requests r JOIN pets p ON p.id=r.pet_id ORDER BY r.id DESC')->fetchAll();
function opt($l,$c){foreach($l as $v)echo "<option ".($v===$c?'selected':'').">$v</option>";}
function frm($a,$i,$l,$c){echo '<form method="post"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="a" value="'.$a.'"><input type="hidden" name="id" value="'.$i.'"><select name="v" data-auto>';opt($l,$c);echo '</select></form>';}?>
<section class="wrap"><h1>Kelola hewan</h1><p><a class="btn" href="form.php">Tambah hewan</a>
<form method="post" action="logout.php" style="display:inline"><input type="hidden" name="t" value="<?=csrf()?>"><button>Keluar</button></form></p>
<div class="scroll"><table><tr><th>Nama</th><th>Jenis</th><th>Status</th><th></th></tr>
<?php foreach($pets as $p){echo '<tr><td>'.e($p['nama']).'</td><td>'.e($p['jenis']).'</td><td>';frm('pet',$p['id'],['tersedia','diproses','teradopsi'],$p['status']);
echo '</td><td><a href="form.php?id='.$p['id'].'">Ubah</a> <form method="post" style="display:inline" data-confirm="Hapus '.e($p['nama']).'?"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="a" value="del"><input type="hidden" name="id" value="'.$p['id'].'"><button>Hapus</button></form></td></tr>';}?></table></div>
<h2>Pengajuan adopsi</h2><div class="scroll"><table><tr><th>Hewan</th><th>Pemohon</th><th>Kontak</th><th>Alasan</th><th>Status</th></tr>
<?php foreach($rq as $r){echo '<tr><td>'.e($r['pet']).'</td><td>'.e($r['nama']).'</td><td>'.e($r['kontak']).'</td><td>'.e($r['alasan']).'</td><td>';frm('req',$r['id'],['baru','dihubungi','selesai'],$r['status']);echo '</td></tr>';}?></table></div></section>
<script src="/assets/js/app.js"></script><?php foot();
