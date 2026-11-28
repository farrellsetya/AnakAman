<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = require_assessment();
$idUser = (int) $user['id_user'];
$pdo = db();

$materiList = $pdo->query('SELECT id_materi, judul, kategori, deskripsi, isi_materi, gambar FROM materi ORDER BY id_materi')->fetchAll();

$st = $pdo->prepare("SELECT id_materi FROM progres_materi WHERE id_user = ? AND status = 'selesai'");
$st->execute([$idUser]);
$sudahBaca = array_flip(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)));

// Tampilan kartu (kelas warna + emoji) menurut kategori
$tampilan = [
    'Game Online'      => ['image-game', '🎮'],
    'YouTube'          => ['image-youtube', '▶️'],
    'Privasi Digital'  => ['image-privacy', '🔐'],
    'Cyberbullying'    => ['image-bullying', '💬'],
    'Penipuan Digital' => ['image-scam', '💳'],
    'Media Sosial'     => ['image-social', '📱'],
];

// Data isi materi untuk modal (isi_materi dikelola admin/seed -> HTML tepercaya)
$dataModal = [];
foreach ($materiList as $m) {
    $dataModal[$m['id_materi']] = [
        'id'       => (int) $m['id_materi'],
        'kategori' => $m['kategori'],
        'judul'    => $m['judul'],
        'isi'      => $m['isi_materi'],
        'selesai'  => isset($sudahBaca[(int) $m['id_materi']]),
    ];
}

layout_head('Materi Edukasi - AnakAman', '', true);
layout_navbar_app('materi');
?>

    <main>

        <section class="materi-hero">
            <span class="tag">Pusat Edukasi AnakAman</span>
            <h1>Kenali Risiko, <span>Lindungi Anak.</span></h1>
            <p>
                Pelajari berbagai risiko di dunia digital dan temukan
                cara sederhana untuk melindungi anak saat menggunakan internet.
            </p>
        </section>

        <section class="materi-section">

            <div class="materi-heading">
                <div>
                    <h2>Materi Pembelajaran</h2>
                    <p>Pilih topik yang ingin kamu pelajari.</p>
                </div>
                <span class="materi-count"><?= count($materiList) ?> Materi</span>
            </div>

<?php if (!$materiList): ?>
            <p class="profile-message error">Materi belum tersedia. Import <code>database/seed.sql</code> terlebih dahulu.</p>
<?php endif; ?>

            <div class="materi-grid">
<?php foreach ($materiList as $m):
    [$kelas, $emoji] = $tampilan[$m['kategori']] ?? ['image-game', '📖'];
    $punyaFoto = trim((string) $m['gambar']) !== ''; ?>

                <article class="materi-card" data-materi="<?= (int) $m['id_materi'] ?>">
                    <div class="materi-image <?= $kelas ?><?= $punyaFoto ? ' has-photo' : '' ?>"<?= $punyaFoto ? ' style="background-image:url(\'' . e($m['gambar']) . '\')"' : '' ?>>
<?php if (!$punyaFoto): ?>
                        <span><?= $emoji ?></span>
<?php endif; ?>
                    </div>
                    <div class="materi-content">
                        <span class="materi-category"><?= e($m['kategori']) ?></span>
<?php if (isset($sudahBaca[(int) $m['id_materi']])): ?>
                        <span class="materi-done-badge">✓ Sudah dibaca</span>
<?php endif; ?>
                        <h3><?= e($m['judul']) ?></h3>
                        <p><?= e($m['deskripsi']) ?></p>
                        <button type="button" onclick="bukaMateri(<?= (int) $m['id_materi'] ?>)">Pelajari Materi</button>
                    </div>
                </article>
<?php endforeach; ?>

            </div>
        </section>

        <section class="materi-tips">
            <div class="tips-icon">💡</div>
            <div>
                <h3>Ingat, Pendampingan Orang Tua Itu Penting!</h3>
                <p>
                    Jangan hanya membatasi penggunaan perangkat.
                    Ajak anak berdiskusi agar mereka memahami cara
                    menjaga diri saat berada di dunia digital.
                </p>
            </div>
        </section>

    </main>

    <!-- Modal Detail Materi -->
    <div class="modal-overlay" id="materiModal">
        <div class="modal-content">
            <button type="button" class="modal-close" onclick="tutupMateri()">×</button>
            <span class="tag" id="detailKategori">Materi Edukasi</span>
            <h2 id="detailJudul"></h2>
            <div id="detailIsi"></div>
            <button type="button" class="btn-primary modal-done" onclick="selesaiMateri()">Selesai Membaca</button>
        </div>
    </div>

<?php layout_footer('dashboard.php'); ?>

    <script id="dataMateri" type="application/json"><?= json_encode($dataModal, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="js/materi.js"></script>
</body>
</html>
