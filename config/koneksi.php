<?php
 $host = 'localhost';
 $user = 'root';
 $pass = '';
 $db   = 'bus_station';

 $koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

function tableExists($koneksi, $table) {
    $result = mysqli_query($koneksi, "SHOW TABLES LIKE '$table'");
    return mysqli_num_rows($result) > 0;
}

function columnExists($koneksi, $table, $column) {
    $result = mysqli_query($koneksi, "SHOW COLUMNS FROM $table LIKE '$column'");
    return mysqli_num_rows($result) > 0;
}

// Auto-fix status_pembayaran jika belum ada
if (tableExists($koneksi, 'pembayaran')) {
    if (!columnExists($koneksi, 'pembayaran', 'status_pembayaran') && columnExists($koneksi, 'pembayaran', 'status')) {
        mysqli_query($koneksi, "ALTER TABLE pembayaran CHANGE COLUMN status status_pembayaran ENUM('Menunggu Verifikasi', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu Verifikasi'");
    }
}