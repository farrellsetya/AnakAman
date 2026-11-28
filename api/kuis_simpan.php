<?php
require_once __DIR__ . '/../includes/functions.php';

$user = current_user();
if (!$user) {
    json_response(['ok' => false, 'pesan' => 'Sesi berakhir. Silakan login kembali.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'pesan' => 'Metode tidak diizinkan.'], 405);
}
if (!csrf_valid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    json_response(['ok' => false, 'pesan' => 'Token tidak valid.'], 403);
}

$input = json_decode(file_get_contents('php://input'), true);
$jawaban = is_array($input['jawaban'] ?? null) ? $input['jawaban'] : [];

$pdo = db();
$kunci = $pdo->query('SELECT id_soal, jawaban_benar FROM soal_kuis')->fetchAll(PDO::FETCH_KEY_PAIR);
$totalSoal = count($kunci);

if ($totalSoal === 0) {
    json_response(['ok' => false, 'pesan' => 'Soal kuis belum tersedia.'], 422);
}

// Hitung ulang di server (skor dari klien tidak dipercaya)
$benar = 0;
$baris = [];
foreach ($kunci as $idSoal => $jawabanBenar) {
    $pilih = $jawaban[$idSoal] ?? null;
    if (!in_array($pilih, ['A', 'B', 'C', 'D'], true)) {
        continue;   // soal tidak dijawab
    }
    $isBenar = $pilih === $jawabanBenar ? 1 : 0;
    $benar += $isBenar;
    $baris[] = [(int) $idSoal, $pilih, $isBenar];
}
$skor = (int) round($benar / $totalSoal * 100);

$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO riwayat_kuis (id_user, total_soal, skor) VALUES (?, ?, ?)')
        ->execute([(int) $user['id_user'], $totalSoal, $skor]);
    $idRiwayat = (int) $pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO jawaban_kuis (id_riwayat, id_soal, jawaban_pengguna, benar) VALUES (?, ?, ?, ?)');
    foreach ($baris as [$idSoal, $pilih, $isBenar]) {
        $ins->execute([$idRiwayat, $idSoal, $pilih, $isBenar]);
    }
    $pdo->commit();
} catch (Throwable $ex) {
    $pdo->rollBack();
    error_log('Gagal simpan kuis: ' . $ex->getMessage());
    json_response(['ok' => false, 'pesan' => 'Gagal menyimpan hasil kuis.'], 500);
}

json_response(['ok' => true, 'skor' => $skor, 'benar' => $benar, 'total' => $totalSoal]);
