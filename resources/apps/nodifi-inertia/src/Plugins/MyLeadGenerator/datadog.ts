import { datadogRum } from '@datadog/browser-rum';

export const datadog = () => {
  if (import.meta.env.VITE_APP_VERSION === undefined || import.meta.env.MODE !== 'production') {
    return;
  }

  if (datadogRum.getUser().id !== undefined) {
    // Prevent re-initialization if already set
    return;
  }

  datadogRum.init({
    applicationId: 'f904eaf2-9d32-498a-afb8-e5df38ea7a35',
    clientToken: 'pub8a79a005b3d4d6f0626768a285997e45',
    site: 'datadoghq.com',
    service: 'nodificx',
    env: import.meta.env.MODE,
    version: import.meta.env.VITE_APP_VERSION,
    sessionSampleRate: 100,
    sessionReplaySampleRate: 100,
    trackUserInteractions: true,
    trackResources: true,
    trackLongTasks: true,
    defaultPrivacyLevel: 'mask-user-input',
    allowFallbackToLocalStorage: true,
  });
};
