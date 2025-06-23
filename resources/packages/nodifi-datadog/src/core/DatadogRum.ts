import { datadogRum } from "@datadog/browser-rum";
import { reactPlugin } from "@datadog/browser-rum-react";
import { useCallback, useEffect, useMemo, useRef } from "react";
import { DatadogRumConfig } from "../types";

export const DatadogRum = (config?: Partial<DatadogRumConfig>) => {
  const datadogInitialised = useRef(false);

  const defaultConfig: DatadogRumConfig = useMemo(
    () => ({
      applicationId: window.appConfig.datadogApplicationId ?? "",
      clientToken: window.appConfig.datadogClientToken ?? "",
      service: window.appConfig.datadogService,
      env: window.appConfig.datadogEnv,
      site: "datadoghq.com",
      sessionSampleRate: 100,
      sessionReplaySampleRate: 100,
      allowedTracingUrls: [/https:\/\/.*\.nodifi.cloud\/api.+/],
      ...config,
    }),
    [config],
  );

  const datadogRumInit = useCallback(() => {
    if (datadogInitialised.current) {
      return;
    }

    try {
      datadogRum.init({
        applicationId: defaultConfig.applicationId,
        clientToken: defaultConfig.clientToken,
        site: defaultConfig.site,
        service: defaultConfig.service,
        env: defaultConfig.env,
        sessionSampleRate: defaultConfig.sessionSampleRate,
        sessionReplaySampleRate: defaultConfig.sessionReplaySampleRate,
        defaultPrivacyLevel: "mask-user-input",
        plugins: [reactPlugin({ router: true })],
        trackUserInteractions: true,
        trackResources: true,
        trackLongTasks: true,
        allowedTracingUrls: defaultConfig.allowedTracingUrls,
        usePartitionedCrossSiteSessionCookie: true,
        ...(window.appConfig.datadogProxyUrl
          ? {
              proxy: ({ path, parameters }) =>
                `${window.appConfig.datadogProxyUrl}${path}?${parameters}`,
            }
          : {}),
      });

      datadogInitialised.current = true;
    } catch (error) {
      if (
        error instanceof Error &&
        error.message.includes("already initialized")
      ) {
        console.warn("Datadog RUM is already initialised");
      } else {
        console.error("Failed to initialise Datadog RUM: ", error);
      }
    }
  }, [defaultConfig]);

  useEffect(() => {
    datadogRumInit();
  }, [datadogRumInit]);

  return null;
};
