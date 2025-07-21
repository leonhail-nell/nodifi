import { useEffect, useRef } from 'react';
import { initializeDatadog } from './DatadogInitializer';

export const Datadog = () => {
  const hasInitialized = useRef(false);

  useEffect(() => {
    if (hasInitialized.current) {
      return;
    }

    const initialize = async () => {
      try {
        const { rumSuccess, logsSuccess } = await initializeDatadog();

        if (!rumSuccess && !logsSuccess) {
          console.warn('DataDog: Partial initialization failure', { rumSuccess, logsSuccess });
        }

        if (rumSuccess && logsSuccess) {
          console.warn('DataDog: Successfully initialized RUM and Logs');
          hasInitialized.current = true;
        }
      } catch (error) {
        console.error('DataDog: Initialization error:', error);
      }
    };

    initialize();
  }, []);

  return null;
};
