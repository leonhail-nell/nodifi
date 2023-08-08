import type { Axios } from 'axios';
import { getCurrentInstance } from 'vue';

export function useHttp(): Axios {
  const vm = getCurrentInstance();
  const http = vm?.appContext.config.globalProperties.$http;

  if (http === undefined) {
    throw new Error('Failed to initialise http client!');
  }

  return http;
}
