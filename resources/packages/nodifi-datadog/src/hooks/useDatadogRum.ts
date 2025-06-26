import { datadogRum } from "@datadog/browser-rum";
import { reactPlugin } from "@datadog/browser-rum-react";
import { useCallback, useRef } from "react";
import { defaultConfig } from "../constants";

export const useDatadogRum = () => {
  const isInitialized = useRef(false);

  const init = useCallback(() => {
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
        usePartitionedCrossSiteSessionCookie: true,
        allowedTracingUrls: defaultConfig.allowedTracingUrls,
        ...(window.appConfig.datadogProxyUrl
          ? {
              proxy: ({ path, parameters }) =>
                `${window.appConfig.datadogProxyUrl}${path}?${parameters}`,
            }
          : {}),
      });

      isInitialized.current = true;
    } catch (error) {
      if (
        error instanceof Error &&
        error.message.includes("already initialized")
      ) {
        console.warn("Datadog RUM is already initialised");
      } else {
        console.warn("Failed to initialise Datadog RUM: ", error);
      }
    }
  }, []);

  return { isInitialized, init };
};
