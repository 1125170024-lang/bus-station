<?php
require_once 'config/koneksi.php';

 $user_id = $_SESSION['user_id'] ?? 0;

echo "<h3>Debug User ID: $user_id</h3>";

// 1. Cek pemesanan
echo "<h4>Pemesanan:</h4>";
 $pes = mysqli_query($koneksi, "SELECT * FROM pemesanan WHERE user_id = $user_id");
echo "<table border='1'><tr><th>id</th><th>kode</th><th>total</th></tr>";
while ($row = mysqli_fetch_assoc($pes)) {
    echo "<tr><td>{$row['id']}</td><td>{$row['kode_booking']}</td><td>{$row['total_harga']}</td></tr>";
}
echo "</table>";

// 2. Cek pembayaran
echo "<h4>Pembayaran:</h4>";
 $bayar = mysqli_query($koneksi, "SELECT pb.*, p.kode_booking FROM pembayaran pb JOIN pemesanan p ON pb.pemesanan_id = p.id WHERE p.user_id = $user_id");
echo "<table border='1'><tr><th>id</th><th>pemesanan_id</th><th>kode</th><th>status_pembayaran</th></tr>";
while ($row = mysqli_fetch_assoc($bayar)) {
    echo "<tr><td>{$row['id']}</td><td>{$row['pemesanan_id']}</td><td>{$row['kode_booking']}</td><td>{$row['status_pembayaran']}</td></tr>";
}
echo "</table>";

// 3. Cek tiket
echo "<h4>Tiket:</h4>";
 $tik = mysqli_query($koneksi, "SELECT t.*, p.kode_booking FROM tiket t JOIN pemesanan p ON t.pemesanan_id = p.id WHERE p.user_id = $user_id");
echo "<table border='1'><tr><th>id</th><th>pemesanan_id</th><th>kode</th><th>status_tiket</th></tr>";
while ($row = mysqli_fetch_assoc($tik)) {
    echo "<tr><td>{$row['id']}</td><td>{$row['pemesanan_id']}</td><td>{$row['kode_booking']}</td><td>{$row['status_tiket']}</td></tr>";
}
echo "</table>";