<?php

function hitungGaji($gaji_pokok, $bonus) {
    return $gaji_pokok + $bonus;
}

function cekStatusMahasiswa($status_aktif) {
    if ($status_aktif == 1) {
        return "AKTIF";
    } else {
        return "CUTI";
    }
}

?>