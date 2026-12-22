# techmeets-blog

TechMeetsの課題で作っているブログアプリです。
Dockerを使って、Laravelが動く環境を作っています。

## 使っているもの

- PHP 8.2（プログラムを動かす言語）
- Laravel 12（PHPでWebアプリを作るための道具）
- MySQL 8.0（データを保存する場所）
- Nginx（ブラウザからのアクセスを受け付けるサーバー）
- phpMyAdmin（データベースの中身をブラウザで見るための画面）

## 動かし方

### 1. ファイルをダウンロードする

bash
git clone https://github.com/mimn3933/techmeets-blog.git
cd techmeets-blog


### 2. Docker用の設定ファイルを作る

.env はGitHubに上げていないので、見本の .env.example をコピーして作ります。

bash
cp .env.example .env

### 3. Dockerを起動する

bash
docker compose up -d --build


初めての時は、ダウンロードに10分くらいかかります。

### 4. Laravelに必要なファイルを入れる

vendor フォルダはGitHubに上げていないので、ここでダウンロードします。

bash
docker compose exec app composer install


### 5. Laravel用の設定ファイルを作る

bash
cp src/.env.example src/.env
docker compose exec app php artisan key:generate


src/.env を開いて、データベースの設定を次のように書きかえます。

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=


### 6. データベースにテーブルを作る

bash
docker compose exec app php artisan migrate


## 動いているか確認する

| 見たいもの | ブラウザで開くURL |
|---|---|
| Laravelのページ | http://localhost |
| phpMyAdmin | http://localhost:8080 |

## ポート番号を変えたいとき

.env の次の数字を変えると、ポート番号を変えられます。

- APP_PORT：Laravelのページ（最初は80）
- DB_HOST_PORT：MySQL（最初は3306）
- PMA_PORT：phpMyAdmin（最初は8080）