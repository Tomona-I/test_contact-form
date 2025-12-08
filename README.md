# お問い合わせフォーム

##　概要
laravelを使ったお問い合わせフォームです。ユーザー登録・ログインして管理画面から問い合わせ内容を確認できます。

## 環境構築
### 前提条件
- Dockerがインストール済みであること
- Gitが利用可能であること
### リポジトリの取得
- git clone git@github.com:yukit4mu/test_contact-form.git
- cd test_contact-form
### Dockerコンテナをビルド・起動
- docker-compose up -d --build
### PHPコンテナに入る
docker-compose up -d --build
### Laravelセットアップ
- composer install
- cp .env.example .env , 環境変数を適宜変更
- php artisan key:generate
- php artisan migrate
- php artisan db:seed

## 開発環境 URL
  - お問い合わせ画面：http://localhost/ 
  - お問い合わせフォーム確認画面：http://localhost/comfim
  - サンクスページ：http://localhost/thanks
  - ユーザー登録：http://localhost/register
  - ログイン：http://localhost/login
  - 管理画面：http://localhost/admin
  - phpMyAdmin：http://localhost:8080/

## 動作確認方法
- (http://localhost/)にアクセスし、フォームから送信
- (http://localhost/comfim)で内容確認・送信
- (http://localhost/thanks)で送信完了を確認
- (http://localhost/register)からユーザー登録
- (http://localhost/login)でログイン
- (http://localhost/admin)にアクセスし、管理画面から問い合わせ内容を確認

## 使用技術(実行環境)
- 言語：PHP 8.2.11
- フレームワーク：Laravel 8.83.8
- フロントエンド：jquery 3.7.1.min.js
- DB：MySQL 8.0.26
- Webサーバー：nginx 1.21.1

## ER図
```mermaid
erDiagram

  categories ||--o{ contacts: "relation"

  contacts {
    bigint id PK
    bigint categry_id FK "NOT NULL"
    varchar first_name "NOT NULL"
    varchar last_name "NOT NULL"
    tinyint gender "NOT NULL"
    varchar email "NOT NULL"
    varchar tell "NOT NULL"
    varchar address "NOT NULL"
    varchar building
    text detail "NOT NULL"
    timestamp created_at
    timestamp deleted_at
  }

   categories{
    bigint id PK
    varchar content "NOT NULL"
    timestamp created_at
    timestamp deleted_at
  }

  users {
    bigint id PK
    varchar name "NOT NULL"
    varchar email "NOT NULL"
    varchar password "NOT NULL"
    timestamp created_at
    timestamp deleted_at
  }
  }
```
