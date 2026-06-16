<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/config/auth.php';

require_can_contribute();
$me_role = current_role();
$me_id   = (int)($_SESSION['user_id'] ?? 0);
$is_admin = ($me_role === 'admin');

$PAGE_TITLE = ($is_admin ? 'Kelola' : 'Tambah') . ' Prestasi — SIPRESMA-PTI';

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
while($rm && $rrow = $rm->fetch_assoc()) $mhs_list[] = $rrow;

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
    $nim_auto = 'PRS'.date('YmdHis').random_int(100,999);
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

$row = ['id_prestasi'=>0,'id_mahasiswa'=>$my_mhs_id,'nama_kegiatan'=>'','tingkat'=>'Universitas','tahun'=>date('Y'),'foto'=>null,'deskripsi'=>'','status'=>'pending'];
$nama_mhs_input = $is_admin ? '' : $my_mhs_nama;

if ($action === 'edit' && $id > 0){
    $st = $conn->prepare("SELECT p.*, m.nama AS nama_mahasiswa FROM prestasi p LEFT JOIN mahasiswa m ON m.id_mahasiswa=p.id_mahasiswa WHERE p.id_prestasi=?");
    $st->bind_param('i',$id); $st->execute();
    $r = $st->get_result()->fetch_assoc();
    if (!$r) { $_SESSION['flash']=['type'=>'err','msg'=>'Prestasi tidak ditemukan.']; header('Location: prestasi.php'); exit; }
    if (!$is_admin && (int)$r['id_mahasiswa'] !== $my_mhs_id) {
        $_SESSION['flash']=['type'=>'err','msg'=>'Anda hanya dapat mengubah prestasi milik sendiri.']; header('Location: prestasi.php'); exit;
    }
    $row = $r;
    $nama_mhs_input = (string)($r['nama_mahasiswa'] ?? $my_mhs_nama);
}

if ($action === 'delete' && $id > 0){
    $st = $conn->prepare("SELECT id_mahasiswa FROM prestasi WHERE id_prestasi=?");
    $st->bind_param('i',$id); $st->execute();
    $own = $st->get_result()->fetch_assoc();
    if (!$own) { $_SESSION['flash']=['type'=>'err','msg'=>'Data tidak ditemukan.']; header('Location: prestasi.php'); exit; }
    if (!$is_admin && (int)$own['id_mahasiswa'] !== $my_mhs_id) {
        $_SESSION['flash']=['type'=>'err','msg'=>'Tidak diizinkan menghapus.']; header('Location: prestasi.php'); exit;
    }
    $st = $conn->prepare("DELETE FROM prestasi WHERE id_prestasi=?");
    $st->bind_param('i',$id);
    $_SESSION['flash'] = $st->execute()
        ? ['type'=>'ok','msg'=>'Prestasi berhasil dihapus.']
        : ['type'=>'err','msg'=>'Gagal menghapus prestasi.'];
    header('Location: prestasi.php'); exit;
}

