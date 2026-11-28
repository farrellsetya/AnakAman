<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = require_login();
$idUser = (int) $user['id_user'];
$pdo = db();

$pesan = '';
$tipe = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $pesan = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($aksi === 'profil') {
        $nama = trim($_POST['nama'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));

        if ($nama === '' || $email === '') {
            $pesan = 'Nama dan email wajib diisi.';
        } elseif (mb_strlen($nama) > 100 || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Nama atau format email tidak valid.';
        } else {
            $cek = $pdo->prepare('SELECT 1 FROM users WHERE email = ? AND id_user <> ?');
            $cek->execute([$email, $idUser]);
            if ($cek->fetchColumn()) {
                $pesan = 'Email tersebut sudah digunakan akun lain.';
            } else {
                $pdo->prepare('UPDATE users SET nama = ?, email = ? WHERE id_user = ?')
                    ->execute([$nama, $email, $idUser]);
                $user['nama'] = $nama;
                $user['email'] = $email;
                $pesan = 'Profil berhasil diperbarui.';
                $tipe = 'success';
            }
        }
    } elseif ($aksi === 'password') {
        $lama = (string) ($_POST['password_lama'] ?? '');
        $baru = (string) ($_POST['password_baru'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');

        $st = $pdo->prepare('SELECT password FROM users WHERE id_user = ?');
        $st->execute([$idUser]);
        $hashLama = (string) $st->fetchColumn();

        if (!password_verify($lama, $hashLama)) {
            $pesan = 'Password saat ini tidak sesuai.';
        } elseif (strlen($baru) < 8) {
            $pesan = 'Password baru minimal 8 karakter.';
        } elseif ($baru !== $konfirmasi) {
            $pesan = 'Konfirmasi password baru tidak sesuai.';
        } else {
            $pdo->prepare('UPDATE users SET password = ? WHERE id_user = ?')
                ->execute([password_hash($baru, PASSWORD_DEFAULT), $idUser]);
            $pesan = 'Password berhasil diubah.';
            $tipe = 'success';
        }
    }
}

/* ---------- Ringkasan aktivitas ---------- */
$penilaian = latest_assessment($idUser);
$totalChecklist = total_checklist();
$selesaiChecklist = checklist_done_count($idUser);
$persenChecklist = min(100, (int) round($selesaiChecklist / $totalChecklist * 100));
$kuis = latest_quiz($idUser);
$adaAktivitas = $penilaian || $selesaiChecklist > 0 || $kuis;

$peran = $user['role'] === 'admin' ? 'Admin' : 'Orang Tua';
$inisial = $user['nama'] !== '' ? mb_strtoupper(mb_substr($user['nama'], 0, 1)) : '?';

layout_head('Profil Saya | AnakAman');
layout_navbar_app('profil');
?>

  <main class="dashboard-page profile-page">
    <section class="profile-heading">
      <span class="section-label">AKUN ANAKAMAN</span>
      <h1>Profil Saya</h1>
      <p>Kelola informasi akun dan lihat ringkasan aktivitas keamanan digital keluarga.</p>
    </section>

<?php if ($pesan !== ''): ?>
    <p id="profileMessage" class="profile-message <?= e($tipe) ?>" role="status" aria-live="polite"><?= e($pesan) ?></p>
<?php endif; ?>

    <section class="profile-card profile-account-card" aria-labelledby="accountHeading">
      <div class="profile-avatar" id="profileAvatar" aria-hidden="true"><?= e($inisial) ?></div>
      <div class="profile-account-info">
        <h2 id="accountHeading">Informasi Pengguna</h2>
        <strong id="profileName"><?= e($user['nama']) ?></strong>
        <span id="profileEmail"><?= e($user['email']) ?></span>
        <span class="profile-role" id="profileRole">Status akun: <?= e($peran) ?></span>
        <small id="profileJoined">Bergabung: <?= e(tanggal_id($user['created_at'])) ?></small>
      </div>
    </section>

    <section class="profile-card" aria-labelledby="profileSettingsHeading">
      <div class="profile-section-heading">
        <h2 id="profileSettingsHeading">Pengaturan Akun</h2>
        <p>Perbarui nama dan email yang terhubung dengan akun Anda.</p>
      </div>

      <form id="profileForm" class="profile-form" method="post" action="profil.php">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="profil">
        <div class="auth-field">
          <label for="profileNameInput">Nama lengkap</label>
          <input type="text" id="profileNameInput" name="nama" autocomplete="name" maxlength="100" value="<?= e($user['nama']) ?>" required>
        </div>
        <div class="auth-field">
          <label for="profileEmailInput">Email</label>
          <input type="email" id="profileEmailInput" name="email" autocomplete="email" maxlength="100" value="<?= e($user['email']) ?>" required>
        </div>
        <button type="submit" class="btn-primary">Simpan Profil</button>
      </form>

      <div class="profile-password-section">
        <div class="profile-section-heading">
          <h3>Ubah Password</h3>
          <p>Masukkan password saat ini untuk mengatur password baru.</p>
        </div>
        <form id="passwordForm" class="profile-form" method="post" action="profil.php">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="password">
          <div class="auth-field">
            <label for="currentPassword">Password saat ini</label>
            <input type="password" id="currentPassword" name="password_lama" autocomplete="current-password" required>
          </div>
          <div class="auth-field">
            <label for="newPassword">Password baru</label>
            <input type="password" id="newPassword" name="password_baru" minlength="8" autocomplete="new-password" required>
          </div>
          <div class="auth-field">
            <label for="confirmPassword">Konfirmasi password baru</label>
            <input type="password" id="confirmPassword" name="konfirmasi_password" minlength="8" autocomplete="new-password" required>
          </div>
          <button type="submit" class="btn-secondary">Ubah Password</button>
        </form>
      </div>
    </section>

    <section class="profile-card" aria-labelledby="activityHeading">
      <div class="profile-section-heading">
        <h2 id="activityHeading">Ringkasan Aktivitas</h2>
        <p>Ringkasan berdasarkan aktivitas yang tersimpan pada akun Anda.</p>
      </div>
      <div class="profile-activity-grid">
        <article class="profile-activity-item">
          <span>Penilaian Awal</span>
          <strong id="profileAssessmentScore"><?= $penilaian ? (int) $penilaian['total_skor'] . '/100' : 'Belum tersedia' ?></strong>
          <small id="profileAssessmentCategory"><?= $penilaian ? e($penilaian['kategori_hasil']) : '' ?></small>
        </article>
        <article class="profile-activity-item">
          <span>Progres Checklist</span>
          <strong id="profileChecklistProgress"><?= $selesaiChecklist > 0 ? $persenChecklist . '%' : 'Belum tersedia' ?></strong>
          <small id="profileChecklistCount"><?= $selesaiChecklist > 0 ? "$selesaiChecklist dari $totalChecklist langkah selesai" : '' ?></small>
        </article>
        <article class="profile-activity-item">
          <span>Nilai Kuis Terakhir</span>
          <strong id="profileQuizScore"><?= $kuis ? (int) $kuis['skor'] . '/100' : 'Belum tersedia' ?></strong>
          <small id="profileQuizDate"><?= $kuis ? e(tanggal_id($kuis['tanggal_kuis'])) : '' ?></small>
        </article>
      </div>
<?php if (!$adaAktivitas): ?>
      <p id="profileActivityEmpty" class="profile-empty-activity">
        Aktivitas belum tersedia. Selesaikan penilaian, checklist, atau kuis untuk melihat ringkasannya di sini.
      </p>
<?php endif; ?>
    </section>

    <section class="profile-logout">
      <div>
        <h2>Keluar dari Akun</h2>
        <p>Sesi login akan dihapus dari perangkat ini.</p>
      </div>
      <form method="post" action="logout.php">
        <?= csrf_field() ?>
        <button type="submit" id="logoutButton" class="profile-logout-button">Logout</button>
      </form>
    </section>
  </main>

<?php layout_footer('dashboard.php'); ?>
</body>
</html>
