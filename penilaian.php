<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = require_login();
if ($user['role'] === 'admin') {
    redirect('admin.php');
}
$idUser = (int) $user['id_user'];

$soalList = db()->query('SELECT * FROM soal_penilaian ORDER BY id_soal')->fetchAll();
$error = '';
$jawabanLama = [];

/* ---------- Proses kirim jawaban ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jawabanLama = [];
    $total = 0;
    $maks = 0;
    $skorPerSoal = [];

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($soalList as $no => $soal) {
            $key = 'q' . $soal['id_soal'];
            $pilih = $_POST[$key] ?? '';
            $skorMap = ['A' => (int) $soal['skor_a'], 'B' => (int) $soal['skor_b'],
                        'C' => (int) $soal['skor_c'], 'D' => (int) $soal['skor_d']];
            $maks += max($skorMap);

            if (!isset($skorMap[$pilih])) {
                $error = 'Pertanyaan nomor ' . ($no + 1) . ' belum dijawab.';
                break;
            }
            $jawabanLama[$key] = $pilih;
            $skorPerSoal[$soal['id_soal']] = [$pilih, $skorMap[$pilih]];
            $total += $skorMap[$pilih];
        }
    }

    if ($error === '' && $maks > 0) {
        $skor = (int) round($total / $maks * 100);
        $fb = assessment_feedback($skor);

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO hasil_penilaian (id_user, total_skor, kategori_hasil, deskripsi) VALUES (?, ?, ?, ?)')
                ->execute([$idUser, $skor, $fb['kategori'], $fb['deskripsi']]);
            $idHasil = (int) $pdo->lastInsertId();

            $insJ = $pdo->prepare('INSERT INTO jawaban_penilaian (id_hasil, id_soal, jawaban_pengguna, skor_diperoleh) VALUES (?, ?, ?, ?)');
            foreach ($skorPerSoal as $idSoal => [$pilih, $nilai]) {
                $insJ->execute([$idHasil, $idSoal, $pilih, $nilai]);
            }
            $pdo->commit();
        } catch (Throwable $ex) {
            $pdo->rollBack();
            error_log('Gagal simpan penilaian: ' . $ex->getMessage());
            $error = 'Hasil penilaian gagal disimpan. Silakan coba lagi.';
        }

        if ($error === '') {
            redirect('penilaian.php?hasil=' . $idHasil);   // Post/Redirect/Get
        }
    }
}

/* ---------- Tampilkan hasil (?hasil=ID) ---------- */
$hasil = null;
if (isset($_GET['hasil'])) {
    $stmt = db()->prepare('SELECT * FROM hasil_penilaian WHERE id_hasil = ? AND id_user = ?');
    $stmt->execute([(int) $_GET['hasil'], $idUser]);
    $hasil = $stmt->fetch() ?: null;
}

/* ---------- Kelompok pertanyaan (berdasarkan urutan soal) ---------- */
$grupDef = [
    ['Perangkat dan Pengawasan', 'Penggunaan perangkat digital anak sehari-hari.', 3],
    ['Privasi dan Keamanan Akun', 'Perlindungan data pribadi dan akun anak.', 2],
    ['Interaksi dan Risiko Digital', 'Kesiapan anak menghadapi ancaman di internet.', 3],
    ['Pendampingan Orang Tua', 'Komunikasi dan pendampingan aktivitas digital anak.', 2],
];
$grup = [];
$offset = 0;
foreach ($grupDef as [$judul, $desk, $jumlah]) {
    $isi = array_slice($soalList, $offset, $jumlah, true);
    if ($isi) {
        $grup[] = [$judul, $desk, $isi];
    }
    $offset += $jumlah;
}
if ($offset < count($soalList)) {
    $grup[] = ['Pertanyaan Lainnya', 'Pertanyaan tambahan.', array_slice($soalList, $offset, null, true)];
}

layout_head('Penilaian Awal - AnakAman');
?>

<header class="navbar">
    <a href="index.php" class="logo"><span class="logo-icon">A</span>AnakAman</a>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="materi.php">Materi</a>
        <a href="checklist.php">Checklist</a>
        <a href="kuis.php">Kuis</a>
    </nav>
    <a href="dashboard.php" class="nav-button">Dashboard</a>
</header>

<main class="assessment-page">
    <section class="assessment-heading">
        <span class="assessment-label">PENILAIAN AWAL</span>
        <h1>Seberapa Aman Aktivitas Digital Anak?</h1>
        <p>
            Jawab pertanyaan berikut sesuai kondisi keluarga saat ini.
            Hasilnya akan membantu mengetahui hal-hal yang perlu ditingkatkan
            untuk menjaga keamanan anak di dunia digital.
        </p>
        <div class="assessment-info">
            <span><?= count($soalList) ?> pertanyaan</span>
            <span>•</span>
            <span>Sekitar 3–5 menit</span>
        </div>
    </section>

<?php if ($hasil === null): ?>
<?php if ($error !== ''): ?>
    <p class="profile-message error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<?php if (!$soalList): ?>
    <p class="profile-message error">Soal penilaian belum tersedia. Import <code>database/seed.sql</code> terlebih dahulu.</p>
<?php else: ?>
    <form id="assessmentForm" method="post" action="penilaian.php">
        <?= csrf_field() ?>
<?php $nomor = 0; foreach ($grup as [$judul, $desk, $isi]): ?>
        <section class="assessment-group">
            <h2><?= e($judul) ?></h2>
            <p class="assessment-description"><?= e($desk) ?></p>

<?php foreach ($isi as $soal): $nomor++; $name = 'q' . $soal['id_soal']; ?>
            <div class="assessment-question">
                <h3><?= $nomor ?>. <?= e($soal['pertanyaan']) ?></h3>
<?php foreach (['A', 'B', 'C', 'D'] as $huruf):
        $teks = $soal['pilihan_' . strtolower($huruf)];
        if (trim((string) $teks) === '') continue; ?>
                <label><input type="radio" name="<?= e($name) ?>" value="<?= $huruf ?>"<?= ($jawabanLama[$name] ?? '') === $huruf ? ' checked' : '' ?> required> <?= e($teks) ?></label>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>
        </section>
<?php endforeach; ?>

        <div class="assessment-submit">
            <p>Pastikan semua pertanyaan sudah dijawab sebelum melihat hasil penilaian.</p>
            <button type="submit" class="btn-primary">Lihat Hasil Penilaian →</button>
        </div>
    </form>
<?php endif; ?>

<?php else:
    $fb = assessment_feedback((int) $hasil['total_skor']); ?>
    <section id="assessmentResult" class="assessment-result">
        <span class="assessment-label">HASIL PENILAIAN</span>
        <h2>Hasil Keamanan Digital Keluarga</h2>
        <div class="assessment-score" id="assessmentScore"><?= (int) $hasil['total_skor'] ?></div>
        <h3 id="assessmentCategory"><?= e($hasil['kategori_hasil']) ?></h3>
        <p id="assessmentDescription"><?= e($hasil['deskripsi']) ?></p>

        <div class="assessment-recommendation">
            <h3>Rekomendasi untuk Keluarga</h3>
            <ul id="assessmentRecommendations">
<?php foreach ($fb['rekomendasi'] as $r): ?>
                <li><?= e($r) ?></li>
<?php endforeach; ?>
            </ul>
        </div>

        <a href="dashboard.php" class="btn-primary">Lanjut ke Dashboard →</a>
        <a href="penilaian.php" class="btn-secondary">Ulangi Penilaian</a>
    </section>
<?php endif; ?>
</main>

<?php layout_footer('index.php'); ?>
</body>
</html>
