import { addReactError } from '@datadog/browser-rum-react';
import { ErrorInfo } from 'react';

/**
 * Ensures we send a valid Error object to Datadog.
 * Prevents issues if a string or null is accidentally thrown.
 */
const toError = (err: unknown): Error => {
  if (err instanceof Error) return err;
  return new Error(typeof err === 'string' ? err : 'Unknown React Error');
};

export const datadogRootErrorHandlers = {
  onUncaughtError: (error: unknown, errorInfo: ErrorInfo) => {
    addReactError(toError(error), errorInfo);
  },
  onCaughtError: (error: unknown, errorInfo: ErrorInfo) => {
    addReactError(toError(error), errorInfo);
  },
};
