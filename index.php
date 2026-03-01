<?php
include 'fungsi.php';

echo "<h3>Hitung Gaji</h3>";
$hasil = hitungGaji(5000000, 1000000);
echo "Total Gaji: Rp $hasil <br><br>";

echo "<h3>Status Mahasiswa</h3>";
echo cekStatusMahasiswa(1) . "<br>";
echo cekStatusMahasiswa(0) . "<br><br>";

$statusData = [1, 0, 1];

foreach ($statusData as $status) {
    echo cekStatusMahasiswa($status) . "<br>";
}
?>