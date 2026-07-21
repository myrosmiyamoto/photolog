<?php
/**
 * PDO 接続を作る。$pdo を各ページで利用する。
 * 接続情報は db_config.php に分離している。
 */
require_once __DIR__ . '/lib.php';

$config = require __DIR__ . '/db_config.php';

$dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";

try {
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // エラーは例外にする
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // 連想配列で取得
        PDO::ATTR_EMULATE_PREPARES   => false,                   // 本物のプリペアドを使う
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('データベースに接続できません: ' . h($e->getMessage()));
}
