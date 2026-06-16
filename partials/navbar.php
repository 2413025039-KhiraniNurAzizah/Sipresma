<?php
// Reusable navbar — header publik hanya: Home, Tentang, Bantuan
if (session_status() === PHP_SESSION_NONE) session_start();
$nav_logged = !empty($_SESSION['user_id']);
$nav_user   = $_SESSION['user_nama'] ?? null;
$nav_role   = $_SESSION['user_role'] ?? null;
$__self = basename($_SERVER['PHP_SELF']);
function nav_active($f){ global $__self; return $__self===$f ? ' active' : ''; }
?>
<nav class="site-nav">
  <a class="nav-brand" href="index.php">
    <img class="brand-logo" src="assets/img/logo-pti.png?v=6" alt="Logo PTI Unila">
    <span class="brand-text">SIPRESMA PTI</span>
  </a>
  <ul class="nav-links">
    <li><a class="nav-link<?= nav_active('index.php') ?>" href="index.php">Home</a></li>
    <li><a class="nav-link<?= nav_active('about.php') ?>" href="about.php">Tentang</a></li>
    <li><a class="nav-link<?= nav_active('bantuan.php') ?>" href="bantuan.php">Bantuan</a></li>
  </ul>
  <div class="nav-cta">
    <?php if ($nav_logged): ?>
      <a class="nav-btn ghost" href="dashboard.php"><?= htmlspecialchars($nav_user) ?> - <?= htmlspecialchars($nav_role) ?></a>
      <a class="nav-btn solid" href="logout.php">Keluar</a>
    <?php else: ?>
      <a class="nav-btn ghost<?= nav_active('login.php') ?>" href="login.php">Login</a>
      <a class="nav-btn solid<?= nav_active('register.php') ?>" href="register.php">Daftar</a>
    <?php endif; ?>
  </div>
  <button class="nav-burger" aria-label="Menu">Menu</button>
</nav>
