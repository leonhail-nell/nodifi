import { getAuthInstance } from "@nodifi/auth";
import { AxiosInstance, AxiosResponse } from "axios";

export const setupInterceptors = (
  axiosInstance: AxiosInstance,
  tokenProvider: () => Promise<string | null | undefined>,
): void => {
  axiosInstance.interceptors.request.use(async (config) => {
    try {
      const token = await tokenProvider();

      if (token) {
        config.headers = config.headers || {};
        config.headers.Authorization = `Bearer ${token}`;
      }
    } catch (error) {
      console.error("Error getting access token: ", error);
    }

    return config;
  });

  axiosInstance.interceptors.response.use(
    (response: AxiosResponse) => response,
    async (error) => {
      if (error.response?.status === 401) {
        const authInstance = getAuthInstance();

        if (authInstance) {
          await authInstance.logout();
        }
      }

      if (error.response?.status === 419) {
        const authInstance = getAuthInstance();

        if (authInstance && !error.config.isRetry) {
          await authInstance.csrf();

          return await axiosInstance.request({
            ...error.config,
            isRetry: true,
          });
        }
      }

      return Promise.reject(error);
    },
  );
};
