<?php require 'config/helpers.php';head('Daftar hewan');
$w=["status<>'teradopsi'"];$a=[];
foreach(['jenis','ukuran','kelamin'] as $k)if(!empty($_GET[$k])){$w[]="$k=?";$a[]=$_GET[$k];}
if(!empty($_GET['q'])){$w[]='(nama LIKE ? OR ras LIKE ? OR kota LIKE ?)';array_push($a,...array_fill(0,3,'%'.$_GET['q'].'%'));}
$pg=max(1,(int)($_GET['page']??1));$n=12;$sql=' FROM pets WHERE '.implode(' AND ',$w);
$s=db()->prepare('SELECT COUNT(*)'.$sql);$s->execute($a);$tot=(int)$s->fetchColumn();
$s=db()->prepare('SELECT *'.$sql.' ORDER BY id DESC LIMIT '.$n.' OFFSET '.(($pg-1)*$n));$s->execute($a);
function sel($k,$o){echo "<select name=$k><option value=''>".ucfirst($k)."</option>";foreach($o as $v)echo "<option ".(($_GET[$k]??'')===$v?'selected':'').">$v</option>";echo '</select>';}?>
<section class="wrap"><h1>Hewan yang mencari rumah</h1>
<form class="filter" method="get"><input name="q" value="<?=e($_GET['q']??'')?>" placeholder="Nama, ras, atau kota"><?php sel('jenis',['kucing','anjing']);sel('ukuran',['kecil','sedang','besar']);sel('kelamin',['jantan','betina']);?><button>Terapkan</button></form>
<div class="grid masonry"><?php foreach($s as $p)echo card($p);if(!$tot)echo '<p>Belum ada yang cocok. Coba kurangi filter.</p>';?></div>
<div class="pager"><?php for($i=1;$i<=ceil($tot/$n);$i++)echo '<a '.($i==$pg?'class="on" ':'').'href="?'.e(http_build_query(array_merge($_GET,['page'=>$i]))).'">'.$i.'</a>';?></div></section>
<?php foot();
