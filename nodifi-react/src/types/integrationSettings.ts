import { IntegrationSettingsApplicationType } from '@/constants';

export type KeyOfIntegrationSettingsApplicationType = keyof typeof IntegrationSettingsApplicationType;
export type TypeOfIntegrationSettingsApplicationType =
  (typeof IntegrationSettingsApplicationType)[KeyOfIntegrationSettingsApplicationType];
