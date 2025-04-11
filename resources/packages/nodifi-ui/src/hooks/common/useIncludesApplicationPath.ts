import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useMemo } from 'react';
import { useLocation } from 'react-router-dom';

export const useIncludesApplicationPath = () => {
  const { pathname } = useLocation();

  return useMemo(
    () => Object.values(EnumsApplicationsApplicationFormType).some((appPath) => pathname.includes(appPath)),
    [pathname]
  );
};
