import { deals as paths } from '@nodifi/paths/shared/deals.paths';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router';

export const dealsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.deals.path },
    path: paths.deals.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/NewCRM/Deals/Deals.page').then(convertModule()),
      },
      {
        path: ':application',
        children: [
          {
            path: 'data',
            lazy: async () => await import('@nodifi/pages/NewCRM/Deals/Data.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
