/// <reference types="@nodifi/types" />

export interface DatadogRumConfig {
  applicationId: string;
  clientToken: string;
  service?: string;
  env?: string;
  site: 'datadoghq.com';
  sessionSampleRate?: number;
  sessionReplaySampleRate?: number;
  allowedTracingUrls?: RegExp[];
}
