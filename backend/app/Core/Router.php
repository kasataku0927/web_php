<!-- このクラスはフロントからのリクエストを、対応するControllerに振り分ける -->
<?php

namespace App\Core;

class Router
{
    private array $routes = []; # ルート情報を保存する配列
    private array $middlewares = []; # ミドルウェア情報を保存する配列

    # 各ルートを登録するメソッドを定義（CRUD）
    # GETリクエストのルート登録
    # callable|array|string はPHP 8.0以降の型宣言で、クロージャ（無名関数）、配列、文字列のいずれかを受け取ることを示す
    public function get(string $path, callable|array|string $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    # POSTリクエストのルート登録
    public function post(string $path, callable|array|string $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    # PUTリクエストのルート登録
    public function put(string $path, callable|array|string $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    # DELETEリクエストのルート登録
    public function delete(string $path, callable|array|string $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }


    /**
     * ルートパラメータの正規表現変換とルート情報保存
     */
    private function addRoute(string $method, string $path, callable|array|string $handler): void
    {
        # パスパラメータの正規表現変換
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<\1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        # ルート情報を保存
        $this->routes[] = [
            'pattern' => $pattern,
            'method' => $method,
            'handler' => $handler,
        ];
    }


    /**
     * ミドルウェア登録
     * リクエスト前後で認証やログ記録などの共通処理を差し込むための実装
     */
    public function middleware(string $name, callable|string $middleware): void
    {
        $this->middlewares[$name] = $middleware;
    }

    /**
     * リクエストをディスパッチ
     * 現在のHTTPメソッドとURIに基づき、対応するルートを探索し、ハンドラーを実行
     */

    public function dispatch(string $method, string $uri): void
    {
        # クエリパラメータを除去
        $uri = parse_url($uri, PHP_URL_PATH);

        # ルートを順にチェック
        foreach ($this->routes as $route) {
            # メソッドが一致するかチェック
            if ($route['method'] !== $method) {
                continue;
            }
            # マッチするか確認
            if (preg_match($route['pattern'], $uri, $matches)) {
                # パラメータを抽出
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                # ハンドラーを実行
                try {
                    $this->executeHandler($route['handler'], $params);
                    return;
                } catch (\Exception $e) {
                    $this->handleError($e);
                    return;
                }
            }
        }

        # マッチするルートが見つからない場合
        $this->handleNotFound();
    }
    /**
     * 実際に登録された「処理（ハンドラー）」を実行する関数
     */
    private function executeHandler(callable|array|string $handler, array $params = []): void
    {
        # 文字列の場合: "Controller@method" 形式
        if (is_string($handler)) {
            [$controller, $method] = explode('@', $handler);
            $controllerClass = "App\\Controllers\\{$controller}";

            # コントローラーのインスタンスを作成
            if (!class_exists($controllerClass)) {
                throw new \Exception("Controller not found: {$controllerClass}");
            }
            $controllerInstance = new $controllerClass();

            # メソッドが存在するか確認
            if (!method_exists($controllerInstance, $method)) {
                throw new \Exception("Method not found: {$method}");
            }

            # コントローラーのメソッドを呼び出し、パラメータを渡す
            # call_user_func_arrayは、関数名やメソッドを文字列や配列で指定して呼び出すPHPの関数
            call_user_func_array([$controllerInstance, $method], $params);
        } elseif (is_array($handler)) {

            # 配列の場合: [Controller::class, 'method']
            [$controllerClass, $method] = $handler; # 分解
            $controllerInstance = new $controllerClass(); # インスタンス化
            call_user_func_array([$controllerInstance, $method], $params); # 呼び出し

            # 引数 $handlerが、現在のスコープから関数としてコール可能な値かどうかを調べる
        } elseif (is_callable($handler)) {
            # クロージャや関数の場合
            call_user_func_array($handler, $params); # 直接呼び出し 
        }
    }

    /**
     * ルートが見つからない場合の404エラーハンドリング
     */
    private function handleNotFound(): void
    {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Route not found']);
    }

    /**
     * 実行中の例外をキャッチして500エラーハンドリング
     */
    private function handleError(\Exception $e): void
    {
        http_response_code(500);
        header('Content-Type: application/json');

        $response = ['error' => 'Internal Server Error'];

        // 開発環境では詳細なエラーメッセージを含める
        if ($_ENV['APP_DEBUG'] ?? false) {
            $response['message'] = $e->getMessage();
            $response['trace'] = $e->getTraceAsString();
        }
        echo json_encode($response);
    }
}
?>