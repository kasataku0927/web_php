# Web PHP プロジェクト開発用 Makefile
.PHONY: help build up down restart logs clean install test deploy

# デフォルトターゲット
help: ## ヘルプを表示
	@echo "利用可能なコマンド:"
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)

# 基本操作
build: ## Dockerイメージをビルド
	docker compose build

up: ## コンテナを起動
	docker compose up -d

down: ## コンテナを停止・削除
	docker compose down

restart: ## コンテナを再起動
	docker compose restart

logs: ## 全サービスのログを表示
	docker compose logs -f

status: ## コンテナの状態を表示
	docker compose ps

# 開発用コマンド
dev: ## 開発環境を起動（リビルド含む）
	docker compose down
	docker compose up -d --build
	@echo "🚀 開発環境が起動しました!"
	@echo "フロントエンド: http://localhost:8080"
	@echo "API: http://localhost:8080/api"
	@echo "phpMyAdmin: http://localhost:8081"

fresh: ## 完全にクリーンな状態で起動
	docker compose down -v
	docker system prune -f
	docker compose up -d --build

# インストール
install: ## 依存関係をインストール
	docker compose exec php composer install
	docker compose exec frontend npm install

install-php: ## PHP依存関係のみインストール
	docker compose exec php composer install

install-frontend: ## フロントエンド依存関係のみインストール
	docker compose exec frontend npm install

# テスト
test: ## 全てのテストを実行
	docker compose exec php composer test
	docker compose exec frontend npm run test

test-php: ## PHPテストのみ実行
	docker compose exec php composer test

test-frontend: ## フロントエンドテストのみ実行
	docker compose exec frontend npm run test

# ログ管理
logs-nginx: ## Nginxログを表示
	docker compose logs -f nginx

logs-php: ## PHPログを表示
	docker compose logs -f php

logs-db: ## データベースログを表示
	docker compose logs -f db

logs-frontend: ## フロントエンドログを表示
	docker compose logs -f frontend

# データベース操作
db-reset: ## データベースをリセット
	docker compose down db
	docker volume rm web_php_db_data || true
	docker compose up -d db
	@echo "⏳ データベースの初期化を待機中..."
	@sleep 10
	@echo "✅ データベースがリセットされました"

db-shell: ## データベースに接続
	docker compose exec db mysql -u root -proot app_db

db-backup: ## データベースをバックアップ
	docker compose exec db mysqldump -u root -proot app_db > backup_$(shell date +%Y%m%d_%H%M%S).sql

# シェル接続
shell-php: ## PHPコンテナに接続
	docker compose exec php bash

shell-frontend: ## フロントエンドコンテナに接続
	docker compose exec frontend sh

shell-db: ## データベースコンテナに接続
	docker compose exec db bash

# クリーンアップ
clean: ## 不要なDockerリソースをクリーンアップ
	docker system prune -f
	docker volume prune -f

clean-all: ## 全てのDockerリソースをクリーンアップ（危険）
	docker compose down -v
	docker system prune -af
	docker volume prune -f

# プロダクション
deploy: ## プロダクション環境にデプロイ（.env.productionを使用）
	docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build

# 監視・診断
monitor: ## リアルタイムでコンテナの状態を監視
	watch -n 2 'docker compose ps && echo "" && docker stats --no-stream'

health: ## ヘルスチェックを実行
	@echo "🔍 システムヘルスチェック"
	@echo "Nginx: " && curl -s -o /dev/null -w "%{http_code}" http://localhost:8080 || echo "Failed"
	@echo "API: " && curl -s -o /dev/null -w "%{http_code}" http://localhost:8080/api || echo "Failed"
	@echo "phpMyAdmin: " && curl -s -o /dev/null -w "%{http_code}" http://localhost:8081 || echo "Failed"

# 開発者向けショートカット
quick: up logs ## 素早く起動＋ログ表示

stop: down ## 停止（downのエイリアス）

# セキュリティスキャン
security-scan: ## コンテナのセキュリティスキャンを実行
	docker compose exec php composer audit || true
	docker compose exec frontend npm audit || true