declare global {
  interface Window {
    DD_RUM?: {
      addAction: (...args: unknown[]) => unknown;
    };
    DD_LOGS?: Record<string, unknown>;
  }
}

export const debugDatadogConfig = () => {
  if (typeof window === 'undefined') {
    console.log('DataDog Debug: Running in server-side environment');
    return;
  }

  console.group('DataDog Configuration Debug');

  console.log('window.appConfig available:', !!window.appConfig);

  if (window.appConfig) {
    console.log('DataDog Environment:', window.appConfig.datadogEnv);
    console.log('DataDog Service:', window.appConfig.datadogService);
    console.log('DataDog Application ID:', window.appConfig.datadogApplicationId ? 'Present' : 'Missing');
    console.log('DataDog Client Token:', window.appConfig.datadogClientToken ? 'Present' : 'Missing');
    console.log('DataDog Proxy URL:', window.appConfig.datadogProxyUrl || 'Not configured');
    console.log('API URL:', window.appConfig.apiUrl);
    console.log('Auth URL:', window.appConfig.authUrl);
    console.log('Window Token:', window.appConfig.feature?.enableWindowToken ? 'Enabled' : 'Disabled');
  } else {
    console.warn('window.appConfig is not available');
  }

  console.log('DataDog RUM loaded:', typeof window.DD_RUM !== 'undefined');
  console.log('DataDog Logs loaded:', typeof window.DD_LOGS !== 'undefined');

  console.groupEnd();
};

export const monitorDatadogSessions = () => {
  if (typeof window === 'undefined' || typeof window.DD_RUM === 'undefined') {
    console.warn('DataDog RUM not available for session monitoring');
    return;
  }

  const originalAddAction = window.DD_RUM.addAction;
  if (originalAddAction) {
    window.DD_RUM.addAction = function (...args: unknown[]) {
      console.log('DataDog RUM Action:', args);
      return originalAddAction.apply(this, args);
    };
  }
};
