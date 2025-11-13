import { groups as paths } from '@nodifi/paths/shared/groups.paths';
import { RouteObject } from 'react-router-dom';

export const groupsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.groups.path },
    path: paths.groups.path,
    children: [
      {
        index: true,
      },
    ],
  },
];
