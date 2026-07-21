<?php
/** 個別表示ページ：1枚の写真をフルサイズで表示する。 */
$page_title = '写真';
require __DIR__ . '/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, title, caption, filename, mime, filesize, uploaded_at FROM photos WHERE id = ?');
$stmt->execute([$id]);
$photo = $stmt->fetch();

if (!$photo) {
    echo '<p class="feedback ng">写真が見つかりません。</p>';
    echo '<a class="back-link" href="index.php">← ギャラリーへ戻る</a>';
    require __DIR__ . '/footer.php';
    exit;
}
?>
<a class="back-link" href="index.php">← ギャラリーへ戻る</a>
<h2><?= h($photo['title']) ?></h2>

<div class="photo-detail">
  <a class="photo-link" href="uploads/<?= h($photo['filename']) ?>" target="_blank" rel="noopener"
     title="クリックで原寸表示">
    <img src="uploads/<?= h($photo['filename']) ?>" alt="<?= h($photo['title']) ?>">
  </a>
  <p class="muted zoom-hint">🔍 画像をクリックすると原寸で表示されます</p>
  <div class="meta">
    <?php if ($photo['caption'] !== '' && $photo['caption'] !== null): ?>
      <p><?= nl2br(h($photo['caption'])) ?></p>
    <?php endif; ?>
    <p class="muted">
      <?= human_filesize((int)$photo['filesize']) ?>
      ・<?= h($photo['mime']) ?>
      ・投稿 <?= h($photo['uploaded_at']) ?>
    </p>
  </div>
</div>

<div class="btn-row">
  <form method="post" action="photo-delete.php" onsubmit="return confirm('この写真を削除しますか？');" style="display:inline">
    <input type="hidden" name="id" value="<?= (int)$photo['id'] ?>">
    <button type="submit" class="btn btn-danger">削除</button>
  </form>
  <a class="btn btn-sub" href="index.php">ギャラリーへ戻る</a>
</div>

<?php require __DIR__ . '/footer.php'; ?>
