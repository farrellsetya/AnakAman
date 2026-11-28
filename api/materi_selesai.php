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
$idMateri = (int) ($input['id_materi'] ?? 0);

$pdo = db();
$cek = $pdo->prepare('SELECT 1 FROM materi WHERE id_materi = ?');
$cek->execute([$idMateri]);
if (!$cek->fetchColumn()) {
    json_response(['ok' => false, 'pesan' => 'Materi tidak ditemukan.'], 404);
}

$pdo->prepare(
    "INSERT INTO progres_materi (id_user, id_materi, status, tanggal_selesai) VALUES (?, ?, 'selesai', NOW())
     ON DUPLICATE KEY UPDATE status = 'selesai', tanggal_selesai = NOW()"
)->execute([(int) $user['id_user'], $idMateri]);

json_response(['ok' => true]);
