/// <reference types="@nodifi/types" />

import { DefaultPrivacyLevel } from '@datadog/browser-rum';

export interface DatadogRumConfig {
  applicationId: string;
  clientToken: string;
  service?: string;
  env?: string;
  version?: string;
  site: 'datadoghq.com';
  sessionSampleRate?: number;
  sessionReplaySampleRate?: number;
  allowedTracingUrls?: {
    match: string;
    propagatorTypes: ('tracecontext' | 'datadog')[];
  }[];
  trackUserInteractions: boolean;
  trackResources: boolean;
  trackLongTasks: boolean;
  defaultPrivacyLevel?: DefaultPrivacyLevel;
  proxy?: string;
}
