<!DOCTYPE html>
<html>
<head>
<title>Jadwal Pelajaran</title>
<style>
table{width:100%;border-collapse:collapse}
table,th,td{border:1px solid black;padding:8px;text-align:center}
a{padding:8px 15px;background:blue;color:white;text-decoration:none;border-radius:8px}
</style>
</head>
<body>

<h2>Jadwal Pelajaran Senin - Jumat</h2>

<table>
<tr>
<th>Jam</th>
<th>Senin</th>
<th>Selasa</th>
<th>Rabu</th>
<th>Kamis</th>
<th>Jumat</th>
</tr>

<?php
$mapel = ["MTK","B. Indo","B. Inggris","IPAS","PGD","G","PAI","PJOK","PPS","Sejarah"];
for($i=1;$i<=10;$i++){
    echo "<tr>";
    echo "<td>$i</td>";
    for($j=0;$j<5;$j++){
        echo "<td>".$mapel[array_rand($mapel)]."</td>";
    }
    echo "</tr>";
}
?>
</table>

<br>
<a href="index.php">Kembali ke Biodata</a>

</body>
</html>