import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { RouteObject } from 'react-router-dom';

export const organisationsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.organisations.path },
    path: paths.organisations.path,
    children: [
      {
        index: true,
      },
    ],
  },
];
