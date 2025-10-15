<?php

namespace App\Core; # ⑴ 名前空間（コードの整理）

use PDO; # PHP Data Objects（データベース接続用）
use PDOException; # PDOの例外クラス

class Database #⑵ クラス定義
{
    # ⑶ プロパティ（変数）の定義
    private static $instance = null; // このクラスのインスタンスを1つだけ保持する（シングルトン）
    private ?PDO $connection = null; // 実際のPDO接続オブジェクトを格納する

    private $host; // ホスト名
    private $db_name; // データベース名
    private $username; // ユーザー名
    private $password; // パスワード

    # ⑷ コンストラクタ(外部からのインスタンス化を防ぐ) 
    # constructは「クラスからインスタンスを作成する際に自動的に呼び出される特殊なメソッド」
    private function __construct()
    {
        # .envファイルで設定した環境変数を読み込む
        $this->host = $_ENV['DB_HOST'];
        $this->db_name = $_ENV['DB_DATABASE'];
        $this->username = $_ENV['DB_USERNAME'];
        $this->password = $_ENV['DB_PASSWORD'];
    }

    # ⑸ シングルトンインスタンスを取得
    # シングルトンパターンの肝
    # 一度だけインスタンスを作成し、以降は同じものを再利用する
    public static function getInstance(): Database
    {
        if (self::$instance === null) { # インスタンスがなければ作成
            self::$instance = new Database();
        }
        return self::$instance; # インスタンスを返す
    }

    # ⑹ データベース接続を取得
    public function getConnection(): ?PDO # 返り値の型を?PDO（PDOオブジェクトまたはnull）に指定
    {
        if ($this->connection === null) { # 接続がなければインスタンス作成
            try {
                $this->connection = new PDO(
                    # DSN（Data Source Name）で接続情報を指定
                    "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
                # ⑺ 接続エラーハンドリング
                # すでに接続済なら新しく作成しない
                # 失敗時はPDOExceptionをキャッチしてエラー内容を表示
            } catch (PDOException $exception) {
                error_log("Database connection error: " . $exception->getMessage());
                throw new \RuntimeException('Database connection failed'); # 呼び出し元で例外処理を行う
            }
        }
        return $this->connection; # 接続を返す
    }

    # ⑻ データベース接続を閉じる
    public function closeConnection(): void
    {
        $this->connection = null; # PDOではnullを代入することで接続を閉じられます
    }
}
