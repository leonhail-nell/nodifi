import { useEffect, useState } from 'react';
import { Outlet, useLocation } from 'react-router-dom';

export const HandleViteModuleError = () => {
  const [moduleError, setModuleError] = useState(false);
  const location = useLocation();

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
    window.location.replace(location.pathname);
    return null;
  }

  return <Outlet />;
};
