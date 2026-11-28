<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$admin = require_admin();
$pdo = db();
$totalChecklist = total_checklist();

/* ---------- Statistik utama ---------- */
$totalUser    = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalMateri  = (int) $pdo->query("SELECT COUNT(*) FROM progres_materi WHERE status = 'selesai'")->fetchColumn();
$totalKuis    = (int) $pdo->query('SELECT COUNT(*) FROM riwayat_kuis')->fetchColumn();
$rataKuis     = $totalKuis > 0 ? (int) round((float) $pdo->query('SELECT AVG(skor) FROM riwayat_kuis')->fetchColumn()) : null;

/* ---------- Aktivitas 7 hari terakhir ---------- */
$hariNama = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$hari = [];
for ($i = 6; $i >= 0; $i--) {
    $ts = strtotime("-$i day");
    $hari[date('Y-m-d', $ts)] = ['label' => $hariNama[(int) date('w', $ts)], 'jumlah' => 0];
}
$mulai = array_key_first($hari) . ' 00:00:00';

$sql = "SELECT tgl, COUNT(*) AS n FROM (
            SELECT DATE(tanggal_kuis) AS tgl FROM riwayat_kuis WHERE tanggal_kuis >= :a
            UNION ALL
            SELECT DATE(tanggal_penilaian) FROM hasil_penilaian WHERE tanggal_penilaian >= :b
            UNION ALL
            SELECT DATE(tanggal_selesai) FROM progres_materi WHERE status = 'selesai' AND tanggal_selesai >= :c
            UNION ALL
            SELECT DATE(tanggal_update) FROM progres_checklist WHERE status = 1 AND tanggal_update >= :d
        ) x GROUP BY tgl";
$st = $pdo->prepare($sql);
$st->execute([':a' => $mulai, ':b' => $mulai, ':c' => $mulai, ':d' => $mulai]);
foreach ($st as $r) {
    if (isset($hari[$r['tgl']])) {
        $hari[$r['tgl']]['jumlah'] = (int) $r['n'];
    }
}
$maksHari = max(array_column($hari, 'jumlah'));
$skala = max(4, (int) (ceil($maksHari / 4) * 4));

/* ---------- Sebaran nilai kuis ---------- */
$tinggi = $sedang = $rendah = 0;
foreach ($pdo->query('SELECT skor FROM riwayat_kuis') as $r) {
    if ($r['skor'] >= 80)      $tinggi++;
    elseif ($r['skor'] >= 60)  $sedang++;
    else                       $rendah++;
}
$pct = fn(int $n) => $totalKuis > 0 ? (int) round($n / $totalKuis * 100) : 0;

/* ---------- Tabel pengguna ---------- */
$pengguna = $pdo->query(
    "SELECT u.nama,
            (SELECT COUNT(*) FROM progres_materi pm WHERE pm.id_user = u.id_user AND pm.status = 'selesai') AS materi,
            (SELECT COUNT(*) FROM progres_checklist pc WHERE pc.id_user = u.id_user AND pc.status = 1) AS checklist,
            (SELECT rk.skor FROM riwayat_kuis rk WHERE rk.id_user = u.id_user
              ORDER BY rk.tanggal_kuis DESC, rk.id_riwayat DESC LIMIT 1) AS skor_kuis
       FROM users u
      WHERE u.role = 'user'
      ORDER BY u.created_at DESC, u.id_user DESC
      LIMIT 20"
)->fetchAll();

layout_head('Admin Dashboard | AnakAman');
?>

  <header class="navbar">
    <a href="index.php" class="logo"><span class="logo-icon">A</span>AnakAman</a>

    <nav>
      <a href="index.php">Beranda</a>
      <a href="materi.php">Materi</a>
      <a href="checklist.php">Checklist</a>
      <a href="kuis.php">Kuis</a>
    </nav>

    <form method="post" action="logout.php" class="admin-logout-form">
      <?= csrf_field() ?>
      <button type="submit" class="nav-button active">Logout</button>
    </form>
  </header>

  <main class="admin-page">

    <section class="admin-heading">
      <div>
        <span class="section-label">ADMIN PANEL</span>
        <h1>Dashboard <span>Admin</span></h1>
        <p>
          Pantau aktivitas edukasi dan perkembangan penggunaan
          platform AnakAman.
        </p>
      </div>

      <div class="admin-profile">
        <div class="admin-avatar"><?= e(mb_strtoupper(mb_substr($admin['nama'], 0, 1))) ?></div>
        <div>
          <strong><?= e($admin['nama']) ?></strong>
          <span>Pengelola AnakAman</span>
        </div>
      </div>
    </section>

    <section class="admin-stat-grid">

      <div class="admin-stat-card">
        <div class="admin-stat-top">
          <span>Total Pengguna</span>
          <span class="admin-stat-icon">♙</span>
        </div>
        <strong><?= $totalUser ?></strong>
        <small>Pengguna terdaftar</small>
      </div>

      <div class="admin-stat-card">
        <div class="admin-stat-top">
          <span>Materi Dipelajari</span>
          <span class="admin-stat-icon">▤</span>
        </div>
        <strong><?= $totalMateri ?></strong>
        <small>Materi selesai dibaca</small>
      </div>

      <div class="admin-stat-card">
        <div class="admin-stat-top">
          <span>Kuis Diselesaikan</span>
          <span class="admin-stat-icon">✓</span>
        </div>
        <strong><?= $totalKuis ?></strong>
        <small>Total pengerjaan kuis</small>
      </div>

      <div class="admin-stat-card">
        <div class="admin-stat-top">
          <span>Rata-rata Nilai Kuis</span>
          <span class="admin-stat-icon">★</span>
        </div>
        <strong><?= $rataKuis ?? '-' ?></strong>
        <small>Dari skala 100</small>
      </div>

    </section>

    <section class="admin-main-grid">

      <div class="admin-panel">
        <div class="admin-panel-heading">
          <div>
            <h2>Aktivitas Pengguna</h2>
            <p>Penilaian, materi, checklist, dan kuis selama 7 hari terakhir.</p>
          </div>
        </div>

        <div class="admin-chart">
          <div class="chart-y-labels">
