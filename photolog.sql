-- ============================================================
--  フォトログ  DB スキーマ + 初期データ
--  実行例: sudo mysql < /var/www/html/photolog/photolog.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS photolog CHARACTER SET utf8mb4;

-- アプリ用ユーザー（db_config.php の user/password と合わせる）
-- ホストを '%' にすると、別のサーバー（Webサーバなど）からも接続できる
CREATE USER IF NOT EXISTS 'staff'@'%' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON photolog.* TO 'staff'@'%';
FLUSH PRIVILEGES;

USE photolog;

DROP TABLE IF EXISTS photos;

-- 投稿写真
CREATE TABLE photos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(100) NOT NULL,          -- タイトル（必須）
    caption     VARCHAR(500) NULL,              -- 説明（任意）
    filename    VARCHAR(255) NOT NULL,          -- uploads/ 内の保存ファイル名（サーバ生成のランダム名）
    mime        VARCHAR(50)  NOT NULL,          -- 実際に判定した MIME タイプ
    filesize    INT          NOT NULL,          -- バイト数
    uploaded_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 初期データ（配置後すぐギャラリーが表示されるように）
--   ここで参照する画像は uploads/sample1.png などに同梱している。
--   （このリポジトリでは gen_samples.php で生成して配置済み）
-- ------------------------------------------------------------
INSERT INTO photos (title, caption, filename, mime, filesize, uploaded_at) VALUES
    ('サンプル1 夕焼け', 'アップロードのお手本用サンプル画像です。', 'sample1.png', 'image/png', 10201, NOW()),
    ('サンプル2 新緑',   'タイトルとキャプションを付けて投稿できます。', 'sample2.png', 'image/png', 11656, NOW()),
    ('サンプル3 青空',   '写真をクリックすると個別ページで大きく表示します。', 'sample3.png', 'image/png', 12087, NOW());
