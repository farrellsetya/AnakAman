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
$ids = is_array($input['ids'] ?? null) ? array_map('intval', $input['ids']) : [];
$idUser = (int) $user['id_user'];

$pdo = db();
$semuaItem = array_map('intval', $pdo->query('SELECT id_item FROM item_checklist')->fetchAll(PDO::FETCH_COLUMN));
$dicentang = array_intersect($semuaItem, $ids);   // abaikan id yang tidak ada di database

$pdo->beginTransaction();
try {
    $upsert = $pdo->prepare(
        'INSERT INTO progres_checklist (id_user, id_item, status) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE status = VALUES(status)'
    );
    foreach ($semuaItem as $idItem) {
        $upsert->execute([$idUser, $idItem, in_array($idItem, $dicentang, true) ? 1 : 0]);
    }
    $pdo->commit();
} catch (Throwable $ex) {
    $pdo->rollBack();
    error_log('Gagal simpan checklist: ' . $ex->getMessage());
    json_response(['ok' => false, 'pesan' => 'Gagal menyimpan checklist.'], 500);
}

json_response(['ok' => true, 'selesai' => count($dicentang), 'total' => count($semuaItem)]);
