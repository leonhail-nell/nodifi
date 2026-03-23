import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { redirect, RouteObject } from 'react-router';

export const dashboardRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.dashboard.path, showTabs: true },
    path: paths.dashboard.path,
    children: [
      {
        index: true,
        loader: () => redirect(paths.dashboard.business.href()),
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        children: [
          {
            path: paths.dashboard.business.path,
            lazy: async () => await import('@nodifi/pages/Dashboard/BusinessDashboard.page').then(convertModule()),
          },
          {
            path: paths.dashboard.introducer.path,
            lazy: async () => await import('@nodifi/pages/Dashboard/IntroducerDashboard.page').then(convertModule()),
          },
        ],
      },
      {
        path: `${paths.dashboard.business.path}/${paths.dashboard.business.pipelineSettlements.path}`,
        lazy: async () => await import('@nodifi/pages/Dashboard/PipelineSettlementsPage').then(convertModule()),
      },
      {
        path: `${paths.dashboard.business.path}/${paths.dashboard.business.pipelineNotSettled.path}`,
        lazy: async () => await import('@nodifi/pages/Dashboard/PipelineNotSettledPage').then(convertModule()),
      },
    ],
  },
];
