<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const TOTAL_CHECKLIST_FALLBACK = 12;

/* ---------- Umum ---------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function tanggal_id($datetime, bool $withWeekday = false): string
{
    if (!$datetime) {
        return '';
    }
    $ts = is_numeric($datetime) ? (int) $datetime : strtotime((string) $datetime);
    if (!$ts) {
        return '';
    }
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $teks  = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $withWeekday ? $hari[(int) date('w', $ts)] . ', ' . $teks : $teks;
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/* ---------- Autentikasi ---------- */

function current_user(): ?array
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    if (empty($_SESSION['id_user'])) {
        return $cache = null;
    }
    $stmt = db()->prepare('SELECT id_user, nama, email, role, created_at FROM users WHERE id_user = ?');
    $stmt->execute([$_SESSION['id_user']]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['id_user']);
        return $cache = null;
    }
    return $cache = $user;
}

function login_user(int $idUser): void
{
    session_regenerate_id(true);
    $_SESSION['id_user'] = $idUser;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        redirect('login.php');
    }
    return $user;
}

function latest_assessment(int $idUser): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM hasil_penilaian WHERE id_user = ? ORDER BY tanggal_penilaian DESC, id_hasil DESC LIMIT 1'
    );
    $stmt->execute([$idUser]);
    return $stmt->fetch() ?: null;
}

/** Wajib login DAN sudah mengisi penilaian awal. */
function require_assessment(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin' && !latest_assessment((int) $user['id_user'])) {
        redirect('penilaian.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Akses ditolak. Halaman ini hanya untuk admin.');
    }
    return $user;
}

/* ---------- Data bantu ---------- */

function total_checklist(): int
{
    $n = (int) db()->query('SELECT COUNT(*) FROM item_checklist')->fetchColumn();
    return $n > 0 ? $n : TOTAL_CHECKLIST_FALLBACK;
}

function checklist_done_count(int $idUser): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM progres_checklist WHERE id_user = ? AND status = 1');
    $stmt->execute([$idUser]);
    return (int) $stmt->fetchColumn();
}

function latest_quiz(int $idUser): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM riwayat_kuis WHERE id_user = ? ORDER BY tanggal_kuis DESC, id_riwayat DESC LIMIT 1'
    );
    $stmt->execute([$idUser]);
    return $stmt->fetch() ?: null;
}

/** Kategori + rekomendasi penilaian awal berdasarkan skor 0-100. */
function assessment_feedback(int $skor): array
{
    if ($skor >= 80) {
        return [
            'kategori'  => 'Baik',
            'deskripsi' => 'Keluarga sudah menerapkan banyak langkah keamanan digital. Pertahankan kebiasaan baik ini dan lakukan pemeriksaan secara berkala.',
            'rekomendasi' => [
                'Pertahankan pengawasan terhadap aktivitas digital anak.',
                'Periksa kembali pengaturan privasi dan keamanan akun secara berkala.',
                'Terus ajak anak berdiskusi tentang pengalaman mereka di internet.',
            ],
        ];
    }
    if ($skor >= 60) {
        return [
            'kategori'  => 'Cukup',
            'deskripsi' => 'Keamanan digital keluarga sudah mulai diterapkan, tetapi masih ada beberapa hal yang perlu ditingkatkan.',
            'rekomendasi' => [
                'Terapkan batas waktu penggunaan perangkat secara konsisten.',
                'Periksa pengaturan privasi akun dan aplikasi anak.',
                'Berikan pemahaman tentang penipuan digital, OTP, dan data pribadi.',
            ],
        ];
    }
    if ($skor >= 40) {
        return [
            'kategori'  => 'Perlu Ditingkatkan',
            'deskripsi' => 'Masih terdapat beberapa aspek keamanan digital yang perlu diperhatikan agar anak lebih terlindungi saat menggunakan internet.',
            'rekomendasi' => [
                'Aktifkan kunci layar dan fitur kontrol orang tua pada perangkat anak.',
                'Mulai dampingi aktivitas anak saat bermain game dan mengakses media sosial.',
                'Ajarkan anak untuk tidak membagikan data pribadi, kata sandi, atau kode OTP.',
            ],
        ];
    }
    return [
        'kategori'  => 'Perlu Perhatian Khusus',
        'deskripsi' => 'Perlindungan aktivitas digital anak masih perlu mendapat perhatian. Mulailah dari langkah-langkah keamanan dasar.',
        'rekomendasi' => [
            'Atur kunci layar dan aktifkan fitur kontrol orang tua.',
            'Dampingi anak saat menggunakan internet dan mengenali aplikasi yang digunakan.',
            'Jelaskan bahaya membagikan data pribadi, kata sandi, dan kode OTP.',
            'Bangun komunikasi agar anak berani bercerita ketika mengalami masalah di internet.',
        ],
    ];
}
