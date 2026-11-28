<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

if ($u = current_user()) {
    redirect($u['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
}

$pesan = '';
$namaLama = '';
$emailLama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLama = trim($_POST['nama'] ?? '');
    $emailLama = strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $pesan = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($namaLama === '' || mb_strlen($namaLama) > 100) {
        $pesan = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    } elseif (!filter_var($emailLama, FILTER_VALIDATE_EMAIL) || strlen($emailLama) > 100) {
        $pesan = 'Format email tidak valid.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sesuai.';
    } elseif (empty($_POST['persetujuan'])) {
        $pesan = 'Kamu harus menyetujui penggunaan data untuk melanjutkan.';
    } else {
        $cek = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $cek->execute([$emailLama]);

        if ($cek->fetchColumn()) {
            $pesan = 'Email sudah terdaftar. Silakan masuk.';
        } else {
            $ins = db()->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)');
            $ins->execute([$namaLama, $emailLama, password_hash($password, PASSWORD_DEFAULT), 'user']);
            redirect('login.php?daftar=1');
        }
    }
}

layout_head('Daftar Akun | AnakAman', 'auth-body');
?>

  <main class="auth-container">
    <section class="auth-illustration">
      <a href="index.php" class="logo">
        <span class="logo-icon">A</span>AnakAman
      </a>

      <div class="auth-illustration-content">
        <span class="auth-tag">DIGITAL SAFETY FOR FAMILIES</span>
        <h1>Mulai Lindungi Anak di Dunia Digital.</h1>
        <p>
          Bangun kebiasaan digital yang aman dengan memahami risiko
          internet dan mendampingi aktivitas online anak.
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
        <a href="login.php" class="auth-back">← Kembali</a>

        <div class="auth-heading">
          <h2>Buat Akun Baru</h2>
          <p>Daftar untuk mulai menggunakan platform AnakAman.</p>
        </div>

        <form id="registerForm" method="post" action="register.php">
          <?= csrf_field() ?>
          <div class="auth-field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" maxlength="100" value="<?= e($namaLama) ?>" required>
          </div>

          <div class="auth-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="contoh@email.com" maxlength="100" value="<?= e($emailLama) ?>" required>
          </div>

          <div class="auth-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>
          </div>

          <div class="auth-field">
            <label for="konfirmasiPassword">Konfirmasi Password</label>
            <input type="password" id="konfirmasiPassword" name="konfirmasi_password" placeholder="Masukkan ulang password" required>
          </div>

          <label class="auth-checkbox">
            <input type="checkbox" id="persetujuan" name="persetujuan" value="1" required>
            <span>Saya menyetujui penggunaan data untuk keperluan akun AnakAman.</span>
          </label>

          <p id="registerMessage" class="auth-message<?= $pesan !== '' ? ' error' : '' ?>"><?= e($pesan) ?></p>

          <button type="submit" class="auth-submit">Daftar Sekarang</button>
        </form>

        <p class="auth-switch">
          Sudah memiliki akun?
          <a href="login.php">Masuk di sini</a>
        </p>
      </div>
    </section>
  </main>

  </body>
</html>
