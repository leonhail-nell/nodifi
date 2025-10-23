import { useEffect, useState } from 'react';
import { Outlet, useLocation } from 'react-router-dom';
import { useCurrentUser } from '../..';

export const HandleViteModuleError = () => {
  const [moduleError, setModuleError] = useState(false);
  const location = useLocation();
  const { isMyCRM } = useCurrentUser();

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
    const locationRedirect = isMyCRM ? `${location.pathname}?embed=mycrm` : location.pathname;

    window.location.replace(locationRedirect);
    return null;
  }

  return <Outlet />;
};
