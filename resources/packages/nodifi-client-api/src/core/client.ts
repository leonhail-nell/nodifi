import { ClientApiConfig } from "../types";
import axios, { AxiosInstance } from "axios";
import { setupInterceptors } from "./interceptors";
import { getAccessToken } from "@nodifi/auth";

export const createBaseClient = (config: ClientApiConfig): AxiosInstance => {
  const { apiUrl } = config;

  const axiosInstance = axios.create({
    baseURL: `${apiUrl}`,
    withCredentials: true,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
    },
  });

  setupInterceptors(axiosInstance, getAccessToken);

  return axiosInstance;
};
