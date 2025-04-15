import { IntegrationSettingsApplicationType } from '../constants';

type IntegrationSettingsRequestErrorMessage = {
  message: string[] | string;
};

export interface IntegrationSettingsRequestError {
  data?: IntegrationSettingsRequestErrorMessage;
  status: number;
  statusText: string;
}

export interface IntegrationSettingsErrorRequest {
  response: IntegrationSettingsRequestError;
}

export type KeyOfIntegrationSettingsApplicationType = keyof typeof IntegrationSettingsApplicationType;
export type TypeOfIntegrationSettingsApplicationType =
  (typeof IntegrationSettingsApplicationType)[KeyOfIntegrationSettingsApplicationType];
