<?php
require_once __DIR__.'/config/db.php';
require_login();
$me = current_user();
$PAGE_TITLE = 'Dashboard — SIPRESMA-PTI';

$role     = $me['role'];
$is_admin = $role === 'admin';
$is_dosen = $role === 'dosen';
$is_mhs   = $role === 'mahasiswa';
$me_id    = (int)$me['id'];

$my_mhs_id = 0;
if ($is_mhs) {
    $stm = $conn->prepare("SELECT m.id_mahasiswa FROM mahasiswa m JOIN users u ON (u.nim_nip=m.nim OR u.nama=m.nama) WHERE u.id=? LIMIT 1");
    $stm->bind_param('i',$me_id); $stm->execute();
    $my_mhs_id = (int)($stm->get_result()->fetch_assoc()['id_mahasiswa'] ?? 0);
}

$stat_mhs = (int)($conn->query("SELECT COUNT(*) c FROM mahasiswa")->fetch_assoc()['c'] ?? 0);
$stat_pres= (int)($conn->query("SELECT COUNT(*) c FROM prestasi WHERE status='approved'")->fetch_assoc()['c'] ?? 0);
$stat_proy= (int)($conn->query("SELECT COUNT(*) c FROM proyek   WHERE status='approved'")->fetch_assoc()['c'] ?? 0);
$pending_pres = (int)($conn->query("SELECT COUNT(*) c FROM prestasi WHERE status='pending'")->fetch_assoc()['c'] ?? 0);
$pending_proy = (int)($conn->query("SELECT COUNT(*) c FROM proyek   WHERE status='pending'")->fetch_assoc()['c'] ?? 0);

