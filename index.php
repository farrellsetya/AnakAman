<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

$user = current_user();
$targetLogin = $user ? ($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php') : 'login.php';

layout_head('AnakAman - Keamanan Digital Anak');
?>

<!-- Navbar -->
    <header class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">A</span>
            AnakAman
        </a>

        <a href="<?= $targetLogin ?>" class="nav-button"><?= $user ? 'Dashboard' : 'Masuk' ?></a>
    </header>

    <!-- Hero -->
    <main>
        <section class="hero">
            <div class="hero-content">
                <span class="tag">#KeluargaAmanDigital</span>

                <h1>
                    Dampingi Anak,<br>
                    <span>Lindungi Dunia Digitalnya.</span>
                </h1>

                <p>
                    Kenali risiko dunia digital dan pelajari cara
                    melindungi anak saat menggunakan internet.
                    Mulai dari langkah sederhana bersama AnakAman.
                </p>

                <div class="hero-buttons">
                    <a href="<?= $targetLogin ?>" class="btn-primary">
                        Mulai Sekarang 
                    </a>
                    <a href="register.php" class="btn-secondary">
                        Daftar untuk Mulai
                    </a>
                </div>

                <div class="hero-info">
                    <div>
                        <strong>5 Menit</strong>
                        <span>Belajar singkat</span>
                    </div>
                    <div>
                        <strong>Praktis</strong>
                        <span>Mudah dipahami</span>
                    </div>
                    <div>
                        <strong>Gratis</strong>
                        <span>Akses edukasi</span>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=900"
                    alt="Anak menggunakan perangkat digital">
            </div>
        </section>

        <!-- Features -->
        <section class="features">
            <div class="section-heading">
                <span class="tag">Fitur AnakAman</span>
                <h2>Belajar Melindungi Anak dengan Mudah</h2>
                <p>Berbagai fitur untuk membantu orang tua memahami keamanan digital.</p>
            </div>

            <div class="feature-grid">
                <a href="<?= $targetLogin ?>" class="feature-card">
                    <div class="feature-icon green">📚</div>
                    <h3>Materi Edukasi</h3>
                    <p>Pelajari risiko internet, game online, media sosial, dan perundungan digital.</p>
                    <span>Pelajari materi </span>
                </a>

                <a href="<?= $targetLogin ?>" class="feature-card">
                    <div class="feature-icon orange">🛡️</div>
                    <h3>Checklist Keamanan</h3>
                    <p>Panduan pengaturan kontrol orang tua, privasi, dan pembatasan konten.</p>
                    <span>Buka checklist </span>
                </a>

                <a href="<?= $targetLogin ?>" class="feature-card">
                    <div class="feature-icon purple">📝</div>
                    <h3>Kuis & Simulasi</h3>
                    <p>Uji pemahaman melalui pertanyaan dan simulasi kasus sehari-hari.</p>
                    <span>Mulai kuis </span>
                </a>

                <a href="<?= $targetLogin ?>" class="feature-card">
                    <div class="feature-icon blue">📊</div>
                    <h3>Skor Keamanan</h3>
                    <p>Ketahui tingkat keamanan digital keluarga dan rekomendasi perbaikannya.</p>
                    <span>Lihat dashboard </span>
                </a>
            </div>
        </section>

        <!-- Awareness -->
        <section class="awareness">
            <div>
                <span class="tag">Kenali Risikonya</span>
                <h2>Dunia Digital Punya Risiko yang Perlu Diwaspadai</h2>
                <p>
                    Internet memberikan banyak manfaat bagi anak.
                    Namun, tanpa pendampingan yang tepat, ada berbagai
                    risiko yang dapat mengancam keamanan mereka.
                </p>
                <a href="<?= $targetLogin ?>" class="btn-primary">Kenali Risikonya</a>
            </div>

            <div class="risk-list">
                <div class="risk-item">
                    <span>🎮</span>
                    <div>
                        <strong>Game Online</strong>
                        <p>Interaksi dengan orang asing dan penipuan top-up.</p>
                    </div>
                </div>

                <div class="risk-item">
                    <span>📱</span>
                    <div>
                        <strong>Media Sosial</strong>
                        <p>Privasi akun dan penyalahgunaan data pribadi.</p>
                    </div>
                </div>

                <div class="risk-item">
                    <span>💬</span>
                    <div>
                        <strong>Cyberbullying</strong>
                        <p>Perundungan dan komentar negatif di internet.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta">
            <h2>Sudahkah Keluarga Anda Aman di Dunia Digital?</h2>
            <p>Mulai periksa dan tingkatkan keamanan digital keluarga bersama AnakAman.</p>
            <a href="<?= $targetLogin ?>" class="btn-light">
                Mulai Periksa Keamanan 
            </a>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <a href="index.php" class="logo">
            <span class="logo-icon">A</span>
            AnakAman
        </a>
        <p>Platform edukasi keamanan digital anak untuk orang tua.</p>
        <span>© 2026 AnakAman. All rights reserved.</span>
    </footer>

</body>
</html>
