<?php require 'config/helpers.php';head('Adopsi kucing dan anjing');
$r=db()->query("SELECT * FROM pets WHERE status='tersedia' ORDER BY id DESC LIMIT 6")->fetchAll();?>
<section class="hero"><h1>Ada yang menunggu di depan pintu.</h1><p>Temukan kucing atau anjing yang cocok dengan rumahmu.</p>
<div class="split"><a class="kucing" href="/hewan.php?jenis=kucing"><span>🐱</span>Cari kucing</a><a class="anjing" href="/hewan.php?jenis=anjing"><span>🐶</span>Cari anjing</a></div></section>
<section class="wrap"><h2>Baru masuk</h2><div class="grid"><?php foreach($r as $p)echo card($p);?></div></section>
<section class="wrap steps"><h2>Cara mengadopsi</h2><ol><li>Pilih hewan dan baca profilnya.</li><li>Isi formulir pengajuan.</li><li>Pengelola menghubungimu untuk bertemu.</li><li>Bawa pulang setelah disetujui.</li></ol></section>
<?php foot();
