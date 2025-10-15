# Web PHP プロジェクト

Docker 環境で動作する PHP + React（Vite）+ MySQL + Nginx のフルスタック開発環境です。

## 🔄 **現在の状況**

- ✅ **Node.js 20 対応完了** - バックエンド API 動作
- ✅ **セキュリティ強化済み** - PHP セキュリティヘッダー、CORS 設定
- ✅ **開発効率化ツール完備** - Makefile、ログ管理、環境変数管理
- ⚠️ **フロントエンド** - Rollup 依存関係の問題で一部制限（Node.js 20 は正常動作）

## 🏗️ アーキテクチャ

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │     Backend     │    │    Database     │
│   (React+Vite)  │◄──►│   (PHP-FPM)     │◄──►│     (MySQL)     │
│   Port: 5173    │    │   Port: 9000    │    │   Port: 3306    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         ▲                       ▲                       ▲
         │                       │                       │
         └───────────────────────┼───────────────────────┘
                                 ▼
                    ┌─────────────────┐
                    │      Nginx      │
                    │   Port: 8080    │
                    │  (Reverse Proxy)│
                    └─────────────────┘
```

## 🚀 クイックスタート

### 前提条件

- Docker & Docker Compose
- Git

### セットアップ

```bash
# リポジトリをクローン
git clone <repository-url>
cd web_php

# 環境変数ファイルを確認・編集（既に作成済み）
# 必要に応じて .env ファイルを編集してください

# 🎯 簡単起動（推奨）
make dev

# または手動でコンテナをビルド・起動
docker compose up -d --build

# 状態確認
docker compose ps
```

## 📡 エンドポイント

| サービス           | URL                       | 説明                   | 状態        |
| ------------------ | ------------------------- | ---------------------- | ----------- |
| **API**            | http://localhost:8080/api | PHP REST API           | ✅ 完全動作 |
| **phpMyAdmin**     | http://localhost:8081     | データベース管理       | ✅ 完全動作 |
| **MySQL**          | localhost:3306            | データベース直接接続   | ✅ 完全動作 |
| **フロントエンド** | http://localhost:5173     | React アプリケーション | ⚠️ 制限あり |

## 🛠️ 開発コマンド

### 🎯 簡単コマンド（Makefile 使用・推奨）

> **注意**: WSL で make を使用する場合は `sudo apt install make` でインストールしてください

```bash
# ヘルプ表示
make help

# 開発環境起動（推奨）
make dev

# 状態確認
make status

# ログ確認
make logs

# 完全リセット
make fresh

# コンテナシェル接続
make shell-php
make shell-frontend
```

### 基本操作（Docker Compose 直接）

```bash
# 起動
docker compose up -d

# 停止
docker compose down

# 再ビルド
docker compose up -d --build

# ログ確認
docker compose logs -f [service-name]
```

### データベース操作

```bash
# データベース初期化
docker compose down -v  # ボリューム削除
docker compose up -d

# SQLファイル実行
docker compose exec db mysql -u root -proot app_db < /docker-entrypoint-initdb.d/init.sql
```

### PHP 開発

```bash
# Composer パッケージインストール
docker compose exec php composer install

# PHPコンテナ内でのコマンド実行
docker compose exec php php artisan migrate
```

### フロントエンド開発

```bash
# NPMパッケージインストール
docker compose exec frontend npm install

# 開発サーバー起動
docker compose exec frontend npm run dev
```

## 📁 プロジェクト構造

```
web_php/
├── docker-compose.yml     # Docker Compose設定
├── .env                  # 環境変数設定（作成済み）
├── .env.example          # 環境変数テンプレート
├── Makefile              # 開発効率化コマンド
├── .gitignore           # Git除外ファイル
│
├── backend/             # PHP API
│   ├── Dockerfile
│   ├── composer.json
│   ├── index.php        # エントリーポイント
│   ├── config/          # データベース設定など
│   └── src/             # アプリケーションコード
│
├── frontend/            # React アプリケーション
│   ├── Dockerfile
│   ├── package.json
│   ├── index.html
│   ├── vite.config.ts
│   └── src/
│
├── nginx/               # Nginx設定
│   └── conf.d/
│       └── default.conf
│
└── db/                  # データベース
    └── init.sql         # 初期化スクリプト
```

## 🔧 環境変数

✅ **`.env`ファイルは既に作成済みです！** 必要に応じて編集してください。

```bash
# Database
DB_HOST=mysql-db
DB_PORT=3306
DB_DATABASE=app_db
DB_USERNAME=app_user
DB_PASSWORD=app_pass
DB_ROOT_PASSWORD=root

# Application
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8080

# Frontend
VITE_API_URL=http://localhost:8080/api
VITE_HOST=0.0.0.0
VITE_PORT=5173
```

## 🐛 トラブルシューティング

### よくある問題

1. **コンテナ名の競合**

   ```bash
   docker compose down
   docker compose up -d --build
   ```

2. **ポートが使用中**

   ```bash
   # ポート使用状況確認
   netstat -tulpn | grep :8080

   # docker-compose.ymlでポートを変更
   ports:
     - "8081:80"  # 8080→8081に変更
   ```

3. **データベース接続エラー**

   ```bash
   # コンテナ間通信確認
   docker compose exec php ping mysql-db

   # データベース接続テスト
   docker compose exec php php -r "
   try {
       \$pdo = new PDO('mysql:host=mysql-db;dbname=app_db', 'app_user', 'app_pass');
       echo 'Connection successful!';
   } catch (PDOException \$e) {
       echo 'Connection failed: ' . \$e->getMessage();
   }"
   ```

4. **フロントエンドビルドエラー**

   ```bash
   # Node.jsバージョン確認
   docker compose exec frontend node --version

   # パッケージ再インストール
   docker compose exec frontend rm -rf node_modules package-lock.json
   docker compose exec frontend npm install
   ```

## 🔒 セキュリティ機能

- ✅ PHP セキュリティヘッダー設定済み
- ✅ CORS 設定済み
- ✅ 環境変数でのパスワード管理
- ✅ Nginx プロキシによる保護

## 📊 監視・ログ

```bash
# 全サービスのログ
docker compose logs -f

# 特定のサービスのログ
docker compose logs -f nginx
docker compose logs -f php
docker compose logs -f db

# リアルタイムログ監視
docker compose logs -f --tail=100
```


## 📄 ライセンス

このプロジェクトは MIT ライセンスの下で公開されています。