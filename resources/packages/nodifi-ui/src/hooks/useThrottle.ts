import { useCallback, useEffect, useRef, useState } from 'react';

/**
 * Throttles a callback function, preventing it from being called more than once
 * within the specified interval. Returns the throttled function and a boolean
 * indicating whether the throttle is currently active (for disabling UI elements).
 */
export const useThrottle = <Args extends unknown[]>(callback: (...args: Args) => void, interval = 1000) => {
  const [isThrottled, setIsThrottled] = useState(false);
  const timeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null);
  const callbackRef = useRef(callback);

  callbackRef.current = callback;

  useEffect(() => {
    return () => {
      if (timeoutRef.current) {
        clearTimeout(timeoutRef.current);
      }
    };
  }, []);

  const throttledFn = useCallback(
    (...args: Args) => {
      if (isThrottled) return;

      callbackRef.current(...args);
      setIsThrottled(true);

      timeoutRef.current = setTimeout(() => {
        setIsThrottled(false);
        timeoutRef.current = null;
      }, interval);
    },
    [isThrottled, interval]
  );

  return [throttledFn, isThrottled] as const;
};
