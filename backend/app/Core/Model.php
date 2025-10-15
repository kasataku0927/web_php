<?php

namespace App\Core;

use PDO;

# ⑴ 抽象化クラスの定義
# 「Modelクラス」は共通の枠組みだけを定義し、具体的な実装はサブクラスに任せる
abstract class Model
{
    # ⑵ 抽象プロパティの定義
    # protectedはサブクラス（継承クラス）までアクセス可能
    # 初期値はサブクラスで設定する
    protected string $table; // 対応するテーブル名を格納
    protected PDO $db; // データベース接続（PDOインスタンス）を保存

    # ⑶コンストラクタ
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection(); // シングルトンでDB接続を取得
    }
    # ⑷ メソッドの定義（CRUD）
    # findAll()は全件取得を行うカスタムメソッド
    public function findAll(): array # 返り値の方は配列
    {
        # プリペアドステートメントでSQLを準備
        # $stmt は 「statement（ステートメント）」 の略です
        $stmt = $this->db->prepare("SELECT * FROM {$this->table}");
        $stmt->execute(); # クエリを実行
        return $stmt->fetchAll(); # 結果を配列で返す
    }

    # findById()は主キーで1件取得を行うカスタムメソッド
    public function findById(int $id): ?array
    {
        # プリペアドステートメントでSQLを準備
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]); # クエリを実行
        $result = $stmt->fetch(); # 結果を1行だけ取得
        return $result ?: null; # 見つからなければnullを返す
    }

    # create()は新規登録を行うカスタムメソッド
    public function create(array $data): bool # 返り値は登録成功か否かなのでbool
    {
        # 動的にカラム名とプレースホルダを生成
        $columns = implode(", ", array_keys($data)); // カラム名をカンマ区切りで連結 例）"name, email, age"
        $placeholders = ':' . implode(", :", array_keys($data));
        # プリペアドステートメントでSQLを準備
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        return $stmt->execute($data); # クエリを実行し、成功したかどうかを返す
    }

    # update()は更新を行うカスタムメソッド
    public function update(int $id, array $data): bool
    {
        # $setPartsを動的に生成
        $setParts = [];
        foreach (array_keys($data) as $key) { # array_keys($data)はカラムの配列
            $setParts[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setParts); # implodeで1つの文字列にまとめる
        $data['id'] = $id; # SQL実行前にidを$dataに追加
        # プリペアドステートメントでSQLを準備
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$setClause} WHERE id = :id");
        return $stmt->execute($data); # クエリを実行し、成功したかどうかを返す
    }

    # delete()は削除を行うカスタムメソッド
    public function delete(int $id): bool
    {
        # プリペアードステートメントでSQLを準備
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]); # クエリを実行し、成功したかどうかを返す
    }
}
