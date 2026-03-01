<?php

$nama = "Riskada";
$umur = 20;

echo "Nama: $nama <br>";
echo "Umur: $umur <br><br>";

$hobi = ["Membaca", "Menulis", "Coding"];

echo "Hobi: <br>";
foreach ($hobi as $h) {
    echo "- $h <br>";
}

echo "<br>";

$mahasiswa = [
    ["nama" => "Dinda", "nim" => "001", "status" => 1],
    ["nama" => "Rara", "nim" => "002", "status" => 0],
    ["nama" => "Lily", "nim" => "003", "status" => 1]
];

foreach ($mahasiswa as $mhs) {
    echo "Nama: " . $mhs["nama"] . "<br>";
    echo "NIM: " . $mhs["nim"] . "<br>";

    if ($mhs["status"] == 1) {
        echo "Status: AKTIF<br><br>";
    } else {
        echo "Status: CUTI/DO<br><br>";
    }
}

?>