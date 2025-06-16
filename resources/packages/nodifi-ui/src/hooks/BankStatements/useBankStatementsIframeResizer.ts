import { useEffect } from 'react';

export const useBankStatementsIframeResizer = () => {
  const handleIframeLoaded = () => {
    if ('iFrameResize' in window && typeof window.iFrameResize === 'function') {
      window.iFrameResize([{ log: false }]);
    }
  };

  useEffect(() => {
    const script = document.createElement('script');
    script.src = 'https://www.bankstatements.com.au/js/iframeResizer.min.js';
    script.async = true;
    document.body.appendChild(script);

    return () => {
      document.body.removeChild(script);
    };
  }, []);

  return { handleIframeLoaded };
};
