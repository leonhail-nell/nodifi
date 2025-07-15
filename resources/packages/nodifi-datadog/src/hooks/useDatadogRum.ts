import { datadogRum } from '@datadog/browser-rum';
import { reactPlugin } from '@datadog/browser-rum-react';
import { useCallback, useRef } from 'react';
import { getDatadogConfig } from '../utils/getDatadogConfig';

export const useDatadogRum = () => {
  const isInitialized = useRef(false);

  const init = useCallback(() => {
    if (isInitialized.current) {
      console.warn('DataDog RUM: Already initialized, skipping');
      return;
    }

    try {
      const config = getDatadogConfig();

      if (!config.applicationId || !config.clientToken) {
        console.warn('DataDog RUM: Cannot initialize - missing required configuration');
        return;
      }

      datadogRum.init({
        applicationId: config.applicationId,
        clientToken: config.clientToken,
        site: config.site,
        service: config.service,
        env: config.env,
        sessionSampleRate: config.sessionSampleRate,
        sessionReplaySampleRate: config.sessionReplaySampleRate,
        defaultPrivacyLevel: 'mask-user-input',
        plugins: [reactPlugin({ router: true })],
        trackUserInteractions: true,
        trackResources: true,
        trackLongTasks: true,
        usePartitionedCrossSiteSessionCookie: true,
        allowedTracingUrls: config.allowedTracingUrls,
        ...(window.appConfig?.datadogProxyUrl
          ? {
              proxy: ({ path, parameters }) => `${window.appConfig.datadogProxyUrl}${path}?${parameters}`,
            }
          : {}),
      });

      isInitialized.current = true;
      console.log('DataDog RUM: Successfully initialized');
    } catch (error) {
      if (error instanceof Error && error.message.includes('already initialized')) {
        console.warn('DataDog RUM: Already initialized by another instance');
        isInitialized.current = true;
      } else {
        console.error('DataDog RUM: Failed to initialize:', error);
      }
    }
  }, []);

  return { isInitialized, init };
};
