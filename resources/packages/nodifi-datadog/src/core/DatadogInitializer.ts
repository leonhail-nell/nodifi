import { getDatadogConfig } from '../utils/getDatadogConfig';

let rumInitialized = false;
let logsInitialized = false;

const MAX_RETRIES = 5;
const RETRY_DELAY = 200;

const waitForAppConfig = async (retries = 0): Promise<boolean> => {
  if (typeof window === 'undefined') {
    return false;
  }

  if (window.appConfig && window.appConfig.datadogApplicationId && window.appConfig.datadogClientToken) {
    return true;
  }

  if (retries < MAX_RETRIES) {
    await new Promise((resolve) => setTimeout(resolve, RETRY_DELAY));
    return waitForAppConfig(retries + 1);
  }

  console.error('DataDog: App config not available after maximum retries');
  return false;
};

export const initializeRum = async (): Promise<boolean> => {
  if (rumInitialized) {
    return true;
  }

  const configAvailable = await waitForAppConfig();
  if (!configAvailable) {
    return false;
  }

  try {
    const { datadogRum } = await import('@datadog/browser-rum');
    const { reactPlugin } = await import('@datadog/browser-rum-react');

    const config = getDatadogConfig();

    if (!config.applicationId || !config.clientToken) {
      console.warn('DataDog RUM: Missing required configuration');
      return false;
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
      beforeSend: (event) => {
        // Add custom logic to filter or modify events before sending
        console.log('DataDog RUM: Sending event', event.type);
        return true; // Return true to send the event
      },
      ...(window.appConfig?.datadogProxyUrl
        ? {
            proxy: ({ path, parameters }) => `${window.appConfig.datadogProxyUrl}${path}?${parameters}`,
          }
        : {}),
    });

    rumInitialized = true;
    console.log('DataDog RUM: Successfully initialized');
    return true;
  } catch (error) {
    if (error instanceof Error && error.message.includes('already initialized')) {
      console.warn('DataDog RUM: Already initialized');
      rumInitialized = true;
      return true;
    }
    console.error('DataDog RUM: Failed to initialize:', error);
    return false;
  }
};

export const initializeLogs = async (): Promise<boolean> => {
  if (logsInitialized) {
    return true;
  }

  const configAvailable = await waitForAppConfig();
  if (!configAvailable) {
    return false;
  }

  try {
    const { datadogLogs } = await import('@datadog/browser-logs');

    const config = getDatadogConfig();

    if (!config.clientToken) {
      console.warn('DataDog Logs: Missing client token');
      return false;
    }

    datadogLogs.init({
      clientToken: config.clientToken,
      site: config.site,
      service: config.service,
      env: config.env,
      forwardErrorsToLogs: true,
      forwardConsoleLogs: config.env === 'dev' ? 'all' : ['warn', 'error'],
      sessionSampleRate: config.sessionSampleRate,
    });

    logsInitialized = true;
    console.log('DataDog Logs: Successfully initialized');
    return true;
  } catch (error) {
    if (error instanceof Error && error.message.includes('already initialized')) {
      console.warn('DataDog Logs: Already initialized');
      logsInitialized = true;
      return true;
    }
    console.error('DataDog Logs: Failed to initialize:', error);
    return false;
  }
};

export const initializeDatadog = async (): Promise<{ rumSuccess: boolean; logsSuccess: boolean }> => {
  const [rumSuccess, logsSuccess] = await Promise.all([initializeRum(), initializeLogs()]);

  return { rumSuccess, logsSuccess };
};

export const isRumInitialized = (): boolean => {
  return rumInitialized;
};

export const isLogsInitialized = (): boolean => {
  return logsInitialized;
};

export const resetInitializationState = (): void => {
  rumInitialized = false;
  logsInitialized = false;
};
