import { AxiosRequestConfig } from "axios";

export interface ClientApiConfig {
  apiUrl: string;
  tokenProvider?: () => Promise<string | null>;
}

export type HttpMethod = "get" | "post" | "patch" | "delete" | "put";

export interface ClientApiInterface {
  get<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig,
  ): Promise<ResponsePayload>;
  post<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig,
  ): Promise<ResponsePayload>;
  put<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig,
  ): Promise<ResponsePayload>;
  patch<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
  ): Promise<ResponsePayload>;
  delete<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload,
  ): Promise<ResponsePayload>;
}
