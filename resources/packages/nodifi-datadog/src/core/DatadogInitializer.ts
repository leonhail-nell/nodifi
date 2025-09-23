import { datadogLogs } from '@datadog/browser-logs';
import { datadogRum } from '@datadog/browser-rum';
import { reactPlugin } from '@datadog/browser-rum-react';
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
    const config = getDatadogConfig();

    if (config.env === 'local') {
      console.warn('DataDog RUM: Initialization skipped in non-production environment');
      return false;
    }

    if (!config.applicationId || !config.clientToken) {
      console.warn('DataDog RUM: Missing required configuration');
      return false;
    }

    if (datadogRum.getInitConfiguration()) {
      console.warn('DataDog RUM: configuration already exists, skipping initialization');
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
      defaultPrivacyLevel: config.defaultPrivacyLevel || 'mask-user-input',
      plugins: [reactPlugin({ router: true })],
      allowedTracingUrls: config.allowedTracingUrls,
      trackUserInteractions: config.trackUserInteractions,
      trackResources: config.trackResources,
      trackLongTasks: config.trackLongTasks,
      trackViewsManually: false,
      trackSessionAcrossSubdomains: true,
      useSecureSessionCookie: true,
      usePartitionedCrossSiteSessionCookie: true,
      ...(config.proxy
        ? {
            proxy: ({ path, parameters }) => `${config.proxy}${path}?${parameters}`,
          }
        : {}),
    });

    rumInitialized = true;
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
    const config = getDatadogConfig();

    if (config.env === 'local') {
      console.warn('DataDog Logs: Initialization skipped in non-production environment');
      return false;
    }

    if (!config.clientToken) {
      console.warn('DataDog Logs: Missing client token');
      return false;
    }

    if (datadogLogs.getInitConfiguration()) {
      console.warn('DataDog Logs: configuration already exists, skipping initialization');
      return false;
    }

    datadogLogs.init({
      clientToken: config.clientToken,
      site: config.site,
      service: config.service,
      env: config.env,
      forwardErrorsToLogs: true,
      forwardConsoleLogs: 'all',
      sessionSampleRate: config.sessionSampleRate,
      trackSessionAcrossSubdomains: true,
      useSecureSessionCookie: true,
      usePartitionedCrossSiteSessionCookie: true,
      ...(config.proxy
        ? {
            proxy: ({ path, parameters }) => `${config.proxy}${path}?${parameters}`,
          }
        : {}),
    });

    logsInitialized = true;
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
