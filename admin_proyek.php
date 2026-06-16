<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';

require_can_contribute();
$me_role  = current_role();
$me_id    = (int)($_SESSION['user_id'] ?? 0);
$is_admin = ($me_role === 'admin');

$PAGE_TITLE = ($is_admin ? 'Kelola' : 'Tambah') . ' Proyek — SIPRESMA-PTI';

$action = $_GET['action'] ?? 'new';
$id     = (int)($_GET['id'] ?? 0);
$error  = '';

$my_mhs_id = 0;
$my_mhs_nama = trim($_SESSION['user_nama'] ?? '');
if (!$is_admin) {
    $stm = $conn->prepare("SELECT m.id_mahasiswa, m.nama FROM mahasiswa m
                           JOIN users u ON (u.nim_nip = m.nim OR u.nama = m.nama)
                           WHERE u.id = ? LIMIT 1");
    $stm->bind_param('i', $me_id);
    $stm->execute();
    $r = $stm->get_result()->fetch_assoc();
    $my_mhs_id = (int)($r['id_mahasiswa'] ?? 0);
    if (!empty($r['nama'])) $my_mhs_nama = $r['nama'];
}

$mhs_list = [];
$rm = $conn->query("SELECT id_mahasiswa, nim, nama FROM mahasiswa ORDER BY nama");
while($rm && $m = $rm->fetch_assoc()) $mhs_list[] = $m;

function cari_mahasiswa_by_nama($conn, $nama){
    $nama = trim($nama);
    if ($nama === '') return 0;
    $lk = $conn->prepare("SELECT id_mahasiswa FROM mahasiswa WHERE LOWER(nama)=LOWER(?) LIMIT 1");
    $lk->bind_param('s',$nama); $lk->execute();
    return (int)($lk->get_result()->fetch_assoc()['id_mahasiswa'] ?? 0);
}

function pastikan_mahasiswa_by_nama($conn, $nama, &$error){
    $nama = trim($nama);
    if ($nama === '') return 0;
    $ada = cari_mahasiswa_by_nama($conn, $nama);
    if ($ada > 0) return $ada;

    $angkatan = (int)date('Y');
    $nim = null;
    $ins = $conn->prepare("INSERT INTO mahasiswa(nim,nama,angkatan) VALUES (?,?,?)");
    if ($ins) {
        $ins->bind_param('ssi', $nim, $nama, $angkatan);
        if ($ins->execute()) return (int)$conn->insert_id;
    }

    $nim_auto = 'PRY'.date('YmdHis').random_int(100,999);
    $ins = $conn->prepare("INSERT INTO mahasiswa(nim,nama,angkatan) VALUES (?,?,?)");
    if ($ins) {
        $ins->bind_param('ssi', $nim_auto, $nama, $angkatan);
        if ($ins->execute()) return (int)$conn->insert_id;
    }

    $ulang = cari_mahasiswa_by_nama($conn, $nama);
    if ($ulang > 0) return $ulang;
    $error = 'Gagal menyimpan nama mahasiswa baru ke database.';
    return 0;
}

$row = ['id_proyek'=>0,'id_mahasiswa'=>$my_mhs_id,'anggota'=>'','judul'=>'','kategori'=>'Tugas','tahun'=>date('Y'),'deskripsi'=>'','file_proyek'=>'','status'=>'pending'];
$nama_mhs_input = $is_admin ? '' : $my_mhs_nama;

if ($action === 'edit' && $id > 0){
    $st = $conn->prepare("SELECT pr.*, m.nama AS nama_mahasiswa FROM proyek pr LEFT JOIN mahasiswa m ON m.id_mahasiswa=pr.id_mahasiswa WHERE pr.id_proyek=?");
    $st->bind_param('i',$id); $st->execute();
    $r = $st->get_result()->fetch_assoc();
    if (!$r) { $_SESSION['flash']=['type'=>'err','msg'=>'Proyek tidak ditemukan.']; header('Location: proyek.php'); exit; }
    if (!$is_admin && (int)$r['id_mahasiswa'] !== $my_mhs_id) {
        $_SESSION['flash']=['type'=>'err','msg'=>'Anda hanya dapat mengubah proyek milik sendiri.']; header('Location: proyek.php'); exit;
    }
    $row = $r;
    // Tampilkan semua nama: kolom `anggota` jika ada, jika tidak fallback ke nama pemilik
    $nama_mhs_input = trim((string)($r['anggota'] ?? ''));
    if ($nama_mhs_input === '') $nama_mhs_input = (string)($r['nama_mahasiswa'] ?? $my_mhs_nama);
}

if ($action === 'delete' && $id > 0){
    $st = $conn->prepare("SELECT id_mahasiswa FROM proyek WHERE id_proyek=?");
    $st->bind_param('i',$id); $st->execute();
    $own = $st->get_result()->fetch_assoc();
    if (!$own) { $_SESSION['flash']=['type'=>'err','msg'=>'Data tidak ditemukan.']; header('Location: proyek.php'); exit; }
    if (!$is_admin && (int)$own['id_mahasiswa'] !== $my_mhs_id) {
        $_SESSION['flash']=['type'=>'err','msg'=>'Tidak diizinkan menghapus.']; header('Location: proyek.php'); exit;
    }
    $st = $conn->prepare("DELETE FROM proyek WHERE id_proyek=?");
    $st->bind_param('i',$id);
    $_SESSION['flash'] = $st->execute()
        ? ['type'=>'ok','msg'=>'Proyek berhasil dihapus.']
        : ['type'=>'err','msg'=>'Gagal menghapus proyek.'];
    header('Location: proyek.php'); exit;
}

/**
 * Handle upload file proyek (gambar atau video).
 * Mengembalikan path relatif yang disimpan, atau null jika tidak ada upload,
 * atau false jika gagal/validasi.
 */
function handle_upload_proyek(&$error){
    if (empty($_FILES['file_proyek']['name']) || $_FILES['file_proyek']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES['file_proyek']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload file gagal (kode '.$_FILES['file_proyek']['error'].').';
        return false;
    }
    $max = 50 * 1024 * 1024; // 50MB (mendukung video)
    if ($_FILES['file_proyek']['size'] > $max) {
        $error = 'Ukuran file melebihi 50MB.';
        return false;
    }
    $allowed = [
        'jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','webp'=>'image/webp',
        'mp4'=>'video/mp4','webm'=>'video/webm','mov'=>'video/quicktime','ogg'=>'video/ogg'
    ];
    $ext = strtolower(pathinfo($_FILES['file_proyek']['name'], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) {
        $error = 'Format tidak didukung. Gunakan gambar (jpg/png/gif/webp) atau video (mp4/webm/mov/ogg).';
        return false;
    }
    $dir = __DIR__.'/uploads/proyek';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $safe = bin2hex(random_bytes(6)).'.'.$ext;
    $dest = $dir.'/'.$safe;
    if (!move_uploaded_file($_FILES['file_proyek']['tmp_name'], $dest)) {
        $error = 'Gagal menyimpan file ke server.';
        return false;
    }
    return 'uploads/proyek/'.$safe;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama_mhs_input = trim($_POST['nama_mahasiswa'] ?? $my_mhs_nama);
    $id_mhs = 0;
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $tahun    = (int)($_POST['tahun'] ?? 0);
    $deskripsi= trim($_POST['deskripsi'] ?? '');
    $pid      = (int)($_POST['id_proyek'] ?? 0);

    // Parse banyak nama (dipisah koma / titik koma / newline)
    $raw_names = preg_split('/[,;\n\r]+/u', $nama_mhs_input);
    $names = [];
    foreach ($raw_names as $nm) {
        $nm = trim($nm);
        if ($nm !== '') $names[] = $nm;
    }
    $primary_name = $names[0] ?? '';
    $anggota_str  = implode(', ', $names);

    $file_path = handle_upload_proyek($error);
    if ($file_path === false) {
        $row = ['id_proyek'=>$pid,'id_mahasiswa'=>$id_mhs,'anggota'=>$anggota_str,'judul'=>$judul,'kategori'=>$kategori ?: 'Tugas','tahun'=>$tahun ?: date('Y'),'deskripsi'=>$deskripsi,'file_proyek'=>$row['file_proyek'] ?? '','status'=>$row['status'] ?? 'pending'];
    }
    elseif ($primary_name==='' || $judul==='' || !in_array($kategori,['Tugas','Penelitian','Tugas Akhir','Lainnya'],true) || $tahun<2000 || $tahun>2100){
        $error = 'Lengkapi semua field dengan benar.';
        $row = ['id_proyek'=>$pid,'id_mahasiswa'=>$id_mhs,'anggota'=>$anggota_str,'judul'=>$judul,'kategori'=>$kategori ?: 'Tugas','tahun'=>$tahun ?: date('Y'),'deskripsi'=>$deskripsi,'file_proyek'=>$file_path ?? ($row['file_proyek'] ?? ''),'status'=>$row['status'] ?? 'pending'];
    } else {
        if (!$is_admin && $my_mhs_id > 0) {
            $id_mhs = $my_mhs_id;
            $upMhs = $conn->prepare("UPDATE mahasiswa SET nama=? WHERE id_mahasiswa=?");
            if ($upMhs) {
                $upMhs->bind_param('si', $primary_name, $id_mhs);
                $upMhs->execute();
            }
        } else {
            $id_mhs = pastikan_mahasiswa_by_nama($conn, $primary_name, $error);
            // Pastikan semua nama lain juga terdaftar (auto-create) supaya database konsisten
            for ($i=1; $i<count($names); $i++) {
                pastikan_mahasiswa_by_nama($conn, $names[$i], $error);
            }
        }
        if ($id_mhs <= 0) {
            $row = ['id_proyek'=>$pid,'id_mahasiswa'=>$id_mhs,'anggota'=>$anggota_str,'judul'=>$judul,'kategori'=>$kategori ?: 'Tugas','tahun'=>$tahun ?: date('Y'),'deskripsi'=>$deskripsi,'file_proyek'=>$file_path ?? ($row['file_proyek'] ?? ''),'status'=>$row['status'] ?? 'pending'];
        } else {
        if (!$is_admin) {
            $upUser = $conn->prepare("UPDATE users SET nama=? WHERE id=?");
            if ($upUser) {
                $upUser->bind_param('si', $primary_name, $me_id);
                $upUser->execute();
                $_SESSION['user_nama'] = $primary_name;
            }
        }
        // Ambil file lama jika edit dan tidak upload baru
        $file_to_save = $file_path; // string baru, atau null
        if ($pid > 0 && $file_to_save === null) {
            $cur = $conn->prepare("SELECT file_proyek FROM proyek WHERE id_proyek=?");
            $cur->bind_param('i',$pid); $cur->execute();
            $file_to_save = (string)($cur->get_result()->fetch_assoc()['file_proyek'] ?? '');
        } elseif ($file_to_save === null) {
            $file_to_save = '';
        }

        if ($pid > 0){
            if (!$is_admin) {
                $chk = $conn->prepare("SELECT id_mahasiswa FROM proyek WHERE id_proyek=?");
                $chk->bind_param('i',$pid); $chk->execute();
                $own = $chk->get_result()->fetch_assoc();
                if (!$own || (int)$own['id_mahasiswa'] !== $my_mhs_id) {
                    $_SESSION['flash']=['type'=>'err','msg'=>'Tidak diizinkan.']; header('Location: proyek.php'); exit;
                }
            }
            if ($is_admin) {
                $st = $conn->prepare("UPDATE proyek SET id_mahasiswa=?, anggota=?, judul=?, kategori=?, tahun=?, deskripsi=?, file_proyek=? WHERE id_proyek=?");
                $st->bind_param('isssissi',$id_mhs,$anggota_str,$judul,$kategori,$tahun,$deskripsi,$file_to_save,$pid);
            } else {
                $newstatus = 'pending';
                $st = $conn->prepare("UPDATE proyek SET id_mahasiswa=?, anggota=?, judul=?, kategori=?, tahun=?, deskripsi=?, file_proyek=?, status=?, catatan_admin=NULL WHERE id_proyek=?");
                $st->bind_param('isssisssi',$id_mhs,$anggota_str,$judul,$kategori,$tahun,$deskripsi,$file_to_save,$newstatus,$pid);
            }
            $ok = $st->execute();
            $msg = $ok
                ? ($is_admin ? 'Proyek berhasil diperbarui.' : 'Proyek diperbarui. Menunggu validasi admin kembali.')
                : 'Gagal memperbarui proyek.';
        } else {
            $status = $is_admin ? 'approved' : 'pending';
            $st = $conn->prepare("INSERT INTO proyek(id_mahasiswa,anggota,judul,kategori,tahun,deskripsi,file_proyek,status) VALUES (?,?,?,?,?,?,?,?)");
            $st->bind_param('isssisss',$id_mhs,$anggota_str,$judul,$kategori,$tahun,$deskripsi,$file_to_save,$status);
            $ok = $st->execute();
            $msg = $ok
                ? ($is_admin ? 'Proyek baru berhasil ditambahkan.' : 'Proyek terkirim. Menunggu validasi admin sebelum tampil di publik.')
                : 'Gagal menambah proyek.';
        }
        $_SESSION['flash']=['type'=>$ok?'ok':'err','msg'=>$msg];
        header('Location: proyek.php'); exit;
        }
    }
}

// helper untuk menentukan tipe media
function is_video_file($p){
    $e = strtolower(pathinfo($p, PATHINFO_EXTENSION));
    return in_array($e, ['mp4','webm','mov','ogg'], true);
}
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<main class="dash-shell">
  <div class="dash-head" style="max-width:900px">
    <div>
      <span class="eyebrow">/ <?= $is_admin ? 'Admin' : 'Mahasiswa' ?> - Proyek</span>
      <h1><?= $row['id_proyek']>0 ? 'Ubah <em>Proyek</em>' : 'Tambah <em>Proyek</em> Baru' ?></h1>
      <p class="who">
        <?php if ($is_admin): ?>
          Sebagai admin, proyek yang Anda tambahkan langsung <b>approved</b>.
        <?php else: ?>
          Proyek yang Anda kirim akan berstatus <b>pending</b> dan baru tampil setelah <b>divalidasi admin</b>.
        <?php endif; ?>
      </p>
    </div>
    <a href="proyek.php" class="btn-mini">← Kembali</a>
  </div>

  <div class="panel" style="max-width:900px;margin:0 auto">
    <?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" class="admin-form" enctype="multipart/form-data">
      <input type="hidden" name="id_proyek" value="<?= (int)$row['id_proyek'] ?>">

      <div class="form-row full">
        <label>Mahasiswa (boleh lebih dari satu)</label>
        <input type="text" name="nama_mahasiswa" required
               value="<?= e($nama_mhs_input) ?>"
               list="mhs_options"
               placeholder="Ketik nama mahasiswa, pisahkan dengan koma jika lebih dari satu…"
               autocomplete="off">
        <datalist id="mhs_options">
          <?php foreach($mhs_list as $m): ?>
            <option value="<?= e($m['nama']) ?>"><?= e($m['nim']) ?></option>
          <?php endforeach; ?>
        </datalist>
        <small style="color:rgba(11,11,11,.55)"></small>
      </div>

      <div class="form-row full">
        <label>Judul Proyek</label>
        <input type="text" name="judul" required value="<?= e($row['judul']) ?>" placeholder="Contoh: Sistem Informasi Repository Skripsi">
      </div>

      <div class="form-row">
        <label>Kategori</label>
        <select name="kategori" required>
          <?php foreach(['Tugas','Penelitian','Tugas Akhir','Lainnya'] as $t): ?>
            <option value="<?= $t ?>" <?= $row['kategori']===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <label>Tahun</label>
        <input type="number" name="tahun" min="2000" max="2100" required value="<?= e($row['tahun']) ?>">
      </div>

      <div class="form-row full">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" placeholder="Deskripsi singkat tentang proyek…"><?= e($row['deskripsi']) ?></textarea>
      </div>

      <div class="form-row full">
        <label>Berkas Proyek (Gambar atau Video)</label>
        <input type="file" name="file_proyek" accept="image/*,video/*">
        <small style="color:rgba(11,11,11,.55)">Format: jpg, png, gif, webp, mp4, webm, mov, ogg. Maks 50MB.</small>

        <?php if (!empty($row['file_proyek'])): ?>
          <div class="file-preview" style="margin-top:12px">
            <small style="display:block;color:rgba(11,11,11,.55);margin-bottom:6px">File saat ini:</small>
            <?php if (is_video_file($row['file_proyek'])): ?>
              <video src="<?= e($row['file_proyek']) ?>" controls style="max-width:320px;border-radius:10px"></video>
            <?php else: ?>
              <img src="<?= e($row['file_proyek']) ?>" alt="preview" style="max-width:240px;border-radius:10px">
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="full" style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn-block" style="max-width:280px"><?= $row['id_proyek']>0?'Simpan Perubahan':'Kirim Proyek' ?></button>
        <a href="proyek.php" class="btn-mini" style="align-self:center">Batal</a>
      </div>
    </form>
  </div>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
