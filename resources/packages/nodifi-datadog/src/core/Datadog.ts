import { useEffect } from "react";
import { useDatadogRum } from "../hooks/useDatadogRum";
import { useDatadogLogs } from "../hooks/useDatadogLogs";

export const Datadog = () => {
  const { init: datadogRumInit, isInitialized: datadogRumInitialised } =
    useDatadogRum();
  const { init: datadogLogsInit, isInitialized: datadogLogsInitialised } =
    useDatadogLogs();

  useEffect(() => {
    if (datadogRumInitialised.current) {
      return;
    } else {
      datadogRumInit();
    }

    if (datadogLogsInitialised.current) {
      return;
    } else {
      datadogLogsInit();
    }
  }, [
    datadogLogsInitialised,
    datadogRumInitialised,
    datadogRumInit,
    datadogLogsInit,
  ]);

  return null;
};
