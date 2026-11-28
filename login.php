<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

function tujuan_setelah_login(array $user): string
{
    if ($user['role'] === 'admin') {
        return 'admin.php';
    }
    return latest_assessment((int) $user['id_user']) ? 'dashboard.php' : 'penilaian.php';
}

if ($u = current_user()) {
    redirect(tujuan_setelah_login($u));
}

$pesan = '';
$tipe = 'error';
$emailLama = '';

if (isset($_GET['daftar'])) {
    $pesan = 'Pendaftaran berhasil! Silakan masuk dengan akun barumu.';
    $tipe = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailLama = strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $pesan = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $stmt = db()->prepare('SELECT id_user, password, role FROM users WHERE email = ?');
        $stmt->execute([$emailLama]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {
            login_user((int) $row['id_user']);
            redirect(tujuan_setelah_login($row));
        }
        $pesan = 'Email atau password yang kamu masukkan salah.';
    }
}

layout_head('Masuk | AnakAman', 'auth-body');
?>

  <main class="auth-container">
    <section class="auth-illustration">
      <a href="index.php" class="logo">
        <span class="logo-icon">A</span>AnakAman
      </a>

      <div class="auth-illustration-content">
        <span class="auth-tag">DIGITAL SAFETY FOR FAMILIES</span>
        <h1>Temani Perjalanan Digital Anak dengan Aman.</h1>
        <p>
          Lanjutkan pembelajaran dan pantau perkembangan keamanan
          digital keluarga melalui AnakAman.
        </p>
        <div class="auth-decoration">
          <span>♡</span>
          <span>✓</span>
          <span>⌂</span>
        </div>
      </div>

      <span class="auth-copyright">© 2026 AnakAman</span>
    </section>

    <section class="auth-form-section">
      <div class="auth-form-wrapper">
        <a href="index.php" class="auth-back">← Kembali ke beranda</a>

        <div class="auth-heading">
          <h2>Selamat Datang Kembali!</h2>
          <p>Masuk ke akun untuk melanjutkan aktivitasmu.</p>
        </div>

        <form id="loginForm" method="post" action="login.php" autocomplete="on">
          <?= csrf_field() ?>
          <div class="auth-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email" value="<?= e($emailLama) ?>" required>
          </div>

          <div class="auth-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
          </div>

          <p id="loginMessage" class="auth-message<?= $pesan !== '' ? ' ' . e($tipe) : '' ?>"><?= e($pesan) ?></p>

          <button type="submit" class="auth-submit">Masuk</button>
        </form>

        <p class="auth-switch">
          Belum memiliki akun?
          <a href="register.php">Daftar sekarang</a>
        </p>
      </div>
    </section>
  </main>

  </body>
</html>
