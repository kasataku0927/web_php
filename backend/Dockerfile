FROM php:8.2-fpm

# 必要なパッケージとPHP拡張をインストール
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd

# Composerをインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Composer設定をコピーして依存関係をインストール
COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader

# アプリケーションファイルをコピー
COPY . .

# 権限設定
RUN chown -R www-data:www-data /var/www/html