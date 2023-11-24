import { HttpClientInterface, HttpMethod } from '@/utils';
import axios, { AxiosInstance } from 'axios';

export class NodifiClient implements HttpClientInterface {
  private axios: AxiosInstance;

  public constructor(baseUrl: string, bearerToken: string) {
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

  public async get<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('get', endpoint, data);
  }

  public async post<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('post', endpoint, undefined, data);
  }

  public async patch<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('patch', endpoint, undefined, data);
  }

  public async delete<ResponsePayload, RequestPayload = unknown>(
    endpoint: string,
    data?: RequestPayload
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('delete', endpoint, data);
  }

  private async request<T, U>(method: HttpMethod, endpoint: string, params?: U, data?: U): Promise<T> {
    const response = await this.axios.request<T>({
      url: endpoint,
      method: method,
      params: params,
      data: data,
    });

    return response.data;
  }
}
