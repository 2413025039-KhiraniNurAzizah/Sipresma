<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';
require_admin();

$PAGE_TITLE = 'Validasi Submission — SIPRESMA-PTI';
$tab = $_GET['tab'] ?? 'prestasi';
if (!in_array($tab, ['prestasi','proyek'], true)) $tab = 'prestasi';

// Aksi approve / reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act   = $_POST['act']   ?? '';
    $type  = $_POST['type']  ?? '';
    $id    = (int)($_POST['id'] ?? 0);
    $note  = trim($_POST['catatan'] ?? '');
    if ($id > 0 && in_array($act, ['approve','reject'], true) && in_array($type, ['prestasi','proyek'], true)) {
        $newstatus = $act === 'approve' ? 'approved' : 'rejected';
        if ($type === 'prestasi') {
            $st = $conn->prepare("UPDATE prestasi SET status=?, catatan_admin=? WHERE id_prestasi=?");
        } else {
            $st = $conn->prepare("UPDATE proyek SET status=?, catatan_admin=? WHERE id_proyek=?");
        }
        $st->bind_param('ssi', $newstatus, $note, $id);
        $st->execute();
        $_SESSION['flash'] = ['type'=>'ok','msg'=>ucfirst($type).' #'.$id.' di-'.$newstatus.'.'];
    }
    header('Location: admin_validasi.php?tab='.$type); exit;
}

// Hitung counter pending
$cnt_pres = (int)($conn->query("SELECT COUNT(*) c FROM prestasi WHERE status='pending'")->fetch_assoc()['c'] ?? 0);
$cnt_proy = (int)($conn->query("SELECT COUNT(*) c FROM proyek   WHERE status='pending'")->fetch_assoc()['c'] ?? 0);

// Ambil data pending
$pending = [];
if ($tab === 'prestasi') {
    $res = $conn->query("SELECT p.*, m.nama AS mhs, m.nim FROM prestasi p
                         JOIN mahasiswa m ON m.id_mahasiswa=p.id_mahasiswa
                         WHERE p.status='pending'
                         ORDER BY p.created_at DESC");
} else {
    $res = $conn->query("SELECT pr.*, m.nama AS mhs, m.nim FROM proyek pr
                         JOIN mahasiswa m ON m.id_mahasiswa=pr.id_mahasiswa
                         WHERE pr.status='pending'
                         ORDER BY pr.created_at DESC");
}
while($res && $r = $res->fetch_assoc()) $pending[] = $r;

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
      <span class="eyebrow">/ Admin - Validasi Submission</span>
      <h1>Antrian <em>Validasi</em></h1>
      <p class="who">Setujui atau tolak prestasi/proyek yang dikirim mahasiswa sebelum tampil di publik.</p>
    </div>
    <a href="dashboard.php" class="btn-mini">← Dashboard</a>
  </div>

  <div style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap">
    <a class="btn-mini <?= $tab==='prestasi'?'solid':'' ?>" href="?tab=prestasi">Prestasi Pending (<?= $cnt_pres ?>)</a>
    <a class="btn-mini <?= $tab==='proyek'?'solid':'' ?>" href="?tab=proyek">Proyek Pending (<?= $cnt_proy ?>)</a>
  </div>

  <?php if (!$pending): ?>
    <div class="panel"><p class="empty-row">Tidak ada <?= e($tab) ?> menunggu validasi. </p></div>
  <?php else: ?>
    <section class="dash-grid" style="grid-template-columns:1fr">
      <?php foreach($pending as $it): ?>
        <div class="panel validasi-card">
          <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:flex-start">
            <?php if ($tab==='prestasi'): ?>
              <img src="<?= e($it['foto'] ?: 'assets/img/medal.jpg') ?>" alt="foto" style="width:140px;height:140px;object-fit:cover;border-radius:10px;border:1px solid rgba(11,11,11,.1)">
            <?php endif; ?>
            <div style="flex:1;min-width:240px">
              <h3 style="margin:0 0 6px"><?= e($tab==='prestasi' ? $it['nama_kegiatan'] : $it['judul']) ?></h3>
              <p style="margin:0 0 4px;font-size:13px;color:rgba(11,11,11,.6)">
                Oleh <b><?= e($it['mhs']) ?></b> (<?= e($it['nim']) ?>) - Dikirim <?= e($it['created_at']) ?>
              </p>
              <div class="vc-meta" style="margin:6px 0">
                <?php if ($tab==='prestasi'): ?>
                  <span class="tag-lvl <?= $it['tingkat']==='Internasional'?'int':'' ?>"><?= e($it['tingkat']) ?></span>
                <?php else: ?>
                  <span class="tag-cat"><?= e($it['kategori']) ?></span>
                <?php endif; ?>
                <span class="tag-cat"><?= e($it['tahun']) ?></span>
                <span class="achv-status pending" style="position:static">PENDING</span>
              </div>
              <?php if (!empty($it['deskripsi'])): ?>
                <p style="font-size:14px;color:rgba(11,11,11,.75);margin:8px 0"><?= e($it['deskripsi']) ?></p>
              <?php endif; ?>

              <form method="post" style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                <input type="hidden" name="id" value="<?= (int)($tab==='prestasi'?$it['id_prestasi']:$it['id_proyek']) ?>">
                <input type="hidden" name="type" value="<?= e($tab) ?>">
                <input type="text" name="catatan" placeholder="Catatan (opsional, wajib jika tolak)" style="flex:1;min-width:220px;padding:8px 10px;border:1px solid rgba(11,11,11,.18);border-radius:8px">
                <button type="submit" name="act" value="approve" class="btn-mini solid">Setujui</button>
                <button type="submit" name="act" value="reject" class="btn-mini danger">Tolak</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
