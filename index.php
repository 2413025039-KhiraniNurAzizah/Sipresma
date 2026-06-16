<?php
require_once __DIR__ . '/config/db.php';
$PAGE_TITLE = 'SIPRESMA-PTI — Are You The Next Achiever?';

// Mahasiswa berprestasi (sumber: PDF Prestasi Formatif FKIP Unila 2025/2026)
// Foto & nama di-sinkronkan dengan publikasi resmi @formatiffkipunila.
$students = [
  ['img' => 'assets/img/galeri/fida.png',           'name' => 'Fida Enjellia A. Ayu',  'achv' => 'Juara 1 Essay Nasional - PT Cahaya Generasi Prestasi'],
  ['img' => 'assets/img/galeri/muti.png',           'name' => 'Mutiara Salsabilla',    'achv' => 'Juara 1 Solo Song Gamud 2025'],
  ['img' => 'assets/img/galeri/husnu.png',          'name' => 'M. Husnu Al Hafidz',    'achv' => 'Juara 1 Desain Poster Gamud 2025'],
  ['img' => 'assets/img/galeri/khoirul.png',        'name' => 'Muhammad Khoirul R.',   'achv' => 'Pemenang Challenge Photography UPT Perpus Unila'],
  ['img' => 'assets/img/galeri/devwan.png',         'name' => 'Devwan Hidayawan',      'achv' => 'Juara 3 Fotografi HIMECO 2025'],
  ['img' => 'assets/img/galeri/aida_ipsi.png',      'name' => 'Siti Nur Aida',         'achv' => 'Medali Emas IPSI Lampung Open 2'],
  ['img' => 'assets/img/galeri/hafiz_kesenian.png', 'name' => 'M. Fadhill Hafizh A.Q.','achv' => 'Juara 1 Kesenian tingkat Nasional'],
  ['img' => 'assets/img/galeri/dewi_emas.png',      'name' => 'Dewi Yulianti',         'achv' => 'Medali Emas Karate Kata Perorangan Senior Putri'],
  ['img' => 'assets/img/galeri/ima_menggambar.png', 'name' => 'Nad Rotul Imaniyah',    'achv' => 'Juara 1 Menggambar & Juara 1 Poster Nasional'],
  ['img' => 'assets/img/galeri/nia.png',            'name' => 'Nia Ramadhani',         'achv' => 'Juara 3 Solo Song Gamud 2025'],
  ['img' => 'assets/img/galeri/nelen.png',          'name' => 'Nelen Anggreaini',      'achv' => 'Penerima Hibah PMW Universitas Lampung'],
  ['img' => 'assets/img/galeri/tim_intecgyon.png',  'name' => 'TEAM INTECGYON',        'achv' => 'Juara 1 Lomba Futsal Mahasiswa'],
];
$strip = array_merge($students, $students);

// Quick stats from DB (graceful fallback)
$stat_mhs = $stat_pres = $stat_proy = 0;
if (isset($conn) && $conn instanceof mysqli) {
  $r = @$conn->query("SELECT COUNT(*) c FROM mahasiswa"); if($r){$stat_mhs=(int)$r->fetch_assoc()['c'];}
  $r = @$conn->query("SELECT COUNT(*) c FROM prestasi");  if($r){$stat_pres=(int)$r->fetch_assoc()['c'];}
  $r = @$conn->query("SELECT COUNT(*) c FROM proyek");    if($r){$stat_proy=(int)$r->fetch_assoc()['c'];}
}
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-home">

<!-- ============ SPLASH ============ -->
<div id="splash" class="splash">
  <div class="splash-inner">
    <div class="splash-logo">
      
      <span class="logo-text">SIPRESMA PTI</span>
    </div>
    <div class="splash-bar"><div class="splash-bar-fill"></div></div>
    <div class="splash-tag">Sistem Informasi Prestasi &amp; Repository Mahasiswa</div>
  </div>
</div>

<!-- ============ NAVBAR (over cinematic stage) ============ -->
<?php include __DIR__.'/partials/navbar.php'; ?>

