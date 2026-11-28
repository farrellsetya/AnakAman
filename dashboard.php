<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = require_assessment();
$idUser = (int) $user['id_user'];
$pdo = db();

/* ---------- Ambil data dari database ---------- */
$hasilAwal = latest_assessment($idUser);
$totalChecklist = total_checklist();
$jumlahChecklist = checklist_done_count($idUser);
$persenChecklist = min(100, (int) round($jumlahChecklist / $totalChecklist * 100));

$kuis = latest_quiz($idUser);
$sudahKuis = $kuis !== null;
$skorKuis = $sudahKuis ? (int) $kuis['skor'] : null;
$jumlahBenar = 0;
$jumlahSalah = 0;
if ($sudahKuis) {
    $st = $pdo->prepare('SELECT COUNT(*) FROM jawaban_kuis WHERE id_riwayat = ? AND benar = 1');
    $st->execute([$kuis['id_riwayat']]);
    $jumlahBenar = (int) $st->fetchColumn();
    $jumlahSalah = max(0, (int) $kuis['total_soal'] - $jumlahBenar);
}

/* ---------- Skor aktivitas sementara ---------- */
$komponen = [];
if ($jumlahChecklist > 0) $komponen[] = $persenChecklist;
if ($sudahKuis)           $komponen[] = $skorKuis;
$skorKeseluruhan = $komponen ? (int) round(array_sum($komponen) / count($komponen)) : 0;

if (!$komponen) {
    $deskripsiSkor = 'Mulai checklist dan kuis untuk melihat perkembangan.';
} elseif ($skorKeseluruhan >= 80) {
    $deskripsiSkor = 'Bagus! Terus pertahankan kebiasaan digital yang aman.';
} elseif ($skorKeseluruhan >= 50) {
    $deskripsiSkor = 'Perkembangan sudah terlihat. Masih ada beberapa hal yang perlu ditingkatkan.';
} else {
    $deskripsiSkor = 'Ayo tingkatkan pemahaman dan langkah perlindungan digital anak.';
}

if ($jumlahChecklist === 0) {
    $pesanChecklist = 'Belum ada checklist yang diselesaikan. Mulai periksa keamanan perangkat dan akun anak.';
} elseif ($persenChecklist === 100) {
    $pesanChecklist = 'Hebat! Semua checklist keamanan sudah diselesaikan.';
} else {
    $pesanChecklist = "$jumlahChecklist dari $totalChecklist langkah sudah dilakukan. Lanjutkan checklist yang masih tersisa.";
}

/* ---------- Rekomendasi ---------- */
$rekomendasi = [];
if ($hasilAwal && (int) $hasilAwal['total_skor'] < 60) {
    $rekomendasi[] = ['Tindak lanjuti hasil penilaian awal',
        'Mulai dari langkah dasar keamanan perangkat, privasi akun, dan pendampingan aktivitas digital anak.',
        'checklist.php', 'Mulai'];
}
if ($persenChecklist < 100) {
    $rekomendasi[] = ['Lengkapi checklist keamanan',
        'Periksa pengaturan perangkat, privasi, dan aktivitas digital anak.', 'checklist.php', 'Lanjutkan'];
}
if (!$sudahKuis || $skorKuis < 80) {
    $rekomendasi[] = ['Tingkatkan pemahaman keamanan digital',
        'Pelajari materi dan kerjakan kuis untuk menguji pemahaman.', 'kuis.php', 'Kerjakan'];
}
if (!$rekomendasi) {
    $rekomendasi[] = ['Pertahankan kebiasaan digital yang aman',
        'Tetap dampingi anak dan periksa pengaturan keamanan secara berkala.', 'materi.php', 'Pelajari'];
}
$rekomendasi[] = ['Pelajari risiko di dunia digital',
    'Kenali risiko game online, media sosial, penipuan, dan cyberbullying.', 'materi.php', 'Baca'];

/* ---------- Aktivitas terakhir (dirangkai dari tabel yang ada) ---------- */
$aktivitas = [];

$st = $pdo->prepare('SELECT tanggal_penilaian AS tgl, total_skor FROM hasil_penilaian WHERE id_user = ? ORDER BY tanggal_penilaian DESC LIMIT 10');
$st->execute([$idUser]);
foreach ($st as $r) {
    $aktivitas[] = ['Menyelesaikan penilaian awal', 'Skor penilaian ' . (int) $r['total_skor'] . '/100', $r['tgl']];
}

