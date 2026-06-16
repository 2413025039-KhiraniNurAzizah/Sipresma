<?php
// Helper otorisasi — kompatibel dengan session key yang dipakai login.php (user_role)
if (session_status() === PHP_SESSION_NONE) session_start();

function current_role(){
    return $_SESSION['user_role'] ?? $_SESSION['role'] ?? null;
}

function require_admin() {
    if (empty($_SESSION['user_id']) || current_role() !== 'admin') {
        header("Location: login.php");
        exit;
    }
}

// Boleh menambah/ubah data: admin (semua data) & mahasiswa (data milik sendiri)
function require_can_contribute() {
    if (empty($_SESSION['user_id'])) { header("Location: login.php"); exit; }
    $role = current_role();
    if (!in_array($role, ['admin','mahasiswa'], true)) {
        $_SESSION['flash'] = ['type'=>'err','msg'=>'Hanya admin atau mahasiswa yang dapat menambah data.'];
        header("Location: dashboard.php"); exit;
    }
}
