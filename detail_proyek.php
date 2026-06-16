<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';

$role     = current_role();
$me_id    = (int)($_SESSION['user_id'] ?? 0);
$is_admin = $role === 'admin';
$is_mhs   = $role === 'mahasiswa';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: proyek.php'); exit; }

// id_mahasiswa milik user mahasiswa yang login (agar boleh lihat miliknya walau belum approved)
$my_mhs_id = 0;
if ($is_mhs) {
    $stm = $conn->prepare("SELECT m.id_mahasiswa FROM mahasiswa m
                           JOIN users u ON (u.nim_nip=m.nim OR u.nama=m.nama)
                           WHERE u.id=? LIMIT 1");
    $stm->bind_param('i',$me_id); $stm->execute();
    $my_mhs_id = (int)($stm->get_result()->fetch_assoc()['id_mahasiswa'] ?? 0);
}

// Ambil detail proyek + data mahasiswa
$st = $conn->prepare("SELECT pr.*, m.nama AS mhs, m.nim, m.angkatan, m.prodi, m.foto AS mhs_foto
                      FROM proyek pr
                      JOIN mahasiswa m ON m.id_mahasiswa = pr.id_mahasiswa
                      WHERE pr.id_proyek = ? LIMIT 1");
$st->bind_param('i', $id);
$st->execute();
$pr = $st->get_result()->fetch_assoc();

if (!$pr) {
    $_SESSION['flash'] = ['type'=>'err','msg'=>'Proyek tidak ditemukan.'];
    header('Location: proyek.php'); exit;
}

// Hak akses: approved boleh dilihat semua, selain itu hanya pemilik & admin
$can_view = ($pr['status'] === 'approved')
         || $is_admin
         || ($is_mhs && (int)$pr['id_mahasiswa'] === $my_mhs_id);

if (!$can_view) {
    $_SESSION['flash'] = ['type'=>'err','msg'=>'Anda tidak memiliki akses ke proyek ini.'];
    header('Location: proyek.php'); exit;
}

$can_edit = $is_admin || ($is_mhs && (int)$pr['id_mahasiswa'] === $my_mhs_id);

$PAGE_TITLE = 'Detail Proyek — '.$pr['judul'].' — SIPRESMA-PTI';

$is_video = function($p){
    $e = strtolower(pathinfo($p, PATHINFO_EXTENSION));
    return in_array($e, ['mp4','webm','mov','ogg'], true);
};

// Proyek lain dari mahasiswa yang sama (maks 4)
$rel = [];
$stR = $conn->prepare("SELECT id_proyek, judul, file_proyek, kategori, tahun
                       FROM proyek
                       WHERE id_mahasiswa = ? AND id_proyek <> ? AND status='approved'
                       ORDER BY tahun DESC, id_proyek DESC LIMIT 4");
$stR->bind_param('ii', $pr['id_mahasiswa'], $id);
$stR->execute();
$rrs = $stR->get_result();
while ($rrs && $row = $rrs->fetch_assoc()) $rel[] = $row;

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<main class="dash-shell">
  <?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <div class="dash-head">
    <div>
      <span class="eyebrow">/ Repository Proyek / Detail</span>
      <h1>Detail <em>Proyek</em></h1>
      <p class="who">Informasi lengkap proyek mahasiswa Pendidikan Teknologi Informasi.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn-mini" href="proyek.php">← Kembali</a>
      <?php if ($can_edit): ?>
        <a class="btn-mini solid" href="admin_proyek.php?action=edit&id=<?= (int)$pr['id_proyek'] ?>">Ubah</a>
        <a class="btn-mini danger" href="admin_proyek.php?action=delete&id=<?= (int)$pr['id_proyek'] ?>" data-confirm="Hapus proyek ini?">Hapus</a>
      <?php endif; ?>
    </div>
  </div>

  <section class="view-list" style="grid-template-columns:1fr">
    <article class="view-card" style="padding:24px">
      <?php if (!empty($pr['file_proyek'])): ?>
        <div class="vc-media" style="margin-bottom:18px">
          <?php if ($is_video($pr['file_proyek'])): ?>
            <video src="<?= e($pr['file_proyek']) ?>" controls preload="metadata" style="width:100%"></video>
          <?php else: ?>
            <img src="<?= e($pr['file_proyek']) ?>" alt="<?= e($pr['judul']) ?>"
                 style="width:100%;height:auto;border-radius:12px;display:block">
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="vc-meta" style="margin-bottom:10px">
        <span class="tag-cat"><?= e($pr['kategori']) ?></span>
        <span class="tag-lvl"><?= e($pr['tahun']) ?></span>
        <?php if ($pr['status'] !== 'approved'): ?>
          <span class="achv-status <?= e($pr['status']) ?>" style="position:static">
            <?= strtoupper(e($pr['status'])) ?>
          </span>
        <?php endif; ?>
      </div>

      <h2 style="margin:0 0 6px;font-size:26px;line-height:1.25"><?= e($pr['judul']) ?></h2>
      <span class="vc-mhs">
        oleh <b><?= e(!empty($pr['anggota']) ? $pr['anggota'] : $pr['mhs']) ?></b>
        <?php if (!empty($pr['nim'])): ?> — <?= e($pr['nim']) ?><?php endif; ?>
        <?php if (!empty($pr['prodi'])): ?> · <?= e($pr['prodi']) ?><?php endif; ?>
        <?php if (!empty($pr['angkatan'])): ?> · Angkatan <?= e($pr['angkatan']) ?><?php endif; ?>
      </span>

      <div class="panel" style="margin-top:18px">
        <h4 style="margin:0 0 8px">Deskripsi</h4>
        <?php if (!empty($pr['deskripsi'])): ?>
          <p style="margin:0;color:rgba(11,11,11,.78);line-height:1.65;white-space:pre-line">
            <?= e($pr['deskripsi']) ?>
          </p>
        <?php else: ?>
          <p class="empty-row" style="margin:0">Tidak ada deskripsi.</p>
        <?php endif; ?>
      </div>

      <div class="panel" style="margin-top:14px">
        <h4 style="margin:0 0 10px">Informasi Proyek</h4>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px">
          <div><span class="eyebrow">Kategori</span><div><b><?= e($pr['kategori']) ?></b></div></div>
          <div><span class="eyebrow">Tahun</span><div><b><?= e($pr['tahun']) ?></b></div></div>
          <div><span class="eyebrow">Status</span><div><b><?= strtoupper(e($pr['status'])) ?></b></div></div>
          <?php if (!empty($pr['created_at'])): ?>
            <div><span class="eyebrow">Diunggah</span><div><b><?= e(date('d M Y', strtotime($pr['created_at']))) ?></b></div></div>
          <?php endif; ?>
          <?php if (!empty($pr['file_proyek'])): ?>
            <div>
              <span class="eyebrow">Berkas</span>
              <div><a href="<?= e($pr['file_proyek']) ?>" target="_blank" rel="noopener">Buka berkas ↗</a></div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($pr['catatan_admin']) && $pr['status'] === 'rejected'): ?>
        <p class="achv-note" style="margin-top:14px">
          Catatan admin: <?= e($pr['catatan_admin']) ?>
        </p>
      <?php endif; ?>
    </article>
  </section>

  <?php if ($rel): ?>
    <div class="dash-head" style="margin-top:30px">
      <div>
        <span class="eyebrow">/ Proyek Terkait</span>
        <h3>Proyek lain dari <em><?= e($pr['mhs']) ?></em></h3>
      </div>
    </div>
    <section class="view-list">
      <?php foreach ($rel as $rp): ?>
        <a class="view-card" href="detail_proyek.php?id=<?= (int)$rp['id_proyek'] ?>" style="text-decoration:none;color:inherit;display:block">
          <?php if (!empty($rp['file_proyek'])): ?>
            <div class="vc-media">
              <?php if ($is_video($rp['file_proyek'])): ?>
                <video src="<?= e($rp['file_proyek']) ?>" preload="metadata"></video>
              <?php else: ?>
                <img src="<?= e($rp['file_proyek']) ?>" alt="<?= e($rp['judul']) ?>">
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <div class="vc-meta">
            <span class="tag-cat"><?= e($rp['kategori']) ?></span>
            <span class="tag-lvl"><?= e($rp['tahun']) ?></span>
          </div>
          <h4><?= e($rp['judul']) ?></h4>
        </a>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
