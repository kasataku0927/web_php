// API レスポンスの型定義
export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  error?: string;
  message?: string;
}

// ホームページデータの型定義
export interface HomeData {
  title: string;
  message: string;
  current_time: string;
  server_info: {
    php_version: string;
    server_name: string;
  };
}

// ユーザー情報の型定義
export interface User {
  id: number;
  name: string;
  email: string;
  created_at: string;
  last_login?: string;
}

// ユーザー情報APIレスポンスの型定義
export interface UserInfoResponse {
  success: boolean;
  user?: User;
  error?: string;
  message?: string;
}
