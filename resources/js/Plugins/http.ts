import { router } from '@inertiajs/core';
import type { Axios } from 'axios';
import axios from 'axios';
import Cookies from 'js-cookie';
import { route } from 'momentum-trail';
import type { App } from 'vue';

declare module '@vue/runtime-core' {
  interface ComponentCustomProperties {
    $http: Axios;
  }
}

export default {
  install: async (app: App) => {
    const instance = axios.create({
      withCredentials: true,
      headers: {
        Accept: 'application/json',
      },
    });

    instance.interceptors.request.use(async (config) => {
      if (config.method !== 'get' && !Cookies.get('XSRF-TOKEN')) {
        await instance.get(route('api.v2.csrf-cookie'));
      }

      return config;
    }, null);

    instance.interceptors.response.use(
      (response) => response,
      async (error) => {
        if (error.status === 401 || error.status === 419) {
          router.visit(route('logout'));
        }

        return error;
      }
    );

    app.config.globalProperties.$http = instance;
  },
};
