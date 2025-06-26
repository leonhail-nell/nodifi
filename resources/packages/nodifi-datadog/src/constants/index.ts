import { DatadogRumConfig } from '../types';

export const defaultConfig: DatadogRumConfig = {
  applicationId: window.appConfig.datadogApplicationId ?? '',
  clientToken: window.appConfig.datadogClientToken ?? '',
  service: window.appConfig.datadogService,
  env: window.appConfig.datadogEnv,
  site: 'datadoghq.com',
  sessionSampleRate: 100,
  sessionReplaySampleRate: 10,
};
