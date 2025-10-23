import { useEffect, useState } from 'react';
import { Outlet, useLocation } from 'react-router-dom';
import { NodifiIntegrations, useEmbed } from '../..';

export const HandleViteModuleError = () => {
  const [moduleError, setModuleError] = useState(false);
  const location = useLocation();
  const { isContext } = useEmbed();

  useEffect(() => {
    const handleError = (e: Event) => {
      e.preventDefault();
      setModuleError(true);
    };

    if (typeof window !== 'undefined') {
      window.addEventListener('vite:preloadError', handleError);
    }

    return () => window.removeEventListener('vite:preloadError', handleError);
  }, [location.pathname]);

  if (moduleError) {
    const locationRedirect = isContext(NodifiIntegrations.mycrm)
      ? `${location.pathname}?embed=mycrm`
      : location.pathname;

    window.location.replace(locationRedirect);
    return null;
  }

  return <Outlet />;
};