$st = $pdo->prepare('SELECT tanggal_kuis AS tgl, skor FROM riwayat_kuis WHERE id_user = ? ORDER BY tanggal_kuis DESC LIMIT 10');
$st->execute([$idUser]);
foreach ($st as $r) {
    $aktivitas[] = ['Menyelesaikan kuis keamanan digital', 'Menyelesaikan kuis dengan nilai ' . (int) $r['skor'] . '/100', $r['tgl']];
}

$st = $pdo->prepare('SELECT MAX(tanggal_update) FROM progres_checklist WHERE id_user = ?');
$st->execute([$idUser]);
if ($tglChecklist = $st->fetchColumn()) {
    $aktivitas[] = ['Memperbarui checklist keamanan',
        "$jumlahChecklist dari $totalChecklist langkah keamanan telah diselesaikan", $tglChecklist];
}

$st = $pdo->prepare(
    "SELECT m.judul, p.tanggal_selesai AS tgl FROM progres_materi p
     JOIN materi m ON m.id_materi = p.id_materi
     WHERE p.id_user = ? AND p.status = 'selesai' AND p.tanggal_selesai IS NOT NULL
     ORDER BY p.tanggal_selesai DESC LIMIT 10"
);
$st->execute([$idUser]);
foreach ($st as $r) {
    $aktivitas[] = ['Menyelesaikan membaca materi', $r['judul'], $r['tgl']];
}

usort($aktivitas, fn($a, $b) => strtotime($b[2]) <=> strtotime($a[2]));
$aktivitas = array_slice($aktivitas, 0, 10);

layout_head('Dashboard Orang Tua | AnakAman');
layout_navbar_app('dashboard');
?>

  <main class="dashboard-page">

    <section class="dashboard-heading">
      <div>
        <span class="section-label">DASHBOARD ORANG TUA</span>
        <h1>Pantau Perkembangan <span>Keamanan Digital</span></h1>
        <p>
          Lihat perkembangan dan evaluasi langkah yang sudah dilakukan
          untuk menjaga anak tetap aman saat menggunakan internet.
        </p>
      </div>
      <div class="dashboard-date">
        <span id="tanggalHariIni"><?= e(tanggal_id(time(), true)) ?></span>
        <strong>Selamat datang, <?= e(strtok($user['nama'], ' ')) ?>!</strong>
      </div>
    </section>

    <section class="score-overview">
      <div class="score-main">
        <div>
          <span class="score-caption">Skor Aktivitas Sementara</span>
          <div class="score-number">
            <strong id="overallScore"><?= $skorKeseluruhan ?></strong>
            <span>/ 100</span>
          </div>
          <p id="scoreDescription"><?= e($deskripsiSkor) ?></p>
        </div>
        <div class="score-circle" id="scoreCircle" style="background: conic-gradient(#91B69A <?= $skorKeseluruhan * 3.6 ?>deg, #385747 0deg);">
          <span id="scoreCircleText"><?= $skorKeseluruhan ?>%</span>
        </div>
      </div>
      <div class="score-note">
        <span>ⓘ</span>
        Skor ini dihitung dari progres checklist dan hasil kuis terakhir.
      </div>
    </section>

    <!-- HASIL PENILAIAN AWAL -->
    <section class="dashboard-assessment">
      <div class="assessment-dashboard-heading">
        <div>
          <span class="section-label">PENILAIAN AWAL</span>
          <h2>Keamanan Digital Keluarga</h2>
          <p>Hasil evaluasi awal berdasarkan jawaban yang telah diberikan.</p>
        </div>
        <a href="penilaian.php" class="assessment-repeat">Ulangi Penilaian</a>
      </div>

      <div class="assessment-dashboard-content">
        <div class="assessment-dashboard-score">
          <strong id="dashboardAssessmentScore"><?= $hasilAwal ? (int) $hasilAwal['total_skor'] : 0 ?></strong>
          <span>/ 100</span>
        </div>

        <div class="assessment-dashboard-info">
<?php if ($hasilAwal): ?>
          <span class="assessment-category" id="dashboardAssessmentCategory"><?= e($hasilAwal['kategori_hasil']) ?></span>
          <p id="dashboardAssessmentDescription">Hasil ini menunjukkan kondisi awal keamanan digital keluarga berdasarkan jawaban yang diberikan.</p>
          <small id="dashboardAssessmentDate">Terakhir dinilai: <?= e(tanggal_id($hasilAwal['tanggal_penilaian'])) ?></small>
