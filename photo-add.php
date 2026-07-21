<?php
/**
 * 写真アップロードの登録処理（本アプリの学習の核）。
 *
 * 安全なファイルアップロードの「お手本」：
 *   1) POST 以外は投稿フォームへ戻す
 *   2) タイトル/キャプションを検証
 *   3) $_FILES のエラーコードを確認
 *   4) サイズ上限をアプリ側でも再チェック（ini 依存にしない）
 *   5) 実際の中身から MIME を判定（クライアント申告・拡張子は信用しない）
 *   6) 許可タイプ（jpeg/png/gif/webp）だけホワイトリストで通す
 *   7) 保存名はサーバ側でランダム生成（元ファイル名は使わない）
 *   8) move_uploaded_file で uploads/ に保存
 *   9) DB 登録。失敗時は保存済みファイルを消して不整合を残さない
 */
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/db.php';

/** 投稿フォームにエラーを伝えて戻す（入力値も引き継ぐ）。 */
function back_to_form(string $error, string $title = '', string $caption = ''): void
{
    $q = http_build_query(['error' => $error, 'title' => $title, 'caption' => $caption]);
    header('Location: upload.php?' . $q);
    exit;
}

// 1) POST 以外は弾く
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload.php');
    exit;
}

$title   = (string)($_POST['title'] ?? '');
$caption = (string)($_POST['caption'] ?? '');

// 2) タイトル・キャプションの検証（lib.php の純粋関数）
$v = validate_photo_meta($title, $caption);
if (!$v['ok']) {
    back_to_form($v['error'], $title, $caption);
}
$title   = $v['title'];
$caption = $v['caption'];

// 3) アップロード自体のエラーを確認
$file = $_FILES['photo'] ?? null;
if (!is_array($file) || !isset($file['error'])) {
    back_to_form('ファイルが送信されていません。', $title, $caption);
}
switch ($file['error']) {
    case UPLOAD_ERR_OK:
        break;
    case UPLOAD_ERR_NO_FILE:
        back_to_form('画像ファイルを選択してください。', $title, $caption);
    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE:
        back_to_form('ファイルサイズが大きすぎます。', $title, $caption);
    default:
        back_to_form('アップロードに失敗しました。もう一度お試しください。', $title, $caption);
}

// 4) サイズ上限をアプリ側でも再チェック
if ((int)$file['size'] <= 0 || (int)$file['size'] > MAX_UPLOAD_BYTES) {
    back_to_form('ファイルサイズは ' . human_filesize(MAX_UPLOAD_BYTES) . ' までです。', $title, $caption);
}
// アップロード経路のファイルであることを確認（なりすまし防止）
if (!is_uploaded_file($file['tmp_name'])) {
    back_to_form('不正なアップロードです。', $title, $caption);
}

// 5) 実際の中身から MIME を判定する（拡張子や申告 type は信用しない）
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

// 6) 許可タイプだけ通す（ホワイトリスト）
$ext = allowed_image_ext((string)$mime);
if ($ext === null) {
    back_to_form('画像ファイル（JPEG / PNG / GIF / WebP）を選んでください。', $title, $caption);
}

// 7) 保存名はサーバ側でランダム生成（パストラバーサル・上書きを防ぐ）
$name    = bin2hex(random_bytes(16)) . '.' . $ext;
$destDir = __DIR__ . '/uploads';
$dest    = $destDir . '/' . $name;

// 8) 一時ファイルを保存先へ移動（copy ではなく専用関数を使う）
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    back_to_form('保存に失敗しました。uploads/ の書き込み権限を確認してください。', $title, $caption);
}

// 9) DB 登録。失敗したら保存済みファイルを消す（ファイルと DB の不整合を残さない）
try {
    $stmt = $pdo->prepare(
        'INSERT INTO photos (title, caption, filename, mime, filesize, uploaded_at)
         VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([$title, $caption, $name, $mime, (int)$file['size']]);
    $id = (int)$pdo->lastInsertId();
} catch (PDOException $e) {
    @unlink($dest);
    throw $e;
}

// PRG：登録後は個別ページへリダイレクト（リロードでの二重投稿を防ぐ）
header('Location: photo.php?id=' . $id);
exit;
