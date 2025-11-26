import { matchPath, useLocation } from 'react-router';

export const useIsRoute = (routes: string[]) => {
  const location = useLocation();

  const isRoute = routes.some((route) => {
    const match = matchPath(location.pathname, route);

    return !!match;
  });

  return { isRoute };
};