function handle_upload_foto($field, $dir){
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) return false;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp','gif'], true)) return false;
    if ($_FILES[$field]['size'] > 5*1024*1024) return false;
    if (!is_dir($dir)) @mkdir($dir, 0777, true);
    $name = 'p_'.date('YmdHis').'_'.bin2hex(random_bytes(4)).'.'.$ext;
    $target = $dir.'/'.$name;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) return false;
    return 'uploads/prestasi/'.$name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama_mhs_input = trim($_POST['nama_mahasiswa'] ?? '');
    $id_mhs       = 0;
    $nama_kegiatan= trim($_POST['nama_kegiatan'] ?? '');
    $tingkat      = $_POST['tingkat'] ?? '';
    $tahun        = (int)($_POST['tahun'] ?? 0);
    $deskripsi    = trim($_POST['deskripsi'] ?? '');
    $pid          = (int)($_POST['id_prestasi'] ?? 0);

    $foto_path = $row['foto'] ?? null;
    $up = handle_upload_foto('foto', __DIR__.'/uploads/prestasi');
    if ($up === false) {
        $error = 'Foto gagal diunggah. Pastikan format JPG/PNG/WEBP dan ukuran maks 5MB.';
    } elseif ($up) {
        $foto_path = $up;
    }

    if (!$error && ($nama_mhs_input==='' || $nama_kegiatan==='' || !in_array($tingkat,['Universitas','Provinsi','Nasional','Internasional'],true) || $tahun<2000 || $tahun>2100)){
        $error = 'Lengkapi semua field dengan benar.';
    }

    if (!$error) {
        if (!$is_admin && $my_mhs_id > 0) {
            $id_mhs = $my_mhs_id;
            $upMhs = $conn->prepare("UPDATE mahasiswa SET nama=? WHERE id_mahasiswa=?");
            if ($upMhs) { $upMhs->bind_param('si', $nama_mhs_input, $id_mhs); $upMhs->execute(); }
            $upUser = $conn->prepare("UPDATE users SET nama=? WHERE id=?");
            if ($upUser) { $upUser->bind_param('si', $nama_mhs_input, $me_id); $upUser->execute(); $_SESSION['user_nama']=$nama_mhs_input; }
        } else {
            $id_mhs = pastikan_mahasiswa_by_nama($conn, $nama_mhs_input, $error);
        }
    }

    // Foto wajib untuk prestasi baru
    if (!$error && $pid === 0 && !$foto_path) {
        $error = 'Foto bukti prestasi wajib diunggah.';
    }

    if ($error) {
        $row = ['id_prestasi'=>$pid,'id_mahasiswa'=>$id_mhs,'nama_kegiatan'=>$nama_kegiatan,'tingkat'=>$tingkat ?: 'Universitas','tahun'=>$tahun ?: date('Y'),'foto'=>$foto_path,'deskripsi'=>$deskripsi,'status'=>$row['status'] ?? 'pending'];
    } else {
        if ($pid > 0){
            if (!$is_admin) {
                $chk = $conn->prepare("SELECT id_mahasiswa FROM prestasi WHERE id_prestasi=?");
                $chk->bind_param('i',$pid); $chk->execute();
                $own = $chk->get_result()->fetch_assoc();
                if (!$own || (int)$own['id_mahasiswa'] !== $my_mhs_id) {
                    $_SESSION['flash']=['type'=>'err','msg'=>'Tidak diizinkan.']; header('Location: prestasi.php'); exit;
                }
            }
            // Mahasiswa yang mengedit  status kembali ke pending; admin bebas
            if ($is_admin) {
                $st = $conn->prepare("UPDATE prestasi SET id_mahasiswa=?, nama_kegiatan=?, tingkat=?, tahun=?, foto=?, deskripsi=? WHERE id_prestasi=?");
                $st->bind_param('ississi',$id_mhs,$nama_kegiatan,$tingkat,$tahun,$foto_path,$deskripsi,$pid);
            } else {
                $newstatus = 'pending';
                $st = $conn->prepare("UPDATE prestasi SET id_mahasiswa=?, nama_kegiatan=?, tingkat=?, tahun=?, foto=?, deskripsi=?, status=?, catatan_admin=NULL WHERE id_prestasi=?");
                $st->bind_param('ississis',$id_mhs,$nama_kegiatan,$tingkat,$tahun,$foto_path,$deskripsi,$newstatus,$pid);
            }
            $ok = $st->execute();
            $msg = $ok
                ? ($is_admin ? 'Prestasi berhasil diperbarui.' : 'Prestasi diperbarui. Menunggu validasi admin kembali.')
                : 'Gagal memperbarui prestasi.';
        } else {
            $status = $is_admin ? 'approved' : 'pending';
            $st = $conn->prepare("INSERT INTO prestasi(id_mahasiswa,nama_kegiatan,tingkat,tahun,foto,deskripsi,status) VALUES (?,?,?,?,?,?,?)");
            $st->bind_param('isssiss',$id_mhs,$nama_kegiatan,$tingkat,$tahun,$foto_path,$deskripsi,$status);
            $ok = $st->execute();
            $msg = $ok
                ? ($is_admin ? 'Prestasi baru berhasil ditambahkan.' : 'Prestasi terkirim. Menunggu validasi admin sebelum tampil di publik.')
                : 'Gagal menambah prestasi.';
        }
        $_SESSION['flash']=['type'=>$ok?'ok':'err','msg'=>$msg];
        header('Location: prestasi.php'); exit;
    }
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
      <span class="eyebrow">/ <?= $is_admin ? 'Admin' : 'Mahasiswa' ?> - Prestasi</span>
      <h1><?= $row['id_prestasi']>0 ? 'Ubah <em>Prestasi</em>' : 'Tambah <em>Prestasi</em> Baru' ?></h1>
      <p class="who">
        <?php if ($is_admin): ?>
          Sebagai admin, prestasi yang Anda tambahkan langsung <b>approved</b> dan tampil publik.
        <?php else: ?>
          Prestasi yang Anda kirim akan berstatus <b>pending</b> dan baru tampil setelah <b>divalidasi admin</b>.
        <?php endif; ?>
      </p>
    </div>
    <a href="prestasi.php" class="btn-mini">← Kembali</a>
  </div>

  <div class="panel" style="max-width:900px;margin:0 auto">
    <?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" class="admin-form" enctype="multipart/form-data">
      <input type="hidden" name="id_prestasi" value="<?= (int)$row['id_prestasi'] ?>">

      <div class="form-row full">
        <label>Mahasiswa</label>
        <input type="text" name="nama_mahasiswa" required
               value="<?= e($nama_mhs_input) ?>"
               list="mhs_options"
               placeholder="Ketik nama mahasiswa…"
               autocomplete="off">
        <datalist id="mhs_options">
          <?php foreach($mhs_list as $m): ?>
            <option value="<?= e($m['nama']) ?>"><?= e($m['nim']) ?></option>
          <?php endforeach; ?>
        </datalist>
        <small style="color:rgba(11,11,11,.55)">Ketik nama mahasiswa. Jika belum terdaftar, otomatis ditambahkan ke database.</small>
      </div>

      <div class="form-row full">
        <label>Nama Kegiatan / Prestasi</label>
        <input type="text" name="nama_kegiatan" required value="<?= e($row['nama_kegiatan']) ?>" placeholder="Contoh: Juara 1 Lomba Inovasi Teknologi Pendidikan">
      </div>

      <div class="form-row">
        <label>Tingkat</label>
        <select name="tingkat" required>
          <?php foreach(['Universitas','Provinsi','Nasional','Internasional'] as $t): ?>
            <option value="<?= $t ?>" <?= $row['tingkat']===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <label>Tahun</label>
        <input type="number" name="tahun" min="2000" max="2100" required value="<?= e($row['tahun']) ?>">
      </div>

      <div class="form-row full">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" placeholder="Ceritakan detail prestasi…"><?= e($row['deskripsi']) ?></textarea>
      </div>

      <div class="form-row full">
        <label>Foto Bukti Prestasi <?= empty($row['foto']) ? '<span style="color:#b91c1c">*</span>' : '<small style="color:rgba(11,11,11,.55)">(kosongkan jika tidak ingin mengganti)</small>' ?></label>
        <input type="file" name="foto" accept="image/*" <?= empty($row['foto']) ? 'required' : '' ?>>
        <?php if (!empty($row['foto'])): ?>
          <div style="margin-top:8px">
            <img src="<?= e($row['foto']) ?>" alt="foto" style="height:90px;border-radius:8px;object-fit:cover;border:1px solid rgba(11,11,11,.1)">
          </div>
        <?php endif; ?>
      </div>

      <div class="full" style="display:flex;gap:10px;margin-top:8px">
        <button type="submit" class="btn-block" style="max-width:280px"><?= $row['id_prestasi']>0?'Simpan Perubahan':'Kirim Prestasi' ?></button>
        <a href="prestasi.php" class="btn-mini" style="align-self:center">Batal</a>
      </div>
    </form>
  </div>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