$my_pres_total = $my_proy_total = $my_pending_pres = $my_pending_proy = 0;
$recent_pres = $recent_proy = [];
if ($is_mhs && $my_mhs_id) {
    $st = $conn->prepare("SELECT * FROM prestasi WHERE id_mahasiswa=? ORDER BY id_prestasi DESC LIMIT 5");
    $st->bind_param('i',$my_mhs_id); $st->execute();
    $r = $st->get_result(); while($row=$r->fetch_assoc()){ $recent_pres[]=$row; }

    $st = $conn->prepare("SELECT * FROM proyek WHERE id_mahasiswa=? ORDER BY id_proyek DESC LIMIT 5");
    $st->bind_param('i',$my_mhs_id); $st->execute();
    $r = $st->get_result(); while($row=$r->fetch_assoc()){ $recent_proy[]=$row; }

    $my_pres_total = (int)($conn->query("SELECT COUNT(*) c FROM prestasi WHERE id_mahasiswa=$my_mhs_id")->fetch_assoc()['c'] ?? 0);
    $my_proy_total = (int)($conn->query("SELECT COUNT(*) c FROM proyek   WHERE id_mahasiswa=$my_mhs_id")->fetch_assoc()['c'] ?? 0);
    $my_pending_pres = (int)($conn->query("SELECT COUNT(*) c FROM prestasi WHERE id_mahasiswa=$my_mhs_id AND status='pending'")->fetch_assoc()['c'] ?? 0);
    $my_pending_proy = (int)($conn->query("SELECT COUNT(*) c FROM proyek   WHERE id_mahasiswa=$my_mhs_id AND status='pending'")->fetch_assoc()['c'] ?? 0);
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<?php include __DIR__.'/partials/head.php'; ?>
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="page-dash">
<?php include __DIR__.'/partials/sidebar.php'; ?>

<main class="ds-main">
  <div class="ds-topbar">
    <div>
      <h1>Halo, <em><?= e($me['nama']) ?></em>.</h1>
      <p class="sub">
        <?php if ($is_admin): ?>
          Panel Admin — validasi submisi dan kelola data.
        <?php elseif ($is_dosen): ?>
          Panel Dosen — lihat galeri prestasi & proyek mahasiswa (read-only).
        <?php else: ?>
          Panel Mahasiswa — tambahkan dan kelola prestasi & proyek Anda.
        <?php endif; ?>
      </p>
    </div>
    <form class="ds-search" method="get" action="prestasi.php">
      <span>Cari</span>
      <input name="q" placeholder="Cari prestasi / mahasiswa…">
    </form>
  </div>

  <?php if ($flash): ?>
    <div class="ds-alert <?= $flash['type']==='ok'?'ok':'err' ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <!-- STATS -->
  <section class="ds-stats">
    <div class="ds-stat dark">
      <div class="lbl">Mahasiswa</div>
      <div class="num"><?= $stat_mhs ?></div>
      <div class="delta">Terdaftar di sistem</div>
    </div>
    <div class="ds-stat">
      <div class="lbl">Prestasi Tervalidasi</div>
      <div class="num"><?= $stat_pres ?></div>
      <div class="delta">+ siap akreditasi</div>
    </div>
    <div class="ds-stat">
      <div class="lbl">Proyek Tervalidasi</div>
      <div class="num"><?= $stat_proy ?></div>
      <div class="delta">+ repository karya</div>
    </div>
    <div class="ds-stat gold">
      <div class="lbl"><?= $is_admin ? 'Menunggu Validasi' : 'Tahun Aktif' ?></div>
      <div class="num"><?= $is_admin ? ($pending_pres + $pending_proy) : date('Y') ?></div>
      <div class="delta"><?= $is_admin ? 'Antrian admin' : 'Periode pelaporan' ?></div>
    </div>
  </section>

  <!-- TILES -->
  <section class="ds-card">
    <div class="ds-card-head">
      <h2>Akses Cepat</h2>
      <div class="actions">
        <?php if ($is_mhs || $is_admin): ?>
          <a class="ds-btn solid" href="admin_prestasi.php?action=new">+ Prestasi</a>
          <a class="ds-btn solid" href="admin_proyek.php?action=new">+ Proyek</a>
        <?php endif; ?>
        <?php if ($is_admin): ?>
          <a class="ds-btn warn" href="admin_validasi.php">Validasi (<?= ($pending_pres+$pending_proy) ?>)</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="ds-tiles">
      <a class="ds-tile" href="prestasi.php">
        <span class="meta"><?= $stat_pres ?> entri</span>
        <h3>Mahasiswa Berprestasi</h3>
        <p>Galeri prestasi mahasiswa PTI yang telah tervalidasi.</p>
        <span class="cta">Buka galeri </span>
      </a>
      <a class="ds-tile" href="proyek.php">
        <span class="meta"><?= $stat_proy ?> entri</span>
        <h3>Proyek Mahasiswa</h3>
        <p>Karya mahasiswa: web, mobile, IoT, data, multimedia.</p>
        <span class="cta">Buka galeri </span>
      </a>
      <?php if ($is_mhs): ?>
      <a class="ds-tile" href="riwayat_prestasi.php">
        <span class="meta"><?= $my_pres_total ?> entri</span>
        <h3>Riwayat Prestasi</h3>
        <p>Daftar prestasi yang Anda input. Kelola & pantau status.</p>
        <span class="cta">Lihat riwayat </span>
      </a>
      <a class="ds-tile" href="riwayat_proyek.php">
        <span class="meta"><?= $my_proy_total ?> entri</span>
        <h3>Riwayat Proyek</h3>
        <p>Daftar proyek yang Anda input. Kelola & pantau status.</p>
        <span class="cta">Lihat riwayat </span>
      </a>
      <?php endif; ?>
      <a class="ds-tile" href="profil.php">
        <span class="meta"><?= strtoupper($role) ?></span>
        <h3>Profil Saya</h3>
        <p>Data akun & informasi pribadi Anda di SIPRESMA-PTI.</p>
        <span class="cta">Buka profil </span>
      </a>
    </div>
  </section>

  <?php if ($is_mhs): ?>
  <!-- RECENT -->
  <section class="ds-grid-2">
    <div class="ds-card">
      <div class="ds-card-head">
        <h2>Prestasi Terbaru</h2>
        <a class="ds-btn" href="riwayat_prestasi.php">Lihat semua</a>
      </div>
      <table class="ds-table">
        <thead><tr><th>Kegiatan</th><th>Tingkat</th><th>Tahun</th><th>Status</th></tr></thead>
        <tbody>
          <?php if(!$recent_pres): ?>
            <tr><td colspan="4" class="ds-empty">Belum ada prestasi. Klik <b>+ Prestasi</b> untuk menambahkan.</td></tr>
          <?php else: foreach($recent_pres as $p): ?>
            <tr>
              <td><?= e($p['nama_kegiatan']) ?></td>
              <td><span class="ds-badge <?= $p['tingkat']==='Internasional'?'int':($p['tingkat']==='Nasional'?'nas':'reg') ?>"><?= e($p['tingkat']) ?></span></td>
              <td><?= e($p['tahun']) ?></td>
              <td><span class="ds-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <div class="ds-card">
      <div class="ds-card-head">
        <h2>Proyek Terbaru</h2>
        <a class="ds-btn" href="riwayat_proyek.php">Lihat semua</a>
      </div>
      <table class="ds-table">
        <thead><tr><th>Judul</th><th>Kategori</th><th>Tahun</th><th>Status</th></tr></thead>
        <tbody>
          <?php if(!$recent_proy): ?>
            <tr><td colspan="4" class="ds-empty">Belum ada proyek. Klik <b>+ Proyek</b> untuk menambahkan.</td></tr>
          <?php else: foreach($recent_proy as $pr): ?>
            <tr>
              <td><?= e($pr['judul']) ?></td>
              <td><span class="ds-badge cat"><?= e($pr['kategori']) ?></span></td>
              <td><?= e($pr['tahun']) ?></td>
              <td><span class="ds-badge <?= e($pr['status']) ?>"><?= e($pr['status']) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>
</main>
<script src="assets/js/main.js"></script>
</body></html>
