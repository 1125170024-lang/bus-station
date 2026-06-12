<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . $base_url . 'login.php');
    exit();
}