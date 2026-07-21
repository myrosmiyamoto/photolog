<?php
/** 写真の投稿フォーム。実際の登録は photo-add.php が行う（PRG）。 */
$page_title = '写真を投稿';
require __DIR__ . '/header.php';

// photo-add.php からエラーで戻されたときはメッセージと入力値を復元する
$error   = (string)($_GET['error'] ?? '');
$title   = (string)($_GET['title'] ?? '');
$caption = (string)($_GET['caption'] ?? '');
?>
<a class="back-link" href="index.php">← ギャラリーへ戻る</a>
<h2>写真を投稿</h2>

<?php if ($error !== ''): ?>
  <p class="feedback ng"><?= h($error) ?></p>
<?php endif; ?>

<p class="muted">JPEG / PNG / GIF / WebP、<?= human_filesize(MAX_UPLOAD_BYTES) ?> まで。</p>

<form method="post" action="photo-add.php" enctype="multipart/form-data">
  <div class="field">
    <label for="photo">画像ファイル</label>
    <input type="file" id="photo" name="photo" accept="image/*" required>
  </div>
  <div class="field">
    <label for="title">タイトル（必須・100文字以内）</label>
    <input type="text" id="title" name="title" maxlength="100" value="<?= h($title) ?>" required>
  </div>
  <div class="field">
    <label for="caption">キャプション（任意・500文字以内）</label>
    <textarea id="caption" name="caption" maxlength="500"><?= h($caption) ?></textarea>
  </div>
  <div class="btn-row">
    <button type="submit">投稿する</button>
    <a class="btn btn-sub" href="index.php">キャンセル</a>
  </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>
