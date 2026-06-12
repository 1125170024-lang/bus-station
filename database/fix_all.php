<?php
require_once '../config/koneksi.php';

echo "<!DOCTYPE html><html><head><title>Fix Database</title></head><body style='font-family:sans-serif;padding:20px;background:#f5f5f5;'>";
echo "<h2>🔧 Auto-Fix Database Schema</h2><hr>";

 $errors = [];
 $fixes = [];

// ============================================
// 1. FIX PEMBAYARAN TABLE
// ============================================

// Cek tabel pembayaran
if (!tableExists($koneksi, 'pembayaran')) {
    $errors[] = "Tabel pembayaran tidak ada! Jalankan SQL manual.";
} else {
    echo "<h3>📋 Tabel: pembayaran</h3>";
    
    // Cek kolom-kolom
    $has_status_pembayaran = columnExists($koneksi, 'pembayaran', 'status_pembayaran');
    $has_status = columnExists($koneksi, 'pembayaran', 'status');
    
    // Hapus kolom status lama jika ada
    if ($has_status && !$has_status_pembayaran) {
        echo "Renaming 'status' → 'status_pembayaran'... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran CHANGE COLUMN status status_pembayaran ENUM('Menunggu Verifikasi', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu Verifikasi'");
        echo "✅ OK<br>";
        $fixes[] = "Renamed status → status_pembayaran";
    }
    
    // Tambah kolom jika belum ada
    if (!columnExists($koneksi, 'pembayaran', 'status_pembayaran')) {
        echo "Adding status_pembayaran... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran ADD COLUMN status_pembayaran ENUM('Menunggu Verifikasi', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu Verifikasi' AFTER metode");
        echo "✅ OK<br>";
        $fixes[] = "Added status_pembayaran";
    }
    
    if (!columnExists($koneksi, 'pembayaran', 'nama_rekening')) {
        echo "Adding nama_rekening... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran ADD COLUMN nama_rekening VARCHAR(100) AFTER status_pembayaran");
        echo "✅ OK<br>";
        $fixes[] = "Added nama_rekening";
    }
    
    if (!columnExists($koneksi, 'pembayaran', 'catatan')) {
        echo "Adding catatan... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran ADD COLUMN catatan TEXT AFTER nama_rekening");
        echo "✅ OK<br>";
        $fixes[] = "Added catatan";
    }
    
    if (!columnExists($koneksi, 'pembayaran', 'bukti_pembayaran')) {
        echo "Adding bukti_pembayaran... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran ADD COLUMN bukti_pembayaran VARCHAR(255) AFTER catatan");
        echo "✅ OK<br>";
        $fixes[] = "Added bukti_pembayaran";
    }
    
    // Hapus kolom status lama jika masih ada (paksa)
    if (columnExists($koneksi, 'pembayaran', 'status')) {
        echo "Removing old 'status' column... ";
        mysqli_query($koneksi, "ALTER TABLE pembayaran DROP COLUMN status");
        echo "✅ OK<br>";
        $fixes[] = "Dropped old status column";
    }
}

// ============================================
// 2. SHOW CURRENT STRUCTURE
// ============================================

echo "<hr><h3>📊 Current Structure</h3>";

 $result = mysqli_query($koneksi, "SHOW COLUMNS FROM pembayaran");
echo "<table border='1' style='border-collapse:collapse;background:white;'><tr><th>Field</th><th>Type</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td style='padding:8px;'>{$row['Field']}</td><td style='padding:8px;'>{$row['Type']}</td></tr>";
}
echo "</table>";

// ============================================
// 3. SUMMARY
// ============================================

echo "<hr>";
if (!empty($errors)) {
    echo "<h3 style='color:red;'>❌ Errors:</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul>";
}

if (!empty($fixes)) {
    echo "<h3 style='color:green;'>✅ Fixes Applied:</h3><ul>";
    foreach ($fixes as $f) echo "<li>$f</li>";
    echo "</ul>";
} else {
    echo "<h3 style='color:green;'>✅ Database already correct!</h3>";
}

echo "<hr>";
echo "<a href='../index.php' style='padding:10px 20px;background:#BA0000;color:white;text-decoration:none;border-radius:5px;'>← Kembali ke Website</a>";
echo "</body></html>";

// Helper functions
function tableExists($conn, $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    return mysqli_num_rows($result) > 0;
}

function columnExists($conn, $table, $column) {
    $result = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE '$column'");
    return mysqli_num_rows($result) > 0;
}