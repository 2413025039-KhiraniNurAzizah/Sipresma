<?php
// Sidebar dashboard SIPRESMA-PTI
if (session_status() === PHP_SESSION_NONE) session_start();
$__s_self = basename($_SERVER['PHP_SELF']);
function s_active($files){
    global $__s_self;
    foreach((array)$files as $f) if ($__s_self===$f) return ' active';
    return '';
}
$s_user = $_SESSION['user_nama'] ?? 'User';
$s_role = $_SESSION['user_role'] ?? 'mahasiswa';
?>

<aside class="ds-sidebar" id="dsSidebar">
  <div class="ds-brand">
    <img class="brand-logo" src="assets/img/logo-pti.png?v=6" alt="Logo PTI Unila">
    <div>
      <strong>SIPRESMA PTI</strong>
      <small>Dashboard <?= htmlspecialchars(ucfirst($s_role)) ?></small>
    </div>
  </div>

  <div class="ds-user">
    <div class="ds-avatar"><?= strtoupper(substr($s_user,0,1)) ?></div>
    <div>
      <strong><?= htmlspecialchars($s_user) ?></strong>
      <small><?= htmlspecialchars(strtoupper($s_role)) ?></small>
    </div>
  </div>

  <div class="ds-menu-label">MENU</div>
  <nav class="ds-menu">
    <a class="ds-link<?= s_active('dashboard.php') ?>" href="dashboard.php">
      Dashboard
    </a>
    <a class="ds-link<?= s_active('prestasi.php') ?>" href="prestasi.php">
      Mahasiswa Berprestasi
    </a>
    <a class="ds-link<?= s_active('proyek.php') ?>" href="proyek.php">
      Proyek Mahasiswa
    </a>
    <a class="ds-link<?= s_active(['riwayat_prestasi.php','admin_prestasi.php']) ?>" href="riwayat_prestasi.php">
      Riwayat Prestasi
    </a>
    <a class="ds-link<?= s_active(['riwayat_proyek.php','admin_proyek.php']) ?>" href="riwayat_proyek.php">
      Riwayat Proyek
    </a>
    <a class="ds-link<?= s_active('profil.php') ?>" href="profil.php">
      Profil
    </a>
  </nav>

  <div class="ds-menu-label">LAINNYA</div>
  <nav class="ds-menu">
    <a class="ds-link<?= s_active('index.php') ?>" href="index.php">
      Home
    </a>
    <a class="ds-link<?= s_active('about.php') ?>" href="about.php">
      Tentang
    </a>
    <a class="ds-link<?= s_active('bantuan.php') ?>" href="bantuan.php">
      Bantuan
    </a>
    <a class="ds-link danger" href="logout.php">
      Log Out
    </a>
  </nav>
</aside>

<button class="ds-burger" id="dsBurger" aria-label="Toggle sidebar">Menu</button>
<script>
(function(){
  var b=document.getElementById('dsBurger'), s=document.getElementById('dsSidebar');
  if(b&&s) b.addEventListener('click',function(){ s.classList.toggle('open'); });
})();
</script>
