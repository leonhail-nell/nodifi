import { useLocation } from 'react-router-dom';

const matchPath = (pattern: string, pathname: string) => {
  const normalizedPattern = pattern.replace(/\/\+S/, '');
  const pathnameSegments = pathname.split('/').filter(Boolean);

  return pathnameSegments.includes(normalizedPattern);
};

export const useRouteMatch = (routes: readonly string[]) => {
  const { pathname } = useLocation();
  const routeMatch = routes.find((route) => matchPath(route, pathname));

  return { routeMatch, pathname };
};
