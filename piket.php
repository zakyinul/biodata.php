<!DOCTYPE html>
<html>
<head>
<title>Jadwal Piket Kelas</title>
<style>
body{
    font-family: Arial;
}
table{
    width:80%;
    border-collapse:collapse;
    margin:auto;
}
table,th,td{
    border:1px solid black;
    padding:8px;
    text-align:center;
}
th{
    background:#4e73df;
    color:white;
}
.highlight{
    background:yellow;
    font-weight:bold;
}
a{
    background:green;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>
<body>

<h2 style="text-align:center;">Jadwal Piket Kelas X PPLG 2</h2>

<?php
$nama_siswa = [
"Ibnu Zaky","raka","dzaky","ravid","vino","Eka","rayhan","yusuf",
"aqila","tika","cindy","tegar","nail","aziz","rasya","suqi",
"rora","anin","naila","teru","sila","maharani","aida","pasya",
"gendhis","denia","nata","habibi","claudya","shifa","bilqis","tania",
"alya","keisya","shafa","wahyu"
];

$hari = ["Senin","Selasa","Rabu","Kamis","Jumat"];

$jumlah_per_hari = [8,7,7,7,7];
$index = 0;

for($h=0; $h<count($hari); $h++)
    {
    echo "<h3 style='margin-left:10%;'>".$hari[$h]."</h3>";
    echo "<table>";
    echo "<tr><th>No</th><th>Nama Siswa</th></tr>";
    
    for($i=1; $i<=$jumlah_per_hari[$h]; $i++){
        $nama = $nama_siswa[$index];
        $class = ($nama == "Ibnu Zaky") ? "highlight" : "";
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td class='$class'>$nama</td>";
        echo "</tr>";
        $index++;
    }
    
    echo "</table><br>";
}
?>

<center>
<a href="index.php">Kembali ke Biodata</a>
</center>

</body>
</html>