import type { ApiResponse, HomeData, UserInfoResponse } from "../types/api";

const API_BASE_URL = import.meta.env.VITE_API_URL || "http://localhost:8080";

class ApiService {
  private async fetchApi<T>(
    endpoint: string,
    options: RequestInit = {}
  ): Promise<ApiResponse<T>> {
    try {
      const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        headers: {
          "Content-Type": "application/json",
          ...options.headers,
        },
        credentials: "include", // セッションCookie送信
        ...options,
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();
      return data;
    } catch (error) {
      console.error("API Error:", error);
      throw error;
    }
  }

  // ホームページ情報取得
  async getHomeData(): Promise<ApiResponse<HomeData>> {
    return this.fetchApi<HomeData>("/api/home");
  }

  // ユーザー情報取得
  async getUserInfo(): Promise<UserInfoResponse> {
    return this.fetchApi<UserInfoResponse>("/api/user");
  }

  // ヘルスチェック
  async healthCheck(): Promise<{ status: string; response_time: number }> {
    const startTime = Date.now();
    try {
      const response = await fetch(`${API_BASE_URL}/`);
      const endTime = Date.now();

      return {
        status: response.ok ? "healthy" : "error",
        response_time: endTime - startTime,
      };
    } catch {
      const endTime = Date.now();
      return {
        status: "error",
        response_time: endTime - startTime,
      };
    }
  }
}

export const apiService = new ApiService();
