<?php
require_once __DIR__.'/config/db.php';
$PAGE_TITLE = 'Tentang — SIPRESMA-PTI';
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<header class="page-hero">
  <div class="container">
    <span class="eyebrow">/ Tentang</span>
    <h1>Mendokumentasikan <em>prestasi</em><br>mahasiswa PTI dengan rapi.</h1>
    <p class="lead">
      SIPRESMA-PTI (Sistem Informasi Prestasi &amp; Repository Mahasiswa PTI) adalah platform internal
      Program Studi Pendidikan Teknologi Informasi, FKIP Universitas Lampung, untuk mengelola data
      prestasi dan proyek mahasiswa secara terpusat, terstruktur, dan siap akreditasi.
    </p>
  </div>
</header>

<section class="section">
  <div class="container two-col">
    <div>
      <span class="eyebrow">/ Latar Belakang</span>
      <h2>Mengapa SIPRESMA-PTI?</h2>
      <p>
        Data prestasi dan proyek mahasiswa selama ini sering tersimpan terpisah dalam file
        dokumen, arsip manual, atau penyimpanan pribadi. Hal ini membuat data sulit dicari kembali,
        berpotensi hilang, dan menyulitkan prodi dalam menyusun laporan kegiatan mahasiswa.
        SIPRESMA-PTI hadir sebagai solusi digital yang terpusat.
      </p>
    </div>
    <div>
      <span class="eyebrow">/ Tujuan</span>
      <h2>Apa yang kami kejar.</h2>
      <ol class="info-list" style="counter-reset:none">
        <li><span class="info-num">1</span><div><b>Data Terpusat</b><span>Menyimpan data prestasi mahasiswa dalam satu sistem.</span></div></li>
        <li><span class="info-num">2</span><div><b>Repository Proyek</b><span>Repository proyek mahasiswa yang rapi dan mudah diakses.</span></div></li>
        <li><span class="info-num">3</span><div><b>Mendukung Akreditasi</b><span>Pelaporan data prestasi &amp; proyek untuk akreditasi.</span></div></li>
        <li><span class="info-num">4</span><div><b>Manajemen Mahasiswa</b><span>Membantu prodi mengelola data secara lebih terstruktur.</span></div></li>
      </ol>
    </div>
  </div>
</section>

<section class="section dark">
  <div class="container two-col">
    <div>
      <span class="eyebrow" style="color:var(--cream-3)">/ Karakteristik Pengguna</span>
      <h2>Tiga peran utama.</h2>
      <p>SIPRESMA-PTI dirancang dengan tiga peran pengguna yang masing-masing memiliki hak akses berbeda untuk menjaga keamanan dan integritas data.</p>
    </div>
    <ol class="info-list" style="background:transparent">
      <li style="background:#141414;border-color:rgba(243,234,214,.18);color:var(--cream)"><span class="info-num" style="background:var(--cream);color:var(--ink)">A</span><div><b>Admin</b><span style="color:var(--cream-3)">Mengelola seluruh data: input, ubah, hapus prestasi &amp; proyek.</span></div></li>
      <li style="background:#141414;border-color:rgba(243,234,214,.18);color:var(--cream)"><span class="info-num" style="background:var(--cream);color:var(--ink)">M</span><div><b>Mahasiswa</b><span style="color:var(--cream-3)">Melihat data prestasi &amp; proyek, mempelajari karya rekan.</span></div></li>
      <li style="background:#141414;border-color:rgba(243,234,214,.18);color:var(--cream)"><span class="info-num" style="background:var(--cream);color:var(--ink)">D</span><div><b>Dosen</b><span style="color:var(--cream-3)">Memantau perkembangan dan capaian mahasiswa.</span></div></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="container two-col">
    <div>
      <span class="eyebrow">/ Kebutuhan Fungsional</span>
      <h2>10 fungsi utama sistem.</h2>
      <ol class="info-list">
        <li><span class="info-num">1</span><div><b>Registrasi Akun</b><span>Mahasiswa &amp; dosen dapat mendaftar akun baru.</span></div></li>
        <li><span class="info-num">2</span><div><b>Login &amp; Logout</b><span>Autentikasi pengguna berbasis email &amp; password.</span></div></li>
        <li><span class="info-num">3</span><div><b>Manajemen Peran</b><span>Hak akses berbeda untuk admin, mahasiswa, dan dosen.</span></div></li>
        <li><span class="info-num">4</span><div><b>Tambah Prestasi</b><span>Admin &amp; mahasiswa dapat menambahkan data prestasi.</span></div></li>
        <li><span class="info-num">5</span><div><b>Tambah Proyek</b><span>Admin &amp; mahasiswa dapat menambahkan data proyek.</span></div></li>
        <li><span class="info-num">6</span><div><b>Ubah &amp; Hapus Data</b><span>Pemilik data atau admin dapat mengubah/menghapus.</span></div></li>
        <li><span class="info-num">7</span><div><b>Pencarian Data</b><span>Cari prestasi, proyek, atau nama mahasiswa.</span></div></li>
        <li><span class="info-num">8</span><div><b>Dashboard Statistik</b><span>Menampilkan ringkasan jumlah mahasiswa, prestasi, proyek.</span></div></li>
        <li><span class="info-num">9</span><div><b>Repository Proyek</b><span>Menampilkan daftar proyek beserta deskripsi.</span></div></li>
        <li><span class="info-num">10</span><div><b>Daftar Prestasi</b><span>Menampilkan riwayat prestasi per tingkat dan tahun.</span></div></li>
      </ol>
    </div>
    <div>
      <span class="eyebrow">/ Kebutuhan Non-Fungsional</span>
      <h2>10 standar kualitas sistem.</h2>
      <ol class="info-list">
        <li><span class="info-num">1</span><div><b>Keamanan</b><span>Password ter-hash bcrypt &amp; prepared statement anti SQL injection.</span></div></li>
        <li><span class="info-num">2</span><div><b>Otorisasi</b><span>Pembatasan akses sesuai peran pengguna.</span></div></li>
        <li><span class="info-num">3</span><div><b>Kinerja</b><span>Respon halaman &lt; 3 detik pada koneksi normal.</span></div></li>
        <li><span class="info-num">4</span><div><b>Ketersediaan</b><span>Dapat diakses 24/7 selama server aktif.</span></div></li>
        <li><span class="info-num">5</span><div><b>Usability</b><span>Antarmuka sederhana, konsisten, mudah dipelajari.</span></div></li>
        <li><span class="info-num">6</span><div><b>Responsif</b><span>Tampilan menyesuaikan desktop, tablet, dan smartphone.</span></div></li>
        <li><span class="info-num">7</span><div><b>Kompatibilitas</b><span>Berjalan di browser modern (Chrome, Firefox, Edge).</span></div></li>
        <li><span class="info-num">8</span><div><b>Skalabilitas</b><span>Struktur basis data siap menampung pertumbuhan data.</span></div></li>
        <li><span class="info-num">9</span><div><b>Keandalan</b><span>Validasi input mencegah data rusak atau tidak konsisten.</span></div></li>
        <li><span class="info-num">10</span><div><b>Pemeliharaan</b><span>Kode modular (partials &amp; config) mudah dikembangkan.</span></div></li>
      </ol>
    </div>
  </div>
</section>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
