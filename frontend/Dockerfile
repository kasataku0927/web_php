FROM node:20

WORKDIR /app

# package.jsonをコピーして依存関係をインストール
COPY package*.json ./

# クリーンインストール
RUN rm -rf node_modules package-lock.json || true
RUN npm cache clean --force
RUN npm install

# アプリケーションコードをコピー
COPY . .

EXPOSE 5173