<?php
/**
 * 共通関数（DB に依存しない純粋なロジック）
 * ここに置くことで、DB が無くてもユニットテストできるようにしている。
 */

/** アップロードの上限サイズ（バイト）。ini 設定に依存せずアプリ側でも判定する。 */
const MAX_UPLOAD_BYTES = 3 * 1024 * 1024; // 3MB

/** HTML エスケープ（XSS 対策）。出力時は必ずこれを通す。 */
function h(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/**
 * 画像の「実際の MIME タイプ」から、安全な保存用拡張子を返す（純粋関数）。
 * - 許可するのは jpeg / png / gif / webp のみ。
 * - クライアント申告の Content-Type や元ファイルの拡張子は信用せず、
 *   finfo で調べた実タイプをこの関数に渡して判定する。
 * 返り値: 'jpg' / 'png' / 'gif' / 'webp'。許可外は null。
 */
function allowed_image_ext(string $mime): ?string
{
    static $map = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    return $map[$mime] ?? null;
}

/**
 * 投稿メタ情報（タイトル・キャプション）を検証して整える（純粋関数）。
 * - タイトルは必須・100文字以内
 * - キャプションは任意・500文字以内
 * 返り値: ['ok'=>bool, 'title'=>string, 'caption'=>string, 'error'=>string]
 */
function validate_photo_meta(string $title, string $caption): array
{
    $title   = trim($title);
    $caption = trim($caption);

    if ($title === '' || mb_strlen($title) > 100) {
        return ['ok' => false, 'title' => $title, 'caption' => $caption,
                'error' => 'タイトルを入力してください（100文字以内）。'];
    }
    if (mb_strlen($caption) > 500) {
        return ['ok' => false, 'title' => $title, 'caption' => $caption,
                'error' => 'キャプションは500文字以内で入力してください。'];
    }
    return ['ok' => true, 'title' => $title, 'caption' => $caption, 'error' => ''];
}

/** バイト数を人が読みやすい形（B / KB / MB）に整形する（純粋関数）。 */
function human_filesize(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    if ($bytes < 1024 * 1024) {
        return round($bytes / 1024, 1) . ' KB';
    }
    return round($bytes / (1024 * 1024), 1) . ' MB';
}
