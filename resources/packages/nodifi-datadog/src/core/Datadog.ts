import { useEffect } from 'react';
import { useDatadogLogs } from '../hooks/useDatadogLogs';
import { useDatadogRum } from '../hooks/useDatadogRum';

export const Datadog = () => {
  const { init: datadogRumInit, isInitialized: datadogRumInitialised } = useDatadogRum();
  const { init: datadogLogsInit, isInitialized: datadogLogsInitialised } = useDatadogLogs();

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
  }, [datadogLogsInitialised, datadogRumInitialised, datadogRumInit, datadogLogsInit]);

  return null;
};
