<?php require '../config/helpers.php';need_admin();$id=(int)($_GET['id']??0);$p=['nama'=>'','jenis'=>'kucing','ras'=>'','umur_bulan'=>0,'kelamin'=>'jantan','ukuran'=>'sedang','steril'=>0,'vaksin'=>0,'kota'=>'','deskripsi'=>'','foto'=>''];
if($id){$s=db()->prepare('SELECT * FROM pets WHERE id=?');$s->execute([$id]);$p=$s->fetch()?:exit('Tidak ada');}
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){$f=upload($_FILES['foto']??[])?:$p['foto'];
$d=[trim($_POST['nama']),in_array($_POST['jenis'],['kucing','anjing'])?$_POST['jenis']:'kucing',trim($_POST['ras']),max(0,(int)$_POST['umur_bulan']),$_POST['kelamin']==='betina'?'betina':'jantan',in_array($_POST['ukuran'],['kecil','sedang','besar'])?$_POST['ukuran']:'sedang',isset($_POST['steril'])?1:0,isset($_POST['vaksin'])?1:0,trim($_POST['kota']),trim($_POST['deskripsi']),$f];
if($id)db()->prepare('UPDATE pets SET nama=?,jenis=?,ras=?,umur_bulan=?,kelamin=?,ukuran=?,steril=?,vaksin=?,kota=?,deskripsi=?,foto=? WHERE id=?')->execute([...$d,$id]);
else db()->prepare('INSERT INTO pets(nama,jenis,ras,umur_bulan,kelamin,ukuran,steril,vaksin,kota,deskripsi,foto) VALUES(?,?,?,?,?,?,?,?,?,?,?)')->execute($d);
header('Location: index.php');exit;}
head($id?'Ubah hewan':'Tambah hewan');function o($l,$c){foreach($l as $v)echo "<option ".($v===$c?'selected':'').">$v</option>";}?>
<section class="wrap narrow"><h1><?=$id?'Ubah':'Tambah'?> hewan</h1><form method="post" enctype="multipart/form-data" class="adopt"><input type="hidden" name="t" value="<?=csrf()?>">
<label>Nama<input name="nama" required value="<?=e($p['nama'])?>"></label>
<label>Jenis<select name="jenis"><?php o(['kucing','anjing'],$p['jenis'])?></select></label>
<label>Ras<input name="ras" value="<?=e($p['ras'])?>"></label>
<label>Umur (bulan)<input type="number" name="umur_bulan" value="<?=(int)$p['umur_bulan']?>"></label>
<label>Kelamin<select name="kelamin"><?php o(['jantan','betina'],$p['kelamin'])?></select></label>
<label>Ukuran<select name="ukuran"><?php o(['kecil','sedang','besar'],$p['ukuran'])?></select></label>
<label>Kota<input name="kota" value="<?=e($p['kota'])?>"></label>
<label><input type="checkbox" name="steril" <?=$p['steril']?'checked':''?>> Sudah steril</label>
<label><input type="checkbox" name="vaksin" <?=$p['vaksin']?'checked':''?>> Vaksin lengkap</label>
<label>Cerita singkat<textarea name="deskripsi" rows="5"><?=e($p['deskripsi'])?></textarea></label>
<label>Foto (JPG, PNG, WebP, maks 5 MB)<input type="file" name="foto" accept="image/*"></label><button>Simpan</button></form></section><?php foot();
