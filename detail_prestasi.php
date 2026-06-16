<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$PAGE_TITLE = 'Detail Prestasi — SIPRESMA-PTI';

$st = $conn->prepare("SELECT p.*, m.nama AS mhs, m.nim FROM prestasi p
                      JOIN mahasiswa m ON m.id_mahasiswa=p.id_mahasiswa
                      WHERE p.id_prestasi=?");
$st->bind_param('i', $id);
$st->execute();
$p = $st->get_result()->fetch_assoc();

if (!$p) {
    $_SESSION['flash'] = ['type'=>'err','msg'=>'Prestasi tidak ditemukan.'];
    header('Location: prestasi.php'); exit;
}

$role     = current_role();
$me_id    = (int)($_SESSION['user_id'] ?? 0);
$is_admin = $role === 'admin';
$is_mhs   = $role === 'mahasiswa';

$my_mhs_id = 0;
if ($is_mhs) {
    $stm = $conn->prepare("SELECT m.id_mahasiswa FROM mahasiswa m JOIN users u ON (u.nim_nip=m.nim OR u.nama=m.nama) WHERE u.id=? LIMIT 1");
    $stm->bind_param('i',$me_id); $stm->execute();
    $my_mhs_id = (int)($stm->get_result()->fetch_assoc()['id_mahasiswa'] ?? 0);
}

$can_edit = $is_admin || ($is_mhs && (int)$p['id_mahasiswa'] === $my_mhs_id);

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<main class="dash-shell">
  <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

  <div class="dash-head" style="max-width:900px">
    <div>
      <span class="eyebrow">/ Prestasi Mahasiswa - Detail</span>
      <h1><em><?= e($p['nama_kegiatan']) ?></em></h1>
      <p class="who">Informasi lengkap pencapaian mahasiswa.</p>
    </div>
    <a href="prestasi.php" class="btn-mini">← Galeri</a>
  </div>

  <div class="panel" style="max-width:900px;margin:0 auto;padding:0;overflow:hidden">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0">
      <div style="background:#0b0b0b;min-height:360px;display:flex;align-items:center;justify-content:center">
        <img src="<?= e($p['foto'] ?: 'assets/img/medal.jpg') ?>" alt="<?= e($p['nama_kegiatan']) ?>"
             style="width:100%;height:100%;object-fit:cover;display:block">
      </div>
      <div style="padding:32px;display:flex;flex-direction:column;gap:16px">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          <span class="tag-lvl <?= $p['tingkat']==='Internasional'?'int':'' ?>"><?= e($p['tingkat']) ?></span>
          <span class="tag-cat"><?= e($p['tahun']) ?></span>
          <?php if ($p['status'] !== 'approved'): ?>
            <span class="achv-status <?= e($p['status']) ?>" style="position:static"><?= strtoupper(e($p['status'])) ?></span>
          <?php endif; ?>
        </div>

        <div>
          <h3 style="font-family:var(--serif,Georgia,serif);font-size:24px;margin:0 0 4px;letter-spacing:-.01em"><?= e($p['nama_kegiatan']) ?></h3>
          <p style="font-size:14px;color:rgba(11,11,11,.6);margin:0">
            oleh <b><?= e($p['mhs']) ?></b> - <?= e($p['nim']) ?>
          </p>
        </div>

        <?php if (!empty($p['deskripsi'])): ?>
          <div>
            <div style="font-size:12px;letter-spacing:.16em;font-weight:700;text-transform:uppercase;color:rgba(11,11,11,.4);margin-bottom:6px">Deskripsi</div>
            <p style="font-size:15px;line-height:1.65;color:rgba(11,11,11,.75);margin:0"><?= nl2br(e($p['deskripsi'])) ?></p>
          </div>
        <?php endif; ?>

        <?php if (!empty($p['catatan_admin'])): ?>
          <div style="background:#fef2f2;border-radius:10px;padding:14px 16px;border:1px solid rgba(185,28,28,.18)">
            <div style="font-size:11px;letter-spacing:.16em;font-weight:700;text-transform:uppercase;color:#991b1b;margin-bottom:4px">Catatan Admin</div>
            <p style="margin:0;font-size:14px;color:#b91c1c"><?= e($p['catatan_admin']) ?></p>
          </div>
        <?php endif; ?>

        <div style="font-size:12px;color:rgba(11,11,11,.4);margin-top:auto;padding-top:8px">
          Dikirim: <?= e($p['created_at']) ?>
        </div>

        <?php if ($can_edit): ?>
          <div style="display:flex;gap:8px;margin-top:4px">
            <a class="btn-mini" href="admin_prestasi.php?action=edit&id=<?= (int)$p['id_prestasi'] ?>">Ubah</a>
            <a class="btn-mini danger" href="admin_prestasi.php?action=delete&id=<?= (int)$p['id_prestasi'] ?>" data-confirm="Hapus prestasi ini?">Hapus</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
