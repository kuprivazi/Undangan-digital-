<?php
$d = $data ?? [
  'nama_putra' => 'Budi', 'nama_putri' => 'Ani',
  'tanggal_akad' => '2027-01-10 08:00',
  'tanggal_acara' => '2027-01-10 11:00',
  'alamat' => 'Alamat rumah hajat',
  'latitude' => -6.87, 'longitude' => 109.04,
  'hormat_kami' => 'Keluarga Bapak Slamet',
  'musik' => '/uploads/musik.mp3',
];
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function tgl($t) { return date('d-m-Y, H:i', strtotime($t)) . ' WIB'; }
$tamu = $_GET['to'] ?? 'Tamu Undangan';
$maps = 'https://www.google.com/maps?q=' . $d['latitude'] . ',' . $d['longitude'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Undangan <?= e($d['nama_putra']) ?> & <?= e($d['nama_putri']) ?></title>
<style>
body{margin:0;font-family:Georgia,serif;background:#faf6ef;color:#4a3b2a;text-align:center}
section{padding:48px 24px;border-bottom:1px solid #e5d9c3}
h1{font-size:40px;color:#9a7328}
.btn{display:inline-block;padding:12px 24px;background:#9a7328;color:#fff;border:0;border-radius:30px;text-decoration:none;font-size:16px}
#isi{display:none}
</style>
</head>
<body>
<section id="sampul">
  <p>Undangan Pernikahan</p>
  <h1><?= e($d['nama_putra']) ?> & <?= e($d['nama_putri']) ?></h1>
  <p>Kepada Yth.<br><b><?= e($tamu) ?></b></p>
  <button class="btn" onclick="buka()">Buka Undangan</button>
</section>

<div id="isi">
  <section><h2>Akad Nikah</h2><p><?= e(tgl($d['tanggal_akad'])) ?></p></section>
  <section><h2>Resepsi</h2><p><?= e(tgl($d['tanggal_acara'])) ?></p></section>
  <section>
    <h2>Lokasi</h2><p><?= e($d['alamat']) ?></p>
    <a class="btn" href="<?= e($maps) ?>" target="_blank">Petunjuk Arah</a>
  </section>
  <section><p>Hormat kami,</p><h3><?= e($d['hormat_kami']) ?></h3></section>
</div>

<audio id="musik" src="<?= e($d['musik']) ?>" loop></audio>
<script>
function buka(){
  document.getElementById('sampul').style.display='none';
  document.getElementById('isi').style.display='block';
  document.getElementById('musik').play().catch(()=>{});
}
</script>
</body>
</html>