<!-- ============ STAGE — 3 cinematic scenes ============ -->
<main id="stage" class="stage">

  <header class="topbar">
    
    
    <span class="topbar-right">STUDENT ACHIEVEMENT REPOSITORY</span>
  </header>

  <!-- SCENE 1 -->
  <section class="scene scene-1 is-active" data-scene="1">
    <div class="big-type"><span class="bt-word">NEXT</span><span class="bt-c"></span></div>
    <div class="side-label tl">Achievement<br>Showcase</div>
    <div class="floater"><img src="assets/img/medal.jpg" alt="Medal"></div>
    
    <div class="pair">
       </div>
    <div class="side-right">
     
    </div>
    <div class="hr-headline">
      <h2>Instantly Showcase<br>Outstanding Student<br>Achievements</h2>
      
    </div>
    <div class="chips">
      <span class="chip">CREATIVITY</span>
      <span class="chip">AI-Powered Reflection</span>
      <span class="chip">QUALITY</span>
      <span class="chip">Endless Customization</span>
    </div>
    
  </section>

  <!-- SCENE 2 -->
  <section class="scene scene-2" data-scene="2">
    
    <h1 class="s2-title">
      <span class="w w1">Are</span>
      <span class="w w2">You</span>
      <span class="w w3"><em>The&nbsp;Next</em></span>
      <span class="w w4">Achiever</span>
    </h1>
   
   

    <div class="s2-bottom-strip">
      <?php foreach($strip as $s): ?><div class="bs"><img src="<?= e($s['img']) ?>" alt=""></div><?php endforeach; ?>
    </div>
  </section>

  <!-- SCENE 3 -->
  <section class="scene scene-3" data-scene="3">
    <div class="marquee mq-top">
      <div class="mq-track">
        <?php foreach($strip as $s): ?><div class="mq-card"><img src="<?= e($s['img']) ?>" alt=""></div><?php endforeach; ?>
        <?php foreach($strip as $s): ?><div class="mq-card"><img src="<?= e($s['img']) ?>" alt=""></div><?php endforeach; ?>
      </div>
    </div>
    <div class="marquee mq-mid">
      <div class="mq-track reverse">
        <?php foreach(array_reverse($strip) as $s): ?><div class="mq-card"><img src="<?= e($s['img']) ?>" alt=""></div><?php endforeach; ?>
        <?php foreach(array_reverse($strip) as $s): ?><div class="mq-card"><img src="<?= e($s['img']) ?>" alt=""></div><?php endforeach; ?>
      </div>
    </div>
    <div class="s3-center">
      <h2 class="s3-title">Your Next Big<br>Idea Starts Here</h2>
      <p class="s3-sub">Inspirasi adalah langkah pertama menuju inovasi.</p>
      
      
      
    </aside>
  </section>

  <div class="scene-dots">
    <span class="sd active" data-go="1"></span>
    <span class="sd" data-go="2"></span>
    <span class="sd" data-go="3"></span>
  </div>

  
</main>

<!-- ============ LANDING SECTIONS (scroll target) ============ -->
<section id="landing" class="landing">

  <!-- INTRO -->
  <div class="container intro-block">
    <span class="eyebrow">/ Tentang Singkat</span>
    <h2 class="intro-title">
      Dokumentasi <em>prestasi</em> &amp; <em>proyek</em><br>
      mahasiswa PTI dalam satu platform.
    </h2>
    <p class="intro-sub">
      SIPRESMA-PTI menyatukan data lomba, seminar, hingga karya tugas akhir mahasiswa
      Pendidikan Teknologi Informasi agar mudah dicari, dipelajari, dan dibanggakan.
    </p>

    <div class="stat-row">
      <div class="stat"><span class="stat-num"><?= $stat_mhs ?>+</span><span class="stat-lbl">Mahasiswa</span></div>
      <div class="stat"><span class="stat-num"><?= $stat_pres ?>+</span><span class="stat-lbl">Prestasi</span></div>
      <div class="stat"><span class="stat-num"><?= $stat_proy ?>+</span><span class="stat-lbl">Proyek</span></div>
      <div class="stat"><span class="stat-num">1</span><span class="stat-lbl">Repository Resmi</span></div>
    </div>
  </div>

  <!-- FEATURES -->
  <div class="container features">
    <div class="f-card">
      <span class="f-ix">01</span>
      <h3>Repository Terpusat</h3>
      <p>Semua karya dan prestasi mahasiswa terdokumentasi rapi dalam satu sistem yang terstruktur.</p>
    </div>
    <div class="f-card">
      <span class="f-ix">02</span>
      <h3>Akses Cepat</h3>
      <p>Pencarian instan untuk mahasiswa, prestasi, atau proyek berdasarkan tingkat dan tahun.</p>
    </div>
    <div class="f-card">
      <span class="f-ix">03</span>
      <h3>Aman &amp; Terkontrol</h3>
      <p>Hak akses dibedakan untuk admin, dosen, dan mahasiswa untuk menjaga integritas data.</p>
    </div>
    <div class="f-card">
      <span class="f-ix">04</span>
      <h3>Siap Akreditasi</h3>
      <p>Mendukung pelaporan resmi prodi PTI dengan data yang konsisten dan dapat diaudit.</p>
    </div>
  </div>

  <!-- GALLERY -->
  <div class="container gallery-block">
    <span class="eyebrow">/ Mahasiswa Berprestasi</span>
    <h2 class="block-title">Wajah-wajah <em>juara</em> dari PTI.</h2>
    <div class="gallery">
      <?php foreach($students as $s): ?>
        <figure class="g-item">
          <img src="<?= e($s['img']) ?>" alt="<?= e($s['name']) ?>">
          <figcaption>
            <strong><?= e($s['name']) ?></strong>
            <span><?= e($s['achv']) ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- CTA -->
  <div class="container cta-block">
    <h2>Siap menjadi <em>The Next Achiever</em>?</h2>
    <p>Daftar akun mahasiswa untuk mulai mengeksplorasi dan mendokumentasikan prestasimu.</p>
    <div class="cta-actions">
      <a class="btn-primary" href="register.php">Daftar Sekarang</a>
      <a class="btn-ghost"   href="login.php">Sudah Punya Akun</a>
    </div>
  </div>

  <?php include __DIR__.'/partials/footer.php'; ?>
</section>

<script src="assets/js/main.js"></script>
</body>
</html>
