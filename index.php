<?php
// ================== VARIABEL ==================
$nama_lengkap = "Ibnu Zaky Ahmad Haidar";
$nama_panggilan = "Ibnu";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 02;
$bulan_lahir = "Januari";
$tahun_lahir = 2010;
$alamat = "Meteseh, Tembalang";
$gender = "Laki-laki";
$kewarganegaraan = "Indonesia";
$no_wa = "085221757388";
$email = "zakyibnu103@gmail.com";
$motto = "Belajar coding memang pusing, tapi kalo paham gedung dpr pun di hack wok!";

// Umur otomatis
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;

// 10 tahun lagi
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;

$keinginan = "menjadi ceo";
$rencana = "kerja di jepang dan memberangkatkan orang tua je mekkah";

// Skills
$html = 50;
$css = 5;
$php = 27;
$js = 13;
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata <?php echo $nama_lengkap; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #1e3c72, #2a5298);
    background-attachment: fixed;
    color:white;
    padding:20px;
}
.card{
    background:cyan;
    color:black;
    padding:20px;
    border-radius:15px;
    width:80%;
    margin:auto;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}
img{
    width:150px;
    border-radius:50%;
}
.skill{
    background:#ddd;
    border-radius:20px;
}
.skill div{
    background:#1e3c72;
    padding:5px;
    border-radius:20px;
    color:white;
}
table{
    width:100%;
    border-collapse:collapse;
}
table,th,td{
    border:1px solid black;
    padding:8px;
}
marquee{
    font-weight:bold;
    color:red;
}
a{
    text-decoration:none;
    color:white;
    background:#1e3c72;
    padding:8px 15px;
    border-radius:8px;
}
</style>
</head>

<body>

<div class="card">
<center>
<img src="ganteng kan.jpeg">
<h2><?php echo $nama_lengkap; ?></h2>
</center>

<p><i class="fa fa-user"></i> Nama Panggilan: <?php echo $nama_panggilan; ?></p>
<p><i class="fa fa-venus-mars"></i> Gender: <?php echo $gender; ?></p>
<p><i class="fa fa-map-marker-alt"></i> Tempat, Tanggal Lahir: 
<?php echo "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir"; ?></p>
<p><i class="fa fa-home"></i> Alamat: <?php echo $alamat; ?></p>
<p><i class="fa fa-flag"></i> Kewarganegaraan: <?php echo $kewarganegaraan; ?></p>
<p><i class="fa fa-phone"></i> No WA: <?php echo $no_wa; ?></p>
<p><i class="fa fa-envelope"></i> Email: <?php echo $email; ?></p>
<p><i class="fa fa-calendar"></i> Umur: <?php echo $umur; ?> tahun</p>

<hr>

<h3>🎯 Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?php echo $nama_panggilan; ?>, saat ini tahun <?php echo $tahun_sekarang; ?>, 
aku adalah seorang pelajar yang berumur <?php echo $umur; ?> tahun. 
10 tahun lagi di tahun <?php echo $tahun_10_lagi; ?>, di umur <?php echo $umur_10_lagi; ?> tahun 
aku berjuang untuk <?php echo $keinginan; ?>. 
Aku ingin mencapai kesuksesan dan rencana yang akan aku tempuh adalah <?php echo $rencana; ?>.
</p>

<hr>

<h3>💻 Skills</h3>
HTML
<div class="skill"><div style="width:<?php echo $html; ?>%"><?php echo $html; ?>%</div></div>
CSS
<div class="skill"><div style="width:<?php echo $css; ?>%"><?php echo $css; ?>%</div></div>
PHP
<div class="skill"><div style="width:<?php echo $php; ?>%"><?php echo $php; ?>%</div></div>
JavaScript
<div class="skill"><div style="width:<?php echo $js; ?>%"><?php echo $js; ?>%</div></div>

<hr>

<h3>🎮 Hobi</h3>
<ol>
<li>Belajar Coding</li>
<li>Main Game</li>
<li>Olahraga</li>
</ol>

<h3>🍜 Makanan Favorit</h3>
<ul type="square">
<li>Nasi Goreng</li>
<li>Mie Ayam</li>
<li>Bakso</li>
</ul>

<h3>🥤 Minuman Favorit</h3>
<ol type="A">
<li>Es Teh</li>
<li>Jus Jeruk</li>
<li>Atlas</li>
</ol>

<hr>

<h3>🎓 Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th>
<th>Nama Sekolah</th>
<th>Tahun Mulai</th>
<th>Tahun Lulus</th>
</tr>
<tr>
<td>SD</td>
<td>SDN 01 Sendangmulyo</td>
<td>2016</td>
<td>2021</td>
</tr>
<tr>
<td>SMP</td>
<td>SMPN 29 Semarang</td>
<td>2022</td>
<td>2025</td>
</tr>
<tr>
<td>SMK</td>
<td>SMKN 8 Semarang</td>
<td>2025</td>
<td>2028</td>
</tr>
</table>

<hr>

<marquee><?php echo $motto; ?></marquee>

<br><br>
<a href="jadwal.php">Lihat Jadwal Pelajaran</a>
<a href="piket.php">Lihat Jadwal Piket</a>

</div>
</body>
</html>