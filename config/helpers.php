<?php
session_start();
header("X-Frame-Options: DENY");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: same-origin");
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'");
function db(){static $p;if(!$p){$c=@include __DIR__.'/database.local.php';$c=is_array($c)?$c:['localhost','adopsi','root',''];
$p=new PDO("mysql:host=$c[0];dbname=$c[1];charset=utf8mb4",$c[2],$c[3],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}return $p;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function csrf_ok(){return hash_equals($_SESSION['t']??'',$_POST['t']??'');}
function umur($b){return $b<12?"$b bulan":floor($b/12).' tahun';}
function need_admin(){if(empty($_SESSION['admin'])){header('Location: login.php');exit;}}
function upload($f){if(empty($f['tmp_name'])||$f['error']!==0||$f['size']>5242880)return null;
$m=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$x=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$m]??null;
if(!$x)return null;$n=bin2hex(random_bytes(8)).".$x";move_uploaded_file($f['tmp_name'],__DIR__."/../assets/uploads/$n");return $n;}
function card($p){$ic=$p['jenis']==='kucing'?'🐱':'🐶';
$img=$p['foto']?'<img src="/assets/uploads/'.e($p['foto']).'" alt="Foto '.e($p['nama']).'" loading="lazy">':'<div class="ph '.e($p['jenis']).'">'.$ic.'</div>';
return '<a class="card" href="/detail.php?id='.(int)$p['id'].'">'.$img.'<div class="cb"><b>'.e($p['nama']).'</b><span>'.e($p['ras']).', '.umur($p['umur_bulan']).', '.e($p['kota']).'</span>'.($p['status']!=='tersedia'?'<i>'.e($p['status']).'</i>':'').'</div></a>';}
function head($t){echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' | Rumah Pulang</title><link rel="stylesheet" href="/assets/css/main.css"></head><body><header class="nav"><a class="logo" href="/">Rumah Pulang</a><nav><a href="/hewan.php?jenis=kucing">Kucing</a><a href="/hewan.php?jenis=anjing">Anjing</a><a href="/hewan.php">Semua</a></nav></header><main>';}
function foot(){echo '</main><footer>Adopsi, jangan beli. Beri mereka rumah.</footer></body></html>';}
