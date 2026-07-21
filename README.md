# フォトログ（写真ギャラリー）

サーバ演習II 参考アプリ。**Apache + PHP 8.3 + MySQL(PDO)** のプレーンPHPで作った、写真投稿ギャラリーです。
画像をアップロードしてタイトル・キャプションを付け、一覧（サムネイル）と個別ページで表示します。

## 学べるポイント
- **安全なファイルアップロード**（このアプリの核）
  - `$_FILES` のエラーコード確認 → サイズ上限をアプリ側でも再チェック
  - **実際の中身から MIME を判定**（`finfo`。クライアント申告の type や拡張子は信用しない）
  - 許可タイプ（JPEG/PNG/GIF/WebP）だけ通す**ホワイトリスト**
  - **保存名はサーバ側でランダム生成**（`bin2hex(random_bytes())`。パストラバーサル・上書き防止）
  - `move_uploaded_file()` で専用ディレクトリ `uploads/` に保存、`uploads/.htaccess` でアップロード物のPHP実行を無効化
  - DB 登録に失敗したら保存済みファイルを `unlink()`（ファイルとDBの不整合を残さない）
- **PDOプリペアドステートメント**・**出力エスケープ**（`htmlspecialchars`）・**入力バリデーション**・**PRGパターン**

## ファイル構成
| ファイル | 役割 |
|---|---|
| `db_config.php` | DB接続設定（**接続先の変更はここだけ**。ローカル/RDS切替） |
| `db.php` | PDO 接続（`$pdo`）を生成 |
| `lib.php` | 共通関数（`h()`、`allowed_image_ext()`、`validate_photo_meta()`、`human_filesize()`） |
| `header.php` / `footer.php` | 共通レイアウト（session と `$pdo` を用意） |
| `index.php` | ギャラリー一覧（サムネイルのグリッド） |
| `upload.php` / `photo-add.php` | 投稿フォーム / アップロード登録（**安全な取り扱いの核**） |
| `photo.php` | 個別表示（フルサイズ＋メタ情報＋削除） |
| `photo-delete.php` | 削除（DB行 + 実ファイルの両方） |
| `uploads/` | 画像の保存先（`.htaccess` で実行防止）。サンプル画像を同梱 |
| `photolog.sql` | DBスキーマ + 初期データ |
| `tests/logic_test.php` | 判定・検証・整形ロジックのユニットテスト（DB不要） |

## セットアップ（EC2 `Lab Server` 上）
```bash
# 1) 日本語処理用（未導入なら）
sudo apt install php-mbstring
sudo systemctl restart apache2

# 2) 配置（このフォルダを /var/www/html/photolog に置く）
sudo mv photolog /var/www/html/photolog

# 3) 権限（uploads/ は Web サーバが書き込める必要がある）
sudo chown -R www-data:www-data /var/www/html/photolog
sudo chmod -R 755 /var/www/html/photolog

# 4) DB作成・初期データ投入
sudo mysql < /var/www/html/photolog/photolog.sql

# 5) 接続設定（必要に応じて host/パスワードを変更。RDS ならエンドポイントに）
sudo nano /var/www/html/photolog/db_config.php
```
ブラウザで **`http://<Elastic IP>/photolog/`** を開くと利用できます。

## ローカルでのロジックテスト（PHP のみ、DB不要）
```bash
php tests/logic_test.php
```

## セキュリティ・仕様上の注記
- `db_config.php` のサンプルパスワードは必ず変更してください（学習用の初期値です）。
- アップロード上限は `lib.php` の `MAX_UPLOAD_BYTES`（3MB）。実運用では PHP の
  `upload_max_filesize` / `post_max_size` も合わせて設定してください。
- ログインは未実装（匿名・共有）。投稿者の限定や削除権限の管理は、認証を導入して拡張できます（発展課題）。
