<?php
require_once __DIR__.'/config/db.php';
$PAGE_TITLE = 'Login — SIPRESMA-PTI';
$error = '';
if (is_logged_in()){ header('Location: dashboard.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email === '' || $pass === ''){
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id,nama,email,password,role FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        if ($u && password_verify($pass, $u['password'])){
            $_SESSION['user_id']    = (int)$u['id'];
            $_SESSION['user_nama']  = $u['nama'];
            $_SESSION['user_email'] = $u['email'];
            $_SESSION['user_role']  = $u['role'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><?php include __DIR__.'/partials/head.php'; ?></head>
<body class="page-light">
<?php include __DIR__.'/partials/navbar.php'; ?>

<main class="auth-shell">
  <div class="auth-card">
    <h1>Selamat datang kembali.</h1>
    <p class="sub">Masuk untuk mengakses dashboard SIPRESMA-PTI.</p>

    <?php if ($error): ?><div class="form-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" novalidate>
      <div class="form-row">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="nama@sipresma.test" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-block">Masuk</button>
    </form>

    <p class="auth-foot">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    <p class="auth-foot" style="margin-top:14px;font-size:11.5px;color:rgba(11,11,11,.5)">
      Demo: <b>admin@sipresma.test</b> / admin123 - <b>khirani@sipresma.test</b> / mahasiswa123
    </p>
  </div>
</main>

<?php include __DIR__.'/partials/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body></html>
