import axios, { AxiosError, AxiosInstance, AxiosRequestConfig } from 'axios';
import { HttpClientInterface, HttpMethod } from './api.types';

export interface NodifiClientProps {
  apiUrl: string;
  token?: string;
}

export class NodifiClient implements HttpClientInterface {
  private axios: AxiosInstance;

  public constructor({ apiUrl, token }: NodifiClientProps) {
    this.axios = axios.create({
      baseURL: apiUrl,
      withCredentials: false,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
    });
  }

  public async get<ResponsePayload, RequestPayload>(
    endpoint: string,
    data?: RequestPayload,
    config?: AxiosRequestConfig
  ): Promise<ResponsePayload> {
    return await this.request<ResponsePayload, RequestPayload>('get', endpoint, data, undefined, config);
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
    const response = await this.axios
      .request<T>({
        url: endpoint,
        method,
        params,
        data,
        ...config,
      })
      .catch(async (error: AxiosError) => {
        if (error.response?.data instanceof Blob) {
          throw {
            ...error,
            response: {
              ...error.response,
              data: JSON.parse(await error.response.data.text()),
            },
          };
        }

        throw error;
      });

    return response.data;
  }
}