<?php else: ?>
          <span class="assessment-category" id="dashboardAssessmentCategory">Belum ada penilaian</span>
          <p id="dashboardAssessmentDescription">Silakan lakukan penilaian awal untuk mengetahui kondisi keamanan digital keluarga.</p>
          <small id="dashboardAssessmentDate"></small>
<?php endif; ?>
        </div>
      </div>
    </section>

    <section class="dashboard-stats">
      <div class="dashboard-stat-card">
        <div class="stat-icon">✓</div>
        <div>
          <span>Checklist Selesai</span>
          <strong id="checklistCount"><?= $jumlahChecklist ?>/<?= $totalChecklist ?></strong>
          <small id="checklistPercent"><?= $persenChecklist ?>% telah diselesaikan</small>
        </div>
      </div>

      <div class="dashboard-stat-card">
        <div class="stat-icon">★</div>
        <div>
          <span>Nilai Kuis Terakhir</span>
          <strong id="quizScore"><?= $sudahKuis ? $skorKuis . '/100' : 'Belum ada' ?></strong>
          <small id="quizDescription"><?= $sudahKuis ? 'Nilai kuis terakhir' : 'Belum mengerjakan kuis' ?></small>
        </div>
      </div>

      <div class="dashboard-stat-card">
        <div class="stat-icon">◎</div>
        <div>
          <span>Jawaban Benar</span>
          <strong id="correctCount"><?= $jumlahBenar ?></strong>
          <small id="wrongCount"><?= $sudahKuis ? $jumlahSalah . ' jawaban salah' : 'Belum ada hasil kuis' ?></small>
        </div>
      </div>
    </section>

    <section class="dashboard-content">
      <div class="dashboard-main-column">

        <div class="dashboard-panel">
          <div class="panel-heading">
            <div>
              <h2>Perkembangan Checklist</h2>
              <p>Langkah keamanan yang sudah dilakukan.</p>
            </div>
            <a href="checklist.php">Lihat checklist</a>
          </div>

          <div class="progress-detail">
            <div class="progress-detail-info">
              <span>Progres keseluruhan</span>
              <strong id="detailChecklistPercent"><?= $persenChecklist ?>%</strong>
            </div>
            <div class="progress-track">
              <div class="progress-track-fill" id="detailChecklistBar" style="width: <?= $persenChecklist ?>%;"></div>
            </div>
            <p id="checklistMessage"><?= e($pesanChecklist) ?></p>
          </div>
        </div>

        <div class="dashboard-panel">
          <div class="panel-heading">
            <div>
              <h2>Rekomendasi untuk Orang Tua</h2>
              <p>Beberapa langkah yang bisa dilakukan selanjutnya.</p>
            </div>
          </div>

          <div class="recommendation-list" id="recommendationList">
<?php foreach ($rekomendasi as $i => [$judul, $desk, $link, $tombol]): ?>
            <div class="recommendation-item">
              <span class="recommendation-icon"><?= $i + 1 ?></span>
              <div>
                <strong><?= e($judul) ?></strong>
                <p><?= e($desk) ?></p>
              </div>
              <a href="<?= e($link) ?>"><?= e($tombol) ?></a>
            </div>
<?php endforeach; ?>
          </div>
        </div>

      </div>

      <aside class="dashboard-side-column">
        <div class="dashboard-panel activity-panel">
          <div class="panel-heading">
            <div>
              <h2>Aktivitas Terakhir</h2>
              <p>Catatan aktivitas di AnakAman.</p>
            </div>
          </div>
          <div id="activityList" class="activity-list">
<?php if (!$aktivitas): ?>
            <p class="empty-activity">Belum ada aktivitas. Mulai checklist atau kerjakan kuis terlebih dahulu.</p>
<?php else: foreach ($aktivitas as [$judul, $detail, $tgl]): ?>
            <div class="activity-item">
              <span class="activity-dot"></span>
              <div>
                <strong><?= e($judul) ?></strong>
                <span><?= e($detail) ?> • <?= e(tanggal_id($tgl)) ?></span>
              </div>
            </div>
<?php endforeach; endif; ?>
          </div>
        </div>

        <div class="dashboard-cta">
          <span class="cta-icon">♡</span>
          <h3>Keamanan anak dimulai dari pendampingan orang tua.</h3>
          <p>
            Luangkan waktu untuk memahami aktivitas digital anak dan
            bangun kebiasaan internet yang aman.
          </p>
          <a href="materi.php">Baca Materi</a>
        </div>
      </aside>
    </section>

  </main>

<?php layout_footer('dashboard.php'); ?>
</body>
</html>
