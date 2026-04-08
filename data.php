<?php
session_start();

// 1. DATA USER (Hasil Registrasi akan masuk sini)
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = ["admin" => password_hash("123", PASSWORD_DEFAULT)];
}

// 2. DATA AKADEMIK (Data asli dari UTS kamu)
if (!isset($_SESSION['data_mhs'])) {
    $_SESSION['data_mhs'] = [
        "E3221101" => "MUHAMMAD FIKRI IHSANUL AHSAN",
        "E3221102" => "MOCH. PUTRA VIBAH ALI FIRDAUSI",
        "E3221103" => "AHMAD FAUZEN ALFAROSI"
    ];
}

if (!isset($_SESSION['data_dosen'])) {
    $_SESSION['data_dosen'] = [
        "D001" => "KOIRUL ANAM, S.Kom., M.T.",
        "D002" => "IWAN SYARIF, S.T., M.Kom.",
        "D003" => "DESSY PUTRI ANDINI, S.E., M.M.",
        "D004" => "PRISILIA ANGEL TANTRI, S.E., M.M."
    ];
}

if (!isset($_SESSION['data_mk'])) {
    $_SESSION['data_mk'] = [
        "BSD210801" => ["nama" => "AGAMA", "sks" => 2, "dosen" => "D001"],
        "BSD210802" => ["nama" => "PANCASILA", "sks" => 2, "dosen" => "D001"],
        "BSD210803" => ["nama" => "BASIC ENGLISH", "sks" => 2, "dosen" => "D004"],
        "BSD210805" => ["nama" => "ALGORITMA DAN PEMROGRAMAN DASAR", "sks" => 2, "dosen" => "D002"],
        "BSD210809" => ["nama" => "PEMROGRAMAN BASIS DATA", "sks" => 4, "dosen" => "D002"]
    ];
}

if (!isset($_SESSION['data_nilai'])) { $_SESSION['data_nilai'] = []; }
?>