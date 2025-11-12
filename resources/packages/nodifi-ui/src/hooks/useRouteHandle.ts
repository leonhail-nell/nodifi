import { useMatches } from 'react-router-dom';
import { RouteHandle } from '../types/route';

export const useRouteHandle = (): RouteHandle => {
  const matches = useMatches();

  const defaults: RouteHandle = {};

  const merged = matches.reduce<RouteHandle>((acc, match) => {
    if (match.handle) {
      const resolvedHandle = typeof match.handle === 'function' ? match.handle(match.data) : match.handle;

      return { ...acc, ...resolvedHandle };
    }
    return acc;
  }, defaults);

  return merged;
};
