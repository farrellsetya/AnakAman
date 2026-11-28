<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = require_assessment();
$idUser = (int) $user['id_user'];
$pdo = db();

$kategori = $pdo->query('SELECT * FROM kategori_checklist ORDER BY id_kategori')->fetchAll();
$itemRows = $pdo->query('SELECT * FROM item_checklist ORDER BY id_kategori, id_item')->fetchAll();

$itemPerKategori = [];
foreach ($itemRows as $it) {
    $itemPerKategori[$it['id_kategori']][] = $it;
}

$st = $pdo->prepare('SELECT id_item FROM progres_checklist WHERE id_user = ? AND status = 1');
$st->execute([$idUser]);
$selesai = array_flip(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)));

$total = count($itemRows);
$jumlahSelesai = count(array_intersect_key($selesai, array_flip(array_column($itemRows, 'id_item'))));
$persen = $total > 0 ? (int) round($jumlahSelesai / $total * 100) : 0;
$status = $persen === 100 ? 'Semua selesai' : ($persen >= 75 ? 'Hampir selesai' : ($persen >= 25 ? 'Sedang berjalan' : 'Belum dimulai'));

$ikon = [1 => '🔐', 2 => '🛡️', 3 => '👨‍👩‍👧'];

layout_head('Checklist Keamanan - AnakAman', '', true);
layout_navbar_app('checklist');
?>

    <main>

        <!-- Header -->
        <section class="checklist-hero">
            <span class="tag">Periksa Keamanan Keluarga</span>
            <h1>Pastikan Anak <span>Aman di Internet.</span></h1>
            <p>
                Ikuti daftar pemeriksaan berikut untuk membantu
                memastikan pengaturan keamanan digital anak sudah diterapkan.
            </p>
        </section>

        <section class="checklist-container">

            <div class="progress-card">
                <div class="progress-top">
                    <div>
                        <h2>Progres Keamanan Digital</h2>
                        <p>Selesaikan checklist untuk meningkatkan perlindungan anak.</p>
                    </div>
                    <strong id="progressPercent"><?= $persen ?>%</strong>
                </div>

                <div class="progress-bar">
                    <div id="progressFill" style="width: <?= $persen ?>%;"></div>
                </div>

                <div class="progress-bottom">
                    <span id="completedCount"><?= $jumlahSelesai ?> dari <?= $total ?> selesai</span>
                    <span id="progressStatus"><?= e($status) ?></span>
                </div>
            </div>

<?php if (!$itemRows): ?>
            <p class="profile-message error">Item checklist belum tersedia. Import <code>database/seed.sql</code> terlebih dahulu.</p>
<?php endif; ?>

<?php foreach ($kategori as $kat):
    if (empty($itemPerKategori[$kat['id_kategori']])) continue; ?>
            <div class="checklist-group">
                <div class="checklist-group-heading">
                    <span class="check-icon"><?= $ikon[(int) $kat['id_kategori']] ?? '✅' ?></span>
                    <div>
                        <h3><?= e($kat['nama_kategori']) ?></h3>
                        <p><?= e($kat['deskripsi']) ?></p>
                    </div>
                </div>

<?php foreach ($itemPerKategori[$kat['id_kategori']] as $it): ?>
                <label class="checklist-item">
                    <input type="checkbox" class="security-check" data-id="<?= (int) $it['id_item'] ?>"<?= isset($selesai[(int) $it['id_item']]) ? ' checked' : '' ?>>
                    <span class="custom-check"></span>
                    <div>
                        <strong><?= e($it['nama_item']) ?></strong>
                        <p><?= e($it['deskripsi']) ?></p>
                    </div>
                </label>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>

            <div class="checklist-action">
                <div>
                    <h3>Sudah menyelesaikan pemeriksaan?</h3>
                    <p>Hasil checklist akan disimpan dan dapat dilihat kembali.</p>
                </div>
                <button type="button" class="btn-primary" onclick="selesaiChecklist()">Simpan Progres</button>
            </div>

        </section>

        <section class="checklist-note">
            <span>💡</span>
            <div>
                <strong>Catatan untuk Orang Tua</strong>
                <p>
                    Checklist ini merupakan panduan pemeriksaan mandiri.
                    Centang hanya pengaturan atau kebiasaan yang benar-benar
                    sudah diterapkan dalam keluarga.
                </p>
            </div>
        </section>

    </main>

<?php layout_footer('dashboard.php'); ?>
    <script src="js/checklist.js"></script>
</body>
</html>
