import { HttpClientInterface, HttpMethod } from '@/utils';
import axios, { AxiosInstance, AxiosRequestConfig } from 'axios';

export interface NodifiClientProps {
  baseUrl: string;
  token?: string;
}

export class NodifiClient implements HttpClientInterface {
  private axios: AxiosInstance;

  public constructor({ baseUrl, token }: NodifiClientProps) {
    const bearerToken = token || window.auth?.authStateManager.getAuthState().accessToken.accessToken;

    this.axios = axios.create({
      baseURL: baseUrl,
      withCredentials: false,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        Authorization: `Bearer ${bearerToken}`,
      },
    });
  }

  public async get<ResponsePayload, RequestPayload>(endpoint: string, data?: RequestPayload): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('get', endpoint, data);
  }

  public async post<ResponsePayload, RequestPayload>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('post', endpoint, undefined, data, config);
  }

  public async patch<ResponsePayload, RequestPayload>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('patch', endpoint, undefined, data);
  }

  public async put<ResponsePayload, RequestPayload>(endpoint: string, data?: RequestPayload): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('put', endpoint, undefined, data);
  }

  public async delete<ResponsePayload, RequestPayload>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('delete', endpoint, data);
  }

  private async request<T, U>(
    method: HttpMethod,
    endpoint: string,
    params?: U,
    data?: U,
    config?: AxiosRequestConfig
  ): Promise<T> {
    const response = await this.axios.request<T>({
      url: endpoint,
      method,
      params,
      data,
      ...config,
    });
    return response.data;
  }
}
