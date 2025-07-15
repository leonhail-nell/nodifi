import { datadogLogs } from '@datadog/browser-logs';
import { useCallback, useRef } from 'react';
import { getDatadogConfig } from '../utils/getDatadogConfig';

export const useDatadogLogs = () => {
  const isInitialized = useRef(false);

  const init = useCallback(() => {
    if (isInitialized.current) {
      console.warn('DataDog Logs: Already initialized, skipping');
      return;
    }

    try {
      const config = getDatadogConfig();

      if (!config.clientToken) {
        console.warn('DataDog Logs: Cannot initialize - missing client token');
        return;
      }

      datadogLogs.init({
        clientToken: config.clientToken,
        site: config.site,
        service: config.service,
        env: config.env,
        forwardErrorsToLogs: true,
        forwardConsoleLogs: 'all',
        sessionSampleRate: config.sessionSampleRate,
      });

      isInitialized.current = true;
      console.log('DataDog Logs: Successfully initialized');
    } catch (error) {
      if (error instanceof Error && error.message.includes('already initialized')) {
        console.warn('DataDog Logs: Already initialized by another instance');
        isInitialized.current = true;
      } else {
        console.error('DataDog Logs: Failed to initialize:', error);
      }
    }
  }, []);

  return { isInitialized, init };
};