<?php for ($i = 4; $i >= 0; $i--): ?>
            <span><?= (int) ($skala * $i / 4) ?></span>
<?php endfor; ?>
          </div>

          <div class="chart-content">
            <div class="chart-grid-lines">
              <span></span>
              <span></span>
              <span></span>
              <span></span>
              <span></span>
            </div>

            <div class="chart-bars">
<?php foreach ($hari as $h): ?>
              <div class="chart-column">
                <div class="chart-bar" style="height: <?= round($h['jumlah'] / $skala * 100, 1) ?>%;" title="<?= (int) $h['jumlah'] ?> aktivitas"></div>
                <span><?= e($h['label']) ?></span>
              </div>
<?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="chart-legend">
          <span></span>
          Aktivitas pengguna
        </div>
      </div>

      <div class="admin-panel">
        <div class="admin-panel-heading">
          <div>
            <h2>Ringkasan Kuis</h2>
            <p>Hasil pengerjaan kuis pengguna.</p>
          </div>
        </div>

        <div class="quiz-summary">
          <div class="quiz-summary-score">
            <strong><?= $rataKuis ?? '-' ?></strong>
            <span>Rata-rata nilai</span>
          </div>

          <div class="quiz-summary-progress">
            <div class="summary-row">
              <span>Nilai 80–100</span>
              <strong><?= $pct($tinggi) ?>%</strong>
            </div>
            <div class="summary-track">
              <div style="width: <?= $pct($tinggi) ?>%;"></div>
            </div>

            <div class="summary-row">
              <span>Nilai 60–79</span>
              <strong><?= $pct($sedang) ?>%</strong>
            </div>
            <div class="summary-track">
              <div style="width: <?= $pct($sedang) ?>%;"></div>
            </div>

            <div class="summary-row">
              <span>Nilai di bawah 60</span>
              <strong><?= $pct($rendah) ?>%</strong>
            </div>
            <div class="summary-track">
              <div style="width: <?= $pct($rendah) ?>%;"></div>
            </div>
          </div>
        </div>
      </div>

    </section>

    <section class="admin-panel admin-table-panel">
      <div class="admin-panel-heading">
        <div>
          <h2>Aktivitas Edukasi</h2>
          <p>Ringkasan aktivitas pengguna terbaru di AnakAman.</p>
        </div>
      </div>

      <div class="admin-table-wrapper">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Nama Pengguna</th>
              <th>Materi</th>
              <th>Checklist</th>
              <th>Nilai Kuis</th>
              <th>Status</th>
            </tr>
          </thead>

          <tbody>
<?php if (!$pengguna): ?>
            <tr><td colspan="5">Belum ada pengguna terdaftar.</td></tr>
<?php endif; ?>
<?php foreach ($pengguna as $p):
    $aspek = ((int) $p['materi'] > 0) + ((int) $p['checklist'] > 0) + ($p['skor_kuis'] !== null);
    if ($aspek === 3)      { $kelas = 'status-complete'; $label = 'Aktif'; }
    elseif ($aspek > 0)    { $kelas = 'status-progress'; $label = 'Berjalan'; }
    else                   { $kelas = 'status-inactive'; $label = 'Belum aktif'; } ?>
            <tr>
              <td><?= e($p['nama']) ?></td>
              <td><?= (int) $p['materi'] ?> materi</td>
              <td><?= (int) $p['checklist'] ?>/<?= $totalChecklist ?></td>
              <td><?= $p['skor_kuis'] !== null ? (int) $p['skor_kuis'] : 'Belum ada' ?></td>
              <td><span class="status-badge <?= $kelas ?>"><?= $label ?></span></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>

<?php layout_footer('index.php'); ?>
</body>
</html>
