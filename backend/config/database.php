<!-- DB設定 -->
<?php
return [
    // デフォルトのDB接続
    'default' => 'mysql',

    // DB接続設定
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => $_ENV['DB_HOST'] ?? 'mysql-db',
            'database' => $_ENV['DB_DATABASE'] ?? 'app_db',
            'username' => $_ENV['DB_USERNAME'] ?? 'app_user', 
            'password' => $_ENV['DB_PASSWORD'] ?? 'app_pass',
            'charset' => 'utf8mb4', # 文字セット
            'collation' => 'utf8mb4_unicode_ci', # MySQLのデフォルト照合順序
            'prefix' => '', # テーブル接頭辞
            'options' => [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, # エラー時に例外を投げる
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, # デフォルトで連想配列を返す
                PDO::ATTR_EMULATE_PREPARES => false, # ネイティブのプリペアドステートメントを使用
            ],
        ],
    ],
];
