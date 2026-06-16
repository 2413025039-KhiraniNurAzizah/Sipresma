<?php
// SIPRESMA-PTI - Koneksi Database (XAMPP / phpMyAdmin)
// Pastikan database "sipresma_pti" sudah di-import dari /database/sipresma_pti.sql

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sipresma_pti";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Database connection failed: ' . htmlspecialchars($conn->connect_error)
      . '<br><br>Pastikan: 1) MySQL XAMPP aktif, 2) database <b>sipresma_pti</b> sudah di-import dari <code>database/sipresma_pti.sql</code>.');
}
$conn->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function is_logged_in(){ return !empty($_SESSION['user_id']); }
function current_user(){
    return [
      'id'    => $_SESSION['user_id']   ?? null,
      'nama'  => $_SESSION['user_nama'] ?? null,
      'email' => $_SESSION['user_email']?? null,
      'role'  => $_SESSION['user_role'] ?? null,
    ];
}
function require_login(){
    if (!is_logged_in()){
        header('Location: login.php'); exit;
    }
}
