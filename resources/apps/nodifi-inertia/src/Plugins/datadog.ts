import { useSharedData } from '@/Composables';
import { datadogRum } from '@datadog/browser-rum';
import { router } from '@inertiajs/core';
import { nextTick } from 'process';

export const datadog = () => {
  if (import.meta.env.VITE_APP_VERSION === undefined || import.meta.env.MODE !== 'production') {
    return;
  }

  datadogRum.init({
    applicationId: '4721e2a5-7db4-431f-b08b-dc367ccc675f',
    clientToken: 'pubb3bf8dfda1f3aca4e1a4c10f698afae7',
    site: 'datadoghq.com',
    service: 'inertia-frontend',
    env: import.meta.env.VITE_DATADOG_ENV,
    version: import.meta.env.VITE_APP_VERSION,
    sessionSampleRate: 100,
    sessionReplaySampleRate: 100,
    trackUserInteractions: true,
    trackResources: true,
    trackLongTasks: true,
    defaultPrivacyLevel: 'mask-user-input',
    allowedTracingUrls: [/https:\/\/.*\.nodifi.cloud\/api.+/],
    usePartitionedCrossSiteSessionCookie: true,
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
