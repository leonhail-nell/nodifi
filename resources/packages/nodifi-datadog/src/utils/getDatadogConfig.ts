import { DatadogRumConfig } from '../types';

export const getDatadogConfig = (): DatadogRumConfig => {
  if (typeof window === 'undefined' || !window.appConfig) {
    console.warn('DataDog: window.appConfig is not available');
    return {
      applicationId: '',
      clientToken: '',
      service: 'unknown',
      env: 'unknown',
      site: 'datadoghq.com',
      version: '',
      sessionSampleRate: 100,
      sessionReplaySampleRate: 100,
      allowedTracingUrls: [],
      trackUserInteractions: true,
      trackResources: true,
      trackLongTasks: true,
      defaultPrivacyLevel: 'mask-user-input',
    };
  }

  const config: DatadogRumConfig = {
    applicationId: window.appConfig.datadogApplicationId ?? '',
    clientToken: window.appConfig.datadogClientToken ?? '',
    service: window.appConfig.datadogService ?? 'unknown',
    env: window.appConfig.datadogEnv ?? 'unknown',
    site: 'datadoghq.com',
    version: window.appConfig.datadogVersion ?? '',
    sessionSampleRate: 100,
    sessionReplaySampleRate: 100,
    trackUserInteractions: true,
    trackResources: true,
    trackLongTasks: true,
    defaultPrivacyLevel: 'mask-user-input',
    allowedTracingUrls: [window.appConfig.apiUrl, window.appConfig.authUrl]
      .filter((url) => url && url.length > 0)
      .map((url) => ({
        match: url,
        propagatorTypes: ['tracecontext', 'datadog'],
      })),
    proxy: window.appConfig.datadogProxyUrl ?? '',
  };

  if (!config.applicationId || !config.clientToken) {
    console.warn('DataDog: Missing required configuration (applicationId or clientToken)');
  }

  return config;
};
