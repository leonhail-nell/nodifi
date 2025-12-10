import { groups as paths } from '@nodifi/paths/shared/groups.paths';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router';

export const groupsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.groups.path },
    path: paths.groups.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Groups/Groups.page').then(convertModule()),
      },
    ],
  },
];
