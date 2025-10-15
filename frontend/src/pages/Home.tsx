import React, { useState, useEffect } from "react";
import { apiService } from "../services/api";
import type { HomeData, UserInfoResponse } from "../types/api";
import "./Home.css";

const Home: React.FC = () => {
  const [homeData, setHomeData] = useState<HomeData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [apiTestResult, setApiTestResult] = useState<string>("");
  const [healthStatus, setHealthStatus] = useState<{
    status: string;
    response_time: number;
  } | null>(null);

  useEffect(() => {
    fetchHomeData();
  }, []);

  const fetchHomeData = async () => {
    try {
      setLoading(true);
      const response = await apiService.getHomeData();

      if (response.success && response.data) {
        setHomeData(response.data);
      } else {
        setError(response.error || "データの取得に失敗しました");
      }
    } catch (err) {
      console.error("Home data fetch error:", err);

      // フォールバック: APIが利用できない場合のデフォルトデータ
      setHomeData({
        title: "ホームページ",
        message: "Welcome to our website! (開発モード)",
        current_time: new Date().toLocaleString("ja-JP"),
        server_info: {
          php_version: "開発環境",
          server_name: "localhost",
        },
      });

      console.warn(
        "APIからデータを取得できませんでした。フォールバックデータを使用します。"
      );
    } finally {
      setLoading(false);
    }
  };

  const testUserInfoAPI = async () => {
    setApiTestResult("⏳ 通信中...");

    try {
      const response: UserInfoResponse = await apiService.getUserInfo();

      if (response.success && response.user) {
        setApiTestResult(`✅ 成功:\n${JSON.stringify(response, null, 2)}`);
      } else {
        setApiTestResult(`⚠️ エラー:\n${JSON.stringify(response, null, 2)}`);
      }
    } catch (error) {
      setApiTestResult(
        `❌ 通信エラー:\n${
          error instanceof Error ? error.message : "Unknown error"
        }`
      );
    }
  };

  const testHealthAPI = async () => {
    setApiTestResult("⏳ ヘルスチェック中...");

    try {
      const healthData = await apiService.healthCheck();
      setHealthStatus(healthData);

      const result = {
        status: healthData.status === "healthy" ? "healthy" : "error",
        response_time: `${healthData.response_time}ms`,
        timestamp: new Date().toISOString(),
      };

      setApiTestResult(
        `🟢 ヘルスチェック結果:\n${JSON.stringify(result, null, 2)}`
      );
    } catch (error) {
      setApiTestResult(
        `🔴 ヘルスチェック失敗:\n${
          error instanceof Error ? error.message : "Unknown error"
        }`
      );
    }
  };

  if (loading) {
    return (
      <div className="home-container">
        <div className="loading">⏳ 読み込み中...</div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="home-container">
        <div className="error">❌ エラー: {error}</div>
        <button onClick={fetchHomeData} className="retry-btn">
          🔄 再試行
        </button>
      </div>
    );
  }

  if (!homeData) {
    return (
      <div className="home-container">
        <div className="error">データが見つかりません</div>
      </div>
    );
  }

  return (
    <div className="home-container">
      <nav className="nav">
        <a href="/">🏠 ホーム</a>
        <a href="/login">🔐 ログイン</a>
        <a href="/register">📝 登録</a>
      </nav>

      <div className="welcome-section">
        <h1>{homeData.title}</h1>
        <p className="welcome-message">{homeData.message}</p>
      </div>

      <div className="info-grid">
        <div className="info-card">
          <h3>🕒 システム情報</h3>
          <p>
            <strong>現在時刻:</strong> {homeData.current_time}
          </p>
          <p>
            <strong>PHP Version:</strong> {homeData.server_info.php_version}
          </p>
          <p>
            <strong>Server:</strong> {homeData.server_info.server_name}
          </p>
        </div>

        <div className="info-card">
          <h3>🚀 プロジェクト構成</h3>
          <p>
            <strong>Backend:</strong> PHP 8.2+ (MVC)
          </p>
          <p>
            <strong>Frontend:</strong> React + TypeScript
          </p>
          <p>
            <strong>Database:</strong> MySQL
          </p>
          {healthStatus && (
            <p>
              <strong>レスポンス時間:</strong> {healthStatus.response_time}ms
            </p>
          )}
        </div>
      </div>

      <div className="api-test">
        <h3>🔧 API テスト</h3>
        <p>バックエンドAPIの動作確認ができます。</p>
        <div className="test-buttons">
          <button onClick={testUserInfoAPI} className="test-btn primary">
            ユーザー情報取得API テスト
          </button>
          <button onClick={testHealthAPI} className="test-btn success">
            ヘルスチェック
          </button>
        </div>
        <div className="api-result">
          {apiTestResult || "APIテストボタンをクリックしてください..."}
        </div>
      </div>
    </div>
  );
};

export default Home;
