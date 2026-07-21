<?php
/**
 * DB 接続設定
 *
 * 接続先を変えたいときは「このファイルだけ」を編集する。
 *  - ローカル MySQL を使う場合 : host を 'localhost' にする
 *  - Amazon RDS を使う場合      : host を RDS のエンドポイントにする
 */
return [
    // 'host'     => 'localhost',       // RDS の場合は 'xxxx.rds.amazonaws.com' などに変更
    'host'     => 'database',
    'port'     => 3306,              // MySQL の標準ポート（通常は変更不要）
    'dbname'   => 'photolog',
    'user'     => 'staff',
    'password' => 'password',        // ← 環境に合わせて変更する
    'charset'  => 'utf8mb4',
];
