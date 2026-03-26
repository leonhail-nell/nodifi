export { Datadog } from './core/Datadog';
export {
  initializeDatadog,
  initializeLogs,
  initializeRum,
  isLogsInitialized,
  isRumInitialized,
  resetInitializationState,
} from './core/DatadogInitializer';
export { datadogRootErrorHandlers } from './core/datadogRootErrorHandlers';
export { debugDatadogConfig, monitorDatadogSessions } from './utils/debug';
export { setDatadogUser } from './utils/setDatadogUser';
