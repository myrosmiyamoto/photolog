<?php
/** トップページ：投稿写真の一覧（新しい順にサムネイルをグリッド表示）。 */
$page_title = 'ホーム';
require __DIR__ . '/header.php';

$photos = $pdo->query(
    'SELECT id, title, filename FROM photos ORDER BY id DESC'
)->fetchAll();

$msg = (string)($_GET['msg'] ?? '');
?>
<div class="page-head">
  <h2>ギャラリー</h2>
  <a class="btn" href="upload.php">＋ 写真を投稿</a>
</div>

<?php if ($msg === 'deleted'): ?>
  <p class="feedback ok">写真を削除しました。</p>
<?php endif; ?>

<?php if (!$photos): ?>
  <p class="notice">まだ写真がありません。「写真を投稿」から追加してください。</p>
<?php else: ?>
  <div class="gallery">
    <?php foreach ($photos as $p): ?>
      <a class="thumb" href="photo.php?id=<?= (int)$p['id'] ?>">
        <div class="img-wrap">
          <img src="uploads/<?= h($p['filename']) ?>" alt="<?= h($p['title']) ?>" loading="lazy">
        </div>
        <div class="caption"><span class="t"><?= h($p['title']) ?></span></div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
