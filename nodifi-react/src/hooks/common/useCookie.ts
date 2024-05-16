import { useCallback, useMemo } from 'react';

const useCookie = (cookieName: string) => {
  const cookie = useMemo(() => document.cookie.split('; ').find((row) => row.startsWith(cookieName)), [cookieName]);

  const get = useCallback(
    (property: string) => {
      if (!cookie) return undefined;

      const propertyValue = cookie
        .split('&')
        .map((row) => row.split('='))
        .find(([key]) => key === property)?.[1];

      return propertyValue;
    },
    [cookie]
  );

  return get;
};

export default useCookie;
