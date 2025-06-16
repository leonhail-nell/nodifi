import { useCallback, useEffect } from 'react';

export const usePostMessages = (url: string, onMessage: (data: MessageEvent<unknown>) => void) => {
  const handleMessage = useCallback(
    (event: MessageEvent<unknown>) => {
      if (event.origin !== new URL(url).origin) {
        return;
      }

      onMessage(event);
    },
    [onMessage, url]
  );

  useEffect(() => {
    window.addEventListener('message', handleMessage);

    return () => window.removeEventListener('message', handleMessage);
  }, [handleMessage]);
};
