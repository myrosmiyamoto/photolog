<?php
/**
 * 写真の削除。DB のレコードと、実ファイル（uploads/内）の両方を消す。
 * まず filename を取得 → DB 行を削除 → 最後に実ファイルを unlink する。
 */
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    // 実ファイルを消すため、削除前に保存ファイル名を取得しておく
    $stmt = $pdo->prepare('SELECT filename FROM photos WHERE id = ?');
    $stmt->execute([$id]);
    $filename = $stmt->fetchColumn();

    $pdo->prepare('DELETE FROM photos WHERE id = ?')->execute([$id]);

    // basename でパスを固定し、uploads/ の外を消さないようにする（安全策）
    if ($filename) {
        $path = __DIR__ . '/uploads/' . basename((string)$filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

header('Location: index.php?msg=deleted');
exit;
