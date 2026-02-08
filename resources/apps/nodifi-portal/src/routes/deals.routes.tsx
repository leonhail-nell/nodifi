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
        lazy: async () => await import('@nodifi/pages/Applications/Deals.page').then(convertModule()),
      },
      {
        path: paths.deals.create.path,
        lazy: async () => await import('@nodifi/pages/Applications/Deals/CreateDeal.page').then(convertModule()),
      },
    ],
  },
];
