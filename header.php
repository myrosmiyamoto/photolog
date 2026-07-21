<?php
/**
 * 共通ヘッダ。各ページの先頭で require する。
 * ここで DB 接続（$pdo）とセッションを用意する。
 */
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = $page_title ?? 'フォトログ';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title) ?> | フォトログ</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">📷 フォトログ</a></h1>
    <p class="tagline">写真ギャラリー</p>
  </div>
</header>
<main class="container">
