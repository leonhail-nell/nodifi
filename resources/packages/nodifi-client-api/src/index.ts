import { AxiosError, AxiosRequestConfig } from "axios";
import { ClientApiConfig, ClientApiInterface, HttpMethod } from "./types";
import { createBaseClient } from "./core/client";

const createClientApi = (config: ClientApiConfig): ClientApiInterface => {
  const { apiUrl } = config;

  const axiosInstance = createBaseClient({ apiUrl });

  const request = async <T, U>(
    method: HttpMethod,
    endpoint: string,
    params?: U,
    data?: U,
    config?: AxiosRequestConfig,
  ): Promise<T> => {
    const response = await axiosInstance
      .request<T>({
        url: endpoint,
        method,
        params,
        data,
        ...config,
      })
      .catch(async (error: AxiosError) => {
        if (error.response?.data instanceof Blob) {
          const blobText = await error.response.data.text();

          throw {
            ...error,
            response: {
              ...error.response,
              data: JSON.parse(blobText),
            },
          };
        }

        throw error;
      });

    return response.data;
  };

  return {
    get: async <ResponsePayload, RequestPayload>(
      endpoint: string,
      data?: RequestPayload,
      config?: AxiosRequestConfig,
    ): Promise<ResponsePayload> =>
      await request<ResponsePayload, RequestPayload>(
        "get",
        endpoint,
        data,
        undefined,
        config,
      ),
    post: async <ResponsePayload, RequestPayload>(
      endpoint: string,
      data?: RequestPayload,
      config?: AxiosRequestConfig,
    ): Promise<ResponsePayload> =>
      await request<ResponsePayload, RequestPayload>(
        "post",
        endpoint,
        undefined,
        data,
        config,
      ),
    patch: async <ResponsePayload, RequestPayload>(
      endpoint: string,
      data?: RequestPayload,
      config?: AxiosRequestConfig,
    ): Promise<ResponsePayload> =>
      await request<ResponsePayload, RequestPayload>(
        "patch",
        endpoint,
        undefined,
        data,
        config,
      ),
    put: async <ResponsePayload, RequestPayload>(
      endpoint: string,
      data?: RequestPayload,
      config?: AxiosRequestConfig,
    ): Promise<ResponsePayload> =>
      await request<ResponsePayload, RequestPayload>(
        "put",
        endpoint,
        undefined,
        data,
        config,
      ),
    delete: async <ResponsePayload, RequestPayload>(
      endpoint: string,
      data?: RequestPayload,
    ): Promise<ResponsePayload> =>
      await request<ResponsePayload, RequestPayload>("delete", endpoint, data),
  };
};

export const clientApi = createClientApi({
  apiUrl: window.appConfig.apiUrl || "",
});
