import { ApplicationPath } from '@/constants';
import { useMemo } from 'react';
import { useLocation } from 'react-router-dom';

export const useIncludesApplicationPath = () => {
  const { pathname } = useLocation();

  return useMemo(() => Object.values(ApplicationPath).some((appPath) => pathname.includes(appPath)), [pathname]);
};
