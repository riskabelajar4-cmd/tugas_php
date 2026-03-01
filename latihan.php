<?php

$namaLengkap = "Rina Mahardika";
$alamatRumah = "Jl. Kenanga No. 21";
$umur = 21;
$tinggiBadan = 165;
$beratBadan = 55;

echo "<b>BIODATA</b><br>";
echo "Nama Lengkap : $namaLengkap <br>";
echo "Alamat       : $alamatRumah <br>";
echo "Usia         : $umur tahun <br>";
echo "Tinggi       : $tinggiBadan cm <br>";
echo "Berat        : $beratBadan kg <br><br>";


$hobiSaya = ["Menyanyi", "Traveling", "Membaca Novel"];
$makananFavorit = ["Mie Ayam", "Rendang", "Soto"];

echo "<b>Daftar Hobi:</b><br>";
foreach ($hobiSaya as $key => $value) {
    echo ($key+1) . ". $value <br>";
}

echo "<br><b>Makanan Favorit:</b><br>";
foreach ($makananFavorit as $key => $value) {
    echo ($key+1) . ". $value <br>";
}

echo "<br>";


/// ========================
// ARRAY MULTIDIMENSI
// ========================

$dataMahasiswa = [
    [
        "nim" => "23001",
        "nama" => "Rina Mahardika",
        "prodi" => "Teknik Informatika",
        "angkatan" => 2023,
        "status" => 1
    ],
    [
        "nim" => "23002",
        "nama" => "Dimas Pratama",
        "prodi" => "Sistem Informasi",
        "angkatan" => 2022,
        "status" => 0
    ],
    [
        "nim" => "23003",
        "nama" => "Lia Oktaviani",
        "prodi" => "Teknik Komputer",
        "angkatan" => 2024,
        "status" => 2
    ]
];

echo "<hr>";
echo "<b>DATA MAHASISWA</b><br><br>";

foreach ($dataMahasiswa as $mhs) {

    echo "NIM       : " . $mhs["nim"] . "<br>";
    echo "Nama      : " . $mhs["nama"] . "<br>";
    echo "Program   : " . $mhs["prodi"] . "<br>";
    echo "Angkatan  : " . $mhs["angkatan"] . "<br>";

    if ($mhs["status"] == 1) {
        echo "Keterangan: Mahasiswa Aktif<br>";
    } else {
        echo "Keterangan: Mahasiswa Tidak Aktif<br>";
    }

    echo "<br>";
}

?>