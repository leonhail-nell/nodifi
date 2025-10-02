import { useSharedData } from '@/Composables';
import { datadogRum } from '@datadog/browser-rum';
import { router } from '@inertiajs/core';
import { nextTick } from 'process';

export const datadog = () => {
  if (typeof window === 'undefined' || !window.appConfig || window.appConfig.datadogEnv !== 'production') {
    return;
  }

  datadogRum.init({
    applicationId: window.appConfig.datadogApplicationId ?? '',
    clientToken: window.appConfig.datadogClientToken ?? '',
    site: 'datadoghq.com',
    service: window.appConfig.datadogService ?? 'unknown',
    env: window.appConfig.datadogEnv ?? 'unknown',
    sessionSampleRate: 100,
    sessionReplaySampleRate: 100,
    trackUserInteractions: true,
    trackResources: true,
    trackLongTasks: true,
    defaultPrivacyLevel: 'mask-user-input',
    usePartitionedCrossSiteSessionCookie: true,
    allowedTracingUrls: [
      new RegExp(`^${window.appConfig.apiUrl || ''}`),
      new RegExp(`^${window.appConfig.authUrl || ''}`),
    ].filter(Boolean),
    // ...(import.meta.env.VITE_DATADOG_PROXY_URL
    //   ? { proxy: ({ path, parameters }) => `${import.meta.env.VITE_DATADOG_PROXY_URL}${path}?${parameters}` }
    //   : {}),
  });

  const updateUserContext = () => {
    const { user } = useSharedData();

    if (user.id !== null && datadogRum.getUser().id === undefined) {
      datadogRum.setUser({
        id: String(user.id),
        name: user.username,
        email: user.email,
      });
    } else if (user.id === null && datadogRum.getUser()) {
      datadogRum.clearUser();
    }
  };

  nextTick(() => updateUserContext());
  router.on('finish', () => updateUserContext());
};
