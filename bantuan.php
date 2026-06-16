<?php
require_once __DIR__.'/config/db.php';
$PAGE_TITLE = 'Bantuan — SIPRESMA-PTI';
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<header class="page-hero">
  <div class="container">
    <span class="eyebrow">/ Bantuan</span>
    <h1>Butuh <em>bantuan</em>?<br>Kami sudah siapkan jawabannya.</h1>
    <p class="lead">Panduan singkat, pertanyaan umum, dan kontak tim SIPRESMA-PTI bila kamu butuh dukungan tambahan.</p>
  </div>
</header>

<section class="section">
  <div class="container two-col">
    <div>
      <span class="eyebrow">/ Panduan Cepat</span>
      <h2>Mulai dalam 4 langkah.</h2>
      <ul class="info-list">
        <li><span class="info-num">1</span><div><b>Daftar Akun</b><span>Buka halaman Daftar dan isi data sebagai mahasiswa atau dosen PTI.</span></div></li>
        <li><span class="info-num">2</span><div><b>Login Sistem</b><span>Masuk dengan email dan password yang sudah dibuat.</span></div></li>
        <li><span class="info-num">3</span><div><b>Eksplor Data</b><span>Lihat data prestasi &amp; proyek mahasiswa di dashboard.</span></div></li>
        <li><span class="info-num">4</span><div><b>Cari &amp; Pelajari</b><span>Gunakan fitur pencarian untuk menemukan data spesifik.</span></div></li>
      </ul>
    </div>
    <div>
      <span class="eyebrow">/ FAQ</span>
      <h2>Pertanyaan yang sering diajukan.</h2>
      <div class="faq">
        <details open>
          <summary>Siapa saja yang bisa daftar?</summary>
          <p>Mahasiswa dan dosen aktif Program Studi Pendidikan Teknologi Informasi FKIP Universitas Lampung.</p>
        </details>
        <details>
          <summary>Apakah saya bisa menambahkan prestasi sendiri?</summary>
          <p>Penambahan dan perubahan data dilakukan oleh Admin. Mahasiswa &amp; dosen dapat melihat, mencari, dan mempelajari data.</p>
        </details>
        <details>
          <summary>Bagaimana jika lupa password?</summary>
          <p>Hubungi Admin SIPRESMA-PTI melalui email <b>sipresma@pti.unila.ac.id</b> untuk reset manual.</p>
        </details>
        <details>
          <summary>Apakah data saya aman?</summary>
          <p>Sistem menggunakan login dengan password ter-hash (bcrypt) dan hak akses dibedakan per peran pengguna.</p>
        </details>
        <details>
          <summary>Bisakah diakses lewat HP?</summary>
          <p>Ya, tampilan SIPRESMA-PTI responsif dan dapat dibuka di smartphone melalui browser.</p>
        </details>
      </div>
    </div>
  </div>
</section>

<section class="section dark">
  <div class="container">
    <span class="eyebrow" style="color:var(--cream-3)">/ Kontak</span>
    <h2>Masih ada pertanyaan? Hubungi kami.</h2>
    <p>Email: <b>sipresma@pti.unila.ac.id</b><br>Program Studi Pendidikan Teknologi Informasi - FKIP Universitas Lampung</p>
  </div>
</section>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
