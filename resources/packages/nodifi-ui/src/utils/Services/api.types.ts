import { AxiosRequestConfig } from 'axios';

declare global {
  interface Window {
    auth: {
      authStateManager: {
        getAuthState: () => {
          accessToken: {
            accessToken: string;
          };
        };
      };
    };
  }
}

export type HttpMethod = 'get' | 'post' | 'patch' | 'delete' | 'put';

export interface HttpClientInterface {
  get<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig
  ): Promise<ResponsePayload>;
  post<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig
  ): Promise<ResponsePayload>;
  put<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig
  ): Promise<ResponsePayload>;
  patch<ResponsePayload, RequestPayload = unknown>(endpoint: string, data?: RequestPayload): Promise<ResponsePayload>;
  delete<ResponsePayload, RequestPayload = unknown>(endpoint: string, data?: RequestPayload): Promise<ResponsePayload>;
}
