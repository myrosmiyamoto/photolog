<?php
/**
 * アップロード判定・入力検証・表示整形ロジックのユニットテスト（DB 不要）。
 * 実行: php tests/logic_test.php
 */
require __DIR__ . '/../lib.php';

$failed = 0;
$passed = 0;

function check(string $name, bool $cond): void
{
    global $failed, $passed;
    if ($cond) {
        $passed++;
        echo "  ok  : {$name}\n";
    } else {
        $failed++;
        echo "  FAIL: {$name}\n";
    }
}

echo "== h() (HTMLエスケープ) ==\n";
check('スクリプトタグを無害化', h('<script>x</script>') === '&lt;script&gt;x&lt;/script&gt;');

echo "== allowed_image_ext() (実MIME→安全な拡張子) ==\n";
check('jpeg は jpg',            allowed_image_ext('image/jpeg') === 'jpg');
check('png は png',             allowed_image_ext('image/png')  === 'png');
check('gif は gif',             allowed_image_ext('image/gif')  === 'gif');
check('webp は webp',           allowed_image_ext('image/webp') === 'webp');
check('text/plain は拒否(null)', allowed_image_ext('text/plain') === null);
check('application/x-php は拒否', allowed_image_ext('application/x-php') === null);

echo "== validate_photo_meta() (投稿メタの検証) ==\n";
$r = validate_photo_meta('  海の写真  ', '  夏の思い出  ');
check('正常入力は ok',        $r['ok'] === true);
check('タイトルが trim される', $r['title'] === '海の写真');
check('キャプションが trim される', $r['caption'] === '夏の思い出');

$r = validate_photo_meta('   ', 'x');
check('タイトル空はエラー', $r['ok'] === false);

$r = validate_photo_meta(str_repeat('あ', 101), '');
check('タイトル101文字はエラー', $r['ok'] === false);

$r = validate_photo_meta('題名', str_repeat('い', 501));
check('キャプション501文字はエラー', $r['ok'] === false);

$r = validate_photo_meta('題名', '');
check('キャプション空は ok（任意項目）', $r['ok'] === true);

echo "== human_filesize() (サイズ整形) ==\n";
check('512 B',           human_filesize(512) === '512 B');
check('2048 は 2 KB',    human_filesize(2048) === '2 KB');
check('3MB は 3 MB',     human_filesize(3 * 1024 * 1024) === '3 MB');

echo "\n結果: {$passed} passed, {$failed} failed\n";
exit($failed === 0 ? 0 : 1);
