<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';
$PAGE_TITLE = 'Prestasi Mahasiswa — SIPRESMA-PTI';

$role = current_role();
$me_id = (int)($_SESSION['user_id'] ?? 0);
$is_admin = $role === 'admin';
$is_mhs   = $role === 'mahasiswa';

$q = trim($_GET['q'] ?? '');
$like = '%'.$q.'%';

// Publik & dosen hanya lihat approved. Mahasiswa lihat approved + miliknya sendiri (pending/rejected).
// Admin lihat approved untuk halaman publik ini (validasi terpisah di admin_validasi.php).
$where = "p.status='approved'";
if ($is_mhs) {
    // tambah punya sendiri dengan status apa pun
    $stm = $conn->prepare("SELECT m.id_mahasiswa FROM mahasiswa m JOIN users u ON (u.nim_nip=m.nim OR u.nama=m.nama) WHERE u.id=? LIMIT 1");
    $stm->bind_param('i',$me_id); $stm->execute();
    $my_mhs_id = (int)($stm->get_result()->fetch_assoc()['id_mahasiswa'] ?? 0);
    $where = "(p.status='approved' OR p.id_mahasiswa=".(int)$my_mhs_id.")";
}

if ($q !== '') {
    $st = $conn->prepare("SELECT p.*, m.nama AS mhs, m.nim FROM prestasi p
                          JOIN mahasiswa m ON m.id_mahasiswa=p.id_mahasiswa
                          WHERE $where AND (p.nama_kegiatan LIKE ? OR m.nama LIKE ?)
                          ORDER BY p.tahun DESC, p.id_prestasi DESC");
    $st->bind_param('ss',$like,$like);
    $st->execute();
    $res = $st->get_result();
} else {
    $res = $conn->query("SELECT p.*, m.nama AS mhs, m.nim FROM prestasi p
                         JOIN mahasiswa m ON m.id_mahasiswa=p.id_mahasiswa
                         WHERE $where
                         ORDER BY p.tahun DESC, p.id_prestasi DESC");
}
$list = [];
while($res && $r = $res->fetch_assoc()) $list[] = $r;

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<main class="dash-shell">
  <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

  <div class="dash-head">
    <div>
      <span class="eyebrow">/ Prestasi Mahasiswa</span>
      <h1>Galeri <em>Prestasi</em></h1>
      <p class="who">Kumpulan prestasi mahasiswa Pendidikan Teknologi Informasi yang telah <b>divalidasi admin</b>.</p>
    </div>
    <form class="dash-search" method="get" action="">
      <input type="text" name="q" placeholder="Cari kegiatan atau nama…" value="<?= e($q) ?>">
      <button type="submit">Cari </button>
    </form>
  </div>

  <?php if ($is_mhs || $is_admin): ?>
    <div style="margin:0 0 20px;display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn-mini solid" href="admin_prestasi.php?action=new">+ Tambah Prestasi</a>
      <?php if ($is_admin): ?>
        <a class="btn-mini" href="admin_validasi.php?tab=prestasi">Validasi Pending </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if (!$list): ?>
    <div class="panel"><p class="empty-row">Belum ada prestasi yang sesuai pencarian.</p></div>
  <?php else: ?>
    <section class="achv-grid">
      <?php foreach($list as $p): ?>
        <article class="achv-card" onclick="location.href='detail_prestasi.php?id=<?= (int)$p['id_prestasi'] ?>'" style="cursor:pointer">
          <div class="achv-photo">
            <?php $foto = $p['foto'] ?: 'assets/img/medal.jpg'; ?>
            <img src="<?= e($foto) ?>" alt="<?= e($p['nama_kegiatan']) ?>">
            <?php if ($p['status'] !== 'approved'): ?>
              <span class="achv-status <?= e($p['status']) ?>"><?= e(strtoupper($p['status'])) ?></span>
            <?php endif; ?>
          </div>
          <div class="achv-body">
            <div class="achv-meta">
              <span class="tag-lvl <?= $p['tingkat']==='Internasional'?'int':'' ?>"><?= e($p['tingkat']) ?></span>
              <span class="tag-cat"><?= e($p['tahun']) ?></span>
            </div>
            <h3><?= e($p['nama_kegiatan']) ?></h3>
            <p class="achv-mhs">oleh <b><?= e($p['mhs']) ?></b> - <?= e($p['nim']) ?></p>
            <?php if (!empty($p['deskripsi'])): ?>
              <p style="font-size:13px;color:rgba(11,11,11,.55);margin:4px 0 0;line-height:1.5">
                <?= e(mb_substr($p['deskripsi'], 0, 120)) ?><?= mb_strlen($p['deskripsi']??'') > 120 ? '…' : '' ?>
              </p>
            <?php endif; ?>
            <?php if (!empty($p['catatan_admin']) && $p['status']==='rejected'): ?>
              <p class="achv-note">Catatan admin: <?= e($p['catatan_admin']) ?></p>
            <?php endif; ?>
            <?php if ($is_admin || ($is_mhs && (int)$p['id_mahasiswa'] === ($my_mhs_id ?? 0))): ?>
              <div class="row-actions" style="margin-top:10px" onclick="event.stopPropagation()">
                <a class="btn-mini" href="admin_prestasi.php?action=edit&id=<?= (int)$p['id_prestasi'] ?>">Ubah</a>
                <a class="btn-mini danger" href="admin_prestasi.php?action=delete&id=<?= (int)$p['id_prestasi'] ?>" data-confirm="Hapus prestasi ini?">Hapus</a>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
