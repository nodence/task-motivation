# 🎮 Motivation Quest

> ゲーム感覚でタスクをこなし、レベルアップできる生産性向上アプリ。

---

## 🌟 概要
**Motivation Quest** は、タスク管理に「経験値」や「レベルアップ」などのゲーム要素を取り入れた  
自己成長支援アプリです。Laravel と TailwindCSS を使ってモダンに設計されています。

---

## 🧩 主な機能
| 機能 | 説明 |
|------|------|
| ✅ **タスク管理** | タスクの追加・完了・削除が可能 |
| 🆙 **レベルアップ機能** | タスク完了でXP獲得、一定値で自動レベルアップ |
| 📈 **XP推移グラフ** | Chart.js で直近7日間の成長を可視化 |
| 🏅 **進捗画面** | レベル・XPバー・次の目標までを明示的に表示 |
| 🔔 **トースト通知** | タスク完了・レベルアップをポップアップで通知 |
| 👤 **ユーザー認証** | Breezeでログイン・新規登録対応 |

---

## 🛠 技術スタック
| カテゴリ | 使用技術 |
|-----------|-----------|
| フレームワーク | Laravel 12 |
| フロントエンド | Tailwind CSS / Alpine.js |
| グラフ描画 | Chart.js |
| データベース | MySQL or SQLite |
| ビルドツール | Vite |
| 開発言語 | PHP 8.2 / JavaScript / Blade |

---
## 🚀 セットアップ手順

```bash
# 1. クローン
git clone https://github.com/yourname/motivation-quest-laravel.git
cd motivation-quest-laravel

# 2. 依存関係をインストール
composer install
npm install

# 3. 環境設定
cp .env.example .env
php artisan key:generate

# 4. マイグレーションと初期データ投入
php artisan migrate --seed

# 5. 開発サーバ起動
php artisan serve
