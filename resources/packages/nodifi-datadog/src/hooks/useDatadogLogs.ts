import { datadogLogs } from "@datadog/browser-logs";
import { defaultConfig } from "../constants";
import { useCallback, useRef } from "react";

export const useDatadogLogs = () => {
  const isInitialized = useRef(false);

  const init = useCallback(() => {
    try {
      datadogLogs.init({
        clientToken: defaultConfig.clientToken,
        site: defaultConfig.site,
        service: defaultConfig.service,
        env: defaultConfig.env,
        forwardErrorsToLogs: true,
        forwardConsoleLogs: "all",
        sessionSampleRate: defaultConfig.sessionSampleRate,
      });

      isInitialized.current = true;
    } catch (error) {
      if (
        error instanceof Error &&
        error.message.includes("already initialized")
      ) {
        console.warn("Datadog LOGS is already initialised");
      } else {
        console.warn("Failed to initialise Datadog LOGS: ", error);
      }
    }
  }, []);

  return { isInitialized, init };
};
